<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Synapse\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * @internal
 *
 * @author Ryan Weaver <ryan@symfonycasts.com>
 */
class RemoveAssetMapperServicesCompiler implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('asset_mapper')) {
            $container->removeDefinition('.ux_synapse.asset_mapper.controllers_map_generator');
            $container->removeDefinition('.ux_synapse.asset_mapper.auto_import_locator');
            $container->removeDefinition('.ux_synapse.asset_mapper.loader_javascript_compiler');
        }
    }
}
