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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\AssetMapper\MappedAsset;
use Symfony\UX\Toolkit\Preview\PreviewImportAliasCompiler;

final class PreviewImportAliasCompilerTest extends TestCase
{
    public static function provideSupportedAssets(): iterable
    {
        yield 'script of an aliasing kit' => ['@symfony/ux-toolkit/kits/flowbite-4/kit.js', true];
        yield 'controller of an aliasing kit' => ['@symfony/ux-toolkit/kits/flowbite-4/modal/assets/controllers/modal_controller.js', true];
        yield 'script of another kit' => ['@symfony/ux-toolkit/kits/flowbite-5/kit.js', false];
        yield 'generated entrypoint of an aliasing kit' => ['@symfony/ux-toolkit/preview/ux-toolkit-flowbite-4.js', false];
        yield 'application script' => ['app.js', false];
    }

    #[DataProvider('provideSupportedAssets')]
    public function testSupportsOnlyTheScriptsOfKitsWithAliases(string $logicalPath, bool $expected): void
    {
        $compiler = new PreviewImportAliasCompiler(['flowbite-4' => ['flowbite' => 'flowbite-4']]);

        $supported = $compiler->supports(new MappedAsset($logicalPath));

        $this->assertSame($expected, $supported);
    }

    public function testRewritesTheImportsOfAliasedPackages(): void
    {
        $compiler = new PreviewImportAliasCompiler(['flowbite-4' => ['flowbite' => 'flowbite-4']]);
        $asset = new MappedAsset('@symfony/ux-toolkit/kits/flowbite-4/kit.js');
        $content = <<<'JS'
            import 'flowbite';
            import { Modal } from "flowbite";
            import { Controller } from '@hotwired/stimulus';
            import { Datepicker } from 'flowbite/lib/esm/datepicker.js';
            const { Dropdown } = await import('flowbite');
            JS;

        $compiled = $compiler->compile($content, $asset, $this->createStub(AssetMapperInterface::class));

        $expected = <<<'JS'
            import 'flowbite-4';
            import { Modal } from "flowbite-4";
            import { Controller } from '@hotwired/stimulus';
            import { Datepicker } from 'flowbite/lib/esm/datepicker.js';
            const { Dropdown } = await import('flowbite-4');
            JS;
        $this->assertSame($expected, $compiled);
    }
}
