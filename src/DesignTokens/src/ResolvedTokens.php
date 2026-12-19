<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\DesignTokens;

use Symfony\UX\DesignTokens\Token\TokenInterface;

/**
 * The tokens of one resolution, keyed by path, with the Resolver inputs that selected them.
 *
 * @author Simon André <smn.andre@gmail.com>
 *
 * @implements \IteratorAggregate<string, TokenInterface>
 */
final class ResolvedTokens implements \IteratorAggregate, \Countable
{
    /** @var array<string, TokenInterface>|null */
    private ?array $tokens = null;

    /**
     * @internal
     *
     * @param array<array-key, mixed>         $tree   nested groups and tokens, with group metadata
     * @param array<string, string|int|float> $inputs
     */
    public function __construct(
        private readonly array $tree,
        private readonly array $inputs = [],
    ) {
    }

    /**
     * The Resolver inputs, defaults included; empty without a Resolver document.
     *
     * @return array<string, string|int|float>
     */
    public function getInputs(): array
    {
        return $this->inputs;
    }

    /**
     * Every token, keyed by path such as "color.action.primary", in document order.
     *
     * @return array<string, TokenInterface>
     */
    public function all(): array
    {
        return $this->tokens ??= TokenTree::flatten($this->tree);
    }

    /** @return \ArrayIterator<string, TokenInterface> */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->all());
    }

    public function count(): int
    {
        return \count($this->all());
    }

    /**
     * @internal
     *
     * @return array<array-key, mixed>
     */
    public function getTree(): array
    {
        return $this->tree;
    }
}
