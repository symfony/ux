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

use Symfony\UX\Map\Bridge\MapLibre\Renderer\MapLibreRendererFactory;
use Symfony\UX\Map\Icon\UxIconRenderer;
use Symfony\UX\Map\Renderer\RendererFactoryInterface;
use Symfony\UX\Map\Test\RendererFactoryTestCase;
use Symfony\UX\StimulusBundle\Helper\StimulusHelper;

final class MapLibreRendererFactoryTest extends RendererFactoryTestCase
{
    public function createRendererFactory(): RendererFactoryInterface
    {
        return new MapLibreRendererFactory(new StimulusHelper(null), new UxIconRenderer(null));
    }

    public static function supportsRenderer(): iterable
    {
        yield [true, 'maplibre://default'];
        yield [false, 'foo://default'];
    }

    public static function createRenderer(): iterable
    {
        yield ['maplibre://default', 'maplibre://default'];
        yield [
            'maplibre://default?style=https%3A%2F%2Ftiles.openfreemap.org%2Fstyles%2Fbright',
            'maplibre://default?style=https://tiles.openfreemap.org/styles/bright',
        ];
        yield [
            'maplibre://default?style=https%3A%2F%2Fexample.com%2Fstyle.json%3Fkey%3Dabc',
            'maplibre://default?style=https://example.com/style.json?key=abc',
        ];
        yield [
            'maplibre://default?style=https%3A%2F%2Fexample.com%2Fstyle.json%3Fkey%3Dabc%26lang%3Den',
            'maplibre://default?style=https://example.com/style.json?key=abc%26lang=en',
        ];
    }

    public static function unsupportedSchemeRenderer(): iterable
    {
        yield ['somethingElse://foo@default'];
    }
}
