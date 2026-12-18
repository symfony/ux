<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\UX\TwigComponent\Twig\ComponentNode;
use Twig\Compiler;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\Node\Expression\AbstractExpression;
use Twig\Node\Expression\ArrayExpression;
use Twig\Node\Expression\ConstantExpression;
use Twig\Node\Expression\Variable\ContextVariable;

final class ComponentNodeTest extends TestCase
{
    public function testReusesTheEmbeddedTemplateButBuildsANewContextOnEachIteration(): void
    {
        $source = self::compile();

        $this->assertMatchesRegularExpression('/\?\?= \$this->load(?:Template)?\(/', $source);
        $this->assertStringContainsString('->startEmbeddedContext(', $source);
        $this->assertStringNotContainsString('$preRenderEvent', $source);
    }

    /**
     * On Twig 4, useYield() is gone and echo is rejected -- the node must compile to yield.
     */
    public function testCompilesToYieldWhenTheEnvironmentOnlySupportsYield(): void
    {
        if (Environment::MAJOR_VERSION < 4) {
            $this->markTestSkipped('Only Twig 4+ drops useYield() entirely.');
        }

        $source = self::compile();

        $this->assertStringContainsString('yield $preRendered;', $source);
        $this->assertStringNotContainsString('echo $preRendered;', $source);
        $this->assertStringContainsString('yield from ', $source);
        $this->assertStringNotContainsString('->display(', $source);
    }

    public function testCompilesToYieldWhenYieldIsEnabledOnTwig3(): void
    {
        if (Environment::MAJOR_VERSION >= 4) {
            $this->markTestSkipped('Twig 3 only: Twig 4 has no use_yield option to toggle.');
        }

        $source = self::compile(['use_yield' => true]);

        $this->assertStringContainsString('yield $preRendered;', $source);
        $this->assertStringContainsString('yield from ', $source);
        $this->assertStringNotContainsString('->display(', $source);
    }

    /**
     * Twig 3 legacy mode: the embedded template must still load through display(), not yield.
     */
    public function testKeepsTheLegacyDisplayPathWhenYieldIsDisabledOnTwig3(): void
    {
        if (Environment::MAJOR_VERSION >= 4) {
            $this->markTestSkipped('Twig 3 only: Twig 4 has no legacy path.');
        }

        $source = self::compile(['use_yield' => false]);

        $this->assertStringContainsString('->display(', $source);
        $this->assertStringNotContainsString('yield from ', $source);
    }

    public function testCompilesAQuotedNameAndLiteralPropsWithoutRuntimeConversion(): void
    {
        $source = self::compile(props: new ArrayExpression([new ConstantExpression('size', 1), new ConstantExpression('sm', 1)], 1));

        $this->assertStringContainsString("= 'Alert';", $source);
        $this->assertStringNotContainsString('is_scalar', $source);
        $this->assertStringNotContainsString('CoreExtension::toArray', $source);
    }

    public function testKeepsTheRuntimeConversionForADynamicNameAndDynamicProps(): void
    {
        $name = new ContextVariable('componentName', 1);
        $name->setExplicitParentheses();
        $source = self::compile(name: $name, props: new ContextVariable('componentProps', 1));

        $this->assertStringContainsString('is_scalar', $source);
        $this->assertStringContainsString('CoreExtension::toArray', $source);
    }

    private static function compile(array $options = [], ?AbstractExpression $name = null, ?AbstractExpression $props = null): string
    {
        $compiler = new Compiler(new Environment(new ArrayLoader([]), $options));

        $compiler->compile(new ComponentNode(
            $name ?? new ConstantExpression('Alert', 1),
            'embedded_template',
            0,
            $props,
            false,
            1,
        ));

        return $compiler->getSource();
    }
}
