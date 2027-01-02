<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Synapse\Tests\AssetMapper;

use PHPUnit\Framework\TestCase;
use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\AssetMapper\MappedAsset;
use Symfony\UX\Synapse\AssetMapper\ControllersMapGenerator;
use Symfony\UX\Synapse\AssetMapper\MappedControllerAsset;
use Symfony\UX\Synapse\AssetMapper\StimulusLoaderJavaScriptCompiler;

class StimulusLoaderJavaScriptCompilerTest extends TestCase
{
    public function testCompileDynamicallyAddsContents(): void
    {
        $controllerMapGenerator = $this->createMock(ControllersMapGenerator::class);
        $controllerMapGenerator->expects($this->once())
            ->method('getControllersMap')
            ->willReturn([
                'foo' => new MappedControllerAsset(
                    $this->createAsset('/assets/controllers/foo-controller.js'),
                    false,
                ),
                'bar' => new MappedControllerAsset(
                    $this->createAsset('/assets/controllers/bar-controller.js'),
                    true,
                ),
                'in-root' => new MappedControllerAsset(
                    $this->createAsset('/assets/in-root_controller.js'),
                    false,
                ),
                'deeper-package' => new MappedControllerAsset(
                    $this->createAsset('/assets/some-vendor/fake-package/deeper-package-controller.js'),
                    true,
                ),
            ]);

        $compiler = new StimulusLoaderJavaScriptCompiler(
            $controllerMapGenerator,
            true,
        );
        $loaderAsset = $this->createAsset('/assets/symfony/ux-synapse/loader.js');
        $startingContents = file_get_contents(__DIR__.'/../../assets/dist/loader.js');

        $compiledContents = $compiler->compile($startingContents, $loaderAsset, $this->createStub(AssetMapperInterface::class));
        $this->assertStringContainsString(
            'import controller_0 from "../../controllers/foo-controller.js";',
            $compiledContents,
        );
        $this->assertStringContainsString(
            'import controller_1 from "../../in-root_controller.js";',
            $compiledContents,
        );
        $this->assertStringContainsString(
            'export const eagerControllers = {"foo": controller_0, "in-root": controller_1};',
            $compiledContents,
        );

        $this->assertStringContainsString(
            'export const lazyControllers = {"bar": () => import("../../controllers/bar-controller.js"), "deeper-package": () => import("../../some-vendor/fake-package/deeper-package-controller.js")};',
            $compiledContents,
        );

        // all 4 controllers should be dependencies
        $this->assertCount(4, $loaderAsset->getDependencies());
    }

    public function testDebugModeIsSetCorrectly(): void
    {
        $controllerMapGenerator = $this->createStub(ControllersMapGenerator::class);
        $controllerMapGenerator
            ->method('getControllersMap')
            ->willReturn([]);

        $loaderAsset = $this->createAsset('/assets/symfony/ux-synapse/loader.js');
        $startingContents = file_get_contents(__DIR__.'/../../assets/dist/loader.js');

        $compiler = new StimulusLoaderJavaScriptCompiler(
            $controllerMapGenerator,
            isDebug: true,
        );
        $compiledContents = $compiler->compile($startingContents, $loaderAsset, $this->createStub(AssetMapperInterface::class));
        $this->assertStringContainsString(
            'const isApplicationDebug = true;',
            $compiledContents,
        );

        $compiler = new StimulusLoaderJavaScriptCompiler(
            $controllerMapGenerator,
            isDebug: false,
        );
        $compiledContents = $compiler->compile($startingContents, $loaderAsset, $this->createStub(AssetMapperInterface::class));
        $this->assertStringContainsString(
            'const isApplicationDebug = false;',
            $compiledContents,
        );
    }

    public function testDependsOnControllersJsonAndControllerPaths(): void
    {
        $controllersMapGenerator = $this->createStub(ControllersMapGenerator::class);
        $controllersMapGenerator->method('getControllersMap')->willReturn([]);
        $controllersMapGenerator->method('getControllersJsonPath')->willReturn('/app/assets/controllers.json');
        $controllersMapGenerator->method('getControllerPaths')->willReturn(['/app/assets/controllers', '/app/assets/more-controllers']);
        $compiler = new StimulusLoaderJavaScriptCompiler($controllersMapGenerator, true);
        $asset = $this->createAsset('/assets/symfony/ux-synapse/controllers.js');

        $compiler->compile('', $asset, $this->createStub(AssetMapperInterface::class));

        $this->assertSame([
            '/app/assets/controllers.json',
            '/app/assets/controllers',
            '/app/assets/more-controllers',
        ], $asset->getFileDependencies());
    }

    private function createAsset(string $publicPath): MappedAsset
    {
        $asset = new MappedAsset(basename($publicPath), '/path/to/project/'.$publicPath, publicPathWithoutDigest: $publicPath);

        return $asset;
    }
}
