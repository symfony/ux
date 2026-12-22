<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Dropzone;

use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use Symfony\UX\Core\UXCoreBundle;

/**
 * @author Titouan Galopin <galopintitouan@gmail.com>
 *
 * @final
 */
#[RequiredBundle(UXCoreBundle::class)]
class DropzoneBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
