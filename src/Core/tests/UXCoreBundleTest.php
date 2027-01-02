<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Core\Tests;

use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\UX\Core\Tests\Fixtures\TestKernel;
use Symfony\UX\Core\Tests\Fixtures\UXExampleBundle;
use Symfony\UX\Core\UXCoreBundle;

final class UXCoreBundleTest extends TestCase
{
    private string $projectDir;

    protected function setUp(): void
    {
        $this->projectDir = sys_get_temp_dir().'/ux-core-kernel-'.bin2hex(random_bytes(6));
        new Filesystem()->mkdir($this->projectDir);
    }

    protected function tearDown(): void
    {
        new Filesystem()->remove($this->projectDir);
    }

    public function testBundleCanBeEnabledExplicitly(): void
    {
        $kernel = new TestKernel([new UXCoreBundle(), new UXExampleBundle()], $this->projectDir);

        $kernel->boot();

        self::assertSame(['UXCoreBundle', 'UXExampleBundle'], array_keys($kernel->getBundles()));
    }

    public function testBundleIsEnabledByTheBundlesRequiringIt(): void
    {
        if (!class_exists(RequiredBundle::class)) {
            self::markTestSkipped('The "RequiredBundle" attribute requires Symfony 8.1.');
        }

        $kernel = new TestKernel([new UXExampleBundle()], $this->projectDir);

        $kernel->boot();

        self::assertSame(['UXCoreBundle', 'UXExampleBundle'], array_keys($kernel->getBundles()));
    }

    public function testRequiringTheBundleIsIgnoredBeforeSymfony81(): void
    {
        if (class_exists(RequiredBundle::class)) {
            self::markTestSkipped('The "RequiredBundle" attribute is supported.');
        }

        $kernel = new TestKernel([new UXExampleBundle()], $this->projectDir);

        $kernel->boot();

        self::assertSame(['UXExampleBundle'], array_keys($kernel->getBundles()));
    }
}
