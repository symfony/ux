<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Synapse\Tests\fixtures;

use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\Component\HttpKernel\Kernel;

final class ReplacementTestKernel extends Kernel implements CompilerPassInterface
{
    use MicroKernelTrait;

    private readonly string $directory;

    /**
     * @param list<class-string<BundleInterface>> $testedBundles
     * @param array<string, array<string, mixed>> $extensionConfigs
     */
    public function __construct(
        private readonly array $testedBundles,
        private readonly array $extensionConfigs = [],
    ) {
        parent::__construct('test', true);

        $this->directory = sys_get_temp_dir().'/sf_ux_synapse_replacement_'.bin2hex(random_bytes(6));
    }

    public function registerBundles(): iterable
    {
        foreach ([FrameworkBundle::class, TwigBundle::class, ...$this->testedBundles] as $bundle) {
            yield new $bundle();
        }
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return $this->directory.'/cache';
    }

    public function getLogDir(): string
    {
        return $this->directory.'/logs';
    }

    public function removeDirectory(): void
    {
        new Filesystem()->remove($this->directory);
    }

    public function process(ContainerBuilder $container): void
    {
        $arguments = $container->getDefinition('.ux_synapse.asset_mapper.controllers_map_generator')->getArguments();
        $container->setParameter('test.controller_paths', $arguments[2]);
        $container->setParameter('test.controllers_json', $arguments[3]);
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'foo',
            'test' => true,
            'http_method_override' => false,
            'asset_mapper' => ['paths' => ['assets' => '']],
        ]);

        foreach ($this->extensionConfigs as $extension => $config) {
            $container->extension($extension, $config);
        }

        $container->services()
            ->set(LegacyStimulusHelperConsumer::class)
                ->autowire()
                ->public()
        ;
    }
}
