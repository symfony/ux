<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent\Twig;

use Twig\Environment;
use Twig\Extension\SandboxExtension;
use Twig\Node\Expression\ArrayExpression;
use Twig\Node\Expression\ConstantExpression;
use Twig\Node\Expression\GetAttrExpression;
use Twig\Node\Expression\Variable\ContextVariable;
use Twig\Node\Expression\Variable\LocalVariable;
use Twig\Node\Node;
use Twig\NodeVisitor\NodeVisitorInterface;
use Twig\Template;

/**
 * Replaces the method calls on the "attributes" variable with a node that skips the attribute lookup of Twig.
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class ComponentAttributesNodeVisitor implements NodeVisitorInterface
{
    private const VARIABLE = 'attributes';

    /**
     * The public methods of ComponentAttributes, by lowercase name.
     */
    private const METHODS = [
        'render' => 'render',
        'all' => 'all',
        'defaults' => 'defaults',
        'only' => 'only',
        'without' => 'without',
        'remove' => 'remove',
        'nested' => 'nested',
        'has' => 'has',
        'count' => 'count',
    ];

    public function enterNode(Node $node, Environment $env): Node
    {
        return $node;
    }

    public function leaveNode(Node $node, Environment $env): ?Node
    {
        if (!$node instanceof GetAttrExpression || !$this->isDirectCall($node, $env)) {
            return $node;
        }

        $method = self::METHODS[strtolower($node->getNode('attribute')->getAttribute('value'))];

        return new ComponentAttributesCallNode($node->getNode('node'), $method, $node->getNode('arguments'), $node->getTemplateLine());
    }

    /**
     * After the visitors of Twig, which look for the expression this one replaces.
     */
    public function getPriority(): int
    {
        return 256;
    }

    private function isDirectCall(GetAttrExpression $node, Environment $env): bool
    {
        // The sandbox checks every method call in CoreExtension::getAttribute()
        if ($env->hasExtension(SandboxExtension::class)) {
            return false;
        }

        if (Template::METHOD_CALL !== $node->getAttribute('type') || $node->isDefinedTestEnabled()) {
            return false;
        }

        $isNullSafe = $node->hasAttribute('null_safe') && $node->getAttribute('null_safe');
        if ($isNullSafe || $node->getAttribute('ignore_strict_check')) {
            return false;
        }

        $variable = $node->getNode('node');
        // NameExpression is the variable node of Twig 3, removed in Twig 4
        $isContextVariable = \in_array($variable::class, [ContextVariable::class, 'Twig\Node\Expression\NameExpression'], true);
        if (!$isContextVariable || self::VARIABLE !== $variable->getAttribute('name')) {
            return false;
        }

        $attribute = $node->getNode('attribute');
        if (!$attribute instanceof ConstantExpression || !\is_string($name = $attribute->getAttribute('value'))) {
            return false;
        }

        if (!isset(self::METHODS[strtolower($name)]) || !$node->hasNode('arguments')) {
            return false;
        }

        $arguments = $node->getNode('arguments');

        return $arguments instanceof ArrayExpression && $this->hasOnlyPositionalArguments($arguments);
    }

    private function hasOnlyPositionalArguments(ArrayExpression $arguments): bool
    {
        foreach ($arguments->getKeyValuePairs() as $index => ['key' => $key, 'value' => $value]) {
            // An argument without a name has its position as key: a constant on Twig 3, a local variable since Twig 3.22
            $position = match (true) {
                $key instanceof LocalVariable => $key->getAttribute('name'),
                $key instanceof ConstantExpression => $key->getAttribute('value'),
                default => null,
            };
            if ($index !== $position) {
                return false;
            }

            $isSpread = str_ends_with($value::class, '\SpreadUnary') || ($value->hasAttribute('spread') && $value->getAttribute('spread'));
            if ($isSpread) {
                return false;
            }
        }

        return true;
    }
}
