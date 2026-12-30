/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import type {
    FillLayerSpecification,
    LineLayerSpecification,
    LngLatLike,
    Map as MapLibreMap,
    Popup,
    Subscription,
} from 'maplibre-gl';
import type { Position } from './geometry';

export type ShapeOptions = {
    fill?: Pick<FillLayerSpecification, 'paint' | 'layout'>;
    line?: Pick<LineLayerSpecification, 'paint' | 'layout'>;
};

export type ShapeGeometry =
    | { type: 'Polygon'; coordinates: Position[][] }
    | { type: 'LineString'; coordinates: Position[] };

type ShapeLayer = Omit<FillLayerSpecification, 'source'> | Omit<LineLayerSpecification, 'source'>;

const DEFAULT_FILL_PAINT: FillLayerSpecification['paint'] = { 'fill-color': '#3388ff', 'fill-opacity': 0.2 };
const DEFAULT_LINE_PAINT: LineLayerSpecification['paint'] = { 'line-color': '#3388ff', 'line-width': 3 };

let shapesCount = 0;

function createLayers(id: string, geometry: ShapeGeometry, options: ShapeOptions): ShapeLayer[] {
    const fill: ShapeLayer = {
        id: `${id}-fill`,
        type: 'fill',
        layout: { ...options.fill?.layout },
        paint: { ...DEFAULT_FILL_PAINT, ...options.fill?.paint },
    };
    const line: ShapeLayer = {
        id: `${id}-line`,
        type: 'line',
        layout: { ...options.line?.layout },
        paint: { ...DEFAULT_LINE_PAINT, ...options.line?.paint },
    };

    return 'Polygon' === geometry.type ? [fill, line] : [line];
}

export class Shape {
    readonly id: string;
    readonly layerIds: string[];

    readonly #map: MapLibreMap;
    readonly #geometry: ShapeGeometry;
    readonly #layers: ShapeLayer[];
    readonly #anchor: LngLatLike | null;
    readonly #subscriptions: Subscription[] = [];
    #popup: Popup | null = null;
    #isHovered = false;

    constructor(
        map: MapLibreMap,
        geometry: ShapeGeometry,
        options: ShapeOptions,
        anchor: LngLatLike | null,
        styleLoaded: boolean
    ) {
        this.id = `ux-map-${++shapesCount}`;
        this.#map = map;
        this.#geometry = geometry;
        this.#layers = createLayers(this.id, geometry, options);
        this.#anchor = anchor;
        this.layerIds = this.#layers.map(({ id }) => id);

        this.#subscriptions.push(map.on('style.load', () => this.#attach()));

        if (styleLoaded) {
            this.#attach();
        }
    }

    setPopup(popup: Popup): this {
        if (!this.#popup) {
            this.#subscriptions.push(
                this.#map.on('mouseenter', this.layerIds, () => this.#hover(true)),
                this.#map.on('mouseleave', this.layerIds, () => this.#hover(false))
            );
        }

        this.#popup?.remove();
        this.#popup = popup;

        return this;
    }

    getPopup(): Popup | null {
        return this.#popup;
    }

    openPopup(lngLat: LngLatLike | null = this.#anchor): void {
        if (lngLat) {
            this.#popup?.setLngLat(lngLat).addTo(this.#map);
        }
    }

    remove(): void {
        for (const subscription of this.#subscriptions.splice(0)) {
            subscription.unsubscribe();
        }

        this.#popup?.remove();

        if (this.#isHovered) {
            this.#hover(false);
        }

        for (const layerId of this.layerIds) {
            if (this.#map.getLayer(layerId)) {
                this.#map.removeLayer(layerId);
            }
        }

        if (this.#map.getSource(this.id)) {
            this.#map.removeSource(this.id);
        }
    }

    #attach(): void {
        if (this.#map.getSource(this.id)) {
            return;
        }

        this.#map.addSource(this.id, {
            type: 'geojson',
            data: { type: 'Feature', properties: {}, geometry: this.#geometry },
        });

        for (const layer of this.#layers) {
            this.#map.addLayer({ ...layer, source: this.id });
        }
    }

    #hover(isHovered: boolean): void {
        this.#isHovered = isHovered;
        this.#map.getCanvas().style.cursor = isHovered ? 'pointer' : '';
    }
}
