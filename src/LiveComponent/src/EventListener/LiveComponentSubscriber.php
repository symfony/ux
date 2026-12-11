<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\EventListener;

use Psr\Container\ContainerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ControllerArgumentsEvent;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\Event\ViewEvent;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Contracts\Service\ServiceSubscriberInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveArg;
use Symfony\UX\LiveComponent\LiveComponentHydrator;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadataFactory;
use Symfony\UX\TwigComponent\ComponentFactory;
use Symfony\UX\TwigComponent\ComponentMetadata;
use Symfony\UX\TwigComponent\ComponentRenderer;
use Symfony\UX\TwigComponent\MountedComponent;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 * @author Ryan Weaver <ryan@symfonycasts.com>
 *
 * @internal
 */
class LiveComponentSubscriber implements EventSubscriberInterface, ServiceSubscriberInterface
{
    private const HTML_CONTENT_TYPE = 'application/vnd.live-component+html';
    private const REDIRECT_HEADER = 'X-Live-Redirect';

    /**
     * The mounted components whose controller is called, once all its controller attributes are checked.
     *
     * @var \WeakMap<MountedComponent, true>
     */
    private \WeakMap $calledControllers;

    public function __construct(
        private ContainerInterface $container,
        private bool $testMode = true,
    ) {
        $this->calledControllers = new \WeakMap();
    }

    public static function getSubscribedServices(): array
    {
        return [
            ComponentRenderer::class,
            ComponentFactory::class,
            LiveComponentHydrator::class,
            LiveComponentMetadataFactory::class,
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        if (!$this->isLiveComponentRequest($request)) {
            return;
        }

        if ($request->attributes->has('_controller')) {
            return;
        }

        // the default "action" is get, which does nothing
        $action = $request->attributes->get('_live_action', 'get');
        $componentName = (string) $request->attributes->get('_live_component');

        $request->attributes->set('_component_name', $componentName);

        try {
            /** @var ComponentMetadata $metadata */
            $metadata = $this->container->get(ComponentFactory::class)->metadataFor($componentName);
        } catch (\InvalidArgumentException $e) {
            throw new NotFoundHttpException(\sprintf('Component "%s" not found.', $componentName), $e);
        }

        // metadataFor() also accepts class names, but URLs must use the name of the component
        if ($metadata->getName() !== $componentName) {
            throw new NotFoundHttpException(\sprintf('Component "%s" not found.', $componentName));
        }

        if (!$metadata->get('live', false)) {
            throw new NotFoundHttpException(\sprintf('"%s" (%s) is not a Live Component.', $metadata->getClass(), $componentName));
        }

        $route = $metadata->get('route', 'ux_live_component');

        if ($route !== ($request->attributes->get('_canonical_route') ?? $request->attributes->get('_route'))) {
            throw new NotFoundHttpException(\sprintf('Component "%s" is only served by route "%s".', $componentName, $route));
        }

        if ('get' === $action) {
            // "get" is the default value of the route: written in the URL, it would make a second URL for the component
            if (str_ends_with(rawurldecode($request->getPathInfo()), '/'.$componentName.'/get')) {
                throw new NotFoundHttpException(\sprintf('Component "%s" not found.', $componentName));
            }

            $defaultAction = trim($metadata->get('default_action', '__invoke'), '()');

            // set default controller for "default" action
            $request->attributes->set('_controller', \sprintf('%s::%s', $metadata->getServiceId(), $defaultAction));
            $request->attributes->set('_component_default_action', true);

            return;
        }

        if (!$request->isMethod('post')) {
            throw new MethodNotAllowedHttpException(['POST']);
        }

        if ('_batch' === $action) {
            // use batch controller
            $data = $this->parseDataFor($request);

            // check every action before the component is hydrated and before the first action runs
            foreach ($data['actions'] as $batchAction) {
                $name = $batchAction['name'] ?? null;

                if (!\is_string($name)) {
                    throw new BadRequestHttpException('Invalid JSON.');
                }

                if (!AsLiveComponent::isActionAllowed($metadata->getClass(), $name)) {
                    throw self::createActionNotAllowedException($name, $metadata->getClass());
                }
            }

            $request->attributes->set('_controller', 'ux.live_component.batch_action_controller');
            $request->attributes->set('serviceId', $metadata->getServiceId());
            $request->attributes->set('actions', $data['actions']);
            $request->attributes->set('_mounted_component', $this->hydrateComponent(
                $this->container->get(ComponentFactory::class)->get($componentName),
                $componentName,
                $request
            ));
            $request->attributes->set('_is_live_batch_action', true);

            return;
        }

        if (!AsLiveComponent::isActionAllowed($metadata->getClass(), $action)) {
            throw self::createActionNotAllowedException($action, $metadata->getClass());
        }

        $request->attributes->set('_controller', \sprintf('%s::%s', $metadata->getServiceId(), $action));
    }

    public function onKernelController(ControllerEvent $event): void
    {
        $request = $event->getRequest();

        if (!$this->isLiveComponentRequest($request)) {
            return;
        }

        if ($request->attributes->get('_is_live_batch_action')) {
            return;
        }

        $controller = $event->getController();

        if (!\is_array($controller) || 2 !== \count($controller)) {
            throw new \RuntimeException('Not a valid live component.');
        }

        [$component, $action] = $controller;

        if (!\is_object($component)) {
            throw new \RuntimeException('Not a valid live component.');
        }

        if (!$request->attributes->get('_component_default_action', false) && !AsLiveComponent::isActionAllowed($component, $action)) {
            throw self::createActionNotAllowedException($action, $component::class);
        }

        $componentName = $request->attributes->get('_component_name') ?? $request->attributes->get('_mounted_component')->getName();
        $requestMethod = $this->container->get(ComponentFactory::class)->metadataFor($componentName)?->get('method') ?? 'post';

        /**
         * $requestMethod 'post' allows POST requests only
         * $requestMethod 'get' allows GET, HEAD and POST requests.
         */
        $allowedMethods = 'post' === $requestMethod ? ['POST'] : ['GET', 'HEAD', 'POST'];

        if (!\in_array($request->getMethod(), $allowedMethods, true)) {
            throw new MethodNotAllowedHttpException($allowedMethods);
        }

        /*
         * Either we:
         *      A) We do NOT have a _mounted_component, so hydrate $component
         *          (normal situation, rendering a single component)
         *      B) We DO have a _mounted_component, so no need to hydrate,
         *          but we DO need to make sure it's set as the controller.
         *          (sub-request during batch controller)
         */
        if (!$request->attributes->has('_mounted_component')) {
            $request->attributes->set('_mounted_component', $this->hydrateComponent(
                $component,
                $request->attributes->get('_component_name'),
                $request
            ));
        } else {
            // override the component with our already-mounted version
            $component = $request->attributes->get('_mounted_component')->getComponent();
            $event->setController([
                $component,
                $action,
            ]);
            // the controller attributes of this action are not checked yet
            unset($this->calledControllers[$request->attributes->get('_mounted_component')]);
        }

        // read the action arguments from the request, unless they're already set (batch sub-requests)
        $actionArguments = $request->attributes->get('_component_action_args', $this->parseDataFor($request)['args']);
        // extra variables to be made available to the controller
        // (for "actions" only)
        foreach (LiveArg::liveArgs($component, $action) as $parameter => $arg) {
            if (isset($actionArguments[$arg])) {
                $request->attributes->set($parameter, $actionArguments[$arg]);
            }
        }
    }

    public function onKernelControllerArguments(ControllerArgumentsEvent $event): void
    {
        $request = $event->getRequest();

        if (!$this->isLiveComponentRequest($request) || $request->attributes->get('_is_live_batch_action')) {
            return;
        }

        if ($mounted = $request->attributes->get('_mounted_component')) {
            $this->calledControllers[$mounted] = true;
        }
    }

    /**
     * @return array{
     *     data: array,
     *     args: array,
     *     actions: array
     *     // has "fingerprint" and "tag" string key, keyed by component id
     *     children: array
     *     propsFromParent: array
     * }
     */
    private static function parseDataFor(Request $request): array
    {
        if (!$request->attributes->has('_live_request_data')) {
            if ($request->query->has('props')) {
                $liveRequestData = [
                    'props' => self::parseJsonFromQuery($request, 'props'),
                    'updated' => self::parseJsonFromQuery($request, 'updated'),
                    'args' => [],
                    'actions' => [],
                    'children' => self::parseJsonFromQuery($request, 'children'),
                    'propsFromParent' => self::parseJsonFromQuery($request, 'propsFromParent'),
                ];
            } else {
                try {
                    $requestData = json_decode($request->request->get('data'), true, 512, \JSON_BIGINT_AS_STRING | \JSON_THROW_ON_ERROR);
                } catch (\JsonException $e) {
                    throw new JsonException('Could not decode request body.', $e->getCode(), $e);
                }

                $liveRequestData = [
                    'props' => $requestData['props'] ?? [],
                    'updated' => $requestData['updated'] ?? [],
                    'args' => $requestData['args'] ?? [],
                    'actions' => $requestData['actions'] ?? [],
                    'children' => $requestData['children'] ?? [],
                    'propsFromParent' => $requestData['propsFromParent'] ?? [],
                ];
            }

            foreach (['props', 'updated', 'actions', 'children', 'propsFromParent'] as $key) {
                if (!\is_array($liveRequestData[$key])) {
                    throw new BadRequestHttpException(\sprintf('The "%s" data must be an array, "%s" given.', $key, get_debug_type($liveRequestData[$key])));
                }
            }

            foreach ($liveRequestData['children'] as $child) {
                if (!\is_array($child) || !\is_string($child['fingerprint'] ?? null) || !\is_string($child['tag'] ?? null)) {
                    throw new BadRequestHttpException('Each child must have a "fingerprint" and a "tag" string.');
                }
            }

            $request->attributes->set('_live_request_data', $liveRequestData);
        }

        return $request->attributes->get('_live_request_data');
    }

    public function onKernelView(ViewEvent $event): void
    {
        if (!$this->isLiveComponentRequest($request = $event->getRequest())) {
            return;
        }

        if (!$event->isMainRequest()) {
            // sub-request, so skip rendering
            $request->attributes->set('_live_render_deferred', true);
            $event->setResponse(new Response());

            return;
        }

        $mountedComponent = $request->attributes->get('_mounted_component');
        if (!$request->attributes->get('_component_default_action', false)) {
            // On custom action, props may be updated by the server side
            $liveRequestData = $request->attributes->get('_live_request_data');
            $liveRequestData['responseProps'] = (array) $mountedComponent->getComponent();
            $request->attributes->set('_live_request_data', $liveRequestData);
        }

        $event->setResponse($this->createResponse($mountedComponent));
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        if (!$this->isLiveComponentRequest($request = $event->getRequest())) {
            return;
        }

        if (!$event->getThrowable() instanceof UnprocessableEntityHttpException) {
            return;
        }

        // in case the exception was too early somehow
        if (!$mounted = $request->attributes->get('_mounted_component')) {
            return;
        }

        // a 422 thrown before the controller, by an argument resolver or a controller attribute, must not render the component
        if (!isset($this->calledControllers[$mounted])) {
            return;
        }

        $event->setResponse($this->createResponse($mounted));
    }

    public function onKernelResponse(ResponseEvent $event): void
    {
        $request = $event->getRequest();
        $response = $event->getResponse();

        if (!$event->isMainRequest()) {
            return;
        }

        if (!$this->isLiveComponentRequest($request)) {
            return;
        }

        if (!$response->isRedirection()) {
            return;
        }

        if ($this->testMode && !\in_array(self::HTML_CONTENT_TYPE, $request->getAcceptableContentTypes(), true)) {
            // Make testing redirections easier
            return;
        }

        $responseNoContent = new Response(null, Response::HTTP_NO_CONTENT, [
            self::REDIRECT_HEADER => '1',
        ]);

        $responseNoContent->headers->add($response->headers->all());

        $event->setResponse($responseNoContent);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            RequestEvent::class => 'onKernelRequest',
            // positive priority in case other ControllerEvent listeners need the attributes we set
            ControllerEvent::class => ['onKernelController', 10],
            // lowest priority so that the controller attributes, like #[IsGranted], are checked first
            ControllerArgumentsEvent::class => ['onKernelControllerArguments', \PHP_INT_MIN],
            ViewEvent::class => 'onKernelView',
            ResponseEvent::class => 'onKernelResponse',
            // priority so that the exception is processed before it can be logged as an error
            ExceptionEvent::class => ['onKernelException', 20],
        ];
    }

    private function createResponse(MountedComponent $mounted): Response
    {
        $component = $mounted->getComponent();

        foreach (AsLiveComponent::preReRenderMethods($component) as $method) {
            $component->{$method->name}();
        }

        return new Response($this->container->get(ComponentRenderer::class)->render($mounted), 200, [
            'Content-Type' => self::HTML_CONTENT_TYPE,
        ]);
    }

    private function isLiveComponentRequest(Request $request): bool
    {
        if (!$request->attributes->has('_live_component')) {
            return false;
        }

        if ($this->testMode) {
            return true;
        }

        // Require a non-CORS-safelisted request header to force a preflight on
        // cross-origin requests (which Symfony does not answer for LiveComponent
        // endpoints), preventing CSRF. The Accept header alone is insufficient
        // because it is CORS-safelisted (Fetch spec §3.2.2) and can be set
        // cross-origin without a preflight.
        if ('XMLHttpRequest' !== $request->headers->get('X-Requested-With')) {
            return false;
        }

        return \in_array(self::HTML_CONTENT_TYPE, $request->getAcceptableContentTypes(), true);
    }

    private function hydrateComponent(object $component, string $componentName, Request $request): MountedComponent
    {
        $hydrator = $this->container->get(LiveComponentHydrator::class);
        \assert($hydrator instanceof LiveComponentHydrator);
        $metadataFactory = $this->container->get(LiveComponentMetadataFactory::class);
        \assert($metadataFactory instanceof LiveComponentMetadataFactory);

        $componentAttributes = $hydrator->hydrate(
            $component,
            $this->parseDataFor($request)['props'],
            $this->parseDataFor($request)['updated'],
            $metadataFactory->getMetadata($componentName),
            $this->parseDataFor($request)['propsFromParent']
        );

        $mountedComponent = new MountedComponent($componentName, $component, $componentAttributes);

        $mountedComponent->addExtraMetadata(
            InterceptChildComponentRenderSubscriber::CHILDREN_FINGERPRINTS_METADATA_KEY,
            $this->parseDataFor($request)['children']
        );

        return $mountedComponent;
    }

    private static function createActionNotAllowedException(string $action, string $class): NotFoundHttpException
    {
        return new NotFoundHttpException(\sprintf('The action "%s" either doesn\'t exist or is not allowed in "%s". Make sure it exist and has the LiveAction attribute above it.', $action, $class));
    }

    private static function parseJsonFromQuery(Request $request, string $key): mixed
    {
        if (!$request->query->has($key)) {
            return [];
        }

        try {
            return json_decode($request->query->get($key), true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new JsonException(\sprintf('Invalid JSON on query string "%s".', $key), 0, $exception);
        }
    }
}
