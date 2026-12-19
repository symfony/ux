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

use Symfony\Component\TypeInfo\Type;
use Symfony\UX\LiveComponent\Attribute\LiveProp;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 *
 * @internal
 */
final class LivePropMetadata
{
    /**
     * @var array{class: class-string, read: bool, write: bool, write_iterable: bool}|null
     */
    private ?array $liveActionAccess = null;

    public function __construct(
        private string $name,
        private LiveProp $liveProp,
        private ?Type $type,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): ?Type
    {
        return $this->type;
    }

    public function urlMapping(): ?UrlMapping
    {
        return $this->liveProp->url() ?: null;
    }

    public function calculateFieldName(object $component, string $fallback): string
    {
        return $this->liveProp->calculateFieldName($component, $fallback);
    }

    /**
     * @return array<string>
     */
    public function writablePaths(): array
    {
        return $this->liveProp->writablePaths();
    }

    public function hydrateMethod(): ?string
    {
        return $this->liveProp->hydrateMethod();
    }

    public function dehydrateMethod(): ?string
    {
        return $this->liveProp->dehydrateMethod();
    }

    public function isIdentityWritable(): bool
    {
        return $this->liveProp->isIdentityWritable();
    }

    public function acceptUpdatesFromParent(): bool
    {
        return $this->liveProp->acceptUpdatesFromParent();
    }

    public function useSerializerForHydration(): bool
    {
        return $this->liveProp->useSerializerForHydration();
    }

    public function serializationContext(): array
    {
        return $this->liveProp->serializationContext();
    }

    public function getFormat(): ?string
    {
        return $this->liveProp->format();
    }

    public function onUpdated(): string|array|null
    {
        return $this->liveProp->onUpdated();
    }

    public function hasModifier(): bool
    {
        return null !== $this->liveProp->modifier();
    }

    /**
     * Applies a modifier specified in LiveProp attribute.
     *
     * If a modifier is specified, a modified clone is returned.
     * Otherwise, the metadata is returned as it is.
     */
    public function withModifier(?object $component): self
    {
        if (null === $component) {
            return $this;
        }
        if (null === ($modifier = $this->liveProp->modifier())) {
            return $this;
        }

        if (!method_exists($component, $modifier)) {
            throw new \LogicException(\sprintf('Method "%s::%s()" given in LiveProp "modifier" does not exist.', $component::class, $modifier));
        }

        $modifiedLiveProp = $component->{$modifier}($this->liveProp, $this->getName());
        if (!$modifiedLiveProp instanceof LiveProp) {
            throw new \LogicException(\sprintf('Method "%s::%s()" should return an instance of "%s" (given: "%s").', $component::class, $modifier, LiveProp::class, get_debug_type($modifiedLiveProp)));
        }

        $clone = clone $this;
        $clone->liveProp = $modifiedLiveProp;

        return $clone;
    }

    /**
     * Stores whether PropertyAccess would call a LiveAction to read or to write this prop on the given class.
     *
     * @param class-string $class
     */
    public function withLiveActionAccess(string $class, bool $read, bool $write, bool $writeIterable): self
    {
        $clone = clone $this;
        $clone->liveActionAccess = ['class' => $class, 'read' => $read, 'write' => $write, 'write_iterable' => $writeIterable];

        return $clone;
    }

    /**
     * @return bool|null Null when it was not computed for the class of this component
     */
    public function isReadByLiveAction(object $component): ?bool
    {
        if ($component::class !== ($this->liveActionAccess['class'] ?? null)) {
            return null;
        }

        return $this->liveActionAccess['read'];
    }

    /**
     * @return bool|null Null when it was not computed for the class of this component
     */
    public function isWrittenByLiveAction(object $component, bool $iterable): ?bool
    {
        if ($component::class !== ($this->liveActionAccess['class'] ?? null)) {
            return null;
        }

        return $this->liveActionAccess[$iterable ? 'write_iterable' : 'write'];
    }
}
