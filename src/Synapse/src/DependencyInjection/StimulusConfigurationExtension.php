<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Synapse\DependencyInjection;

use Symfony\Component\Config\Definition\ConfigurableInterface;
use Symfony\Component\Config\Definition\Configuration;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;

/**
 * Forwards the "stimulus" configuration of StimulusBundle to "ux_synapse".
 *
 * TODO Remove this class for Symfony UX 4
 *
 * @author Hugo Alliaume <hugo@alliau.me>
 *
 * @internal
 */
final class StimulusConfigurationExtension extends Extension implements PrependExtensionInterface
{
    public function __construct(
        private readonly ConfigurableInterface $configurable,
    ) {
    }

    public function getAlias(): string
    {
        return 'stimulus';
    }

    public function getConfiguration(array $config, ContainerBuilder $container): ConfigurationInterface
    {
        return new Configuration($this->configurable, $container, $this->getAlias());
    }

    public function prepend(ContainerBuilder $container): void
    {
        foreach (array_reverse($container->getExtensionConfig('stimulus')) as $config) {
            $container->prependExtensionConfig('ux_synapse', $config);
        }
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
    }
}
