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

use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;
use Symfony\UX\Core\UXCoreBundle;

#[RequiredBundle(UXCoreBundle::class)]
final class UXExampleBundle extends AbstractBundle
{
}
