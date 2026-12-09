<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests\Preview;

use PHPUnit\Framework\TestCase;
use Symfony\Component\AssetMapper\ImportMap\ImportMapConfigReader;
use Symfony\Component\AssetMapper\ImportMap\RemotePackageStorage;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Path;
use Symfony\UX\Toolkit\Kit\Kit;
use Symfony\UX\Toolkit\Kit\KitFactory;
use Symfony\UX\Toolkit\Kit\KitSynchronizer;
use Symfony\UX\Toolkit\Preview\PreviewAssetsGenerator;
use Symfony\UX\Toolkit\Recipe\RecipeSynchronizer;
use Symfony\UX\Toolkit\Tests\TestHelperTrait;

final class PreviewAssetsGeneratorTest extends TestCase
{
    use TestHelperTrait;

    private Filesystem $filesystem;
    private string $workDir;

    protected function setUp(): void
    {
        $this->filesystem = new Filesystem();
        $this->workDir = $this->filesystem->tempnam(sys_get_temp_dir(), 'ux_toolkit_preview_');
        $this->filesystem->remove($this->workDir);
        $this->filesystem->mkdir($this->workDir);
        $this->workDir = Path::canonicalize($this->workDir);
    }

    protected function tearDown(): void
    {
        $this->filesystem->remove($this->workDir);
    }

    public function testGeneratesTailwindEntryFromImportmapDependencies(): void
    {
        $kit = $this->copyFixtureKit('preview');

        $this->createGenerator()->generate('preview', $kit, $this->workDir.'/output');

        $expected = <<<CSS
            @layer theme, base, components, utilities;
            @import "tailwindcss/theme.css" layer(theme);
            @import "tailwindcss/preflight.css" layer(base);
            @import "/project/assets/vendor/tw-animate-css/dist/tw-animate.css";
            @import "/project/assets/vendor/widget-lib/dist/widget.css";
            @import "tailwindcss/utilities.css" layer(utilities);
            @import "{$this->workDir}/kits/preview/kit.css";
            @source "/project/assets/vendor/flowbite";
            @source "{$this->workDir}/kits/preview";

            CSS;
        $this->assertSame($expected, file_get_contents($this->workDir.'/output/ux-toolkit-preview.css'));
    }

    public function testGeneratesJavaScriptEntrypointRegisteringControllersInPathOrder(): void
    {
        $kit = $this->copyFixtureKit('preview');

        $this->createGenerator()->generate('preview', $kit, $this->workDir.'/output');

        $expected = <<<'JS'
            import "./ux-toolkit-preview.css";
            import "../kits/preview/kit.js";
            import { Application } from "@hotwired/stimulus";
            import controller0 from "../kits/preview/other/assets/controllers/widget_controller.js";
            import controller1 from "../kits/preview/widget/assets/controllers/date_picker_controller.js";
            import controller2 from "../kits/preview/widget/assets/controllers/widget_controller.js";

            const app = Application.start();
            app.register("widget", controller0);
            app.register("date-picker", controller1);
            app.register("widget", controller2);

            JS;
        $this->assertSame($expected, file_get_contents($this->workDir.'/output/ux-toolkit-preview.js'));
    }

    public function testKitWithoutStylesheetImportsItsCssPackagesFromItsEntrypoint(): void
    {
        $kit = $this->copyFixtureKit('preview-plain');

        $files = $this->createGenerator()->generate('preview-plain', $kit, $this->workDir.'/output');

        $expected = <<<'JS'
            import "bootstrap/dist/css/bootstrap.min.css";
            import { Application } from "@hotwired/stimulus";

            const app = Application.start();

            JS;
        $this->assertSame($expected, file_get_contents($this->workDir.'/output/ux-toolkit-preview-plain.js'));
        $this->assertSame([$this->workDir.'/output/ux-toolkit-preview-plain.js'], $files);
    }

    public function testNamesTheGeneratedFilesAfterTheGivenKitName(): void
    {
        $kit = $this->copyFixtureKit('preview');

        $files = $this->createGenerator()->generate('acme', $kit, $this->workDir.'/output');

        $this->assertSame([$this->workDir.'/output/ux-toolkit-acme.js', $this->workDir.'/output/ux-toolkit-acme.css'], $files);
    }

    public function testDoesNotRewriteUnchangedFiles(): void
    {
        $kit = $this->copyFixtureKit('preview');
        $generator = $this->createGenerator();
        $generator->generate('preview', $kit, $this->workDir.'/output');
        touch($this->workDir.'/output/ux-toolkit-preview.js', 1000000000);

        $generator->generate('preview', $kit, $this->workDir.'/output');

        clearstatcache();
        $this->assertSame(1000000000, filemtime($this->workDir.'/output/ux-toolkit-preview.js'));
    }

    public function testGeneratesEvenWhenImportmapPackagesAreNotDownloadedYet(): void
    {
        $kit = $this->copyFixtureKit('preview');
        $remotePackageStorage = new RemotePackageStorage($this->workDir.'/missing-vendor');
        $generator = new PreviewAssetsGenerator($remotePackageStorage, $this->filesystem, new ImportMapConfigReader($this->workDir.'/importmap.php', $remotePackageStorage));

        $generator->generate('preview', $kit, $this->workDir.'/output');

        $this->assertFileExists($this->workDir.'/output/ux-toolkit-preview.css');
    }

    public function testReadsTheFilesOfTheImportmapEntriesAliasingThePackagesOfTheKit(): void
    {
        $kit = $this->copyFixtureKit('preview');
        $this->dumpImportMap([
            'flowbite-4' => ['version' => '4.0.2', 'package_specifier' => 'flowbite/lib/esm/index.js'],
            'widget-lib-legacy.css' => ['path' => './assets/legacy/widget.css', 'type' => 'css'],
        ]);
        $generator = $this->createGenerator(['preview' => ['flowbite' => 'flowbite-4', 'widget-lib/dist/widget.css' => 'widget-lib-legacy.css']]);

        $generator->generate('preview', $kit, $this->workDir.'/output');

        $expected = <<<CSS
            @layer theme, base, components, utilities;
            @import "tailwindcss/theme.css" layer(theme);
            @import "tailwindcss/preflight.css" layer(base);
            @import "/project/assets/vendor/tw-animate-css/dist/tw-animate.css";
            @import "{$this->workDir}/assets/legacy/widget.css";
            @import "tailwindcss/utilities.css" layer(utilities);
            @import "{$this->workDir}/kits/preview/kit.css";
            @source "/project/assets/vendor/flowbite/lib/esm";
            @source "{$this->workDir}/kits/preview";

            CSS;
        $this->assertSame($expected, file_get_contents($this->workDir.'/output/ux-toolkit-preview.css'));
    }

    public function testIgnoresTheAliasesOfOtherKits(): void
    {
        $kit = $this->copyFixtureKit('preview');
        $generator = $this->createGenerator(['acme' => ['flowbite' => 'flowbite-4']]);

        $generator->generate('preview', $kit, $this->workDir.'/output');

        $this->assertStringContainsString('@source "/project/assets/vendor/flowbite";', file_get_contents($this->workDir.'/output/ux-toolkit-preview.css'));
    }

    public function testKitWithoutStylesheetImportsTheImportmapEntriesAliasingItsCssPackages(): void
    {
        $kit = $this->copyFixtureKit('preview-plain');
        $generator = $this->createGenerator(['preview-plain' => ['bootstrap/dist/css/bootstrap.min.css' => 'bootstrap-4.css']]);

        $generator->generate('preview-plain', $kit, $this->workDir.'/output');

        $this->assertStringStartsWith("import \"bootstrap-4.css\";\n", file_get_contents($this->workDir.'/output/ux-toolkit-preview-plain.js'));
    }

    public function testRejectsAnAliasMissingFromTheImportmap(): void
    {
        $kit = $this->copyFixtureKit('preview');
        $generator = $this->createGenerator(['preview' => ['flowbite' => 'flowbite-4']]);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('Cannot preview the kit "preview" with the importmap entry "flowbite-4" in place of "flowbite": the importmap has no such entry.');

        $generator->generate('preview', $kit, $this->workDir.'/output');
    }

    /**
     * @param array<string, array<string, string>> $importMapAliases
     */
    private function createGenerator(array $importMapAliases = []): PreviewAssetsGenerator
    {
        $remotePackageStorage = new RemotePackageStorage('/project/assets/vendor');

        return new PreviewAssetsGenerator($remotePackageStorage, $this->filesystem, new ImportMapConfigReader($this->workDir.'/importmap.php', $remotePackageStorage), $importMapAliases);
    }

    /**
     * @param array<string, array<string, string>> $entries
     */
    private function dumpImportMap(array $entries): void
    {
        $this->filesystem->dumpFile($this->workDir.'/importmap.php', '<?php return '.var_export($entries, true).';');
    }

    private function copyFixtureKit(string $kitName): Kit
    {
        $kitDir = $this->workDir.'/kits/'.$kitName;
        $this->filesystem->mirror(self::getFixtureKitPath($kitName), $kitDir);
        $kitFactory = new KitFactory($this->filesystem, new KitSynchronizer($this->filesystem, new RecipeSynchronizer()));

        return $kitFactory->createKitFromAbsolutePath($kitDir);
    }
}
