<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Stimulus\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\UX\Stimulus\UXStimulusBundle;

final class UXStimulusBundleTest extends TestCase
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
        self::assertSame(['@symfony/ux-stimulus'], array_values($paths));
        self::assertSame(\dirname(__DIR__).'/assets/dist', array_key_first($paths));
    }

    public function testPrependsAssetsPathWithLegacyFrameworkBundle(): void
    {
        $filesystem = new Filesystem();
        $directory = sys_get_temp_dir().'/stimulus-framework-'.bin2hex(random_bytes(6));
        $filesystem->dumpFile($directory.'/Resources/config/asset_mapper.php', '<?php');

        try {
            $config = $this->prepend(['FrameworkBundle' => ['path' => $directory]]);
        } finally {
            $filesystem->remove($directory);
        }

        self::assertSame(['@symfony/ux-stimulus'], array_values($config[0]['asset_mapper']['paths']));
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
        $container = new ContainerBuilder();
        $container->setParameter('kernel.environment', 'test');
        $container->setParameter('kernel.build_dir', sys_get_temp_dir().'/build');
        $container->setParameter('kernel.bundles_metadata', $bundles);
        new UXStimulusBundle()->getContainerExtension()->prepend($container);

        return $container->getExtensionConfig('framework');
    }
}
