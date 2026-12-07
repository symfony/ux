<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Toolkit\Tests\Dependency;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\UX\Toolkit\Dependency\ConstraintVersion;
use Symfony\UX\Toolkit\Dependency\ImportmapPackageDependency;

class ImportmapPackageDependencyTest extends TestCase
{
    public function testShouldBeInstantiable(): void
    {
        $dependency = new ImportmapPackageDependency('react');
        $this->assertSame('react', $dependency->package);
        $this->assertSame('Importmap package "react"', $dependency->toDebug());
        $this->assertSame('react', (string) $dependency);

        $dependency = new ImportmapPackageDependency('bootstrap/dist/css/bootstrap.min.css');
        $this->assertSame('bootstrap/dist/css/bootstrap.min.css', $dependency->package);
        $this->assertSame('Importmap package "bootstrap/dist/css/bootstrap.min.css"', $dependency->toDebug());
        $this->assertSame('bootstrap/dist/css/bootstrap.min.css', (string) $dependency);
    }

    public function testShouldAppendTheConstraintVersion(): void
    {
        $dependency = new ImportmapPackageDependency('flowbite/dist/flowbite.min.css', new ConstraintVersion('^4'));

        $this->assertSame('flowbite/dist/flowbite.min.css', $dependency->package);
        $this->assertSame('Importmap package "flowbite/dist/flowbite.min.css@^4"', $dependency->toDebug());
        $this->assertSame('flowbite/dist/flowbite.min.css@^4', (string) $dependency);
    }

    #[DataProvider('provideInvalidPackages')]
    public function testShouldRejectInvalidPackage(string $package): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new ImportmapPackageDependency($package);
    }

    public static function provideInvalidPackages(): iterable
    {
        yield ['react; id'];
        yield ['<fg=black>react</>'];
        yield ["react\r"];
    }
}
