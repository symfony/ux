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
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyReadInfo;
use Symfony\Component\PropertyInfo\PropertyWriteInfo;
use Symfony\UX\LiveComponent\Attribute\LiveAction;

/**
 * Writes the props of a component without calling a LiveAction as their mutator.
 *
 * Called as a mutator, an action would skip the checks of its controller, like #[IsGranted].
 *
 * @internal
 */
final class LivePropWriter
{
    private array $liveActionMutators = [];
    private ?ReflectionExtractor $writeInfoExtractor = null;
    private array $liveActionAccessors = [];
    private ?ReflectionExtractor $readInfoExtractor = null;

    public function __construct(
        private readonly PropertyAccessorInterface $propertyAccessor,
    ) {
    }

    public function write(object $component, string $property, mixed $value): void
    {
        if (!$this->isWrittenByLiveAction($component, $property, $value)) {
            $this->propertyAccessor->setValue($component, $property, $value);

            return;
        }

        try {
            (new \ReflectionProperty($component, $property))->setValue($component, $value);
        } catch (\ReflectionException $e) {
            throw new NoSuchPropertyException(\sprintf('Cannot write property "%s" of "%s": its mutator is a LiveAction.', $property, $component::class), 0, $e);
        } catch (\TypeError $e) {
            throw new InvalidArgumentException($e->getMessage(), 0, $e);
        }
    }

    public function read(object $component, string $property): mixed
    {
        if (!$this->isReadByLiveAction($component, $property)) {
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

    private function isReadByLiveAction(object $component, string $property): bool
    {
        if (null !== $isRead = $this->liveActionAccessors[$component::class][$property] ?? null) {
            return $isRead;
        }

        $readInfo = ($this->readInfoExtractor ??= new ReflectionExtractor([], null, null, false))->getReadInfo($component::class, $property, [
            'enable_getter_setter_extraction' => true,
        ]);

        return $this->liveActionAccessors[$component::class][$property] = PropertyReadInfo::TYPE_METHOD === $readInfo?->getType()
            && (new \ReflectionMethod($component, $readInfo->getName()))->getAttributes(LiveAction::class, \ReflectionAttribute::IS_INSTANCEOF);
    }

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
            if ((new \ReflectionMethod($component, $method))->getAttributes(LiveAction::class, \ReflectionAttribute::IS_INSTANCEOF)) {
                $isWritten = true;
            }
        }

        return $this->liveActionMutators[$component::class][$property][$iterable] = $isWritten;
    }
}
