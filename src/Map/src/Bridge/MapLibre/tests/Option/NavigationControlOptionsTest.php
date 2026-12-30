<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Map\Bridge\MapLibre\Tests\Option;

use PHPUnit\Framework\TestCase;
use Symfony\UX\Map\Bridge\MapLibre\Option\ControlPosition;
use Symfony\UX\Map\Bridge\MapLibre\Option\NavigationControlOptions;

final class NavigationControlOptionsTest extends TestCase
{
    public function testToArray(): void
    {
        $options = new NavigationControlOptions(position: ControlPosition::TOP_LEFT, showZoom: false);

        $array = $options->toArray();

        self::assertSame(['position' => 'top-left', 'showZoom' => false, 'showCompass' => true], $array);
        self::assertEquals($options, NavigationControlOptions::fromArray($array));
    }
}
