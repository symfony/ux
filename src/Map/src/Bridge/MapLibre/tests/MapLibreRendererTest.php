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

use Symfony\UX\Icons\IconRendererInterface;
use Symfony\UX\Map\Bridge\MapLibre\MapLibreOptions;
use Symfony\UX\Map\Bridge\MapLibre\Renderer\MapLibreRenderer;
use Symfony\UX\Map\Circle;
use Symfony\UX\Map\Exception\LogicException;
use Symfony\UX\Map\Icon\Icon;
use Symfony\UX\Map\Icon\UxIconRenderer;
use Symfony\UX\Map\InfoWindow;
use Symfony\UX\Map\Map;
use Symfony\UX\Map\Marker;
use Symfony\UX\Map\Point;
use Symfony\UX\Map\Polygon;
use Symfony\UX\Map\Polyline;
use Symfony\UX\Map\Rectangle;
use Symfony\UX\Map\Test\RendererTestCase;
use Symfony\UX\StimulusBundle\Helper\StimulusHelper;

final class MapLibreRendererTest extends RendererTestCase
{
    private const string STYLE = 'https://tiles.openfreemap.org/styles/bright';

    public function testRenderMapWithoutStyle(): void
    {
        $renderer = new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null));

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('The MapLibre renderer requires a style.');

        $renderer->renderMap(new Map());
    }

    public static function provideTestRenderMap(): iterable
    {
        $map = new Map()
            ->center(new Point(48.8566, 2.3522))
            ->zoom(12);

        $marker1 = new Marker(position: new Point(48.8566, 2.3522), title: 'Paris', id: 'marker1');
        $marker2 = new Marker(position: new Point(48.8566, 2.3522), title: 'Lyon', infoWindow: new InfoWindow(content: 'Lyon'), id: 'marker2');
        $marker3 = new Marker(position: new Point(45.8566, 2.3522), title: 'Dijon', id: 'marker3');

        yield 'simple map' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => (clone $map),
        ];

        yield 'with a style that overrides the default one' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => (clone $map)->options(new MapLibreOptions(style: 'https://example.com/style.json', bearing: -17.6, pitch: 45)),
        ];

        yield 'without default style, but with one on the map' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null)),
            'map' => (clone $map)->options(new MapLibreOptions(style: 'https://example.com/style.json')),
        ];

        yield 'with custom attributes' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => (clone $map),
            'attributes' => ['data-controller' => 'my-custom-controller', 'class' => 'map'],
        ];

        yield 'with markers and infoWindows' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addMarker($marker1)
                ->addMarker(new Marker(position: new Point(48.8566, 2.3522), title: 'Lyon', infoWindow: new InfoWindow(content: 'Lyon'))),
        ];

        yield 'with all markers removed' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addMarker($marker1)
                ->addMarker($marker2)
                ->removeMarker($marker1)
                ->removeMarker('marker2'),
        ];

        yield 'with all markers removed with removeAllMarkers()' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addMarker($marker1)
                ->addMarker($marker2)
                ->removeAllMarkers(),
        ];

        yield 'with marker remove and new ones added' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addMarker($marker3)
                ->removeMarker($marker3)
                ->addMarker($marker1)
                ->addMarker($marker2),
        ];

        yield 'with polygons and infoWindows' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addPolygon(new Polygon(points: [new Point(48.8566, 2.3522), new Point(48.8566, 2.3522), new Point(48.8566, 2.3522)], id: 'polygon1'))
                ->addPolygon(new Polygon(points: [new Point(1.1, 2.2), new Point(3.3, 4.4), new Point(5.5, 6.6)], infoWindow: new InfoWindow(content: 'Polygon'), id: 'polygon2')),
        ];

        yield 'with all polygons removed with removeAllPolygons()' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addPolygon(new Polygon(points: [new Point(48.8566, 2.3522), new Point(48.8566, 2.3522), new Point(48.8566, 2.3522)]))
                ->addPolygon(new Polygon(points: [new Point(1.1, 2.2), new Point(3.3, 4.4), new Point(5.5, 6.6)], infoWindow: new InfoWindow(content: 'Polygon')))
                ->removeAllPolygons(),
        ];

        yield 'with polylines and infoWindows' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addPolyline(new Polyline(points: [new Point(48.8566, 2.3522), new Point(48.8566, 2.3522), new Point(48.8566, 2.3522)], id: 'polyline1'))
                ->addPolyline(new Polyline(points: [new Point(1.1, 2.2), new Point(3.3, 4.4), new Point(5.5, 6.6)], infoWindow: new InfoWindow(content: 'Polyline'), id: 'polyline2')),
        ];

        yield 'with all polylines removed with removeAllPolylines()' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addPolyline(new Polyline(points: [new Point(48.8566, 2.3522), new Point(48.8566, 2.3522), new Point(48.8566, 2.3522)]))
                ->addPolyline(new Polyline(points: [new Point(1.1, 2.2), new Point(3.3, 4.4), new Point(5.5, 6.6)], infoWindow: new InfoWindow(content: 'Polyline')))
                ->removeAllPolylines(),
        ];

        yield 'with circles and infoWindows' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addCircle(new Circle(center: new Point(48.8566, 2.3522), radius: 1000000, id: 'circle1'))
                ->addCircle(new Circle(center: new Point(1.1, 2.2), radius: 500, infoWindow: new InfoWindow(content: 'Circle'), id: 'circle2')),
        ];

        yield 'with all circles removed with removeAllCircles()' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addCircle(new Circle(center: new Point(48.8566, 2.3522), radius: 500, infoWindow: new InfoWindow(content: 'Circle')))
                ->addCircle(new Circle(center: new Point(1.1, 2.2), radius: 1000, infoWindow: new InfoWindow(content: 'Circle')))
                ->removeAllCircles(),
        ];

        yield 'with rectangles and infoWindows' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addRectangle(new Rectangle(
                    southWest: new Point(48.8566, 2.3522),
                    northEast: new Point(48.8566, 2.3522),
                    id: 'rectangle1'
                ))
                ->addRectangle(new Rectangle(
                    southWest: new Point(1.1, 2.2),
                    northEast: new Point(3.3, 4.4),
                    infoWindow: new InfoWindow(content: 'Rectangle'),
                    id: 'rectangle2'
                )),
        ];

        yield 'with all rectangles removed with removeAllRectangles()' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addRectangle(new Rectangle(southWest: new Point(48.8566, 2.3522), northEast: new Point(48.8566, 2.3522), infoWindow: new InfoWindow(content: 'Rectangle')))
                ->addRectangle(new Rectangle(southWest: new Point(1.1, 2.2), northEast: new Point(3.3, 4.4), infoWindow: new InfoWindow(content: 'Rectangle')))
                ->removeAllRectangles(),
        ];

        yield 'markers with icons' => [
            'renderer' => new MapLibreRenderer(
                new StimulusHelper(null),
                new UxIconRenderer(new class implements IconRendererInterface {
                    public function renderIcon(string $name, array $attributes = []): string
                    {
                        return '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24">...</svg>';
                    }
                }),
                self::STYLE,
            ),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addMarker(new Marker(position: new Point(48.8566, 2.3522), title: 'Paris', icon: Icon::url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/icons/geo-alt.svg')->width(32)->height(32)))
                ->addMarker(new Marker(position: new Point(45.7640, 4.8357), title: 'Lyon', icon: Icon::ux('fa:map-marker')->width(32)->height(32)))
                ->addMarker(new Marker(position: new Point(45.8566, 2.3522), title: 'Dijon', icon: Icon::svg('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24">...</svg>'))),
        ];

        yield 'markers sharing the same UX icon' => [
            'renderer' => new MapLibreRenderer(
                new StimulusHelper(null),
                new UxIconRenderer(new class implements IconRendererInterface {
                    public function renderIcon(string $name, array $attributes = []): string
                    {
                        return \sprintf('<svg xmlns="http://www.w3.org/2000/svg" width="%s" height="%s">%s</svg>', $attributes['width'], $attributes['height'], $name);
                    }
                }),
                self::STYLE,
            ),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->addMarker(new Marker(position: new Point(48.8566, 2.3522), title: 'Paris', icon: Icon::ux('fa:map-marker')->width(32)->height(32)))
                ->addMarker(new Marker(position: new Point(45.7640, 4.8357), title: 'Lyon', icon: Icon::ux('fa:map-marker')->width(32)->height(32)))
                ->addMarker(new Marker(position: new Point(45.8566, 2.3522), title: 'Dijon', icon: Icon::ux('fa:map-marker')->width(24)->height(24)))
                ->addMarker(new Marker(position: new Point(44.8378, -0.5792), title: 'Bordeaux', icon: Icon::ux('fa:home')->width(32)->height(32))),
        ];

        yield 'with map extra data' => [
            'renderer' => new MapLibreRenderer(new StimulusHelper(null), new UxIconRenderer(null), self::STYLE),
            'map' => new Map()
                ->center(new Point(48.8566, 2.3522))
                ->zoom(12)
                ->extra(['key1' => 'value1', 'key2' => 'value2']),
        ];
    }
}
