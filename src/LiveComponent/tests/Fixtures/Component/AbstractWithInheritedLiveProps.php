<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\LiveComponent\Tests\Fixtures\Component;

use Symfony\UX\LiveComponent\Attribute\LiveProp;

abstract class AbstractWithInheritedLiveProps
{
    #[LiveProp(writable: true)]
    public string $query = '';

    #[LiveProp]
    private int $page = 1;
}
