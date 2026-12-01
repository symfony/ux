<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Icons\Tests\Integration\Command;

use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Console\Test\InteractsWithConsole;

/**
 * @author Kevin Bond <kevinbond@gmail.com>
 */
final class WarmCacheCommandTest extends KernelTestCase
{
    use InteractsWithConsole;

    #[Group('network')]
    public function testCanWarmCache(): void
    {
        $this->executeConsoleCommand('ux:icons:warm-cache -v')
            ->assertSuccessful()
            ->assertOutputContains('Warming the icon cache...')
            ->assertOutputContains('Warmed icon user.')
            ->assertOutputContains('Warmed icon sub:check.')
            ->assertOutputContains('Warmed icon iconamoon:3d-duotone.')
            ->assertOutputContains('Warmed icon flag:eu-4x3.')
            // provided by InMemoryIconFinder, not found in any template
            ->assertOutputContains('Warmed icon lucide:mail.')
            ->assertOutputContains('Icon cache warmed.')
        ;
    }
}
