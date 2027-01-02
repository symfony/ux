<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Core\Tests\Fixtures;

use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\Component\HttpKernel\Kernel;

final class TestKernel extends Kernel
{
    /**
     * @param list<BundleInterface> $enabledBundles
     */
    public function __construct(
        private readonly array $enabledBundles,
        private readonly string $projectDir,
    ) {
        parent::__construct('test', true);
    }

    public function registerBundles(): iterable
    {
        return $this->enabledBundles;
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
    }

    public function getProjectDir(): string
    {
        return $this->projectDir;
    }
}
