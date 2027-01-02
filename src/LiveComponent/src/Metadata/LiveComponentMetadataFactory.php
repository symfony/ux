<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Metadata;

use Psr\Cache\CacheItemPoolInterface;
use Symfony\Component\PropertyInfo\PropertyTypeExtractorInterface;
use Symfony\Component\TypeInfo\Exception\UnsupportedException;
use Symfony\Component\TypeInfo\Type;
use Symfony\Component\TypeInfo\Type\CollectionType;
use Symfony\Component\TypeInfo\TypeResolver\TypeResolver;
use Symfony\Contracts\Service\ResetInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\Util\LiveActionAccessInspector;
use Symfony\UX\TwigComponent\ComponentFactory;

/**
 * @author Ryan Weaver <ryan@symfonycasts.com>
 *
 * @internal
 */
class LiveComponentMetadataFactory implements ResetInterface
{
    /** @var LiveComponentMetadata[] */
    private array $liveComponentMetadata = [];

    /**
     * @param array<class-string, array{
     *     pre_dehydrate: list<string>,
     *     post_hydrate: list<string>,
     *     pre_re_render: list<string>,
     *     actions: list<string>,
     *     listeners: list<array{action: string, event: string}>,
     * }> $hookMethods The methods of each live component class, listed when the container is compiled
     */
    public function __construct(
        private ComponentFactory $componentFactory,
        private PropertyTypeExtractorInterface $propertyTypeExtractor,
        private TypeResolver $typeResolver,
        private ?CacheItemPoolInterface $cache = null,
        private array $hookMethods = [],
    ) {
    }

    /**
     * @return list<string>
     */
    public function preDehydrateMethods(object $component): array
    {
        return $this->hookMethods[$component::class]['pre_dehydrate'] ?? array_column(AsLiveComponent::preDehydrateMethods($component), 'name');
    }

    /**
     * @return list<string>
     */
    public function postHydrateMethods(object $component): array
    {
        return $this->hookMethods[$component::class]['post_hydrate'] ?? array_column(AsLiveComponent::postHydrateMethods($component), 'name');
    }

    /**
     * @return list<string>
     */
    public function preReRenderMethods(object $component): array
    {
        return $this->hookMethods[$component::class]['pre_re_render'] ?? array_column(AsLiveComponent::preReRenderMethods($component), 'name');
    }

    /**
     * @param object|class-string $component
     */
    public function isActionAllowed(object|string $component, string $action): bool
    {
        $class = \is_object($component) ? $component::class : $component;

        if (null === $actions = $this->hookMethods[$class]['actions'] ?? null) {
            return AsLiveComponent::isActionAllowed($class, $action);
        }

        return \in_array($action, $actions, true);
    }

    /**
     * @return list<array{action: string, event: string}>
     */
    public function liveListeners(object $component): array
    {
        return $this->hookMethods[$component::class]['listeners'] ?? AsLiveComponent::liveListeners($component);
    }

    public function getMetadata(string $name): LiveComponentMetadata
    {
        if (isset($this->liveComponentMetadata[$name])) {
            return $this->liveComponentMetadata[$name];
        }

        $componentMetadata = $this->componentFactory->metadataFor($name);

        $class = $componentMetadata->getClass();
        $livePropsMetadata = $this->cache?->getItem(self::cacheKey($class))->get();
        $livePropsMetadata ??= $this->createPropMetadatas(new \ReflectionClass($class));

        return $this->liveComponentMetadata[$name] = new LiveComponentMetadata($componentMetadata, $livePropsMetadata);
    }

    /**
     * @param list<class-string> $classes
     */
    public function warmUp(array $classes): void
    {
        if (!$this->cache) {
            return;
        }

        foreach ($classes as $class) {
            try {
                $livePropsMetadata = $this->createPropMetadatas(new \ReflectionClass($class), true);
            } catch (\Throwable) {
                // an invalid component must keep failing when it is used, not when the cache is warmed up
                continue;
            }

            $this->cache->saveDeferred($this->cache->getItem(self::cacheKey($class))->set($livePropsMetadata));
        }

        $this->cache->commit();
    }

    /**
     * @param bool $withLiveActionAccess Whether to compute which props a LiveAction reads or writes: only worth it when the metadata is cached
     *
     * @return list<LivePropMetadata>
     *
     * @internal
     */
    public function createPropMetadatas(\ReflectionClass $class, bool $withLiveActionAccess = false): array
    {
        $metadatas = [];
        $inspector = $withLiveActionAccess ? new LiveActionAccessInspector() : null;
        $className = $class->getName();

        foreach (self::propertiesFor($class) as $property) {
            if (!$attribute = $property->getAttributes(LiveProp::class)[0] ?? null) {
                continue;
            }

            if (isset($metadatas[$propertyName = $property->getName()])) {
                // property name was already used
                continue;
            }

            $declaringClassName = $property->getDeclaringClass()->getName();
            $metadata = $this->createLivePropMetadata($declaringClassName, $propertyName, $property, $attribute->newInstance());

            if ($inspector) {
                $metadata = $metadata->withLiveActionAccess(
                    $className,
                    $inspector->isReadByLiveAction($className, $propertyName),
                    $inspector->isWrittenByLiveAction($className, $propertyName, false),
                    $inspector->isWrittenByLiveAction($className, $propertyName, true),
                );
            }

            $metadatas[$propertyName] = $metadata;
        }

        return array_values($metadatas);
    }

    public function createLivePropMetadata(string $className, string $propertyName, \ReflectionProperty $property, LiveProp $liveProp): LivePropMetadata
    {
        $reflectionType = $property->getType();
        if ($reflectionType instanceof \ReflectionUnionType || $reflectionType instanceof \ReflectionIntersectionType) {
            throw new \LogicException(\sprintf('Union or intersection types are not supported for LiveProps. You may want to change the type of property "%s" in "%s".', $property->getName(), $property->getDeclaringClass()->getName()));
        }

        $infoType = $this->propertyTypeExtractor->getType($className, $property->getName());

        if ($infoType?->isSatisfiedBy(static fn ($t): bool => $t instanceof CollectionType)) {
            // If it's an "advanced" type (like CollectionType), let's use the PropertyTypeExtractor to get the Type
            $type = $infoType;
        } elseif (null !== $reflectionType) {
            // Otherwise, we can use the TypeResolver to convert the ReflectionType to a Type
            $type = $this->typeResolver->resolve($reflectionType);
        } else {
            try {
                $type = $this->typeResolver->resolve($property);
            } catch (UnsupportedException) {
                // If no type is available, we default to mixed
                $type = Type::mixed();
            }
        }

        return new LivePropMetadata($property->getName(), $liveProp, $type);
    }

    /**
     * @return iterable<\ReflectionProperty>
     */
    private static function propertiesFor(\ReflectionClass $class): iterable
    {
        foreach ($class->getProperties() as $property) {
            yield $property;
        }

        if ($parent = $class->getParentClass()) {
            yield from self::propertiesFor($parent);
        }
    }

    private static function cacheKey(string $class): string
    {
        return hash('xxh128', $class);
    }

    public function reset(): void
    {
        $this->liveComponentMetadata = [];
    }
}
