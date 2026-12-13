<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent;

use Psr\Container\ContainerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\EventDispatcher\CompiledEventDispatcher;
use Symfony\Component\EventDispatcher\EventDispatcherInterface as IntrospectableEventDispatcherInterface;
use Symfony\Component\PropertyAccess\Exception\InvalidArgumentException;
use Symfony\Component\PropertyAccess\Exception\NoSuchPropertyException;
use Symfony\Component\PropertyAccess\PropertyAccessor;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyWriteInfo;
use Symfony\Contracts\Service\ResetInterface;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\TwigComponent\Event\PostMountEvent;
use Symfony\UX\TwigComponent\Event\PostRenderEvent;
use Symfony\UX\TwigComponent\Event\PreCreateForRenderEvent;
use Symfony\UX\TwigComponent\Event\PreMountEvent;
use Symfony\UX\TwigComponent\Event\PreRenderEvent;
use Twig\Environment;
use Twig\Extra\Html\HtmlAttr\MergeableInterface;
use Twig\Runtime\EscaperRuntime;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 *
 * @internal
 */
final class ComponentFactory implements ResetInterface
{
    private const EVENTS = [
        PreCreateForRenderEvent::class,
        PreMountEvent::class,
        PostMountEvent::class,
        PreRenderEvent::class,
        PostRenderEvent::class,
    ];

    /** @var array<class-string, array<string, bool>> The parameters of each mount() method, true when the parameter has a default value */
    private array $mountParameters = [];
    /** @var array<class-string, list<\ReflectionParameter>> */
    private array $mountDefaults = [];
    private array $writableProperties = [];
    private array $liveActionMutators = [];
    private ?ReflectionExtractor $writeInfoExtractor = null;
    private ?EscaperRuntime $escaper = null;

    /** @var array<string, ComponentMetadata> */
    private array $metadata = [];

    /** @var array<string, array<class-string, true>> The events no listener can act on, by component name */
    private array $silentEvents = [];

    /**
     * Set when the dispatcher can be asked whether an event has listeners,
     * allowing to skip creating and dispatching events nobody listens to.
     */
    private readonly ?IntrospectableEventDispatcherInterface $introspectableDispatcher;

    /**
     * Whether to count the listeners of an event, to find the ones added at runtime.
     *
     * Adding listeners to a compiled dispatcher is deprecated since Symfony 8.2, and reading them would thaw it.
     */
    private readonly bool $countsRuntimeListeners;

    /**
     * @param array<string, array>                                                       $config
     * @param array<class-string, string>                                                $classMap
     * @param array<class-string, array{0: string|null, 1: array<string, true>, 2: int}> $listenerScopes For the events whose listeners all only act on some components:
     *                                                                                                   the metadata key and the props of those components, and the number of listeners
     */
    public function __construct(
        private ComponentTemplateFinderInterface $componentTemplateFinder,
        private ContainerInterface $components,
        private PropertyAccessorInterface $propertyAccessor,
        private EventDispatcherInterface $eventDispatcher,
        private array $config,
        private readonly array $classMap,
        private readonly Environment $twig,
        private readonly array $listenerScopes = [],
    ) {
        $this->introspectableDispatcher = $eventDispatcher instanceof IntrospectableEventDispatcherInterface ? $eventDispatcher : null;
        $this->countsRuntimeListeners = !$eventDispatcher instanceof CompiledEventDispatcher;
    }

    public function metadataFor(string $name): ComponentMetadata
    {
        if ($metadata = $this->metadata[$name] ?? null) {
            return $metadata;
        }

        if ($config = $this->config[$name] ?? null) {
            return $this->metadata[$name] = new ComponentMetadata($config);
        }

        if ($mappedName = $this->classMap[$name] ?? null) {
            if ($config = $this->config[$mappedName] ?? null) {
                return $this->metadata[$name] = $this->metadata[$mappedName] ??= new ComponentMetadata($config);
            }

            throw new \InvalidArgumentException(\sprintf('Unknown component "%s".', $name));
        }

        if ($template = $this->componentTemplateFinder->findAnonymousComponentTemplate($name)) {
            $this->config[$name] = [
                'key' => $name,
                'template' => $template,
            ];

            return $this->metadata[$name] = new ComponentMetadata($this->config[$name]);
        }

        $this->throwUnknownComponentException($name);
    }

    /**
     * Creates the component and "mounts" it with the passed data.
     */
    public function create(string $name, array $data = []): MountedComponent
    {
        $metadata = $this->metadataFor($name);

        if ($metadata->isAnonymous()) {
            return $this->mountFromObject(new AnonymousComponent(), $data, $metadata);
        }

        $class = $metadata->getInstantiableClass();
        $component = null !== $class ? new $class() : $this->components->get($metadata->getName());

        return $this->mountFromObject($component, $data, $metadata);
    }

    /**
     * @internal
     */
    public function mountFromObject(object $component, array $data, ComponentMetadata $componentMetadata): MountedComponent
    {
        $originalData = $data;
        $name = $componentMetadata->getName();
        $silentEvents = $this->silentEvents[$name] ??= $this->findSilentEvents($componentMetadata);
        $dispatchPreMount = !isset($silentEvents[PreMountEvent::class]) && $this->hasListenersFor(PreMountEvent::class, $componentMetadata, $data);
        $dispatchPostMount = !isset($silentEvents[PostMountEvent::class]) && $this->hasListenersFor(PostMountEvent::class, $componentMetadata, $data);

        // Without mount listeners, nothing can change the data of an anonymous component: it has no hooks and no properties
        if (!$dispatchPreMount && !$dispatchPostMount && $component instanceof AnonymousComponent) {
            $component->mount($data);
            $extraMetadata = [];
        } else {
            if ($dispatchPreMount || $componentMetadata->getPreMounts()) {
                $this->preMount($component, $data, $componentMetadata, $dispatchPreMount);
            }

            if ($component instanceof AnonymousComponent) {
                $component->mount($data);
            } elseif ($componentMetadata->getMounts()) {
                $this->mount($component, $data, $componentMetadata);
            }

            if ($data && !$componentMetadata->isAnonymous()) {
                // A decorated or replaced accessor must keep receiving every write
                $isDefaultAccessor = PropertyAccessor::class === $this->propertyAccessor::class;
                $isMetadataClass = $component::class === $componentMetadata->get('class');
                $directWrites = $isDefaultAccessor && $isMetadataClass ? $componentMetadata->getDirectWrites() : [];

                // set data that wasn't set in mount on the component directly
                foreach ($data as $property => $value) {
                    if ($this->writableProperties[$name][$property] ??= $this->propertyAccessor->isWritable($component, $property)) {
                        $this->writeProperty($component, $property, $value, isset($directWrites[$property]), $componentMetadata);
                        unset($data[$property]);
                    }
                }
            }

            $extraMetadata = $dispatchPostMount || $componentMetadata->getPostMounts()
                ? $this->postMount($component, $data, $componentMetadata, $dispatchPostMount)
                : [];
        }

        $attributes = [];
        if ($data) {
            $attributesVar = $componentMetadata->getAttributesVar();
            if (\array_key_exists($attributesVar, $data)) {
                $attributes = $data[$attributesVar] ?? [];
                unset($data[$attributesVar]);
            }

            foreach ($data as $key => $value) {
                if ($value instanceof \Stringable && !$value instanceof MergeableInterface) {
                    $data[$key] = (string) $value;
                }
            }

            $attributes = [...$attributes, ...$data];
        }

        return new MountedComponent(
            $name,
            $component,
            new ComponentAttributes($attributes, $this->escaper ??= $this->twig->getRuntime(EscaperRuntime::class)),
            $originalData,
            $extraMetadata,
        );
    }

    /**
     * Returns the "unmounted" component.
     *
     * @internal
     */
    public function get(string $name): object
    {
        $metadata = $this->metadataFor($name);

        if ($metadata->isAnonymous()) {
            return new AnonymousComponent();
        }

        $class = $metadata->getInstantiableClass();

        return null !== $class ? new $class() : $this->components->get($metadata->getName());
    }

    /**
     * Whether the given event has a listener that may act on the given component.
     *
     * @internal
     *
     * @param class-string         $eventClass
     * @param array<string, mixed> $props      The props the component is rendered with
     */
    public function hasListenersFor(string $eventClass, string|ComponentMetadata $component, array $props): bool
    {
        if (\is_string($component) && isset($this->silentEvents[$component][$eventClass])) {
            return false;
        }

        if (null === $this->introspectableDispatcher) {
            return true;
        }

        if ($scope = $this->listenerScopes[$eventClass] ?? null) {
            [$scopedMetadataKey, $scopedProps, $listenerCount] = $scope;
            $inScope = $scopedProps && $props && array_intersect_key($props, $scopedProps);
            if (!$inScope && null !== $scopedMetadataKey) {
                $metadata = $component instanceof ComponentMetadata ? $component : $this->metadataFor($component);
                $inScope = $metadata->get($scopedMetadataKey, false);
            }

            if (!$inScope) {
                // Listeners registered at compile time are out of scope, but those added at runtime may not be.
                return $this->countsRuntimeListeners && \count($this->introspectableDispatcher->getListeners($eventClass)) > $listenerCount;
            }
        }

        return $this->introspectableDispatcher->hasListeners($eventClass);
    }

    /**
     * The events that are never dispatched for the given component, whatever its props.
     *
     * @internal
     *
     * @return array<class-string, true>
     */
    public function silentEventsFor(ComponentMetadata $metadata): array
    {
        return $this->silentEvents[$metadata->getName()] ??= $this->findSilentEvents($metadata);
    }

    /**
     * @return array<class-string, true>
     */
    private function findSilentEvents(ComponentMetadata $metadata): array
    {
        // Listeners added at runtime may act on any component
        if (null === $this->introspectableDispatcher || $this->countsRuntimeListeners) {
            return [];
        }

        $silentEvents = [];
        foreach (self::EVENTS as $eventClass) {
            if (null === $scope = $this->listenerScopes[$eventClass] ?? null) {
                if (!$this->introspectableDispatcher->hasListeners($eventClass)) {
                    $silentEvents[$eventClass] = true;
                }

                continue;
            }

            [$scopedMetadataKey, $scopedProps] = $scope;
            if (!$scopedProps && null !== $scopedMetadataKey && !$metadata->get($scopedMetadataKey, false)) {
                $silentEvents[$eventClass] = true;
            }
        }

        return $silentEvents;
    }

    private function mount(object $component, array &$data, ComponentMetadata $componentMetadata): void
    {
        $class = $component::class;
        if (null === $mountParameters = $this->mountParameters[$class] ?? null) {
            $described = $class === $componentMetadata->get('class') ? $componentMetadata->getMountParameters() : null;
            $mountParameters = $this->mountParameters[$class] = $described ?? self::readMountParameters($component);
        }

        $parameters = [];
        foreach ($mountParameters as $name => $hasDefault) {
            if (\array_key_exists($name, $data)) {
                $parameters[] = $data[$name];
                // remove the data element so it isn't used to set the property directly.
                unset($data[$name]);
            } elseif ($hasDefault) {
                // kept lazy: a default value built with "new" must not be shared between mounts
                $refParameters = $this->mountDefaults[$class] ??= new \ReflectionMethod($class, 'mount')->getParameters();
                $position = \count($parameters);
                $parameters[] = $refParameters[$position]->getDefaultValue();
            } else {
                throw new \LogicException(\sprintf('"%s" has a required $%s parameter. Make sure to pass it or give it a default value.', $component::class.'::mount()', $name));
            }
        }

        $component->mount(...$parameters);
    }

    /**
     * @return array<string, bool>
     */
    private static function readMountParameters(object $component): array
    {
        $parameters = [];
        foreach (new \ReflectionMethod($component, 'mount')->getParameters() as $refParameter) {
            $parameters[$refParameter->getName()] = $refParameter->isDefaultValueAvailable();
        }

        return $parameters;
    }

    private function preMount(object $component, array &$data, ComponentMetadata $componentMetadata, bool $dispatch): void
    {
        if ($dispatch) {
            $event = new PreMountEvent($component, $data, $componentMetadata);
            $this->eventDispatcher->dispatch($event);
            $data = $event->getData();
        }

        foreach ($componentMetadata->getPreMounts() as $preMount) {
            if (null !== $newData = $component->$preMount($data)) {
                $data = $newData;
            }
        }
    }

    /**
     * @return array The extra metadata collected by the listeners
     */
    private function postMount(object $component, array &$data, ComponentMetadata $componentMetadata, bool $dispatch): array
    {
        $extraMetadata = [];
        if ($dispatch) {
            $event = new PostMountEvent($component, $data, $componentMetadata);
            $this->eventDispatcher->dispatch($event);
            $data = $event->getData();
            $extraMetadata = $event->getExtraMetadata();
        }

        foreach ($componentMetadata->getPostMounts() as $postMount) {
            if (null !== $newData = $component->$postMount($data)) {
                $data = $newData;
            }
        }

        return $extraMetadata;
    }

    /**
     * @return never
     */
    private function throwUnknownComponentException(string $name): void
    {
        $message = \sprintf('Unknown component "%s".', $name);
        $lowerName = strtolower($name);
        $nameLength = \strlen($lowerName);
        $alternatives = [];

        foreach (array_keys($this->config) as $type) {
            $lowerType = strtolower($type);
            $lev = levenshtein($lowerName, $lowerType);

            if ($lev <= $nameLength / 3 || str_contains($lowerType, $lowerName)) {
                $alternatives[] = $type;
            }
        }

        if ($alternatives) {
            if (1 === \count($alternatives)) {
                $message .= ' Did you mean this: "';
            } else {
                $message .= ' Did you mean one of these: "';
            }

            $message .= implode('", "', $alternatives).'"?';
        } else {
            $message .= ' And no matching anonymous component template was found.';
        }

        throw new \InvalidArgumentException($message);
    }

    public function reset(): void
    {
        $this->mountParameters = [];
        $this->mountDefaults = [];
        $this->writableProperties = [];
        $this->liveActionMutators = [];
        $this->metadata = [];
        $this->silentEvents = [];
    }

    private function writeProperty(object $component, string|int $property, mixed $value, bool $direct, ComponentMetadata $componentMetadata): void
    {
        if ($direct) {
            try {
                $component->$property = $value;

                return;
            } catch (\TypeError $e) {
                // For a value of the wrong type, the accessor converts DateTime objects or throws its own exception
                if (!str_starts_with($e->getMessage(), 'Cannot assign ')) {
                    throw $e;
                }
            }
        }

        if (\is_string($property) && $componentMetadata->get('live') && $this->isWrittenByLiveAction($component, $property, $value)) {
            try {
                new \ReflectionProperty($component, $property)->setValue($component, $value);
            } catch (\ReflectionException $e) {
                throw new NoSuchPropertyException(\sprintf('Cannot write property "%s" of "%s": its mutator is a LiveAction.', $property, $component::class), 0, $e);
            } catch (\TypeError $e) {
                throw new InvalidArgumentException($e->getMessage(), 0, $e);
            }

            return;
        }

        $this->propertyAccessor->setValue($component, $property, $value);
    }

    /**
     * Whether the property accessor would call a LiveAction to write the property.
     *
     * Called as a mutator, an action would skip the checks of its controller, like #[IsGranted].
     */
    private function isWrittenByLiveAction(object $component, string $property, mixed $value): bool
    {
        $iterable = is_iterable($value);

        if (null !== $isWritten = $this->liveActionMutators[$component::class][$property][$iterable] ?? null) {
            return $isWritten;
        }

        $writeInfo = ($this->writeInfoExtractor ??= new ReflectionExtractor(['set'], null, null, false))->getWriteInfo($component::class, $property, [
            'enable_getter_setter_extraction' => true,
            'enable_constructor_extraction' => false,
            'enable_adder_remover_extraction' => $iterable,
        ]);

        $methods = match ($writeInfo?->getType()) {
            PropertyWriteInfo::TYPE_METHOD => [$writeInfo->getName()],
            PropertyWriteInfo::TYPE_ADDER_AND_REMOVER => [$writeInfo->getAdderInfo()->getName(), $writeInfo->getRemoverInfo()->getName()],
            default => [],
        };

        $isWritten = false;
        foreach ($methods as $method) {
            if (new \ReflectionMethod($component, $method)->getAttributes(LiveAction::class, \ReflectionAttribute::IS_INSTANCEOF)) {
                $isWritten = true;
            }
        }

        return $this->liveActionMutators[$component::class][$property][$iterable] = $isWritten;
    }
}
