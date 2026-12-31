import { describe, expect, it } from 'vitest';
import {
    circleCoordinates,
    type Position,
    polygonCoordinates,
    polylineCoordinates,
    rectangleCoordinates,
    toPosition,
} from '../../src/geometry';

const EARTH_RADIUS = 6371008.8;

function distance([lngA, latA]: Position, [lngB, latB]: Position): number {
    const toRadians = (degrees: number) => (degrees * Math.PI) / 180;
    const halfLat = toRadians(latB - latA) / 2;
    const halfLng = toRadians(lngB - lngA) / 2;
    const h = Math.sin(halfLat) ** 2 + Math.cos(toRadians(latA)) * Math.cos(toRadians(latB)) * Math.sin(halfLng) ** 2;

    return 2 * EARTH_RADIUS * Math.asin(Math.sqrt(h));
}

describe('geometry', () => {
    it('puts the longitude first', () => {
        const point = { lat: 48.8566, lng: 2.3522 };

        const position = toPosition(point);

        expect(position).toEqual([2.3522, 48.8566]);
    });

    it('closes the ring of a polygon and puts the longitude first', () => {
        const points = [
            { lat: 1, lng: 2 },
            { lat: 3, lng: 4 },
            { lat: 5, lng: 6 },
        ];

        const coordinates = polygonCoordinates(points);

        expect(coordinates).toEqual([
            [
                [2, 1],
                [4, 3],
                [6, 5],
                [2, 1],
            ],
        ]);
    });

    it('keeps the holes of a polygon', () => {
        const outer = [
            { lat: 0, lng: 0 },
            { lat: 0, lng: 9 },
            { lat: 9, lng: 9 },
        ];
        const hole = [
            { lat: 1, lng: 2 },
            { lat: 1, lng: 5 },
            { lat: 4, lng: 5 },
        ];

        const coordinates = polygonCoordinates([outer, hole]);

        expect(coordinates).toEqual([
            [
                [0, 0],
                [9, 0],
                [9, 9],
                [0, 0],
            ],
            [
                [2, 1],
                [5, 1],
                [5, 4],
                [2, 1],
            ],
        ]);
    });

    it('does not close a ring twice', () => {
        const points = [
            { lat: 1, lng: 2 },
            { lat: 3, lng: 4 },
            { lat: 5, lng: 6 },
            { lat: 1, lng: 2 },
        ];

        const coordinates = polygonCoordinates(points);

        expect(coordinates).toEqual([
            [
                [2, 1],
                [4, 3],
                [6, 5],
                [2, 1],
            ],
        ]);
    });

    it('keeps the points of a polyline in order', () => {
        const points = [
            { lat: 5, lng: 6 },
            { lat: 1, lng: 2 },
            { lat: 3, lng: 4 },
        ];

        const coordinates = polylineCoordinates(points);

        expect(coordinates).toEqual([
            [6, 5],
            [2, 1],
            [4, 3],
        ]);
    });

    it('draws a rectangle from its corners', () => {
        const southWest = { lat: 44, lng: 0 };
        const northEast = { lat: 46, lng: 4 };

        const coordinates = rectangleCoordinates(southWest, northEast);

        expect(coordinates).toEqual([
            [
                [0, 44],
                [4, 44],
                [4, 46],
                [0, 46],
                [0, 44],
            ],
        ]);
    });

    it('keeps every point of a circle at the given radius', () => {
        const center = { lat: 48.8566, lng: 2.3522 };
        const radius = 50_000;

        const [ring] = circleCoordinates(center, radius);

        const errors = ring.map((position) => Math.abs(distance([center.lng, center.lat], position) - radius));
        expect(ring).toHaveLength(65);
        expect(ring[64]).toEqual(ring[0]);
        expect(Math.max(...errors)).toBeLessThan(1);
    });

    it('keeps a circle continuous across the antimeridian', () => {
        const center = { lat: 0, lng: 179.9 };

        const [ring] = circleCoordinates(center, 50_000);

        const longitudes = ring.map(([lng]) => lng);
        expect(Math.max(...longitudes) - Math.min(...longitudes)).toBeLessThan(2);
        expect(Math.max(...longitudes)).toBeGreaterThan(180);
    });
});
