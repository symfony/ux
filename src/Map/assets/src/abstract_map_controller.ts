/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { Controller } from '@hotwired/stimulus';

export type Point = { lat: number; lng: number };
export type Identifier = string;
export type WithIdentifier<T extends Record<string, unknown>> = T & { '@id': Identifier };

type ExtraData = Record<string, unknown>;

export const IconTypes = {
    Url: 'url',
    Svg: 'svg',
    UxIcon: 'ux-icon',
} as const;
export type Icon = {
    width: number;
    height: number;
} & (
    | {
          type: typeof IconTypes.UxIcon;
          name: string;
          _generated_html: string;
      }
    | {
          type: typeof IconTypes.Url;
          url: string;
      }
    | {
          type: typeof IconTypes.Svg;
          html: string;
      }
);

export type MapDefinition<MapOptions, BridgeMapOptions> = {
    center: Point | null;
    zoom: number | null;
    minZoom: number | null;
    maxZoom: number | null;
    options: MapOptions;
    /**
     * Additional options passed to the Map constructor.
     * These options are specific to the Map Bridge, and can be defined through `ux:map:pre-connect` event.
     */
    bridgeOptions?: BridgeMapOptions;
    /**
     * Extra data defined by the developer.
     * They are not directly used by the Stimulus controller, but they can be used by the developer with event listeners:
     *    - `ux:map:pre-connect`
     *    - `ux:map:connect`
     */
    extra: ExtraData;
};

export type MarkerDefinition<BridgeMarkerOptions, BridgeInfoWindowOptions> = WithIdentifier<{
    position: Point;
    title: string | null;
    infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
    icon?: Icon;
    /**
     * Additional options passed to the Marker constructor.
     * These options are specific to the Map Bridge, and can be defined through `ux:map:marker:before-create` event.
     */
    bridgeOptions?: BridgeMarkerOptions;
    /**
     * Extra data defined by the developer.
     * They are not directly used by the Stimulus controller, but they can be used by the developer with event listeners:
     *    - `ux:map:marker:before-create`
     *    - `ux:map:marker:after-create`
     */
    extra: ExtraData;
}>;

export type PolygonDefinition<BridgePolygonOptions, BridgeInfoWindowOptions> = WithIdentifier<{
    infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
    points: Array<Point> | Array<Array<Point>>;
    /**
     * Additional options passed to the Polygon constructor.
     * These options are specific to the Map Bridge, and can be defined through `ux:map:polygon:before-create` event.
     */
    bridgeOptions?: BridgePolygonOptions;
    /**
     * Extra data defined by the developer.
     * They are not directly used by the Stimulus controller, but they can be used by the developer with event listeners:
     *    - `ux:map:polygon:before-create`
     *    - `ux:map:polygon:after-create`
     */
    extra: ExtraData;
}>;

export type PolylineDefinition<BridgePolylineOptions, BridgeInfoWindowOptions> = WithIdentifier<{
    infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
    points: Array<Point>;
    /**
     * Additional options passed to the Polyline constructor.
     * These options are specific to the Map Bridge, and can be defined through `ux:map:polyline:before-create` event.
     */
    bridgeOptions?: BridgePolylineOptions;
    /**
     * Extra data defined by the developer.
     * They are not directly used by the Stimulus controller, but they can be used by the developer with event listeners:
     *    - `ux:map:polyline:before-create`
     *    - `ux:map:polyline:after-create`
     */
    extra: ExtraData;
}>;

export type CircleDefinition<BridgeCircleOptions, BridgeInfoWindowOptions> = WithIdentifier<{
    infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
    center: Point;
    radius: number;
    /**
     * Additional options passed to the Circle constructor.
     * These options are specific to the Map Bridge, and can be defined through `ux:map:circle:before-create` event.
     */
    bridgeOptions?: BridgeCircleOptions;
    /**
     * Extra data defined by the developer.
     * They are not directly used by the Stimulus controller, but they can be used by the developer with event listeners:
     *    - `ux:map:circle:before-create`
     *    - `ux:map:circle:after-create`
     */
    extra: ExtraData;
}>;

export type RectangleDefinition<BridgeRectangleOptions, BridgeInfoWindowOptions> = WithIdentifier<{
    infoWindow?: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
    southWest: Point;
    northEast: Point;
    /**
     * Additional options passed to the Rectangle constructor.
     * These options are specific to the Map Bridge, and can be defined through `ux:map:rectangle:before-create` event.
     */
    bridgeOptions?: BridgeRectangleOptions;
    /**
     * Extra data defined by the developer.
     * They are not directly used by the Stimulus controller, but they can be used by the developer with event listeners:
     *    - `ux:map:rectangle:before-create`
     *    - `ux:map:rectangle:after-create`
     */
    extra: ExtraData;
}>;

export type InfoWindowDefinition<BridgeInfoWindowOptions> = {
    headerContent: string | null;
    content: string | null;
    position: Point;
    opened: boolean;
    autoClose: boolean;
    /**
     * Additional options passed to the InfoWindow constructor.
     * These options are specific to the Map Bridge, and can be defined through `ux:map:info-window:before-create` event.
     */
    bridgeOptions?: BridgeInfoWindowOptions;
    /**
     * Extra data defined by the developer.
     * They are not directly used by the Stimulus controller, but they can be used by the developer with event listeners:
     *    - `ux:map:info-window:before-create`
     *    - `ux:map:info-window:after-create`
     */
    extra: ExtraData;
};

export default abstract class<
    MapOptions, // Normalized `*Options` PHP class from Bridge (to not be confused with the JS Map class options)
    BridgeMapOptions, // The options for the JavaScript Map class from Bridge
    BridgeMap, // The JavaScript Map class from Bridge (e.g.: `L.Map` for Leaflet, `google.maps.Map` for Google Maps)
    BridgeMarkerOptions, // The options for the JavaScript Marker class from Bridge
    BridgeMarker, // The JavaScript Marker class from Bridge
    BridgeInfoWindowOptions, // The options for the JavaScript InfoWindow class from Bridge
    BridgeInfoWindow, // The JavaScript InfoWindow class from Bridge
    BridgePolygonOptions, // The options for the JavaScript Polygon class from Bridge
    BridgePolygon, // The JavaScript Polygon class from Bridge
    BridgePolylineOptions, // The options for the JavaScript Polyline class from Bridge
    BridgePolyline, // The JavaScript Polyline class from Bridge
    BridgeCircleOptions, // The options for the JavaScript Circle class from Bridge
    BridgeCircle, // The JavaScript Circle class from Bridge
    BridgeRectangleOptions, // The options for the JavaScript Rectangle class from Bridge
    BridgeRectangle, // The JavaScript Rectangle class from Bridge
> extends Controller<HTMLElement> {
    static values = {
        providerOptions: Object,
        center: Object,
        zoom: Number,
        minZoom: Number,
        maxZoom: Number,
        fitBoundsToMarkers: Boolean,
        markers: Array,
        polygons: Array,
        polylines: Array,
        circles: Array,
        rectangles: Array,
        options: Object,
        extra: Object,
        icons: Array,
    };

    declare centerValue: Point | null;
    declare zoomValue: number | null;
    declare minZoomValue: number | null;
    declare maxZoomValue: number | null;
    declare fitBoundsToMarkersValue: boolean;
    declare markersValue: Array<MarkerDefinition<BridgeMarkerOptions, BridgeInfoWindowOptions>>;
    declare polygonsValue: Array<PolygonDefinition<BridgePolygonOptions, BridgeInfoWindowOptions>>;
    declare polylinesValue: Array<PolylineDefinition<BridgePolylineOptions, BridgeInfoWindowOptions>>;
    declare circlesValue: Array<CircleDefinition<BridgeCircleOptions, BridgeInfoWindowOptions>>;
    declare rectanglesValue: Array<RectangleDefinition<BridgeRectangleOptions, BridgeInfoWindowOptions>>;
    declare optionsValue: MapOptions;
    declare extraValue: Record<string, unknown>;
    declare iconsValue: Array<string>;

    declare hasCenterValue: boolean;
    declare hasZoomValue: boolean;
    declare hasMinZoomValue: boolean;
    declare hasMaxZoomValue: boolean;
    declare hasFitBoundsToMarkersValue: boolean;
    declare hasMarkersValue: boolean;
    declare hasPolygonsValue: boolean;
    declare hasPolylinesValue: boolean;
    declare hasCirclesValue: boolean;
    declare hasRectanglesValue: boolean;
    declare hasOptionsValue: boolean;
    declare hasExtraValue: boolean;
    declare hasIconsValue: boolean;

    protected map: BridgeMap;
    protected markers = new Map<Identifier, BridgeMarker>();
    protected polygons = new Map<Identifier, BridgePolygon>();
    protected polylines = new Map<Identifier, BridgePolyline>();
    protected circles = new Map<Identifier, BridgeCircle>();
    protected rectangles = new Map<Identifier, BridgeRectangle>();
    protected infoWindows: Array<BridgeInfoWindow> = [];

    private infoWindowsByElement = new WeakMap<object, Array<BridgeInfoWindow>>();
    protected isConnected = false;
    // Stimulus calls the `*ValueChanged()` hooks with the parsed values before `connect()`, which reuses them
    private initialValues: {
        markers?: typeof this.markersValue;
        polygons?: typeof this.polygonsValue;
        polylines?: typeof this.polylinesValue;
        circles?: typeof this.circlesValue;
        rectangles?: typeof this.rectanglesValue;
    } = {};
    private createMarker: ({
        definition,
    }: {
        definition: MarkerDefinition<BridgeMarkerOptions, BridgeInfoWindowOptions>;
    }) => BridgeMarker;
    private createPolygon: ({
        definition,
    }: {
        definition: PolygonDefinition<BridgePolygonOptions, BridgeInfoWindowOptions>;
    }) => BridgePolygon;
    private createPolyline: ({
        definition,
    }: {
        definition: PolylineDefinition<BridgePolylineOptions, BridgeInfoWindowOptions>;
    }) => BridgePolyline;
    private createCircle: ({
        definition,
    }: {
        definition: CircleDefinition<BridgeCircleOptions, BridgeInfoWindowOptions>;
    }) => BridgeCircle;
    private createRectangle: ({
        definition,
    }: {
        definition: RectangleDefinition<BridgeRectangleOptions, BridgeInfoWindowOptions>;
    }) => BridgeRectangle;

    protected abstract dispatchEvent(name: string, payload: Record<string, unknown>): void;

    connect() {
        const extra = this.hasExtraValue ? this.extraValue : {};
        const mapDefinition: MapDefinition<MapOptions, BridgeMapOptions> = {
            center: this.hasCenterValue ? this.centerValue : null,
            zoom: this.hasZoomValue ? this.zoomValue : null,
            minZoom: this.hasMinZoomValue ? this.minZoomValue : null,
            maxZoom: this.hasMaxZoomValue ? this.maxZoomValue : null,
            options: this.optionsValue,
            extra,
        };
        this.dispatchEvent('pre-connect', mapDefinition);

        this.createMarker = this.createDrawingFactory('marker', this.markers, this.doCreateMarker.bind(this));
        this.createPolygon = this.createDrawingFactory('polygon', this.polygons, this.doCreatePolygon.bind(this));
        this.createPolyline = this.createDrawingFactory('polyline', this.polylines, this.doCreatePolyline.bind(this));
        this.createCircle = this.createDrawingFactory('circle', this.circles, this.doCreateCircle.bind(this));
        this.createRectangle = this.createDrawingFactory(
            'rectangle',
            this.rectangles,
            this.doCreateRectangle.bind(this)
        );

        this.map = this.doCreateMap({ definition: mapDefinition });
        const markerDefinitions = this.initialValues.markers ?? this.markersValue;
        this.resolveMarkerIcons(markerDefinitions);
        markerDefinitions.forEach((definition) => {
            this.createMarker({ definition });
        });
        (this.initialValues.polygons ?? this.polygonsValue).forEach((definition) => {
            this.createPolygon({ definition });
        });
        (this.initialValues.polylines ?? this.polylinesValue).forEach((definition) => {
            this.createPolyline({ definition });
        });
        (this.initialValues.circles ?? this.circlesValue).forEach((definition) => {
            this.createCircle({ definition });
        });
        (this.initialValues.rectangles ?? this.rectanglesValue).forEach((definition) => {
            this.createRectangle({ definition });
        });
        this.initialValues = {};

        if (this.fitBoundsToMarkersValue) {
            this.doFitBoundsToMarkers();
        }

        this.dispatchEvent('connect', {
            map: this.map,
            markers: [...this.markers.values()],
            polygons: [...this.polygons.values()],
            polylines: [...this.polylines.values()],
            circles: [...this.circles.values()],
            rectangles: [...this.rectangles.values()],
            infoWindows: this.infoWindows,
            extra,
        });

        this.isConnected = true;
    }

    disconnect() {
        this.isConnected = false;
        this.markers.clear();
        this.polygons.clear();
        this.polylines.clear();
        this.circles.clear();
        this.rectangles.clear();
        this.infoWindows = [];
    }

    //region Public API
    public createInfoWindow({
        definition,
        element,
    }: {
        definition: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
        element: BridgeMarker | BridgePolygon | BridgePolyline | BridgeCircle | BridgeRectangle;
    }): BridgeInfoWindow {
        this.dispatchEvent('info-window:before-create', { definition, element });
        const infoWindow = this.doCreateInfoWindow({ definition, element });
        this.dispatchEvent('info-window:after-create', { infoWindow, definition, element });

        this.infoWindows.push(infoWindow);

        const elementInfoWindows = this.infoWindowsByElement.get(element as object);
        if (elementInfoWindows) {
            elementInfoWindows.push(infoWindow);
        } else {
            this.infoWindowsByElement.set(element as object, [infoWindow]);
        }

        return infoWindow;
    }

    //endregion

    //region Hooks called by Stimulus when the values change
    public abstract centerValueChanged(): void;

    public abstract zoomValueChanged(): void;

    public abstract minZoomValueChanged(): void;

    public abstract maxZoomValueChanged(): void;

    public markersValueChanged(value?: typeof this.markersValue): void {
        if (!this.isConnected) {
            this.initialValues.markers = value;

            return;
        }

        const markerDefinitions = value ?? this.markersValue;
        this.resolveMarkerIcons(markerDefinitions);
        this.onDrawChanged(this.markers, markerDefinitions, this.createMarker, this.doRemoveMarker);

        if (this.fitBoundsToMarkersValue) {
            this.doFitBoundsToMarkers();
        }
    }

    public polygonsValueChanged(value?: typeof this.polygonsValue): void {
        if (!this.isConnected) {
            this.initialValues.polygons = value;

            return;
        }

        this.onDrawChanged(this.polygons, value ?? this.polygonsValue, this.createPolygon, this.doRemovePolygon);
    }

    public polylinesValueChanged(value?: typeof this.polylinesValue): void {
        if (!this.isConnected) {
            this.initialValues.polylines = value;

            return;
        }

        this.onDrawChanged(this.polylines, value ?? this.polylinesValue, this.createPolyline, this.doRemovePolyline);
    }

    public circlesValueChanged(value?: typeof this.circlesValue): void {
        if (!this.isConnected) {
            this.initialValues.circles = value;

            return;
        }

        this.onDrawChanged(this.circles, value ?? this.circlesValue, this.createCircle, this.doRemoveCircle);
    }

    public rectanglesValueChanged(value?: typeof this.rectanglesValue): void {
        if (!this.isConnected) {
            this.initialValues.rectangles = value;

            return;
        }

        this.onDrawChanged(
            this.rectangles,
            value ?? this.rectanglesValue,
            this.createRectangle,
            this.doRemoveRectangle
        );
    }

    //endregion

    //region Abstract factory methods to be implemented by the concrete classes, they are specific to the map provider
    protected abstract doCreateMap({
        definition,
    }: {
        definition: MapDefinition<MapOptions, BridgeMapOptions>;
    }): BridgeMap;

    protected abstract doFitBoundsToMarkers(): void;

    protected abstract doCreateMarker({
        definition,
    }: {
        definition: MarkerDefinition<BridgeMarkerOptions, BridgeInfoWindowOptions>;
    }): BridgeMarker;

    protected abstract doRemoveMarker(marker: BridgeMarker): void;

    protected abstract doCreatePolygon({
        definition,
    }: {
        definition: PolygonDefinition<BridgePolygonOptions, BridgeInfoWindowOptions>;
    }): BridgePolygon;

    protected abstract doRemovePolygon(polygon: BridgePolygon): void;

    protected abstract doCreatePolyline({
        definition,
    }: {
        definition: PolylineDefinition<BridgePolylineOptions, BridgeInfoWindowOptions>;
    }): BridgePolyline;

    protected abstract doRemovePolyline(polyline: BridgePolyline): void;

    protected abstract doCreateCircle({
        definition,
    }: {
        definition: CircleDefinition<BridgeCircleOptions, BridgeInfoWindowOptions>;
    }): BridgeCircle;

    protected abstract doRemoveCircle(circle: BridgeCircle): void;

    protected abstract doCreateRectangle({
        definition,
    }: {
        definition: RectangleDefinition<BridgeRectangleOptions, BridgeInfoWindowOptions>;
    }): BridgeRectangle;

    protected abstract doRemoveRectangle(rectangle: BridgeRectangle): void;

    protected abstract doCreateInfoWindow({
        definition,
        element,
    }: {
        definition: Omit<InfoWindowDefinition<BridgeInfoWindowOptions>, 'position'>;
        element: BridgeMarker | BridgePolygon | BridgePolyline | BridgeCircle | BridgeRectangle;
    }): BridgeInfoWindow;
    protected abstract doCreateIcon({ definition, element }: { definition: Icon; element: BridgeMarker }): void;

    //endregion

    //region Private APIs
    // a marker references its UX Icon SVG by index in the `icons` value; an inline SVG is still accepted
    private resolveMarkerIcons(
        definitions: Array<MarkerDefinition<BridgeMarkerOptions, BridgeInfoWindowOptions>>
    ): void {
        if (!this.hasIconsValue) {
            return;
        }

        const icons = this.iconsValue;
        for (const { icon } of definitions) {
            if (icon?.type !== IconTypes.UxIcon) {
                continue;
            }

            const reference: unknown = icon._generated_html;
            if (typeof reference === 'number') {
                icon._generated_html = icons[reference];
            }
        }
    }

    private createDrawingFactory(
        type: 'marker',
        draws: typeof this.markers,
        factory: typeof this.doCreateMarker
    ): typeof this.doCreateMarker;
    private createDrawingFactory(
        type: 'polygon',
        draws: typeof this.polygons,
        factory: typeof this.doCreatePolygon
    ): typeof this.doCreatePolygon;
    private createDrawingFactory(
        type: 'polyline',
        draws: typeof this.polylines,
        factory: typeof this.doCreatePolyline
    ): typeof this.doCreatePolyline;
    private createDrawingFactory(
        type: 'circle',
        draws: typeof this.circles,
        factory: typeof this.doCreateCircle
    ): typeof this.doCreateCircle;
    private createDrawingFactory(
        type: 'rectangle',
        draws: typeof this.rectangles,
        factory: typeof this.doCreateRectangle
    ): typeof this.doCreateRectangle;
    private createDrawingFactory<
        Factory extends
            | typeof this.doCreateMarker
            | typeof this.doCreatePolygon
            | typeof this.doCreatePolyline
            | typeof this.doCreateCircle
            | typeof this.doCreateRectangle,
        Draw extends ReturnType<Factory>,
    >(
        type: 'marker' | 'polygon' | 'polyline' | 'circle' | 'rectangle',
        draws: globalThis.Map<WithIdentifier<any>, Draw>,
        factory: Factory
    ): Factory {
        const eventBefore = `${type}:before-create`;
        const eventAfter = `${type}:after-create`;

        // @ts-expect-error IDK what to do with this error
        // 'Factory' could be instantiated with an arbitrary type which could be unrelated to '({ definition }: { definition: WithIdentifier<any>; }) => Draw'
        return ({ definition }: { definition: WithIdentifier<any> }) => {
            this.dispatchEvent(eventBefore, { definition });

            const drawing = factory({ definition }) as Draw;
            this.dispatchEvent(eventAfter, { [type]: drawing, definition });

            draws.set(definition['@id'], drawing);

            return drawing;
        };
    }

    private onDrawChanged(
        draws: typeof this.markers,
        newDrawDefinitions: typeof this.markersValue,
        factory: typeof this.createMarker,
        remover: typeof this.doRemoveMarker
    ): void;
    private onDrawChanged(
        draws: typeof this.polygons,
        newDrawDefinitions: typeof this.polygonsValue,
        factory: typeof this.createPolygon,
        remover: typeof this.doRemovePolygon
    ): void;
    private onDrawChanged(
        draws: typeof this.polylines,
        newDrawDefinitions: typeof this.polylinesValue,
        factory: typeof this.createPolyline,
        remover: typeof this.doRemovePolyline
    ): void;
    private onDrawChanged(
        draws: typeof this.circles,
        newDrawDefinitions: typeof this.circlesValue,
        factory: typeof this.createCircle,
        remover: typeof this.doRemoveCircle
    ): void;
    private onDrawChanged(
        draws: typeof this.rectangles,
        newDrawDefinitions: typeof this.rectanglesValue,
        factory: typeof this.createRectangle,
        remover: typeof this.doRemoveRectangle
    ): void;
    private onDrawChanged<Draw, DrawDefinition extends WithIdentifier<Record<string, unknown>>>(
        draws: globalThis.Map<WithIdentifier<any>, Draw>,
        newDrawDefinitions: Array<DrawDefinition>,
        factory: (args: { definition: DrawDefinition }) => Draw,
        remover: (args: Draw) => void
    ): void {
        const idsToRemove = new Set(draws.keys());
        newDrawDefinitions.forEach((definition) => {
            idsToRemove.delete(definition['@id']);
        });

        const removedInfoWindows = new Set<BridgeInfoWindow>();
        idsToRemove.forEach((id) => {
            // biome-ignore lint/style/noNonNullAssertion: the ids are coming from the keys of the map
            const draw = draws.get(id)!;
            const drawInfoWindows = this.infoWindowsByElement.get(draw as object);
            if (drawInfoWindows) {
                drawInfoWindows.forEach((infoWindow) => removedInfoWindows.add(infoWindow));
                this.infoWindowsByElement.delete(draw as object);
            }
            remover(draw);
            draws.delete(id);
        });

        if (removedInfoWindows.size > 0) {
            // Compacted in place: `infoWindows` is handed to the listeners of `ux:map:connect`, which may hold it.
            let kept = 0;
            for (const infoWindow of this.infoWindows) {
                if (!removedInfoWindows.has(infoWindow)) {
                    this.infoWindows[kept++] = infoWindow;
                }
            }
            this.infoWindows.length = kept;
        }

        newDrawDefinitions.forEach((definition) => {
            if (!draws.has(definition['@id'])) {
                factory({ definition });
            }
        });
    }
    //endregion
}
