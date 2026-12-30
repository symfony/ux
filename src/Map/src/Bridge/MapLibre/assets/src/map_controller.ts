/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import type {
    CircleDefinition,
    Icon,
    InfoWindowDefinition,
    MapDefinition,
    MarkerDefinition,
    PolygonDefinition,
    PolylineDefinition,
    RectangleDefinition,
} from '@symfony/ux-map';
import AbstractMapController, { IconTypes } from '@symfony/ux-map';
import type {
    ControlPosition,
    MapMouseEvent,
    MapOptions as MapLibreMapOptions,
    MarkerOptions,
    NavigationControlOptions,
    PopupOptions,
} from 'maplibre-gl';
import * as maplibregl from 'maplibre-gl';
import 'maplibre-gl/dist/maplibre-gl.css';
import {
    circleCoordinates,
    type Position,
    polygonCoordinates,
    polylineCoordinates,
    rectangleCoordinates,
    toPosition,
} from './geometry';
import { Shape, type ShapeGeometry, type ShapeOptions } from './shape';
import { resolveWorkerUrl } from './worker_url';

type MapOptions = {
    style: string;
    bearing: number;
    pitch: number;
    navigationControlOptions?: Pick<NavigationControlOptions, 'showZoom' | 'showCompass'> & {
        position: ControlPosition;
    };
};

const FIT_BOUNDS_MAX_ZOOM = 17;
const FIT_BOUNDS_PADDING = 40;
const CLICK_TOLERANCE = 3;

function getBoundsCenter({ type, coordinates }: ShapeGeometry): maplibregl.LngLat | null {
    const positions = 'Polygon' === type ? coordinates[0] : coordinates;
    const bounds = new maplibregl.LngLatBounds();
    positions.forEach((position) => {
        bounds.extend(position);
    });

    return bounds.isEmpty() ? null : bounds.getCenter();
}

export default class extends AbstractMapController<
    MapOptions,
    MapLibreMapOptions,
    maplibregl.Map,
    MarkerOptions,
    maplibregl.Marker,
    PopupOptions,
    maplibregl.Popup,
    ShapeOptions,
    Shape,
    ShapeOptions,
    Shape,
    ShapeOptions,
    Shape,
    ShapeOptions,
    Shape
> {
    declare map: maplibregl.Map;

    private styleLoaded = false;

    disconnect(): void {
        this.map?.remove();
        this.styleLoaded = false;
        this.isConnected = false;

        this.markers.clear();
        this.polygons.clear();
        this.polylines.clear();
        this.circles.clear();
        this.rectangles.clear();
        this.infoWindows.length = 0;
    }

    public centerValueChanged(): void {
        if (this.isConnected && this.hasCenterValue && this.centerValue) {
            this.map.setCenter(this.centerValue);
        }
    }

    public zoomValueChanged(): void {
        if (this.isConnected && this.hasZoomValue && null !== this.zoomValue) {
            this.map.setZoom(this.zoomValue);
        }
    }

    public minZoomValueChanged(): void {
        if (this.isConnected) {
            this.map.setMinZoom(this.hasMinZoomValue ? this.minZoomValue : null);
        }
    }

    public maxZoomValueChanged(): void {
        if (this.isConnected) {
            this.map.setMaxZoom(this.hasMaxZoomValue ? this.maxZoomValue : null);
        }
    }

    protected dispatchEvent(name: string, payload: Record<string, unknown> = {}): void {
        payload.maplibregl = maplibregl;
        this.dispatch(name, {
            prefix: 'ux:map',
            detail: payload,
        });
    }

    protected doCreateMap({
        definition,
    }: {
        definition: MapDefinition<MapOptions, MapLibreMapOptions>;
    }): maplibregl.Map {
        const { center, zoom, minZoom, maxZoom, options, bridgeOptions = {} } = definition;
        const { style, bearing, pitch, navigationControlOptions } = options;

        if (!maplibregl.getWorkerUrl()) {
            maplibregl.setWorkerUrl(resolveWorkerUrl());
        }

        // A page restored from the cache of Turbo still has the elements of the previous map
        this.element.replaceChildren();

        const map = new maplibregl.Map({
            container: this.element,
            style,
            bearing,
            pitch,
            center: center ?? undefined,
            zoom: zoom ?? undefined,
            minZoom: minZoom ?? undefined,
            maxZoom: maxZoom ?? undefined,
            ...bridgeOptions,
        });

        map.on('styledataloading', () => {
            this.styleLoaded = false;
        });
        map.on('style.load', () => {
            this.styleLoaded = true;
        });
        map.on('click', (event) => this.onMapClick(event));

        if (navigationControlOptions) {
            const { position, ...controlOptions } = navigationControlOptions;
            map.addControl(new maplibregl.NavigationControl({ ...controlOptions, visualizePitch: true }), position);
        }

        return map;
    }

    protected doCreateMarker({
        definition,
    }: {
        definition: MarkerDefinition<MarkerOptions, PopupOptions>;
    }): maplibregl.Marker {
        const { '@id': _id, position, title, infoWindow, icon, bridgeOptions = {} } = definition;

        const markerOptions: MarkerOptions = { ...bridgeOptions };
        if (icon) {
            if (Object.prototype.hasOwnProperty.call(bridgeOptions, 'element')) {
                console.warn(
                    '[Symfony UX Map] Defining "bridgeOptions.element" for a marker with a custom icon is not supported and will be ignored.'
                );
            }

            markerOptions.element = document.createElement('div');
        }

        const marker = new maplibregl.Marker(markerOptions).setLngLat(position);

        if (title) {
            marker.getElement().title = title;
            marker.getElement().setAttribute('aria-label', title);
        }

        if (icon) {
            this.doCreateIcon({ definition: icon, element: marker });
        }

        marker.addTo(this.map);

        if (infoWindow) {
            this.createInfoWindow({ definition: infoWindow, element: marker });
        }

        return marker;
    }

    protected doRemoveMarker(marker: maplibregl.Marker): void {
        marker.remove();
    }

    protected doCreatePolygon({ definition }: { definition: PolygonDefinition<ShapeOptions, PopupOptions> }): Shape {
        const { points, infoWindow, bridgeOptions } = definition;
        const geometry: ShapeGeometry = { type: 'Polygon', coordinates: polygonCoordinates(points) };

        return this.createShape(geometry, { infoWindow, bridgeOptions });
    }

    protected doRemovePolygon(polygon: Shape): void {
        polygon.remove();
    }

    protected doCreatePolyline({ definition }: { definition: PolylineDefinition<ShapeOptions, PopupOptions> }): Shape {
        const { points, infoWindow, bridgeOptions } = definition;
        const geometry: ShapeGeometry = { type: 'LineString', coordinates: polylineCoordinates(points) };

        return this.createShape(geometry, { infoWindow, bridgeOptions });
    }

    protected doRemovePolyline(polyline: Shape): void {
        polyline.remove();
    }

    protected doCreateCircle({ definition }: { definition: CircleDefinition<ShapeOptions, PopupOptions> }): Shape {
        const { center, radius, infoWindow, bridgeOptions } = definition;
        const geometry: ShapeGeometry = { type: 'Polygon', coordinates: circleCoordinates(center, radius) };

        return this.createShape(geometry, { infoWindow, bridgeOptions, anchor: toPosition(center) });
    }

    protected doRemoveCircle(circle: Shape): void {
        circle.remove();
    }

    protected doCreateRectangle({
        definition,
    }: {
        definition: RectangleDefinition<ShapeOptions, PopupOptions>;
    }): Shape {
        const { southWest, northEast, infoWindow, bridgeOptions } = definition;
        const geometry: ShapeGeometry = { type: 'Polygon', coordinates: rectangleCoordinates(southWest, northEast) };

        return this.createShape(geometry, { infoWindow, bridgeOptions });
    }

    protected doRemoveRectangle(rectangle: Shape): void {
        rectangle.remove();
    }

    protected doCreateInfoWindow({
        definition,
        element,
    }: {
        definition: Omit<InfoWindowDefinition<PopupOptions>, 'position'>;
        element: maplibregl.Marker | Shape;
    }): maplibregl.Popup {
        const { headerContent, content, opened, autoClose, bridgeOptions = {} } = definition;

        const popup = new maplibregl.Popup({ closeOnClick: autoClose, ...bridgeOptions }).setHTML(
            [headerContent, content].filter((x) => x).join('<br>')
        );

        popup.on('open', () => {
            if (autoClose) {
                this.closePopups({ except: popup });
            }
        });

        element.setPopup(popup);

        if (opened) {
            // Nobody asked for this info window, so opening it must not move the focus nor scroll the page
            const { focusAfterOpen } = popup.options;
            popup.options.focusAfterOpen = bridgeOptions.focusAfterOpen ?? false;

            if (element instanceof Shape) {
                element.openPopup();
            } else {
                element.togglePopup();
            }

            popup.options.focusAfterOpen = focusAfterOpen;
        }

        return popup;
    }

    protected doCreateIcon({ definition, element }: { definition: Icon; element: maplibregl.Marker }): void {
        const { type, width, height } = definition;
        const markerElement = element.getElement();

        markerElement.style.width = `${width}px`;
        markerElement.style.height = `${height}px`;

        if (type === IconTypes.Svg) {
            markerElement.innerHTML = definition.html;
        } else if (type === IconTypes.UxIcon) {
            markerElement.innerHTML = definition._generated_html;
        } else if (type === IconTypes.Url) {
            const image = document.createElement('img');
            image.src = definition.url;
            image.alt = '';
            image.width = width;
            image.height = height;
            markerElement.replaceChildren(image);
        } else {
            throw new Error(`Unsupported icon type: ${type}.`);
        }
    }

    protected doFitBoundsToMarkers(): void {
        if (this.markers.size === 0) {
            return;
        }

        const bounds = new maplibregl.LngLatBounds();
        this.markers.forEach((marker) => {
            bounds.extend(marker.getLngLat());
        });

        const { clientWidth, clientHeight } = this.element;
        const padding = Math.min(FIT_BOUNDS_PADDING, Math.floor(Math.min(clientWidth, clientHeight) / 4));

        this.map.fitBounds(bounds, {
            bearing: this.map.getBearing(),
            padding,
            maxZoom: FIT_BOUNDS_MAX_ZOOM,
            animate: false,
        });
    }

    private createShape(
        geometry: ShapeGeometry,
        {
            infoWindow,
            bridgeOptions = {},
            anchor,
        }: {
            infoWindow?: Omit<InfoWindowDefinition<PopupOptions>, 'position'>;
            bridgeOptions?: ShapeOptions;
            anchor?: Position;
        }
    ): Shape {
        const shape = new Shape(
            this.map,
            geometry,
            bridgeOptions,
            anchor ?? getBoundsCenter(geometry),
            this.styleLoaded
        );

        if (infoWindow) {
            this.createInfoWindow({ definition: infoWindow, element: shape });
        }

        return shape;
    }

    private onMapClick({ originalEvent, point, lngLat }: MapMouseEvent): void {
        // MapLibre also reports the clicks on the markers and the popups
        if (originalEvent.target !== this.map.getCanvas()) {
            return;
        }

        const shapes = [this.polygons, this.polylines, this.circles, this.rectangles]
            .flatMap((drawings) => [...drawings.values()])
            .filter((shape) => shape.getPopup());
        const layers = shapes.flatMap(({ layerIds }) => layerIds).filter((layerId) => this.map.getLayer(layerId));

        const [feature] = this.map.queryRenderedFeatures(
            [
                [point.x - CLICK_TOLERANCE, point.y - CLICK_TOLERANCE],
                [point.x + CLICK_TOLERANCE, point.y + CLICK_TOLERANCE],
            ],
            { layers }
        );

        // An open popup closes itself on this same click, so it can only be moved afterwards
        queueMicrotask(() => shapes.find(({ id }) => id === feature?.source)?.openPopup(lngLat));
    }

    private closePopups({ except }: { except: maplibregl.Popup }): void {
        this.infoWindows.forEach((popup) => {
            if (popup !== except) {
                popup.remove();
            }
        });
    }
}
