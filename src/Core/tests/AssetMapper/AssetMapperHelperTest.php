<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Core\Tests\AssetMapper;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\UX\Core\AssetMapper\AssetMapperHelper;

final class AssetMapperHelperTest extends TestCase
{
    public function testIsAvailableWithAssetMapperBundle(): void
    {
        $container = $this->createContainer([
            'FrameworkBundle' => ['path' => __DIR__],
            'AssetMapperBundle' => ['path' => __DIR__],
        ]);

        $isAvailable = AssetMapperHelper::isAvailable($container);

        self::assertTrue($isAvailable);
    }

    public function testIsAvailableWithLegacyFrameworkBundle(): void
    {
        $filesystem = new Filesystem();
        $directory = sys_get_temp_dir().'/ux-core-framework-'.bin2hex(random_bytes(6));
        $filesystem->dumpFile($directory.'/Resources/config/asset_mapper.php', '<?php');
        $container = $this->createContainer(['FrameworkBundle' => ['path' => $directory]]);

        try {
            $isAvailable = AssetMapperHelper::isAvailable($container);
        } finally {
            $filesystem->remove($directory);
        }

        self::assertTrue($isAvailable);
    }

    /**
     * @param array<string, array{path: string}> $bundles
     */
    #[DataProvider('provideUnavailableAssetMapper')]
    public function testIsNotAvailable(array $bundles): void
    {
        $container = $this->createContainer($bundles);

        $isAvailable = AssetMapperHelper::isAvailable($container);

        self::assertFalse($isAvailable);
    }

    /**
     * @return iterable<string, array{array<string, array{path: string}>}>
     */
    public static function provideUnavailableAssetMapper(): iterable
    {
        yield 'no bundle' => [[]];
        yield 'no FrameworkBundle' => [['AssetMapperBundle' => ['path' => __DIR__]]];
        yield 'no asset mapper configuration' => [['FrameworkBundle' => ['path' => __DIR__]]];
    }

    /**
     * @param array<string, array{path: string}> $bundles
     */
    private function createContainer(array $bundles): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.bundles_metadata', $bundles);

        return $container;
    }
}
