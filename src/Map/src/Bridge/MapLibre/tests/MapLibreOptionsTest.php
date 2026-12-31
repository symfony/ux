<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\UX\Map\Bridge\MapLibre\Tests;

use PHPUnit\Framework\TestCase;
use Symfony\UX\Map\Bridge\MapLibre\MapLibreOptions;
use Symfony\UX\Map\Bridge\MapLibre\Option\ControlPosition;
use Symfony\UX\Map\Bridge\MapLibre\Option\NavigationControlOptions;

final class MapLibreOptionsTest extends TestCase
{
    public function testWithMinimalConfiguration(): void
    {
        $options = new MapLibreOptions();

        $array = $options->toArray();

        self::assertSame([
            'style' => null,
            'bearing' => 0.0,
            'pitch' => 0.0,
            'navigationControlOptions' => [
                'position' => 'top-right',
                'showZoom' => true,
                'showCompass' => true,
            ],
        ], $array);
        self::assertEquals($options, MapLibreOptions::fromArray($array));
    }

    public function testWithMaximumConfiguration(): void
    {
        $options = new MapLibreOptions()
            ->style('https://tiles.openfreemap.org/styles/bright')
            ->bearing(-17.6)
            ->pitch(45.0)
            ->navigationControlOptions(new NavigationControlOptions(
                position: ControlPosition::BOTTOM_LEFT,
                showCompass: false,
            ));

        $array = $options->toArray();

        self::assertSame([
            'style' => 'https://tiles.openfreemap.org/styles/bright',
            'bearing' => -17.6,
            'pitch' => 45.0,
            'navigationControlOptions' => [
                'position' => 'bottom-left',
                'showZoom' => true,
                'showCompass' => false,
            ],
        ], $array);
        self::assertEquals($options, MapLibreOptions::fromArray($array));
    }

    public function testWithoutNavigationControl(): void
    {
        $options = new MapLibreOptions(navigationControl: false);

        $array = $options->toArray();

        self::assertSame(['style' => null, 'bearing' => 0.0, 'pitch' => 0.0], $array);
        self::assertEquals($options, MapLibreOptions::fromArray($array));
    }

    public function testNavigationControlOptionsEnableTheControl(): void
    {
        $options = new MapLibreOptions()->navigationControl(false);

        $options->navigationControlOptions(new NavigationControlOptions());

        self::assertArrayHasKey('navigationControlOptions', $options->toArray());
    }

    public function testHasStyle(): void
    {
        $withoutStyle = new MapLibreOptions();
        $withStyle = new MapLibreOptions(style: '/style.json');

        self::assertFalse($withoutStyle->hasStyle());
        self::assertTrue($withStyle->hasStyle());
    }
}
