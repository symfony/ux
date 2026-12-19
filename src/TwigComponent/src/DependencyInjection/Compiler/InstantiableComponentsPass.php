<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\TwigComponent\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Finds the components the container creates with a bare "new", so that the factory can create them without it.
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class InstantiableComponentsPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('ux.twig_component.component_factory')) {
            return;
        }

        // The test container lets a test replace a component service with its own factory
        if ($container->has('test.service_container')) {
            return;
        }

        $factoryDefinition = $container->getDefinition('ux.twig_component.component_factory');
        $componentConfig = $factoryDefinition->getArgument(4);

        foreach ($componentConfig as $name => $config) {
            if ($this->isInstantiable($container, $config['service_id'], $config['class'])) {
                $componentConfig[$name]['instantiable_class'] = $config['class'];
            }
        }

        $factoryDefinition->setArgument(4, $componentConfig);
    }

    private function isInstantiable(ContainerBuilder $container, string $serviceId, string $class): bool
    {
        if (!$container->has($serviceId)) {
            return false;
        }

        $definition = $container->findDefinition($serviceId);
        $definitionClass = $container->getParameterBag()->resolveValue($definition->getClass());
        if (!\is_string($definitionClass) || $class !== ltrim($definitionClass, '\\')) {
            return false;
        }

        $isPlainObject = !$definition->isShared()
            && !$definition->isSynthetic()
            && !$definition->isAbstract()
            && !$definition->isLazy()
            && !$definition->isDeprecated()
            && !$definition->hasErrors()
            && null === $definition->getFactory()
            && null === $definition->getConfigurator()
            && null === $definition->getFile()
            && null === $definition->getDecoratedService();
        $isConfigured = $definition->getArguments() || $definition->getMethodCalls() || $definition->getProperties();
        if (!$isPlainObject || $isConfigured) {
            return false;
        }

        $reflectionClass = $container->getReflectionClass($class, false);
        if (null === $reflectionClass || !$reflectionClass->isInstantiable()) {
            return false;
        }

        return 0 === ($reflectionClass->getConstructor()?->getNumberOfRequiredParameters() ?? 0);
    }
}
