<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Core;

use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * @author Hugo Alliaume <hugo@alliau.me>
 */
final class UXCoreBundle extends AbstractBundle
{
    protected string $extensionAlias = 'ux_core';
}
