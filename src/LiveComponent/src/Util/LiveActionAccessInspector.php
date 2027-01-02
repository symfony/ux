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

use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyReadInfo;
use Symfony\Component\PropertyInfo\PropertyWriteInfo;
use Symfony\UX\LiveComponent\Attribute\LiveAction;

/**
 * Tells whether the accessor or the mutator that PropertyAccess would call for a property is a LiveAction.
 *
 * @internal
 */
final class LiveActionAccessInspector
{
    private array $liveActionMutators = [];
    private ?ReflectionExtractor $writeInfoExtractor = null;
    private array $liveActionAccessors = [];
    private ?ReflectionExtractor $readInfoExtractor = null;

    /**
     * @param class-string $class
     */
    public function isReadByLiveAction(string $class, string $property): bool
    {
        if (null !== $isRead = $this->liveActionAccessors[$class][$property] ?? null) {
            return $isRead;
        }

        $readInfo = ($this->readInfoExtractor ??= new ReflectionExtractor([], null, null, false))->getReadInfo($class, $property, [
            'enable_getter_setter_extraction' => true,
        ]);

        return $this->liveActionAccessors[$class][$property] = PropertyReadInfo::TYPE_METHOD === $readInfo?->getType()
            && new \ReflectionMethod($class, $readInfo->getName())->getAttributes(LiveAction::class, \ReflectionAttribute::IS_INSTANCEOF);
    }

    /**
     * @param class-string $class
     * @param bool         $iterable Whether the written value is iterable: only then can an adder and a remover be called
     */
    public function isWrittenByLiveAction(string $class, string $property, bool $iterable): bool
    {
        if (null !== $isWritten = $this->liveActionMutators[$class][$property][$iterable] ?? null) {
            return $isWritten;
        }

        $writeInfo = ($this->writeInfoExtractor ??= new ReflectionExtractor(['set'], null, null, false))->getWriteInfo($class, $property, [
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
            if (new \ReflectionMethod($class, $method)->getAttributes(LiveAction::class, \ReflectionAttribute::IS_INSTANCEOF)) {
                $isWritten = true;
            }
        }

        return $this->liveActionMutators[$class][$property][$iterable] = $isWritten;
    }
}
