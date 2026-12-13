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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\UX\TwigComponent\ComponentAttributes;
use Symfony\UX\TwigComponent\Twig\ComponentAttributesNodeVisitor;
use Twig\Environment;
use Twig\Extension\SandboxExtension;
use Twig\Loader\ArrayLoader;
use Twig\Runtime\EscaperRuntime;
use Twig\Sandbox\SecurityPolicy;

final class ComponentAttributesNodeVisitorTest extends TestCase
{
    private const DIRECT_CALL = 'instanceof \\'.ComponentAttributes::class;

    #[DataProvider('provideDirectCalls')]
    public function testAMethodOfTheAttributesVariableIsCalledDirectly(string $template, string $expected): void
    {
        $twig = $this->createTwig($template);
        $attributes = new ComponentAttributes(['class' => 'foo', 'id' => 'bar'], $twig->getRuntime(EscaperRuntime::class));

        $compiled = $this->compile($twig);
        $rendered = $twig->render('template', ['attributes' => $attributes, 'missing' => null]);

        $this->assertStringContainsString(self::DIRECT_CALL, $compiled);
        $this->assertSame($expected, $rendered);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideDirectCalls(): iterable
    {
        yield 'one argument' => ["{{ attributes.defaults({class: 'baz'})|raw }}", ' class="baz foo" id="bar"'];
        yield 'several arguments' => ["{{ attributes.only('id', 'title')|raw }}", ' id="bar"'];
        yield 'no argument' => ['{{ attributes.count() }}', '2'];
        yield 'any case' => ["{{ attributes.HAS('id') ? 'yes' : 'no' }}", 'yes'];
        yield 'null-safe argument' => ["{{ attributes.has(missing?.name ?? 'id') ? 'yes' : 'no' }}", 'yes'];
        yield 'chained call' => ["{{ attributes.without('id').defaults({class: 'baz'})|raw }}", ' class="baz foo"'];
    }

    public function testAnotherValueInTheAttributesVariableGoesThroughTwig(): void
    {
        $twig = $this->createTwig("{{ attributes.defaults('a', 'b') }}");
        $attributes = new class {
            public function getDefaults(string $first, string $second): string
            {
                return $first.$second;
            }
        };

        $compiled = $this->compile($twig);
        $rendered = $twig->render('template', ['attributes' => $attributes]);

        $this->assertStringContainsString(self::DIRECT_CALL, $compiled);
        $this->assertSame('ab', $rendered);
    }

    #[DataProvider('provideCallsLeftToTwig')]
    public function testACallThatCannotBeDirectIsLeftToTwig(string $template): void
    {
        $twig = $this->createTwig($template);

        $compiled = $this->compile($twig);

        $this->assertStringNotContainsString(self::DIRECT_CALL, $compiled);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideCallsLeftToTwig(): iterable
    {
        yield 'spread arguments' => ['{{ attributes.only(...names) }}'];
        yield 'another variable' => ["{{ other.has('id') }}"];
        yield 'unknown method' => ['{{ attributes.foo() }}'];
        yield 'property' => ['{{ attributes.count }}'];
        yield 'null-safe call' => ["{{ attributes?.has('id') }}"];
        yield 'defined test' => ["{{ attributes.has('id') is defined }}"];
        yield 'dynamic method' => ["{{ attribute(attributes, method, ['id']) }}"];
    }

    public function testAMethodCallIsLeftToTheSandbox(): void
    {
        $twig = $this->createTwig("{{ attributes.has('id') }}");
        $twig->addExtension(new SandboxExtension(new SecurityPolicy(), true));

        $compiled = $this->compile($twig);

        $this->assertStringNotContainsString(self::DIRECT_CALL, $compiled);
    }

    private function createTwig(string $template): Environment
    {
        $twig = new Environment(new ArrayLoader(['template' => $template]));
        $twig->addNodeVisitor(new ComponentAttributesNodeVisitor());

        return $twig;
    }

    private function compile(Environment $twig): string
    {
        $source = $twig->getLoader()->getSourceContext('template');

        return $twig->compileSource($source);
    }
}
