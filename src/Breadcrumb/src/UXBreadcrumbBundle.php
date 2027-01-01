<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Breadcrumb;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * @phpstan-type BundleConfig array{
 *     translation_domain: string|null,
 *     theme: string,
 * }
 *
 * @author Romain Monteil <monteil.romain@gmail.com>
 */
final class UXBreadcrumbBundle extends AbstractBundle
{
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->registerForAutoconfiguration(RootCrumbProviderInterface::class)
            ->addTag('ux_breadcrumb.root_crumb_provider');
    }

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->addDefaultsIfNotSet()
            ->children()
                ->scalarNode('translation_domain')
                    ->defaultNull()
                    ->info("Translation domain for crumbs that declare none; null uses the translator's default")
                ->end()
                ->scalarNode('theme')
                    ->defaultValue('@UXBreadcrumb/theme/default.html.twig')
                    ->cannotBeEmpty()
                    ->info('Twig template used by ux_breadcrumb()')
                    ->validate()
                        ->ifTrue(static fn (mixed $value): bool => !\is_string($value) || '' === trim($value))
                        ->thenInvalid('The breadcrumb theme must be a non-empty Twig template name.')
                    ->end()
                ->end()
            ->end()
        ;
    }

    /**
     * @param BundleConfig $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import('../config/services.php');

        if ($builder->hasParameter('kernel.debug') && $builder->getParameter('kernel.debug')) {
            $container->import('../config/debug.php');

            // Routes change without a container rebuild in debug mode, so the route map must not outlive the request there, worker mode included.
            $builder->getDefinition('ux_breadcrumb.parent_crumb_collector')
                ->setArgument('$cache', null)
                ->addTag('kernel.reset', ['method' => 'reset']);
        }

        $builder->getDefinition('ux_breadcrumb.resolver')
            ->setArgument('$defaultTranslationDomain', $config['translation_domain']);

        /** @var array<string, string> $bundles */
        $bundles = $builder->hasParameter('kernel.bundles') ? $builder->getParameter('kernel.bundles') : [];
        if (\is_array($bundles) && isset($bundles['TwigBundle'])) {
            $container->import('../config/twig.php');
            $builder->getDefinition('ux_breadcrumb.renderer')
                ->setArgument('$defaultTheme', $config['theme']);
        }
    }
}
