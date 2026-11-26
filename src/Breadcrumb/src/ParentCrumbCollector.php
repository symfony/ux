<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Breadcrumb;

use Symfony\Component\Routing\RouterInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Service\ResetInterface;
use Symfony\UX\Breadcrumb\Attribute\Breadcrumb;
use Symfony\UX\Breadcrumb\Exception\LogicException;

/**
 * Walks the `parent` references of the #[Breadcrumb] attributes up to the top of the trail.
 *
 * Attributes never change at runtime, so the trail of each action is computed once per process, or once per request in debug mode.
 * A route name is resolved through a map of the routes to their controllers, kept in the cache pool because loading the route collection is expensive.
 *
 * @phpstan-type RouteMap array{
 *     controllers: array<string, array{class-string, string}>,
 *     actions: array<string, list<string>>,
 *     required: array<string, list<string>>,
 * }
 *
 * @internal
 *
 * @author Romain Monteil <monteil.romain@gmail.com>
 */
final class ParentCrumbCollector implements ResetInterface
{
    private const string CACHE_KEY = 'route_map';

    /**
     * @var array<string, list<Breadcrumb>>
     */
    private array $trails = [];

    /**
     * @var RouteMap|null
     */
    private ?array $routeMap = null;

    /**
     * @var \WeakMap<Breadcrumb, string>
     */
    private \WeakMap $owners;

    /**
     * @var \WeakMap<Breadcrumb, list<string>>
     */
    private \WeakMap $requiredRouteParameters;

    /**
     * @var \WeakMap<Breadcrumb, array{class-string, string}>
     */
    private \WeakMap $actions;

    public function __construct(
        private readonly RouterInterface $router,
        private readonly ?CacheInterface $cache = null,
        private readonly ?ParentCrumbChecker $checker = null,
    ) {
        $this->owners = new \WeakMap();
        $this->requiredRouteParameters = new \WeakMap();
        $this->actions = new \WeakMap();
    }

    /**
     * Returns the action that declares an ancestor crumb, or null for a crumb of the current action.
     *
     * @return array{class-string, string}|null
     */
    public function actionOf(Breadcrumb $crumb): ?array
    {
        return $this->actions[$crumb] ?? null;
    }

    /**
     * Returns the trails of the controller's ancestors followed by its own crumbs.
     *
     * The own crumbs are the ones the kernel gives, which a listener may have replaced through ControllerEvent::setController().
     * When they are the ones the controller declares, the class-level crumbs come first, so the class tells how many of them there are.
     * A replaced list does not tell where its class-level crumbs end, so it starts at its last crumb that names a parent, as a method-level parent would.
     *
     * @param list<Breadcrumb>     $crumbs          the crumbs the kernel read off the controller
     * @param array<string, mixed> $routeParameters only read by the checker
     *
     * @return list<Breadcrumb>
     */
    public function collect(mixed $controller, array $crumbs, array $routeParameters = []): array
    {
        if (null === $action = self::action($controller)) {
            if ($controller instanceof \Closure && $crumbs == self::crumbs(new \ReflectionFunction($controller))) {
                self::assertParentOnTop($crumbs, 'closure controller');
                $own = $crumbs;
            } else {
                $own = self::fromLastParent($crumbs);
            }
            $visiting = [];
            $current = $controller instanceof \Closure ? new \ReflectionFunction($controller)->getName() : (\is_string($controller) ? $controller : get_debug_type($controller));
        } else {
            [$class, $method] = $action;
            $id = \sprintf('%s::%s', $class, $method);
            $classCrumbs = self::crumbs(new \ReflectionClass($class));
            if ($crumbs == [...$classCrumbs, ...self::crumbs(new \ReflectionMethod($class, $method))]) {
                $classLevel = \count($classCrumbs);
                $own = self::own(\array_slice($crumbs, 0, $classLevel), $class, \array_slice($crumbs, $classLevel), $id);
            } else {
                $own = self::fromLastParent($crumbs);
            }
            $visiting = [$id];
            $current = \sprintf('%s::%s()', $class, $method);
        }

        $trail = $this->withAncestors($own, $visiting);

        if (null !== $this->checker) {
            foreach (\array_slice($trail, 0, \count($trail) - \count($own)) as $ancestor) {
                [$class, $method] = $this->actions[$ancestor];
                $argumentNames = array_map(static fn (\ReflectionParameter $parameter): string => $parameter->getName(), new \ReflectionMethod($class, $method)->getParameters());
                $this->checker->check($ancestor, $this->owners[$ancestor], \sprintf('%s::%s()', $class, $method), $argumentNames, $routeParameters);
                $this->checker->checkRouteParameters($ancestor, $this->owners[$ancestor], $current, $this->requiredRouteParameters[$ancestor] ?? [], $routeParameters + $this->router->getContext()->getParameters());
            }
        }

        return $trail;
    }

    public function reset(): void
    {
        $this->trails = [];
        $this->routeMap = null;
        $this->owners = new \WeakMap();
        $this->requiredRouteParameters = new \WeakMap();
        $this->actions = new \WeakMap();
    }

    /**
     * @param class-string $class
     * @param list<string> $visiting
     *
     * @return list<Breadcrumb>
     */
    private function trail(string $class, string $method, array $visiting, ?string $route = null): array
    {
        $action = $class.'::'.$method;
        $key = null === $route ? $action : \sprintf('%s@%s', $action, $route);

        if (isset($this->trails[$key])) {
            return $this->trails[$key];
        }

        if (\in_array($action, $visiting, true)) {
            throw new LogicException(\sprintf('The breadcrumb parents form a cycle: "%s".', implode(' -> ', [...$visiting, $action])));
        }

        $classCrumbs = self::crumbs(new \ReflectionClass($class));
        $methodCrumbs = self::crumbs(new \ReflectionMethod($class, $method));
        foreach ([...$classCrumbs, ...$methodCrumbs] as $crumb) {
            $this->actions[$crumb] = [$class, $method];
        }
        if (null !== $this->checker) {
            foreach ($classCrumbs as $crumb) {
                $this->owners[$crumb] = $class;
            }
            foreach ($methodCrumbs as $crumb) {
                $this->owners[$crumb] = $action;
            }
        }

        $own = self::own($classCrumbs, $class, $methodCrumbs, $action);
        if ([] !== $own) {
            $last = \count($own) - 1;
            $own[$last] = $this->withRoute($own[$last], $action, $route);
        }

        return $this->trails[$key] = $this->withAncestors($own, [...$visiting, $action]);
    }

    private function withRoute(Breadcrumb $crumb, string $action, ?string $route): Breadcrumb
    {
        if (null !== $crumb->route) {
            return $crumb;
        }

        $routeMap = $this->routeMap();
        $routes = null === $route ? $routeMap['actions'][$action] ?? [] : [$route];
        if (1 !== \count($routes)) {
            $this->checker?->checkRoutes($crumb, $action, $routes);

            return $crumb;
        }

        $required = $routeMap['required'][$routes[0]] ?? [];
        $inferred = new Breadcrumb(
            label: $crumb->label,
            route: $routes[0],
            parameters: [] === $crumb->parameters ? $required : $crumb->parameters,
            translationDomain: $crumb->translationDomain,
            translationParameters: $crumb->translationParameters,
            extra: $crumb->extra,
            parent: $crumb->parent,
        );

        $this->actions[$inferred] = $this->actions[$crumb];
        if (null !== $this->checker) {
            $this->owners[$inferred] = $this->owners[$crumb];
            if ([] === $crumb->parameters) {
                $this->requiredRouteParameters[$inferred] = $required;
            }
        }

        return $inferred;
    }

    /**
     * @param list<Breadcrumb> $own
     * @param list<string>     $visiting
     *
     * @return list<Breadcrumb>
     */
    private function withAncestors(array $own, array $visiting): array
    {
        if ([] === $own || null === $own[0]->parent) {
            return $own;
        }

        [$class, $method, $route] = $this->resolve($own[0]);

        return [...$this->trail($class, $method, $visiting, $route), ...$own];
    }

    /**
     * @return array{class-string, string, string|null} the action, and the route the parent is named by, if any
     */
    private function resolve(Breadcrumb $crumb): array
    {
        $parent = $crumb->parent;
        $route = null;

        if (\is_array($parent)) {
            [$class, $method] = array_pad(array_values($parent), 2, null);
            if (!\is_string($class) || !\is_string($method) || !class_exists($class)) {
                throw new LogicException(\sprintf('The parent of the breadcrumb "%s" must be an action written as [Controller::class, \'method\'].', $crumb->label));
            }
        } elseif (class_exists($parent = (string) $parent)) {
            [$class, $method] = [$parent, '__invoke'];
        } else {
            [$class, $method] = $this->routeMap()['controllers'][$parent] ?? throw new LogicException(\sprintf('The parent "%s" of the breadcrumb "%s" is neither a controller class nor the name of a route whose controller is a class. Write an action as [Controller::class, \'method\'].', $parent, $crumb->label));
            $route = $parent;
        }

        if (!method_exists($class, $method)) {
            throw new LogicException(\sprintf('The parent of the breadcrumb "%s" points at "%s::%s", which does not exist.', $crumb->label, $class, $method));
        }

        return [$class, $method, $route];
    }

    /**
     * @return RouteMap
     */
    private function routeMap(): array
    {
        return $this->routeMap ??= null === $this->cache
            ? $this->loadRouteMap()
            : $this->cache->get(self::CACHE_KEY, fn (): array => $this->loadRouteMap());
    }

    /**
     * @return RouteMap
     */
    private function loadRouteMap(): array
    {
        $routeMap = ['controllers' => [], 'actions' => [], 'required' => []];
        foreach ($this->router->getRouteCollection()->all() as $name => $route) {
            if (null === $action = self::action($route->getDefault('_controller'))) {
                continue;
            }

            // The placeholder pattern of RouteCompiler, read without compiling every route of the application.
            preg_match_all('#\{!?([\w\x80-\xFF]+)\}#', $route->getHost().$route->getPath(), $matches);
            $required = array_values(array_unique(array_filter($matches[1], static fn (string $variable): bool => !$route->hasDefault($variable))));
            $routeMap['controllers'][$name] = $action;
            $routeMap['required'][$name] = $required;

            // A localized route is stored once per locale, as "name.locale", but the URL generator also accepts its canonical name.
            if (\is_string($canonical = $route->getDefault('_canonical_route'))) {
                $routeMap['controllers'][$canonical] ??= $action;
                $routeMap['required'][$canonical] ??= $required;
                $name = $canonical;
            }

            $id = \sprintf('%s::%s', ...$action);
            if (!\in_array($name, $routeMap['actions'][$id] ?? [], true)) {
                $routeMap['actions'][$id][] = $name;
            }
        }

        return $routeMap;
    }

    /**
     * Turns an array callable, a `Class::method` string, a first-class callable, an invokable object or an invokable class name into a class and a method.
     *
     * @return array{class-string, string}|null
     */
    private static function action(mixed $controller): ?array
    {
        if ($controller instanceof \Closure) {
            $function = new \ReflectionFunction($controller);
            $controller = $function->isAnonymous() ? null : [$function->getClosureCalledClass()?->name, $function->name];
        }

        [$class, $method] = match (true) {
            \is_string($controller) => str_contains($controller, '::') ? explode('::', $controller, 2) : [$controller, '__invoke'],
            \is_array($controller) && 2 === \count($controller) => array_values($controller),
            \is_object($controller) => [$controller, '__invoke'],
            default => [null, null],
        };

        if (\is_object($class)) {
            $class = $class::class;
        }

        return \is_string($class) && \is_string($method) && class_exists($class) ? [$class, $method] : null;
    }

    /**
     * @param \ReflectionClass<object>|\ReflectionFunctionAbstract $reflector
     *
     * @return list<Breadcrumb>
     */
    private static function crumbs(\ReflectionClass|\ReflectionFunctionAbstract $reflector): array
    {
        return array_map(
            static fn (\ReflectionAttribute $attribute): Breadcrumb => $attribute->newInstance(),
            $reflector->getAttributes(Breadcrumb::class),
        );
    }

    /**
     * @param list<Breadcrumb> $crumbs
     *
     * @return list<Breadcrumb>
     */
    private static function fromLastParent(array $crumbs): array
    {
        for ($index = \count($crumbs) - 1; $index > 0; --$index) {
            if (null !== $crumbs[$index]->parent) {
                return \array_slice($crumbs, $index);
            }
        }

        return $crumbs;
    }

    /**
     * A method-level parent replaces the class-level crumbs.
     *
     * @param list<Breadcrumb> $classCrumbs
     * @param list<Breadcrumb> $methodCrumbs
     *
     * @return list<Breadcrumb>
     */
    private static function own(array $classCrumbs, string $class, array $methodCrumbs, string $action): array
    {
        self::assertParentOnTop($classCrumbs, $class);
        self::assertParentOnTop($methodCrumbs, $action);

        return null !== ($methodCrumbs[0]->parent ?? null) ? $methodCrumbs : [...$classCrumbs, ...$methodCrumbs];
    }

    /**
     * @param list<Breadcrumb> $crumbs
     */
    private static function assertParentOnTop(array $crumbs, string $owner): void
    {
        foreach ($crumbs as $index => $crumb) {
            if (0 !== $index && null !== $crumb->parent) {
                throw new LogicException(\sprintf('The breadcrumb "%s" of "%s" names a parent, but only the first crumb of a class or of a method can.', $crumb->label, $owner));
            }
        }
    }
}
