import type { Map as MapLibreMap, Popup } from 'maplibre-gl';
import { describe, expect, it } from 'vitest';
import { Shape, type ShapeGeometry } from '../../src/shape';

type Listener = { type: string; callback: () => void };

class FakeMap {
    sources = new Map<string, unknown>();
    layers = new Map<string, { id: string; paint: Record<string, unknown> }>();
    listeners = new Set<Listener>();
    calls: string[] = [];
    canvas = { style: { cursor: '' } };

    on(type: string, layersOrCallback: string[] | (() => void), callback?: () => void) {
        const listener = { type, callback: callback ?? (layersOrCallback as () => void) };
        this.listeners.add(listener);

        return { unsubscribe: () => this.listeners.delete(listener) };
    }

    fire(type: string) {
        for (const listener of this.listeners) {
            if (listener.type === type) {
                listener.callback();
            }
        }
    }

    addSource(id: string, source: unknown) {
        this.sources.set(id, source);
    }

    addLayer(layer: { id: string; paint: Record<string, unknown> }) {
        this.layers.set(layer.id, layer);
    }

    getSource(id: string) {
        return this.sources.get(id);
    }

    getLayer(id: string) {
        return this.layers.get(id);
    }

    removeSource(id: string) {
        this.calls.push(`source ${id}`);
        this.sources.delete(id);
    }

    removeLayer(id: string) {
        this.calls.push(`layer ${id}`);
        this.layers.delete(id);
    }

    getCanvas() {
        return this.canvas;
    }
}

class FakePopup {
    lngLat: unknown = null;
    isOpen = false;

    setLngLat(lngLat: unknown) {
        this.lngLat = lngLat;

        return this;
    }

    addTo() {
        this.isOpen = true;

        return this;
    }

    remove() {
        this.isOpen = false;

        return this;
    }
}

const polygon: ShapeGeometry = {
    type: 'Polygon',
    coordinates: [
        [
            [0, 0],
            [1, 0],
            [1, 1],
            [0, 0],
        ],
    ],
};
const line: ShapeGeometry = {
    type: 'LineString',
    coordinates: [
        [0, 0],
        [1, 1],
    ],
};
const asMap = (map: FakeMap) => map as unknown as MapLibreMap;
const asPopup = (popup: FakePopup) => popup as unknown as Popup;

describe('Shape', () => {
    it('adds nothing before the style is loaded', () => {
        const map = new FakeMap();
        const shape = new Shape(asMap(map), polygon, {}, [0, 0], false);
        const sourcesBeforeLoad = map.sources.size;

        map.fire('style.load');

        expect(sourcesBeforeLoad).toBe(0);
        expect([...map.sources.keys()]).toEqual([shape.id]);
        expect([...map.layers.keys()]).toEqual([`${shape.id}-fill`, `${shape.id}-line`]);
    });

    it('adds itself at once when the style is loaded', () => {
        const map = new FakeMap();

        const shape = new Shape(asMap(map), polygon, {}, [0, 0], true);

        expect(map.sources.get(shape.id)).toEqual({
            type: 'geojson',
            data: { type: 'Feature', properties: {}, geometry: polygon },
        });
        expect([...map.layers.keys()]).toEqual(shape.layerIds);
    });

    it('adds itself again after the style is replaced', () => {
        const map = new FakeMap();
        const shape = new Shape(asMap(map), polygon, {}, [0, 0], true);
        map.sources.clear();
        map.layers.clear();

        map.fire('style.load');

        expect([...map.sources.keys()]).toEqual([shape.id]);
        expect([...map.layers.keys()]).toEqual(shape.layerIds);
    });

    it('draws a line without a fill layer', () => {
        const map = new FakeMap();

        const shape = new Shape(asMap(map), line, {}, [0, 0], true);

        expect(shape.layerIds).toEqual([`${shape.id}-line`]);
        expect([...map.layers.keys()]).toEqual([`${shape.id}-line`]);
    });

    it('merges the given paint with the default one', () => {
        const map = new FakeMap();

        const shape = new Shape(asMap(map), polygon, { fill: { paint: { 'fill-color': 'red' } } }, [0, 0], true);

        expect(map.layers.get(`${shape.id}-fill`)?.paint).toEqual({ 'fill-color': 'red', 'fill-opacity': 0.2 });
        expect(map.layers.get(`${shape.id}-line`)?.paint).toEqual({ 'line-color': '#3388ff', 'line-width': 3 });
    });

    it('opens its popup at its anchor by default', () => {
        const map = new FakeMap();
        const popup = new FakePopup();
        const shape = new Shape(asMap(map), polygon, {}, [4, 5], true).setPopup(asPopup(popup));

        shape.openPopup();

        expect(shape.getPopup()).toBe(popup);
        expect(popup.isOpen).toBe(true);
        expect(popup.lngLat).toEqual([4, 5]);
    });

    it('opens its popup at the given position', () => {
        const map = new FakeMap();
        const popup = new FakePopup();
        const shape = new Shape(asMap(map), polygon, {}, [4, 5], true).setPopup(asPopup(popup));

        shape.openPopup([1, 2]);

        expect(popup.lngLat).toEqual([1, 2]);
    });

    it('keeps its popup closed when it has no position', () => {
        const map = new FakeMap();
        const popup = new FakePopup();
        const shape = new Shape(asMap(map), line, {}, null, true).setPopup(asPopup(popup));

        shape.openPopup();

        expect(popup.isOpen).toBe(false);
    });

    it('shows a pointer cursor only when it has a popup', () => {
        const map = new FakeMap();
        const shape = new Shape(asMap(map), polygon, {}, [0, 0], true);
        map.fire('mouseenter');
        const cursorWithoutPopup = map.canvas.style.cursor;
        shape.setPopup(asPopup(new FakePopup()));

        map.fire('mouseenter');
        const cursorInside = map.canvas.style.cursor;
        map.fire('mouseleave');
        const cursorOutside = map.canvas.style.cursor;

        expect(cursorWithoutPopup).toBe('');
        expect(cursorInside).toBe('pointer');
        expect(cursorOutside).toBe('');
    });

    it('removes its layers before its source', () => {
        const map = new FakeMap();
        const popup = new FakePopup();
        const shape = new Shape(asMap(map), polygon, {}, [0, 0], true).setPopup(asPopup(popup));
        shape.openPopup();
        map.fire('mouseenter');

        shape.remove();

        expect(map.calls).toEqual([`layer ${shape.id}-fill`, `layer ${shape.id}-line`, `source ${shape.id}`]);
        expect(popup.isOpen).toBe(false);
        expect(map.canvas.style.cursor).toBe('');
        expect(map.listeners.size).toBe(0);
    });

    it('never appears when removed before the style is loaded', () => {
        const map = new FakeMap();
        const shape = new Shape(asMap(map), polygon, {}, [0, 0], false);

        shape.remove();
        map.fire('style.load');

        expect(map.sources.size).toBe(0);
        expect(map.layers.size).toBe(0);
    });
});
