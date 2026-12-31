# Symfony UX Map: MapLibre

[MapLibre GL JS](https://maplibre.org/maplibre-gl-js/docs/) integration for Symfony UX Map. It renders vector maps with WebGL.

## Installation

Install the bridge using Composer and Symfony Flex:

```shell
composer require symfony/ux-maplibre-map
```

If you're using [Symfony Reprise](https://github.com/symfony/reprise) or Webpack Encore, install your assets and restart your build (not needed if you're using AssetMapper):

```shell
npm install --force

# with Symfony Reprise
npm run dev

# with Webpack Encore
npm run watch
```

> [!NOTE]
> Alternatively, [@symfony/ux-maplibre-map package](https://www.npmjs.com/package/@symfony/ux-maplibre-map) can be used to install the JavaScript assets without requiring PHP.

## DSN example

MapLibre has no default style. You must give it the URL of a [style](https://maplibre.org/maplibre-style-spec/):

```dotenv
UX_MAP_DSN=maplibre://default?style=https://tiles.openfreemap.org/styles/bright
```

These styles need no API key:

| Provider                                                     | Style URL                                                        | Good to know                                                   |
| ------------------------------------------------------------ | ---------------------------------------------------------------- | -------------------------------------------------------------- |
| [OpenFreeMap](https://openfreemap.org/)                      | `https://tiles.openfreemap.org/styles/bright`                    | No service guarantee                                           |
| [VersaTiles](https://versatiles.org/)                        | `https://tiles.versatiles.org/assets/styles/colorful/style.json` | No service guarantee, requests are rate-limited                |
| [MapLibre demo tiles](https://github.com/maplibre/demotiles) | `https://demotiles.maplibre.org/style.json`                      | For demos and tests only, shows little more than the countries |

Other providers of MapLibre styles work too.

> [!NOTE]
> If the style URL contains `&` or `%`, write them as `%%26` and `%%25` in the DSN: `style=https://example.com/style.json?key=abc%%26lang=en`. You can also set the URL with `MapLibreOptions`.

## Map options

You can use the `MapLibreOptions` class to configure your `Map`:

```php
use Symfony\UX\Map\Bridge\MapLibre\MapLibreOptions;
use Symfony\UX\Map\Bridge\MapLibre\Option\ControlPosition;
use Symfony\UX\Map\Bridge\MapLibre\Option\NavigationControlOptions;
use Symfony\UX\Map\Map;
use Symfony\UX\Map\Point;

$map = (new Map())
    ->center(new Point(48.8566, 2.3522))
    ->zoom(12);

$mapLibreOptions = (new MapLibreOptions())
    // Replaces the DSN style for this map
    ->style('https://tiles.openfreemap.org/styles/liberty')
    // Initial rotation and tilt of the map, in degrees
    ->bearing(-17.6)
    ->pitch(45)
    // Zoom buttons and compass (use "->navigationControl(false)" to hide them)
    ->navigationControlOptions(new NavigationControlOptions(
        position: ControlPosition::TOP_LEFT,
        showZoom: true,
        showCompass: true,
    ))
;

// Add the custom options to the map
$map->options($mapLibreOptions);
```

### Zoom levels

MapLibre tiles are 512 pixels wide, not 256 like Leaflet and Google Maps. At the same zoom level, MapLibre shows an area half as wide. If you move a map from one of them to MapLibre, subtract 1 from its zoom.

## Use cases

Below are some common or advanced use cases when using a map.

### Customize the marker

You can listen to the `ux:map:marker:before-create` event to customize a marker before it is created.

Assuming you have a map with a custom controller:

```twig
{{ ux_map(map, {'data-controller': 'my-map' }) }}
```

Create a Stimulus controller to customize the markers before they are created:

```js
// assets/controllers/my_map_controller.js
import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.element.addEventListener('ux:map:marker:before-create', this._onMarkerBeforeCreate);
    }

    disconnect() {
        // Always remove listeners when the controller is disconnected
        this.element.removeEventListener('ux:map:marker:before-create', this._onMarkerBeforeCreate);
    }

    _onMarkerBeforeCreate(event) {
        // You can access the marker definition and the MapLibre module
        // Note: `definition.bridgeOptions` is the raw options object that will be passed to the `maplibregl.Marker` constructor.
        const { definition, maplibregl } = event.detail;

        definition.bridgeOptions = {
            color: '#e11d48',
            scale: 1.5,
        };
    }
}
```

### Customize a shape

MapLibre has no class for polygons, polylines, circles and rectangles. The bridge draws them with a `line` layer. All of them except polylines also get a `fill` layer. Use `bridgeOptions` to set the [paint and layout properties](https://maplibre.org/maplibre-style-spec/layers/) of these layers:

```js
_onPolygonBeforeCreate(event) {
    event.detail.definition.bridgeOptions = {
        fill: { paint: { 'fill-color': '#e11d48', 'fill-opacity': 0.4 } },
        line: { paint: { 'line-color': '#e11d48', 'line-width': 2 } },
    };
}
```

The `ux:map:*:after-create` events of these shapes give you an object with:

- `id` (its source) and `layerIds` (its layers), to use with map methods such as `map.setPaintProperty()`;
- `getPopup()`, `setPopup(popup)` and `openPopup(lngLat)`, to work with its info window;
- `remove()`, to remove it from the map.

### Add your own layers

The `ux:map:connect` event is dispatched before the style is loaded. Wait for the `load` event of the map before you add sources and layers:

```js
_onConnect(event) {
    const { map } = event.detail;

    map.on('load', () => {
        map.addSource('districts', { type: 'geojson', data: '/districts.geojson' });
        map.addLayer({ id: 'districts', type: 'line', source: 'districts' });
    });
}
```

## Known issues

### The map stays empty with the Vite development server

MapLibre loads a Web Worker from a separate file. The Vite development server does not find it. Production builds are not affected.

As a workaround, give MapLibre the URL of the worker in your main JavaScript file:

```js
// assets/app.js
import workerUrl from 'maplibre-gl/dist/maplibre-gl-worker.mjs?worker&url';

document.addEventListener('ux:map:pre-connect', (event) => {
    event.detail.maplibregl?.setWorkerUrl(workerUrl);
});
```

### The map stays empty in production

Check these points:

- your web server must send `.mjs` files with the `text/javascript` content type;
- if you use a [Content Security Policy](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/CSP), allow the worker with `worker-src 'self'`. If your assets come from another origin (such as a CDN), add `blob:` too. Also allow the hosts of your style and its tiles, and `data:` in `img-src` for the icons of the buttons;
- the browser must support WebGL 2.

## Resources

- [Documentation](https://symfony.com/bundles/ux-map/current/index.html)
- [Report issues](https://github.com/symfony/ux/issues) and
  [send Pull Requests](https://github.com/symfony/ux/pulls)
  in the [main Symfony UX repository](https://github.com/symfony/ux)
