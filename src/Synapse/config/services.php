<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Symfony\UX\Core\Package\UxPackageReader;
use Symfony\UX\StimulusBundle\Helper\StimulusHelper as LegacyStimulusHelper;
use Symfony\UX\Synapse\AssetMapper\AutoImportLocator;
use Symfony\UX\Synapse\AssetMapper\ControllersMapGenerator;
use Symfony\UX\Synapse\AssetMapper\StimulusLoaderJavaScriptCompiler;
use Symfony\UX\Synapse\Helper\StimulusHelper;
use Symfony\UX\Synapse\Twig\StimulusTwigExtension;
use Twig\Environment;

return static function (ContainerConfigurator $container): void {
    $container->services()
        ->set('ux_synapse.helper', StimulusHelper::class)
            ->args([
                service(Environment::class)->nullOnInvalid(),
            ])

        ->alias(StimulusHelper::class, 'ux_synapse.helper')
        // TODO Remove the next 2 aliases for Symfony UX 4
        ->alias(LegacyStimulusHelper::class, 'ux_synapse.helper')
        ->alias('stimulus.helper', 'ux_synapse.helper')

        ->set('ux_synapse.twig_extension', StimulusTwigExtension::class)
            ->args([
                service('ux_synapse.helper'),
            ])
            // Twig keeps the last function registered under a name, so a negative priority
            // makes these functions win over the ones of WebpackEncoreBundle 1.x.
            ->tag('twig.extension', ['priority' => -10])

        // TODO Remove this alias for Symfony UX 4
        ->alias('stimulus.twig_extension', 'ux_synapse.twig_extension')

        ->set('.ux_synapse.asset_mapper.ux_package_reader', UxPackageReader::class)
            ->args([
                param('kernel.project_dir'),
            ])

        ->set('.ux_synapse.asset_mapper.controllers_map_generator', ControllersMapGenerator::class)
            ->args([
                service('asset_mapper'),
                service('.ux_synapse.asset_mapper.ux_package_reader'),
                abstract_arg('controller paths'),
                abstract_arg('path to controllers.json'),
                service('.ux_synapse.asset_mapper.auto_import_locator'),
            ])

        ->set('.ux_synapse.asset_mapper.auto_import_locator', AutoImportLocator::class)
            ->args([
                service('asset_mapper.importmap.config_reader'),
                service('asset_mapper'),
            ])

        ->set('.ux_synapse.asset_mapper.loader_javascript_compiler', StimulusLoaderJavaScriptCompiler::class)
            ->args([
                service('.ux_synapse.asset_mapper.controllers_map_generator'),
                param('kernel.debug'),
            ])
            ->tag('asset_mapper.compiler', ['priority' => 100])
    ;
};
