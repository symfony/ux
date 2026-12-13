<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent\Tests\Unit\DependencyInjection\Compiler;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\UX\TwigComponent\ComponentFactory;
use Symfony\UX\TwigComponent\DependencyInjection\Compiler\InstantiableComponentsPass;

final class InstantiableComponentsPassTest extends TestCase
{
    public function testAComponentTheContainerCreatesWithABareNewIsInstantiable(): void
    {
        $container = $this->createContainer(new Definition(PlainComponent::class));

        new InstantiableComponentsPass()->process($container);

        $this->assertSame(PlainComponent::class, $this->getComponentConfig($container)['instantiable_class'] ?? null);
    }

    public function testAComponentWithOptionalConstructorParametersIsInstantiable(): void
    {
        $container = $this->createContainer(new Definition(ComponentWithOptionalDependency::class));

        new InstantiableComponentsPass()->process($container);

        $this->assertSame(ComponentWithOptionalDependency::class, $this->getComponentConfig($container)['instantiable_class'] ?? null);
    }

    #[DataProvider('provideDefinitionsTheContainerMustCreate')]
    public function testAComponentTheContainerDoesMoreForIsNotInstantiable(Definition $definition): void
    {
        $container = $this->createContainer($definition);

        new InstantiableComponentsPass()->process($container);

        $this->assertArrayNotHasKey('instantiable_class', $this->getComponentConfig($container));
    }

    /**
     * @return iterable<string, array{Definition}>
     */
    public static function provideDefinitionsTheContainerMustCreate(): iterable
    {
        yield 'arguments' => [new Definition(ComponentWithOptionalDependency::class, [new Reference('logger')])];
        yield 'method call' => [new Definition(PlainComponent::class)->addMethodCall('setLogger', [new Reference('logger')])];
        yield 'property' => [new Definition(PlainComponent::class)->setProperty('title', 'Hello')];
        yield 'factory' => [new Definition(PlainComponent::class)->setFactory([PlainComponent::class, 'create'])];
        yield 'configurator' => [new Definition(PlainComponent::class)->setConfigurator([new Reference('configurator'), 'configure'])];
        yield 'lazy' => [new Definition(PlainComponent::class)->setLazy(true)];
        yield 'deprecated' => [new Definition(PlainComponent::class)->setDeprecated('acme/components', '1.0', 'The "%service_id%" service is deprecated.')];
        yield 'file' => [new Definition(PlainComponent::class)->setFile('component.php')];
        yield 'required constructor parameter' => [new Definition(ComponentWithRequiredDependency::class)];
        yield 'private constructor' => [new Definition(ComponentWithPrivateConstructor::class)];
    }

    public function testASharedComponentIsNotInstantiable(): void
    {
        $container = $this->createContainer(new Definition(PlainComponent::class));
        $container->getDefinition('plain_component')->setShared(true);

        new InstantiableComponentsPass()->process($container);

        $this->assertArrayNotHasKey('instantiable_class', $this->getComponentConfig($container));
    }

    public function testAComponentWhoseServiceHasAnotherClassIsNotInstantiable(): void
    {
        $container = $this->createContainer(new Definition(DecoratingComponent::class), PlainComponent::class);

        new InstantiableComponentsPass()->process($container);

        $this->assertArrayNotHasKey('instantiable_class', $this->getComponentConfig($container));
    }

    public function testNoComponentIsInstantiableWithTheTestContainer(): void
    {
        $container = $this->createContainer(new Definition(PlainComponent::class));
        $container->register('test.service_container', \stdClass::class);

        new InstantiableComponentsPass()->process($container);

        $this->assertArrayNotHasKey('instantiable_class', $this->getComponentConfig($container));
    }

    /**
     * @param class-string|null $componentClass The class the component was registered with, the one of the definition by default
     */
    private function createContainer(Definition $componentDefinition, ?string $componentClass = null): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $componentClass ??= $componentDefinition->getClass();
        $container->setDefinition('plain_component', $componentDefinition->setShared(false));
        $container->register('ux.twig_component.component_factory', ComponentFactory::class)
            ->setArguments([null, null, null, null, [
                'Plain' => ['key' => 'Plain', 'service_id' => 'plain_component', 'class' => $componentClass, 'template' => 'plain.html.twig'],
            ]]);

        return $container;
    }

    /**
     * @return array<string, mixed>
     */
    private function getComponentConfig(ContainerBuilder $container): array
    {
        return $container->getDefinition('ux.twig_component.component_factory')->getArgument(4)['Plain'];
    }
}

class PlainComponent
{
    public string $title = '';
}

final class DecoratingComponent extends PlainComponent
{
}

final class ComponentWithOptionalDependency
{
    public function __construct(public ?object $logger = null)
    {
    }
}

final class ComponentWithRequiredDependency
{
    public function __construct(public object $logger)
    {
    }
}

final class ComponentWithPrivateConstructor
{
    private function __construct()
    {
    }
}
