<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Synapse\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\UX\Synapse\UXSynapseBundle;

final class UXSynapseBundleTest extends TestCase
{
    public function testPrependsAssetsPathWithAssetMapperBundle(): void
    {
        $bundles = [
            'FrameworkBundle' => ['path' => __DIR__],
            'AssetMapperBundle' => ['path' => __DIR__],
        ];

        $config = $this->prepend($bundles);

        self::assertCount(1, $config);
        $paths = $config[0]['asset_mapper']['paths'];
        self::assertSame(['@symfony/ux-synapse'], array_values($paths));
        self::assertSame(\dirname(__DIR__).'/assets/dist', array_key_first($paths));
    }

    public function testPrependsAssetsPathWithLegacyFrameworkBundle(): void
    {
        $filesystem = new Filesystem();
        $directory = sys_get_temp_dir().'/synapse-framework-'.bin2hex(random_bytes(6));
        $filesystem->dumpFile($directory.'/Resources/config/asset_mapper.php', '<?php');

        try {
            $config = $this->prepend(['FrameworkBundle' => ['path' => $directory]]);
        } finally {
            $filesystem->remove($directory);
        }

        self::assertSame(['@symfony/ux-synapse'], array_values($config[0]['asset_mapper']['paths']));
    }

    public function testExcludesGeneratedFilesFromAssetMapper(): void
    {
        $bundles = [
            'FrameworkBundle' => ['path' => __DIR__],
            'AssetMapperBundle' => ['path' => __DIR__],
        ];

        $config = $this->prepend($bundles);

        self::assertSame(['*.d.ts', '*/controllers.json'], $config[0]['asset_mapper']['excluded_patterns']);
    }

    public function testDefaultConfiguration(): void
    {
        $container = $this->createContainer([]);

        new UXSynapseBundle()->getContainerExtension()->load([], $container);

        $arguments = $container->getDefinition('.ux_synapse.asset_mapper.controllers_map_generator')->getArguments();
        self::assertSame(['%kernel.project_dir%/assets/controllers'], $arguments[2]);
        self::assertSame('%kernel.project_dir%/assets/controllers.json', $arguments[3]);
    }

    public function testRendersStimulusAttributesWithoutAssetMapper(): void
    {
        $kernel = new StimulusIntegrationTestKernel();
        $kernel->boot();
        $twig = $kernel->getContainer()->get('test.service_container')->get('twig');

        $html = $twig->createTemplate("{{ stimulus_controller('hello') }}")->render();

        self::assertFalse($kernel->getContainer()->has('asset_mapper'));
        self::assertSame('data-controller="hello"', $html);
    }

    /**
     * @param array<string, array{path: string}> $bundles
     */
    #[DataProvider('provideUnavailableAssetMapper')]
    public function testDoesNotPrependWithoutAssetMapper(array $bundles): void
    {
        $config = $this->prepend($bundles);

        self::assertSame([], $config);
    }

    /**
     * @return iterable<string, array{array<string, array{path: string}>}>
     */
    public static function provideUnavailableAssetMapper(): iterable
    {
        yield 'no framework bundle' => [[]];
        yield 'no asset mapper configuration' => [['FrameworkBundle' => ['path' => __DIR__]]];
    }

    /**
     * @param array<string, array{path: string}> $bundles
     *
     * @return array<array<string, mixed>>
     */
    private function prepend(array $bundles): array
    {
        $container = $this->createContainer($bundles);
        new UXSynapseBundle()->getContainerExtension()->prepend($container);

        return $container->getExtensionConfig('framework');
    }

    /**
     * @param array<string, array{path: string}> $bundles
     */
    private function createContainer(array $bundles): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.environment', 'test');
        $container->setParameter('kernel.build_dir', sys_get_temp_dir().'/build');
        $container->setParameter('kernel.bundles_metadata', $bundles);

        return $container;
    }
}
