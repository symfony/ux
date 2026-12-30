/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import type { Point } from '@symfony/ux-map';

export type Position = [number, number];

const EARTH_RADIUS = 6371008.8;
const CIRCLE_SIDES = 64;

const toRadians = (degrees: number): number => (degrees * Math.PI) / 180;
const toDegrees = (radians: number): number => (radians * 180) / Math.PI;

export function toPosition({ lat, lng }: Point): Position {
    return [lng, lat];
}

function closeRing(ring: Position[]): Position[] {
    const first = ring[0];
    const last = ring[ring.length - 1];

    if (!first || (first[0] === last[0] && first[1] === last[1])) {
        return ring;
    }

    return [...ring, first];
}

export function polygonCoordinates(points: Point[] | Point[][]): Position[][] {
    const rings = (Array.isArray(points[0]) ? points : [points]) as Point[][];

    return rings.map((ring) => closeRing(ring.map(toPosition)));
}

export function polylineCoordinates(points: Point[]): Position[] {
    return points.map(toPosition);
}

export function rectangleCoordinates(southWest: Point, northEast: Point): Position[][] {
    return polygonCoordinates([
        southWest,
        { lat: southWest.lat, lng: northEast.lng },
        northEast,
        { lat: northEast.lat, lng: southWest.lng },
    ]);
}

export function circleCoordinates(center: Point, radius: number): Position[][] {
    const angularDistance = radius / EARTH_RADIUS;
    const centerLat = toRadians(center.lat);
    const centerLng = toRadians(center.lng);
    const ring: Position[] = [];

    for (let side = 0; side < CIRCLE_SIDES; side++) {
        const bearing = (-2 * Math.PI * side) / CIRCLE_SIDES;
        const lat = Math.asin(
            Math.sin(centerLat) * Math.cos(angularDistance) +
                Math.cos(centerLat) * Math.sin(angularDistance) * Math.cos(bearing)
        );
        const lng =
            centerLng +
            Math.atan2(
                Math.sin(bearing) * Math.sin(angularDistance) * Math.cos(centerLat),
                Math.cos(angularDistance) - Math.sin(centerLat) * Math.sin(lat)
            );

        ring.push([toDegrees(lng), toDegrees(lat)]);
    }

    return [closeRing(ring)];
}
