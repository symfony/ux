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

use Symfony\UX\TwigComponent\ComponentAttributes;
use Twig\Compiler;
use Twig\Extension\CoreExtension;
use Twig\Node\Expression\AbstractExpression;
use Twig\Node\Expression\ArrayExpression;
use Twig\Template;

/**
 * Calls a method of the "attributes" variable directly when it holds the attributes of a component.
 *
 * Any other value goes through Twig, as the expression this node replaces did.
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class ComponentAttributesCallNode extends AbstractExpression
{
    public function __construct(AbstractExpression $variable, string $method, ArrayExpression $arguments, int $lineno)
    {
        parent::__construct(['variable' => $variable, 'arguments' => $arguments], ['method' => $method], $lineno);
    }

    public function compile(Compiler $compiler): void
    {
        $variable = '$'.$compiler->getVarName();
        $arguments = '$'.$compiler->getVarName();
        $method = $this->getAttribute('method');

        $directArguments = [];
        foreach (array_keys($this->getNode('arguments')->getKeyValuePairs()) as $index) {
            $directArguments[] = \sprintf('%s[%d]', $arguments, $index);
        }

        // The arguments are compiled once: compiling a null-safe chain changes its state
        $compiler
            ->raw(\sprintf('(((%s = ', $variable))
            ->subcompile($this->getNode('variable'))
            ->raw(\sprintf(') || true) && ((%s = ', $arguments))
            ->subcompile($this->getNode('arguments'))
            ->raw(\sprintf(') || true) && %s instanceof \\%s', $variable, ComponentAttributes::class))
            ->raw(\sprintf(' ? %s->%s(%s)', $variable, $method, implode(', ', $directArguments)))
            ->raw(\sprintf(' : \\%s::getAttribute($this->env, $this->source, %s, ', CoreExtension::class, $variable))
            ->repr($method)
            ->raw(\sprintf(', arguments: %s, type: ', $arguments))
            ->repr(Template::METHOD_CALL)
            ->raw(', lineno: ')
            ->repr($this->getNode('variable')->getTemplateLine())
            ->raw('))')
        ;
    }
}
