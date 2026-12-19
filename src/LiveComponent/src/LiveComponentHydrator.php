<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent;

use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\PropertyAccess\Exception\ExceptionInterface as PropertyAccessExceptionInterface;
use Symfony\Component\PropertyAccess\Exception\NoSuchPropertyException;
use Symfony\Component\PropertyAccess\Exception\UninitializedPropertyException;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyInfoExtractor;
use Symfony\Component\Serializer\Exception\ExceptionInterface as SerializerExceptionInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\TypeInfo\Type;
use Symfony\Component\TypeInfo\Type\CollectionType;
use Symfony\Component\TypeInfo\Type\ObjectType;
use Symfony\Component\TypeInfo\Type\WrappingTypeInterface;
use Symfony\Component\TypeInfo\TypeIdentifier;
use Symfony\Component\Uid\AbstractUid;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\Exception\HydrationException;
use Symfony\UX\LiveComponent\Hydration\HydrationExtensionInterface;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadata;
use Symfony\UX\LiveComponent\Metadata\LiveComponentMetadataFactory;
use Symfony\UX\LiveComponent\Metadata\LivePropMetadata;
use Symfony\UX\LiveComponent\Util\DehydratedProps;
use Symfony\UX\LiveComponent\Util\LivePropWriter;
use Symfony\UX\TwigComponent\ComponentAttributes;
use Twig\Environment;
use Twig\Runtime\EscaperRuntime;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 *
 * @internal
 */
final class LiveComponentHydrator
{
    private const ATTRIBUTES_KEY = '@attributes';
    private const CHECKSUM_KEY = '@checksum';
    private const EXPIRES_KEY = '@expires';
    private const PROPS_EXPIRED_HEADER = 'X-Live-Props-Expired';

    public const CHECKSUM_SLOT_PROPS = 'props';
    public const CHECKSUM_SLOT_PROPS_FROM_PARENT = 'propsFromParent';

    /**
     * The number of objects that the updated props of a request can load through hydration extensions.
     * Loading one object can run a query, like for an entity.
     */
    private const MAX_UPDATED_OBJECTS = 1000;

    /**
     * @var array<class-string, list<string>|null>
     */
    private array $objectProperties = [];

    /**
     * @var array<class-string, array<string, LivePropMetadata>>
     */
    private array $objectPropMetadata = [];

    private LivePropWriter $propWriter;

    /**
     * @param iterable<HydrationExtensionInterface> $hydrationExtensions
     */
    public function __construct(
        private iterable $hydrationExtensions,
        private PropertyAccessorInterface $propertyAccessor,
        private LiveComponentMetadataFactory $liveComponentMetadataFactory,
        private NormalizerInterface|DenormalizerInterface|null $serializer,
        #[\SensitiveParameter] private string $secret,
        private readonly Environment $twig,
        private int|false $propsLifetime = false,
    ) {
        if (!$secret) {
            throw new \InvalidArgumentException('A non-empty secret is required.');
        }

        $this->propWriter = new LivePropWriter($propertyAccessor);
    }

    public function dehydrate(object $component, ComponentAttributes $attributes, LiveComponentMetadata $componentMetadata): DehydratedProps
    {
        foreach ($this->liveComponentMetadataFactory->preDehydrateMethods($component) as $method) {
            $component->{$method}();
        }

        $takenFrontendPropertyNames = [];

        $dehydratedProps = new DehydratedProps();
        foreach ($componentMetadata->getAllLivePropsMetadata($component) as $propMetadata) {
            $propertyName = $propMetadata->getName();
            $frontendName = $propMetadata->calculateFieldName($component, $propertyName);

            if (isset($takenFrontendPropertyNames[$frontendName])) {
                $message = \sprintf('The field name "%s" cannot be used by multiple LiveProp properties in a component. Currently, both "%s" and "%s" are trying to use it in "%s".', $frontendName, $takenFrontendPropertyNames[$frontendName], $propertyName, $component::class);

                if ($frontendName === $takenFrontendPropertyNames[$frontendName] || $frontendName === $propertyName) {
                    $message .= \sprintf(' Try adding LiveProp(fieldName="somethingElse") for the "%s" property to avoid this.', $frontendName);
                }

                throw new \LogicException($message);
            }

            $takenFrontendPropertyNames[$frontendName] = $propertyName;

            // 1) Dehydrate main value
            try {
                $rawPropertyValue = $this->propWriter->read($component, $propertyName, $propMetadata);
            } catch (UninitializedPropertyException $exception) {
                throw new \LogicException(\sprintf('The "%s" property on the "%s" component is uninitialized. Did you forget to pass this into the component?', $propertyName, $component::class), 0, $exception);
            }

            $dehydratedValue = $this->dehydrateValue($rawPropertyValue, $propMetadata, $component);

            $dehydratedProps->addPropValue($frontendName, $dehydratedValue);

            // 2) Fetch writable paths
            if (\is_object($rawPropertyValue) || \is_array($rawPropertyValue)) {
                foreach ($propMetadata->writablePaths() as $path) {
                    try {
                        $pathValue = $this->propertyAccessor->getValue(
                            $rawPropertyValue,
                            $this->adjustPropertyPathForData($rawPropertyValue, $path)
                        );
                    } catch (NoSuchPropertyException $e) {
                        throw new \LogicException(\sprintf('The writable path "%s" does not exist on the "%s" property of the "%s" component.', $path, $propertyName, $component::class), 0, $e);
                    } catch (PropertyAccessExceptionInterface $e) {
                        throw new \LogicException(\sprintf('The writable path "%s" on the "%s" property of the "%s" component could not be read: ', $path, $propertyName, $component::class).$e->getMessage(), 0, $e);
                    }

                    // TODO: maybe we allow support the same types as LiveProps later
                    if (!$this->isValueValidDehydratedValue($pathValue)) {
                        throw new \LogicException(\sprintf('The writable path "%s" on the "%s" property of the "%s" component must be a scalar or array of scalars.', $path, $propertyName, $component::class));
                    }

                    $dehydratedProps->addNestedProp($frontendName, $path, $pathValue);
                }
            }
        }

        if (0 !== \count($attributes->all())) {
            $dehydratedProps->addPropValue(self::ATTRIBUTES_KEY, array_map(
                static fn (mixed $value): mixed => $value instanceof \Stringable ? (string) $value : $value,
                $attributes->all(),
            ));
        }

        if (false !== $lifetime = $this->getPropsLifetime($componentMetadata)) {
            $dehydratedProps->addPropValue(self::EXPIRES_KEY, time() + $lifetime);
        }

        $checksum = $this->calculateChecksum(
            $dehydratedProps->getProps(),
            $componentMetadata->getComponentMetadata()->getName(),
            self::CHECKSUM_SLOT_PROPS,
        );
        $dehydratedProps->addPropValue(self::CHECKSUM_KEY, $checksum);

        return $dehydratedProps;
    }

    /**
     * Takes the read-only props and updatedProps and hydrates the component.
     *
     * $props:  The original props - i.e. the return value from dehydrate():
     *
     *     ['name' => 'ryan', 'food' => 5]
     *
     * $updatedProps A one-dimensional array of any props that should change:
     *
     *     ['name' => 'kevin', 'food.name' => 'Pasta']
     */
    public function hydrate(object $component, array $props, array $updatedProps, LiveComponentMetadata $componentMetadata, array $updatedPropsFromParent = []): ComponentAttributes
    {
        [$attributes, $callHooks] = $this->hydrateProps($component, $props, $updatedProps, $componentMetadata, $updatedPropsFromParent);
        $callHooks();

        return $attributes;
    }

    /**
     * Same as hydrate(), but returns the "onUpdated" and #[PostHydrate] hooks in a closure instead of calling them.
     *
     * @return array{ComponentAttributes, \Closure(): void}
     */
    public function hydrateProps(object $component, array $props, array $updatedProps, LiveComponentMetadata $componentMetadata, array $updatedPropsFromParent = []): array
    {
        $dehydratedOriginalProps = $this->combineAndValidateProps(
            $props,
            $updatedPropsFromParent,
            $componentMetadata,
        );
        $dehydratedUpdatedProps = DehydratedProps::createFromUpdatedArray($updatedProps);

        $attributes = new ComponentAttributes($dehydratedOriginalProps->getPropValue(self::ATTRIBUTES_KEY, []), $this->twig->getRuntime(EscaperRuntime::class));
        $dehydratedOriginalProps->removePropValue(self::ATTRIBUTES_KEY);

        // Avoid scanning all keys for each LiveProp when no nested paths were sent.
        $hasOriginalPaths = $dehydratedOriginalProps->hasNestedPaths();
        $hasUpdatedPaths = $dehydratedUpdatedProps->hasNestedPaths();
        $needProcessOnUpdatedHooks = [];
        $updatedObjects = 0;

        foreach ($componentMetadata->getAllLivePropsMetadata(null) as $unmodifiedPropMetadata) {
            $propMetadata = $unmodifiedPropMetadata->withModifier($component);
            $frontendName = $propMetadata->calculateFieldName($component, $propMetadata->getName());

            if (!$dehydratedOriginalProps->hasPropValue($frontendName)) {
                // this property was not sent, so skip
                // even if this has writable paths, if no identity is sent,
                // then there's nothing to write those onto
                continue;
            }

            /*
            | 1) Hydrate and set ORIGINAL data for this LiveProp.
            */
            $propertyValue = $this->hydrateValue(
                $dehydratedOriginalProps->getPropValue($frontendName),
                $propMetadata,
                $component,
            );

            if ($unmodifiedPropMetadata->hasModifier()) {
                // the modifier may read the value of the prop itself, which is only known now
                $this->propWriter->write($component, $propMetadata->getName(), $propertyValue, $propMetadata);
                $propMetadata = $unmodifiedPropMetadata->withModifier($component);
            }

            /*
             | 2) Set ORIGINAL "writable paths" data for this LiveProp.
             | (which may represent data that was updated on a previous request)
             | Skip them when the updated identity hydrates to another value.
             | The previous value may be an entity, and a flush would save the changes.
             */
            $hasUpdatedIdentity = false;
            if ($propMetadata->isIdentityWritable() && $dehydratedUpdatedProps->hasPropValue($frontendName)) {
                try {
                    $updatedPropertyValue = $this->hydrateValue($dehydratedUpdatedProps->getPropValue($frontendName), $propMetadata, $component, $updatedObjects);
                    $hasUpdatedIdentity = true;
                } catch (HydrationException) {
                    // bad data from the user: the original value is kept
                }
            }

            if ($hasOriginalPaths && (!$hasUpdatedIdentity || $updatedPropertyValue === $propertyValue)) {
                $originalWritablePaths = $this->calculateWritablePaths($propMetadata, $propertyValue, $dehydratedOriginalProps, $frontendName, $component::class);
                $propertyValue = $this->setWritablePaths(
                    $originalWritablePaths,
                    $frontendName,
                    $propertyValue,
                    $dehydratedOriginalProps,
                );
            }

            // set this value now, in case the user sends bad data later
            $this->propWriter->write($component, $propMetadata->getName(), $propertyValue, $propMetadata);

            /*
             | 3) Set UPDATED data for this LiveProp if one was sent.
             */
            if ($dehydratedUpdatedProps->hasPropValue($frontendName)) {
                if (!$propMetadata->isIdentityWritable()) {
                    throw new HydrationException(\sprintf('The model "%s" was sent for update, but it is not writable. Try adding "writable: true" to the $%s property in "%s".', $frontendName, $propMetadata->getName(), $component::class));
                }
                if ($hasUpdatedIdentity) {
                    $propertyValue = $updatedPropertyValue;
                }
            }

            /*
             | 4) Set UPDATED "writable paths" data for this LiveProp.
             */
            if ($hasUpdatedPaths) {
                $updatedWritablePaths = $this->calculateWritablePaths($propMetadata, $propertyValue, $dehydratedUpdatedProps, $frontendName, $component::class);
                $propertyValue = $this->setWritablePaths(
                    $updatedWritablePaths,
                    $frontendName,
                    $propertyValue,
                    $dehydratedUpdatedProps,
                );
            }

            try {
                $this->propWriter->write($component, $propMetadata->getName(), $propertyValue, $propMetadata);
            } catch (PropertyAccessExceptionInterface $exception) {
                // This is a writable field. The user likely sent a value that was
                // unexpected and can't be set - e.g. a string field for an `int` property.
                // We ignore this, and allow the original value to remain set.
            }

            if ($propMetadata->onUpdated()) {
                $needProcessOnUpdatedHooks[$frontendName] = $propMetadata;
            }
        }

        return [$attributes, function () use ($component, $needProcessOnUpdatedHooks, $dehydratedUpdatedProps, $dehydratedOriginalProps): void {
            // Run 'onUpdated' hooks after all props have been initialized.
            foreach ($needProcessOnUpdatedHooks as $frontendName => $propMetadata) {
                $this->processOnUpdatedHook($component, $frontendName, $propMetadata, $dehydratedUpdatedProps, $dehydratedOriginalProps);
            }

            foreach ($this->liveComponentMetadataFactory->postHydrateMethods($component) as $method) {
                $component->{$method}();
            }
        }];
    }

    /**
     * Hydrate a value from a dehydrated value.
     *
     * Depending on the prop configuration, the value may be hydrated by a custom method or the Serializer component.
     *
     * @internal
     *
     * @param int|null $updatedObjects The number of objects loaded so far from the updated props, null for other values
     *
     * @throws SerializerExceptionInterface
     */
    public function hydrateValue(mixed $value, LivePropMetadata $propMetadata, object $parentObject, ?int &$updatedObjects = null): mixed
    {
        if ($propMetadata->hydrateMethod()) {
            if (!method_exists($parentObject, $propMetadata->hydrateMethod())) {
                throw new \LogicException(\sprintf('The "%s" object has a hydrateMethod of "%s" but the method does not exist.', $parentObject::class, $propMetadata->hydrateMethod()));
            }

            return $parentObject->{$propMetadata->hydrateMethod()}($value);
        }

        if ($propMetadata->useSerializerForHydration()) {
            if (!interface_exists(DenormalizerInterface::class)) {
                throw new \LogicException(\sprintf('The LiveProp "%s" on component "%s" has "useSerializerForHydration: true", but the Serializer component is not installed. Try running "composer require symfony/serializer".', $propMetadata->getName(), $parentObject::class));
            }
            if (null === $this->serializer) {
                throw new \LogicException(\sprintf('The LiveProp "%s" on component "%s" has "useSerializerForHydration: true", but no serializer has been set.', $propMetadata->getName(), $parentObject::class));
            }
            if (!$this->serializer instanceof DenormalizerInterface) {
                throw new \LogicException(\sprintf('The LiveProp "%s" on component "%s" has "useSerializerForHydration: true", but the given serializer does not implement DenormalizerInterface.', $propMetadata->getName(), $parentObject::class));
            }

            $type = $propMetadata->getType();

            if (null === $type) {
                throw new \LogicException(\sprintf('The "%s::%s" object should be hydrated with the Serializer, but no type could be guessed.', $parentObject::class, $propMetadata->getName()));
            }

            if (null === $value && $type->isNullable()) {
                return null;
            }

            $isCollection = false;
            foreach ($type->traverse() as $t) {
                if ($t instanceof CollectionType) {
                    $isCollection = true;
                    $type = $t->getCollectionValueType();

                    break;
                }
            }

            while ($type instanceof WrappingTypeInterface) {
                $type = $type->getWrappedType();
            }

            $typeString = $type.($isCollection ? '[]' : '');

            return $this->serializer->denormalize($value, $typeString, 'json', $propMetadata->serializationContext());
        }

        // no type? no hydration
        if (!$type = $propMetadata->getType()) {
            return $value;
        }

        if (null === $value) {
            return null;
        }

        // BC layer when "symfony/type-info" is not available
        $collectionValueType = null;

        foreach ($type->traverse() as $t) {
            if ($t instanceof CollectionType) {
                $collectionValueType = $t->getCollectionValueType();

                break;
            }
        }

        if ($collectionValueType) {
            foreach ($collectionValueType->traverse() as $t) {
                if ($t instanceof ObjectType) {
                    foreach ($value as $key => $objectItem) {
                        if (null === $objectItem) {
                            continue;
                        }

                        $value[$key] = $this->hydrateObjectValue($objectItem, $t->getClassName(), true, $propMetadata->getFormat(), $parentObject::class, \sprintf('%s.%s', $propMetadata->getName(), $key), $parentObject, $updatedObjects);
                    }

                    break;
                }
            }
        }

        if (\is_string($value) && $type->isIdentifiedBy(TypeIdentifier::INT, TypeIdentifier::FLOAT, TypeIdentifier::BOOL)) {
            return self::coerceStringValue($value, $type, $type->isNullable());
        }

        foreach ($type->traverse() as $t) {
            if ($t instanceof ObjectType) {
                return $this->hydrateObjectValue($value, $t->getClassName(), $type->isNullable(), $propMetadata->getFormat(), $parentObject::class, $propMetadata->getName(), $parentObject, $updatedObjects);
            }
        }

        return $value;
    }

    /**
     * @param self::CHECKSUM_SLOT_* $slot
     * @param string                $childId the id of the child component that the props from a parent are for
     */
    public function addChecksumToData(array $data, LiveComponentMetadata $componentMetadata, string $slot, string $childId = ''): array
    {
        if (false !== $lifetime = $this->getPropsLifetime($componentMetadata)) {
            $data[self::EXPIRES_KEY] = time() + $lifetime;
        }

        $data[self::CHECKSUM_KEY] = $this->calculateChecksum($data, $componentMetadata->getComponentMetadata()->getName(), $slot, $childId);

        return $data;
    }

    private static function coerceStringValue(string $value, string|Type $type, bool $isNullable): int|float|bool|null
    {
        $value = trim($value);

        if ('' === $value && $isNullable) {
            return null;
        }

        // BC layer when "symfony/type-info" is not available
        if (\is_string($type)) {
            return match ($type) {
                'int' => (int) $value,
                'float' => (float) $value,
                'bool' => self::coerceStringToBoolean($value),
                default => throw new \LogicException(\sprintf('Cannot coerce value "%s" to type "%s"', $value, $type)),
            };
        }

        return match (true) {
            $type->isIdentifiedBy(TypeIdentifier::INT) => (int) $value,
            $type->isIdentifiedBy(TypeIdentifier::FLOAT) => (float) $value,
            $type->isIdentifiedBy(TypeIdentifier::BOOL) => self::coerceStringToBoolean($value),
            default => throw new \LogicException(\sprintf('Cannot coerce value "%s" to type "%s"', $value, $type)),
        };
    }

    private static function coerceStringToBoolean(string $value): bool
    {
        $booleanMap = [
            '0' => false,
            '1' => true,
            'false' => false,
            'true' => true,
        ];

        return $booleanMap[$value] ?? (bool) $value;
    }

    /**
     * @param self::CHECKSUM_SLOT_* $slot
     */
    private function calculateChecksum(array $dehydratedPropsData, string $componentName, string $slot, string $childId = ''): string
    {
        $dehydratedPropsData = $this->canonicalize($dehydratedPropsData);

        // bind the MAC to (component name, slot) so a blob minted for component A cannot be replayed as component B,
        // and a `props` blob cannot be replayed as `propsFromParent` (or vice-versa);
        // `propsFromParent` blobs are also bound to their child, so that they cannot be replayed on its siblings
        $preImage = $componentName."\0".$slot."\0".('' !== $childId ? $childId."\0" : '').json_encode($dehydratedPropsData, \JSON_THROW_ON_ERROR);

        return base64_encode(hash_hmac('sha256', $preImage, $this->secret, true));
    }

    /**
     * @param self::CHECKSUM_SLOT_* $slot
     */
    private function verifyChecksum(array $identifierPops, string $componentName, string $slot, string $error = 'Invalid checksum sent when updating the live component.', string $childId = ''): void
    {
        if (!\array_key_exists(self::CHECKSUM_KEY, $identifierPops)) {
            throw new HydrationException(\sprintf('Missing "%s" key.', self::CHECKSUM_KEY));
        }
        $sentChecksum = $identifierPops[self::CHECKSUM_KEY];
        unset($identifierPops[self::CHECKSUM_KEY]);

        if (!\is_string($sentChecksum)) {
            throw new HydrationException($error);
        }

        try {
            $expectedChecksum = $this->calculateChecksum($identifierPops, $componentName, $slot, $childId);
        } catch (\JsonException $e) {
            throw new HydrationException($error, $e);
        }

        if (hash_equals($expectedChecksum, $sentChecksum)) {
            return;
        }

        throw new HydrationException($error);
    }

    private function verifyExpiry(array $data, int|false $lifetime, string $error): void
    {
        if (false === $lifetime) {
            return;
        }

        // data signed before the lifetime was enabled has no expiry
        $expires = $data[self::EXPIRES_KEY] ?? null;

        if (!\is_int($expires) || $expires < time()) {
            throw new HydrationException($error, headers: [self::PROPS_EXPIRED_HEADER => '1']);
        }
    }

    private function getPropsLifetime(LiveComponentMetadata $componentMetadata): int|false
    {
        return $componentMetadata->getComponentMetadata()->get('props_lifetime') ?? $this->propsLifetime;
    }

    private function adjustPropertyPathForData(mixed $rawPropertyValue, string $propertyPath): string
    {
        $parts = explode('.', $propertyPath);
        $currentValue = $rawPropertyValue;
        $finalPropertyPath = '';
        foreach ($parts as $part) {
            if (\is_array($currentValue)) {
                $finalPropertyPath .= \sprintf('[%s]', $part);
                $currentValue = $this->propertyAccessor->getValue($currentValue, \sprintf('[%s]', $part));

                continue;
            }

            if ('' !== $finalPropertyPath) {
                $finalPropertyPath .= '.';
            }

            $finalPropertyPath .= $part;

            if (\is_object($currentValue)) {
                $currentValue = $this->propertyAccessor->getValue($currentValue, $part);
            }
        }

        return $finalPropertyPath;
    }

    private function setWritablePaths(array $writablePaths, string $frontendPropName, mixed $propertyValue, DehydratedProps $props): mixed
    {
        if (0 === \count($writablePaths)) {
            return $propertyValue;
        }

        // e.g. the value is null right now, so skip writable props
        if (!\is_object($propertyValue) && !\is_array($propertyValue)) {
            return $propertyValue;
        }

        foreach ($writablePaths as $writablePath) {
            if (!$props->hasNestedPathValue($frontendPropName, $writablePath)) {
                continue;
            }

            $writablePathData = $props->getNestedPathValue($frontendPropName, $writablePath);

            try {
                $this->propertyAccessor->setValue(
                    $propertyValue,
                    $this->adjustPropertyPathForData($propertyValue, $writablePath),
                    $writablePathData
                );
            } catch (PropertyAccessExceptionInterface $exception) {
                // The user likely sent bad data (e.g. string for a number field).
                // Simply fail to set the field and use the previous value
                // (this can also happen with original, writable data - e.g. if
                // a property is "null", but the setter method doesn't allow null).
            }
        }

        return $propertyValue;
    }

    private function dehydrateValue(mixed $value, LivePropMetadata $propMetadata, object $parentObject): mixed
    {
        if ($method = $propMetadata->dehydrateMethod()) {
            if (!method_exists($parentObject, $method)) {
                throw new \LogicException(\sprintf('The dehydration failed for class "%s" because the "%s" method does not exist.', $parentObject::class, $method));
            }

            return $parentObject->$method($value);
        }

        if ($propMetadata->useSerializerForHydration()) {
            if (!interface_exists(NormalizerInterface::class)) {
                throw new \LogicException(\sprintf('The LiveProp "%s" on component "%s" has "useSerializerForHydration: true", but the Serializer component is not installed. Try running "composer require symfony/serializer".', $propMetadata->getName(), $parentObject::class));
            }
            if (null === $this->serializer) {
                throw new \LogicException(\sprintf('The LiveProp "%s" on component "%s" has "useSerializerForHydration: true", but no serializer has been set.', $propMetadata->getName(), $parentObject::class));
            }
            if (!$this->serializer instanceof NormalizerInterface) {
                throw new \LogicException(\sprintf('The LiveProp "%s" on component "%s" has "useSerializerForHydration: true", but the given serializer does not implement NormalizerInterface.', $propMetadata->getName(), $parentObject::class));
            }

            return $this->serializer->normalize($value, 'json', $propMetadata->serializationContext());
        }

        if (\is_bool($value) || null === $value || is_numeric($value) || \is_string($value)) {
            return $value;
        }

        if (\is_array($value)) {
            $collectionValueType = null;

            foreach ($propMetadata->getType() ? $propMetadata->getType()->traverse() : [] as $t) {
                if ($t instanceof CollectionType) {
                    $collectionValueType = $t->getCollectionValueType();

                    break;
                }
            }

            foreach ($collectionValueType ? $collectionValueType->traverse() : [] as $t) {
                if ($t instanceof ObjectType) {
                    foreach ($value as $key => $objectItem) {
                        // a null item is kept as-is: LiveCollectionTrait adds new
                        // items as null until their form entry is filled in
                        if (null === $objectItem) {
                            continue;
                        }

                        if (!$t->accepts($objectItem)) {
                            throw new \LogicException(\sprintf('The LiveProp "%s" on component "%s" is an array. We determined the array is full of "%s" objects, but at least one key had a different value of "%s".', $propMetadata->getName(), $parentObject::class, $t->getClassName(), get_debug_type($objectItem)));
                        }

                        $value[$key] = $this->dehydrateObjectValue($objectItem, $t->getClassName(), $propMetadata->getFormat(), $parentObject);
                    }

                    break;
                }
            }

            if (!$this->isValueValidDehydratedValue($value)) {
                throw new \LogicException(throw new \LogicException(\sprintf('Unable to dehydrate value of type "%s" for property "%s" on component "%s". Change this to a simpler type of an object that can be dehydrated. Or set the hydrateWith/dehydrateWith options in LiveProp or set "useSerializerForHydration: true" on the LiveProp to use the serializer.', get_debug_type($value), $propMetadata->getName(), $parentObject::class)));
            }

            return $value;
        }

        if (!\is_object($value)) {
            throw new \LogicException(\sprintf('Unable to dehydrate value of type "%s" for property "%s" on component "%s". Change this to a simpler type of an object that can be dehydrated. Or set the hydrateWith/dehydrateWith options in LiveProp or set "useSerializerForHydration: true" on the LiveProp to use the serializer.', get_debug_type($value), $propMetadata->getName(), $parentObject::class));
        }

        foreach ($propMetadata->getType() ? $propMetadata->getType()->traverse() : [] as $t) {
            if ($t instanceof ObjectType) {
                return $this->dehydrateObjectValue($value, $t->getClassName(), $propMetadata->getFormat(), $parentObject);
            }
        }

        throw new \LogicException(\sprintf('The "%s" property on component "%s" is missing its property-type. Add the "%s" type so the object can be hydrated later.', $propMetadata->getName(), $parentObject::class, $value::class));
    }

    private function dehydrateObjectValue(object $value, string $classType, ?string $dateFormat, object $parentObject): mixed
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format($dateFormat ?: \DateTimeInterface::RFC3339);
        }

        if ($value instanceof \BackedEnum) {
            return $value->value;
        }

        if ($value instanceof AbstractUid) {
            return (string) $value;
        }

        foreach ($this->hydrationExtensions as $extension) {
            if ($extension->supports($classType)) {
                return $extension->dehydrate($value);
            }
        }

        if (interface_exists($classType)) {
            throw new \LogicException(\sprintf('Cannot dehydrate value typed as interface "%s" on component "%s". Change this to a concrete type that can be dehydrated. Or set the hydrateWith/dehydrateWith options in LiveProp or set "useSerializerForHydration: true" on the LiveProp to use the serializer.', get_debug_type($value), $parentObject::class));
        }

        $dehydratedObjectValues = [];
        foreach ($this->objectPropertiesFor($classType) as $property) {
            $propertyValue = $this->propertyAccessor->getValue($value, $property);
            $propMetadata = $this->objectPropMetadataFor($classType, $property);
            $dehydratedObjectValues[$property] = $this->dehydrateValue($propertyValue, $propMetadata, $parentObject);
        }

        return $dehydratedObjectValues;
    }

    /**
     * The property list of a dehydrated object depends on its class only.
     */
    private function objectPropertiesFor(string $classType): ?array
    {
        if (!isset($this->objectProperties[$classType])) {
            $extractor = new PropertyInfoExtractor([new ReflectionExtractor()]);
            $this->objectProperties[$classType] = $extractor->getProperties($classType);
        }

        return $this->objectProperties[$classType];
    }

    /**
     * The metadata of a dehydrated object property depends on its class and name only.
     */
    private function objectPropMetadataFor(string $classType, string $property): LivePropMetadata
    {
        if (!isset($this->objectPropMetadata[$classType][$property])) {
            $reflectionProperty = new \ReflectionProperty($classType, $property);
            $this->objectPropMetadata[$classType][$property] = $this->liveComponentMetadataFactory->createLivePropMetadata($classType, $property, $reflectionProperty, new LiveProp());
        }

        return $this->objectPropMetadata[$classType][$property];
    }

    private function hydrateObjectValue(mixed $value, string $className, bool $allowsNull, ?string $dateFormat, string $componentClassForError, string $propertyPathForError, object $component, ?int &$updatedObjects = null): ?object
    {
        // enum
        if (is_a($className, \BackedEnum::class, true)) {
            if ($allowsNull && !\in_array($value, array_map(static fn (\BackedEnum $e) => $e->value, $className::cases()))) {
                return null;
            }

            if (!\is_int($value) && !\is_string($value)) {
                throw new HydrationException(\sprintf('Invalid value sent for enum "%s".', $className));
            }

            try {
                return $className::tryFrom($value);
            } catch (\TypeError) {
                throw new BadRequestHttpException(\sprintf('The model path "%s" was sent an invalid value of type "%s" for an enum.', $propertyPathForError, get_debug_type($value)));
            }
        }

        // date time
        if (is_a($className, \DateTimeInterface::class, true)) {
            if (\DateTimeInterface::class === $className) {
                $className = \DateTimeImmutable::class;
            }

            if (!\is_string($value)) {
                throw new BadRequestHttpException(\sprintf('The model path "%s" was sent an invalid data type "%s" for a date.', $propertyPathForError, get_debug_type($value)));
            }

            $effectiveDateFormat = $dateFormat ?: \DateTimeInterface::RFC3339;

            // Without "|", createFromFormat() takes the fields missing from the format from the current time
            $date = $className::createFromFormat($effectiveDateFormat.'|', $value);
            $errors = $className::getLastErrors();

            if (false === $date || (false !== $errors && $errors['warning_count'] > 0)) {
                throw new BadRequestHttpException(\sprintf('The model path "%s" was sent invalid date data "%s" or in an invalid format. Make sure it\'s a valid date and it matches the expected format "%s".', $propertyPathForError, $value, $effectiveDateFormat));
            }

            return $date;
        }

        if (is_a($className, AbstractUid::class, true)) {
            if (!\is_string($value)) {
                throw new BadRequestHttpException(\sprintf('The model path "%s" was sent an invalid data type "%s" for a uuid.', $propertyPathForError, get_debug_type($value)));
            }

            try {
                return $className::fromString($value);
            } catch (\InvalidArgumentException) {
                throw new BadRequestHttpException(\sprintf('The model path "%s" was sent an invalid value for a uuid.', $propertyPathForError));
            }
        }

        foreach ($this->hydrationExtensions as $extension) {
            if ($extension->supports($className)) {
                if (null !== $updatedObjects && ++$updatedObjects > self::MAX_UPDATED_OBJECTS) {
                    throw new BadRequestHttpException(\sprintf('The model path "%s" was sent too many objects to load: a request can load %d objects at most.', $propertyPathForError, self::MAX_UPDATED_OBJECTS));
                }

                return $extension->hydrate($value, $className);
            }
        }

        if (interface_exists($className)) {
            throw new \LogicException(\sprintf('Cannot hydrate value typed as interface "%s" on component "%s". Change this to a concrete type that can be hydrated. Or set the hydrateWith/dehydrateWith options in LiveProp or set "useSerializerForHydration: true" on the LiveProp to use the serializer.', $className, $component::class));
        }

        if (\is_array($value)) {
            $object = new $className();
            $reflectionClass = new \ReflectionClass($className);
            foreach ($value as $propertyName => $propertyValue) {
                if (!\is_string($propertyName) || !$reflectionClass->hasProperty($propertyName)) {
                    throw new HydrationException(\sprintf('The property "%s" does not exist on the object "%s".', $propertyName, $className));
                }
                $propMetadata = $this->objectPropMetadataFor($className, $propertyName);
                $this->propertyAccessor->setValue($object, $propertyName, $this->hydrateValue($propertyValue, $propMetadata, $component, $updatedObjects));
            }

            return $object;
        }

        throw new HydrationException(\sprintf('Unable to hydrate value of type "%s" for property "%s" on component "%s". it looks like something went wrong by trying to guess your property types.', $className, $propertyPathForError, $componentClassForError));
    }

    private function isValueValidDehydratedValue(mixed $value): bool
    {
        if (\is_bool($value) || null === $value || is_numeric($value) || \is_string($value)) {
            return true;
        }

        if (!\is_array($value)) {
            return false;
        }

        foreach ($value as $v) {
            if (!$this->isValueValidDehydratedValue($v)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Allows for specific keys to be written to a "fully-writable" array.
     *
     * For example, suppose a property called "options" is an array and its identity
     * is writable. If the user sends an updated field called "options.name",
     * we need to set the "name" key on the "options" array, even if "name"
     * isn't explicitly a writable path.
     */
    private function calculateWritablePaths(LivePropMetadata $propMetadata, mixed $propertyValue, DehydratedProps $props, string $frontendPropName, string $componentClass): array
    {
        $writablePaths = $propMetadata->writablePaths();
        if (\is_array($propertyValue) && $propMetadata->isIdentityWritable()) {
            foreach ($props->getNestedPathsForProperty($frontendPropName) as $path) {
                if (!$this->isPathInsideObjectOfHydrationExtension($propertyValue, $path)) {
                    $writablePaths[] = $path;
                }
            }
        }

        $extraSentWritablePaths = $props->calculateUnexpectedNestedPathsForProperty($frontendPropName, $writablePaths);

        if (\count($extraSentWritablePaths) > 0) {
            // we could show multiple fields here in the message
            throw new HydrationException(\sprintf('The model "%s.%s" was sent for update, but it is not writable. Try adding "writable: [\'%s\']" to the $%s property in "%s".', $frontendPropName, $extraSentWritablePaths[0], $extraSentWritablePaths[0], $propMetadata->getName(), $componentClass));
        }

        return $writablePaths;
    }

    /**
     * Tells whether a path goes through an object that a hydration extension handles, like a Doctrine entity.
     *
     * The client can change the keys of a fully-writable array and the properties of the DTOs it holds,
     * but objects of hydration extensions are sent as identifiers: their properties aren't writable.
     */
    private function isPathInsideObjectOfHydrationExtension(array $value, string $path): bool
    {
        foreach (explode('.', $path) as $part) {
            if (\is_object($value)) {
                foreach ($this->hydrationExtensions as $extension) {
                    if ($extension->supports($value::class)) {
                        return true;
                    }
                }
            } elseif (!\is_array($value)) {
                return false;
            }

            // read each part like adjustPropertyPathForData() does, e.g. "0?" reads the index 0
            try {
                $value = $this->propertyAccessor->getValue($value, \is_array($value) ? \sprintf('[%s]', $part) : $part);
            } catch (PropertyAccessExceptionInterface) {
                return false;
            }
        }

        return false;
    }

    private function combineAndValidateProps(array $props, array $updatedPropsFromParent, LiveComponentMetadata $componentMetadata): DehydratedProps
    {
        $componentName = $componentMetadata->getComponentMetadata()->getName();
        $lifetime = $this->getPropsLifetime($componentMetadata);

        // hydrate the props in the form they are signed
        $props = $this->canonicalize($props);
        $updatedPropsFromParent = $this->canonicalize($updatedPropsFromParent);

        $dehydratedOriginalProps = DehydratedProps::createFromPropsArray($props);
        $this->verifyChecksum($dehydratedOriginalProps->getProps(), $componentName, self::CHECKSUM_SLOT_PROPS);
        $this->verifyExpiry($dehydratedOriginalProps->getProps(), $lifetime, 'The props sent when updating the live component expired.');
        $dehydratedOriginalProps->removePropValue(self::CHECKSUM_KEY);
        $dehydratedOriginalProps->removePropValue(self::EXPIRES_KEY);

        // if a parent component is requesting some updates to the props, verify
        // their checksum and apply them as "original props"
        if (\count($updatedPropsFromParent) > 0) {
            $attributes = $dehydratedOriginalProps->getPropValue(self::ATTRIBUTES_KEY, []);
            $childId = \is_array($attributes) ? (string) ($attributes['id'] ?? '') : '';
            $this->verifyChecksum($updatedPropsFromParent, $componentName, self::CHECKSUM_SLOT_PROPS_FROM_PARENT, 'Invalid checksum for the data sent from the parent component.', $childId);
            $this->verifyExpiry($updatedPropsFromParent, $lifetime, 'The data sent from the parent component expired.');
            unset($updatedPropsFromParent[self::CHECKSUM_KEY], $updatedPropsFromParent[self::EXPIRES_KEY]);
            foreach ($updatedPropsFromParent as $key => $value) {
                $dehydratedOriginalProps->addPropValue($key, $value);
            }
        }

        return $dehydratedOriginalProps;
    }

    /**
     * Puts data in the form the browser sends it back in.
     *
     * JavaScript puts the keys that are array indexes first, in ascending order, and writes integral numbers without a fraction.
     */
    private function canonicalize(array $data): array
    {
        $indexes = $others = [];

        foreach ($data as $key => $value) {
            if (\is_array($value)) {
                $value = $this->canonicalize($value);
            } elseif (\is_float($value) && floor($value) === $value && \PHP_INT_MIN <= $value && $value < \PHP_INT_MAX) {
                $value = (int) $value;
            }

            if (\is_int($key) && 0 <= $key && $key < 0xFFFFFFFF) {
                $indexes[$key] = $value;
            } else {
                $others[$key] = $value;
            }
        }
        ksort($indexes);

        return $indexes + $others;
    }

    private function ensureOnUpdatedMethodExists(object $component, string $methodName): void
    {
        if (method_exists($component, $methodName)) {
            return;
        }

        throw new \Exception(\sprintf('Method "%s:%s()" specified as LiveProp "onUpdated" hook does not exist.', $component::class, $methodName));
    }

    /**
     * A special hook that will be called if the LiveProp was changed
     * and $onUpdated argument is set on its attribute.
     */
    private function processOnUpdatedHook(object $component, string $frontendName, LivePropMetadata $propMetadata, DehydratedProps $dehydratedUpdatedProps, DehydratedProps $dehydratedOriginalProps): void
    {
        $onUpdated = $propMetadata->onUpdated();
        if (\is_string($onUpdated)) {
            $onUpdated = [LiveProp::IDENTITY => $onUpdated];
        }

        foreach ($onUpdated as $propName => $funcName) {
            if (LiveProp::IDENTITY === $propName) {
                if (!$dehydratedUpdatedProps->hasPropValue($frontendName)) {
                    continue;
                }

                $this->ensureOnUpdatedMethodExists($component, $funcName);
                $propertyOldValue = $this->hydrateValue(
                    $dehydratedOriginalProps->getPropValue($frontendName),
                    $propMetadata,
                    $component,
                );
                $component->{$funcName}($propertyOldValue);

                continue;
            }

            $key = \sprintf('%s.%s', $frontendName, $propName);
            if (!$dehydratedUpdatedProps->hasPropValue($key)) {
                continue;
            }

            $this->ensureOnUpdatedMethodExists($component, $funcName);
            $propertyOldValue = $dehydratedOriginalProps->getPropValue($key);
            $component->{$funcName}($propertyOldValue);
        }
    }
}
