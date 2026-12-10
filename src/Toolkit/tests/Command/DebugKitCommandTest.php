<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests\Command;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\UX\Toolkit\Tests\TestHelperTrait;
use Zenstruck\Console\Test\InteractsWithConsole;

class DebugKitCommandTest extends KernelTestCase
{
    use InteractsWithConsole;
    use TestHelperTrait;

    public function testShouldBeAbleToDebugShadcnKit(): void
    {
        $this->bootKernel();
        $this->consoleCommand(\sprintf('ux:toolkit:debug-kit %s', self::getLocalKitPath('shadcn')))
            ->execute()
            ->assertSuccessful()
            // Kit details
            ->assertOutputContains('Name       Shadcn')
            ->assertOutputContains('Homepage   https://ux.symfony.com/toolkit/kits/shadcn')
            ->assertOutputContains('License    MIT')
            // Components details
            ->assertOutputContains(implode(\PHP_EOL, [
                '+--------------+------------------------ Recipe: "avatar" ----------------------------------------+',
                '| File(s)      | templates/components/Avatar.html.twig                                            |',
                '|              | templates/components/Avatar/Badge.html.twig                                      |',
                '|              | templates/components/Avatar/Fallback.html.twig                                   |',
                '|              | templates/components/Avatar/Group.html.twig                                      |',
                '|              | templates/components/Avatar/GroupCount.html.twig                                 |',
                '|              | templates/components/Avatar/Image.html.twig                                      |',
                '| Dependencies | twig/html-extra:^3.24.0                                                          |',
                '|              | symfony/ux-twig-component:^3.5                                                   |',
                '|              | tales-from-a-dev/twig-tailwind-extra:^1.3.0                                      |',
                '+--------------+----------------------------------------------------------------------------------+',
            ]))
            ->assertOutputContains(implode(\PHP_EOL, [
                '+--------------+------------------------- Recipe: "table" ----------------------------------------+',
                '| File(s)      | templates/components/Table.html.twig                                             |',
                '|              | templates/components/Table/Body.html.twig                                        |',
                '|              | templates/components/Table/Caption.html.twig                                     |',
                '|              | templates/components/Table/Cell.html.twig                                        |',
                '|              | templates/components/Table/Footer.html.twig                                      |',
                '|              | templates/components/Table/Head.html.twig                                        |',
                '|              | templates/components/Table/Header.html.twig                                      |',
                '|              | templates/components/Table/Row.html.twig                                         |',
                '| Dependencies | twig/html-extra:^3.24.0                                                          |',
                '|              | symfony/ux-twig-component:^3.5                                                   |',
                '|              | tales-from-a-dev/twig-tailwind-extra:^1.3.0                                      |',
                '+--------------+----------------------------------------------------------------------------------+',
            ]));
    }

    public function testShouldBeAbleToDebugFixtureKitWithManyDependencies(): void
    {
        $this->bootKernel();
        $this->consoleCommand(\sprintf('ux:toolkit:debug-kit %s', self::getFixtureKitPath('with-many-dependencies')))
            ->execute()
            ->assertSuccessful()
            // Kit details
            ->assertOutputContains('Name       With many dependencies')
            ->assertOutputContains('Homepage   https://ux.symfony.com')
            ->assertOutputContains('License    MIT')
            // Components details
            ->assertOutputContains(implode(\PHP_EOL, [
                '+--------------+------------------------- Recipe: "alert" ----------------------------------------+',
                '| File(s)      | N/A                                                                              |',
                '| Dependencies | button                                                                           |',
                '|              | twig/html-extra:^3.12.0                                                          |',
                '|              | tales-from-a-dev/twig-tailwind-extra:^1.0.0                                      |',
                '|              | tailwindcss@^4.0.0                                                               |',
                '|              | @tailwindplus/elements@1                                                         |',
                '|              | @hotwired/stimulus                                                               |',
                '+--------------+----------------------------------------------------------------------------------+',
            ]))
            ->assertOutputContains(implode(\PHP_EOL, [
                '+--------------+------------------------ Recipe: "button" ----------------------------------------+',
                '| File(s)      | N/A                                                                              |',
                '| Dependencies | twig/html-extra:^3.12.0                                                          |',
                '|              | another/php-package:^2.0                                                         |',
                '|              | another-npm-package@^1.0.0                                                       |',
                '|              | another-importmap-package                                                        |',
                '+--------------+----------------------------------------------------------------------------------+',
            ]));
    }

    public function testShouldPrintTheStringsOfAKitLiterally(): void
    {
        if ('\\' === \DIRECTORY_SEPARATOR) {
            $this->markTestSkipped('Windows does not allow "<" and ">" in file names.');
        }

        $this->bootKernel();
        $filesystem = new Filesystem();
        $kitPath = $filesystem->tempnam(sys_get_temp_dir(), 'ux_toolkit_test_');
        $filesystem->remove($kitPath);

        try {
            $filesystem->dumpFile($kitPath.'/manifest.json', json_encode(['name' => 'kit', 'description' => 'Kit', 'license' => '<comment>MIT</comment>', 'homepage' => 'https://ux.symfony.com/'], \JSON_THROW_ON_ERROR));
            $filesystem->dumpFile($kitPath.'/<info>notice/manifest.json', json_encode(['type' => 'component', 'name' => 'Notice', 'copy-files' => ['ui/' => 'templates/components/']], \JSON_THROW_ON_ERROR));
            $filesystem->dumpFile($kitPath.'/<info>notice/ui/<comment>Notice.html.twig', "<div>Notice</div>\n");

            $this->consoleCommand(\sprintf('ux:toolkit:debug-kit %s', $kitPath))
                ->execute()
                ->assertSuccessful()
                ->assertOutputContains('License    <comment>MIT</comment>')
                ->assertOutputContains('Recipe: "<info>notice"')
                ->assertOutputContains('ui/<comment>Notice.html.twig')
            ;
        } finally {
            $filesystem->remove($kitPath);
        }
    }
}
