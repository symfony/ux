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

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\UX\Core\AssetMapper\AssetMapperHelper;
use Symfony\UX\Core\UXCoreBundle;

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
            ],
        ]);
    }
}
