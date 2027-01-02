<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Synapse;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\UX\Core\AssetMapper\AssetMapperHelper;
use Symfony\UX\Core\UXCoreBundle;
use Symfony\UX\Synapse\DependencyInjection\Compiler\RemoveAssetMapperServicesCompiler;
use Symfony\UX\Synapse\DependencyInjection\StimulusConfigurationExtension;

/**
 * @author Hugo Alliaume <hugo@alliau.me>
 */
#[RequiredBundle(UXCoreBundle::class)]
final class UXSynapseBundle extends AbstractBundle
{
    protected string $extensionAlias = 'ux_synapse';

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function build(ContainerBuilder $container): void
    {
        // TODO Remove this extension for Symfony UX 4
        // Registered here, after the extensions of all the bundles, to see the configuration that they prepend
        $container->registerExtension(new StimulusConfigurationExtension($this));
        $container->addCompilerPass(new RemoveAssetMapperServicesCompiler());
    }

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->arrayNode('controller_paths')
                    ->info('The directories holding the controllers of the application, used with AssetMapper only.')
                    ->defaultValue(['%kernel.project_dir%/assets/controllers'])
                    ->scalarPrototype()->end()
                ->end()
                ->scalarNode('controllers_json')
                    ->info('The path to the "controllers.json" file, used with AssetMapper only.')
                    ->defaultValue('%kernel.project_dir%/assets/controllers.json')
                ->end()
            ->end()
        ;
    }

    public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        if (!AssetMapperHelper::isAvailable($builder)) {
            return;
        }

        $builder->prependExtensionConfig('framework', [
            'asset_mapper' => [
                'paths' => [
                    $this->getPath().'/assets/dist' => '@symfony/ux-synapse',
                ],
                'excluded_patterns' => [
                    '*.d.ts',
                    '*/controllers.json',
                ],
            ],
        ]);
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->import('../config/services.php');

        $builder->getDefinition('.ux_synapse.asset_mapper.controllers_map_generator')
            ->replaceArgument(2, $config['controller_paths'])
            ->replaceArgument(3, $config['controllers_json'])
        ;
    }
}

// TODO Remove this alias for Symfony UX 4
class_alias(UXSynapseBundle::class, \Symfony\UX\StimulusBundle\StimulusBundle::class);
