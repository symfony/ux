<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Util;

use Symfony\Component\PropertyAccess\Exception\InvalidArgumentException;
use Symfony\Component\PropertyAccess\Exception\NoSuchPropertyException;
use Symfony\Component\PropertyAccess\Exception\UninitializedPropertyException;
use Symfony\Component\PropertyAccess\PropertyAccessorInterface;
use Symfony\UX\LiveComponent\Metadata\LivePropMetadata;

/**
 * Writes the props of a component without calling a LiveAction as their mutator.
 *
 * Called as a mutator, an action would skip the checks of its controller, like #[IsGranted].
 *
 * @internal
 */
final class LivePropWriter
{
    private readonly LiveActionAccessInspector $inspector;

    public function __construct(
        private readonly PropertyAccessorInterface $propertyAccessor,
    ) {
        $this->inspector = new LiveActionAccessInspector();
    }

    public function write(object $component, string $property, mixed $value, ?LivePropMetadata $propMetadata = null): void
    {
        $iterable = is_iterable($value);

        if (!($propMetadata?->isWrittenByLiveAction($component, $iterable) ?? $this->inspector->isWrittenByLiveAction($component::class, $property, $iterable))) {
            $this->propertyAccessor->setValue($component, $property, $value);

            return;
        }

        try {
            new \ReflectionProperty($component, $property)->setValue($component, $value);
        } catch (\ReflectionException $e) {
            throw new NoSuchPropertyException(\sprintf('Cannot write property "%s" of "%s": its mutator is a LiveAction.', $property, $component::class), 0, $e);
        } catch (\TypeError $e) {
            throw new InvalidArgumentException($e->getMessage(), 0, $e);
        }
    }

    public function read(object $component, string $property, ?LivePropMetadata $propMetadata = null): mixed
    {
        if (!($propMetadata?->isReadByLiveAction($component) ?? $this->inspector->isReadByLiveAction($component::class, $property))) {
            return $this->propertyAccessor->getValue($component, $property);
        }

        try {
            $reflectionProperty = new \ReflectionProperty($component, $property);
        } catch (\ReflectionException $e) {
            throw new NoSuchPropertyException(\sprintf('Cannot read property "%s" of "%s": its accessor is a LiveAction.', $property, $component::class), 0, $e);
        }

        if (!$reflectionProperty->isInitialized($component)) {
            throw new UninitializedPropertyException(\sprintf('The property "%s::$%s" is not initialized.', $component::class, $property));
        }

        return $reflectionProperty->getValue($component);
    }
}
