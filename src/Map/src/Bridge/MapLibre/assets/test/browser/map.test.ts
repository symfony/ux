import { expect, type Page, test } from '@playwright/test';
import { getSymfonyKernelVersionId } from '../../../../../../../../test/playwright-helpers';

const VALUE_PREFIX = 'data-symfony--ux-maplibre-map--map';
const FIT_BOUNDS_PAGE = '/ux-map/with-markers-and-fit-bounds-to-markers?renderer=maplibre';

test.beforeEach(async ({ page }) => {
    await page.addInitScript(() => {
        window.uxMapEvents = [];
        document.addEventListener('ux:map:connect', (event) => {
            window.uxMap = event.detail;
            window.uxMapEvents.push(event.type);
        });
        document.addEventListener('ux:map:marker:after-create', (event) => {
            window.uxMapEvents.push(event.type);
        });
    });
});

async function expectMapToBeVisible(page: Page) {
    await expect(page.getByTestId('map')).toBeVisible();
    await expect(page.getByTestId('map').locator('canvas.maplibregl-canvas')).toHaveCount(1);
    await page.waitForFunction(() => window.uxMap?.map.isStyleLoaded());
}

function getMarkers(page: Page) {
    return page.getByTestId('map').locator('.maplibregl-marker');
}

async function setValue(page: Page, name: string, value: unknown) {
    await page
        .getByTestId('map')
        .evaluate(
            (element, [attribute, json]) => element.setAttribute(attribute, json),
            [`${VALUE_PREFIX}-${name}-value`, JSON.stringify(value)]
        );
}

function createMarkerDefinition(id: string, title: string, lat: number, lng: number, infoWindow: unknown = null) {
    return { position: { lat, lng }, title, infoWindow, extra: [], icon: null, id: null, '@id': id };
}

function createInfoWindowDefinition(content: string, options: { opened?: boolean; autoClose?: boolean } = {}) {
    return { headerContent: null, content, opened: false, autoClose: true, extra: [], ...options };
}

function createSquareDefinition(id: string, [west, south, east, north]: number[], infoWindow: unknown) {
    const points = [
        { lat: south, lng: west },
        { lat: south, lng: east },
        { lat: north, lng: east },
        { lat: north, lng: west },
    ];

    return { points, title: null, infoWindow, extra: [], id: null, '@id': id };
}

function getPopups(page: Page) {
    return page.getByTestId('map').locator('.maplibregl-popup');
}

async function expectOneInfoWindowToBeOpenedAndContainText(page: Page, text: string) {
    await expect(getPopups(page)).toHaveCount(1);
    await expect(getPopups(page)).toBeInViewport();
    await expect(getPopups(page)).toContainText(text);
}

async function waitForIdle(page: Page) {
    await page.evaluate(() => {
        const { map } = window.uxMap;

        return new Promise<void>((resolve) => {
            map.once('idle', () => resolve());
            map.triggerRepaint();
        });
    });
}

async function getScreenPosition(page: Page, lngLat: [number, number]) {
    return page.evaluate((lngLat) => {
        const { map } = window.uxMap;
        const { x, y } = map.project(lngLat);
        const container = map.getContainer().getBoundingClientRect();

        return { x: x + container.x, y: y + container.y };
    }, lngLat);
}

async function clickAt(page: Page, lngLat: [number, number]) {
    const { x, y } = await getScreenPosition(page, lngLat);
    await page.mouse.click(x, y);
}

async function hoverAt(page: Page, lngLat: [number, number]) {
    const { x, y } = await getScreenPosition(page, lngLat);
    await page.mouse.move(x, y);
}

async function getCursor(page: Page) {
    return page.evaluate(() => window.uxMap.map.getCanvas().style.cursor);
}

async function getShapeLayers(page: Page): Promise<string[]> {
    return page.evaluate(() => window.uxMap.map.getLayersOrder().filter((id) => id.startsWith('ux-map-')));
}

test('Can render basic map', async ({ page }) => {
    await page.goto('/ux-map/basic?renderer=maplibre');
    await expectMapToBeVisible(page);

    const zoom = await page.evaluate(() => window.uxMap.map.getZoom());

    expect(zoom).toBe(12);
    await expect(page.getByTestId('map').locator('.maplibregl-ctrl-zoom-in')).toBeVisible();
    await expect(page.getByTestId('map').locator('.maplibregl-ctrl-zoom-out')).toBeVisible();
    await expect(page.getByTestId('map').locator('.maplibregl-ctrl-compass')).toBeVisible();
});

test('Can render markers and fit bounds to marker', async ({ page }) => {
    await page.goto(FIT_BOUNDS_PAGE);
    await expectMapToBeVisible(page);

    const markers = getMarkers(page);
    await expect(markers, '2 markers should be present').toHaveCount(2);
    for (const marker of await markers.all()) {
        await expect(marker).toBeInViewport();
    }

    await expect(markers.nth(0)).toHaveAttribute('title', 'Paris');
    await expect(markers.nth(0)).toHaveAttribute('aria-label', 'Paris');
    await expect(markers.nth(1)).toHaveAttribute('title', 'Lyon');
    await expect(markers.nth(1)).toHaveAttribute('aria-label', 'Lyon');
});

test('Can render markers, zoomed on Paris, Lyon marker should be hidden', async ({ page }) => {
    await page.goto('/ux-map/with-markers-and-zoomed-on-paris?renderer=maplibre');
    await expectMapToBeVisible(page);

    const markers = getMarkers(page);
    await expect(markers).toHaveCount(2);
    await expect(markers.nth(0)).toHaveAttribute('title', 'Paris');
    await expect(markers.nth(0)).toBeInViewport();
    await expect(markers.nth(1)).toHaveAttribute('title', 'Lyon');
    await expect(markers.nth(1), 'The "Lyon" marker should not be visible').not.toBeInViewport();
});

test('Can render markers with custom icons', async ({ page }) => {
    await page.goto('/ux-map/with-markers-and-custom-icons?renderer=maplibre');
    await expectMapToBeVisible(page);

    const markers = getMarkers(page);
    await expect(markers, '3 markers should be present').toHaveCount(3);
    for (const marker of await markers.all()) {
        await expect(marker).toBeInViewport();
    }

    await expect(markers.nth(0)).toHaveAttribute('title', 'Paris');
    expect(await markers.nth(0).innerHTML()).toEqual(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M8.21 17c.44-.85.85-1.84 1.23-3H9v-2h1c.61-2.6 1-5.87 1-10h2c0 4.13.4 7.4 1 10h1v2h-.44c.38 1.16.79 2.15 1.23 3H17v2l2 3h-2.42c-.77-1.76-2.53-3-4.58-3s-3.81 1.24-4.58 3H5l2-3l-.03-2zm4.38-3h-1.18a22 22 0 0 1-1.13 3h3.44c-.4-.87-.79-1.87-1.13-3"></path></svg>'
    );

    await expect(markers.nth(1)).toHaveAttribute('title', 'Lyon');
    expect(await markers.nth(1).innerHTML()).toEqual(
        '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4"></path></svg>'
    );

    await expect(markers.nth(2)).toHaveAttribute('title', 'Bordeaux');
    await expect(markers.nth(2).locator('img')).toHaveAttribute(
        'src',
        getSymfonyKernelVersionId() >= 70200
            ? '/assets/icons/mdi/glass-wine-SOLVwOG.svg'
            : '/assets/icons/mdi/glass-wine-48e2d5c0e18f9b07dab82e113ec7490e.svg'
    );
});

test('Fits a single marker at a readable zoom', async ({ page }) => {
    await page.goto(FIT_BOUNDS_PAGE);
    await expectMapToBeVisible(page);

    await setValue(page, 'markers', [createMarkerDefinition('lille', 'Lille', 50.6292, 3.0573)]);

    await expect(getMarkers(page)).toHaveCount(1);
    await expect.poll(() => page.evaluate(() => window.uxMap.map.getZoom())).toBe(17);
});

test('Fits markers in a very small container', async ({ page }) => {
    const warnings: string[] = [];
    page.on('console', (message) => warnings.push(message.text()));
    await page.goto(FIT_BOUNDS_PAGE);
    await expectMapToBeVisible(page);

    await page.getByTestId('map').evaluate((element) => {
        element.style.height = '70px';
        element.replaceWith(element.cloneNode(true));
    });

    await expect
        .poll(() => page.evaluate(() => window.uxMapEvents.filter((type) => 'ux:map:connect' === type).length))
        .toBe(2);
    await expectMapToBeVisible(page);
    await expect(getMarkers(page)).toHaveCount(2);
    expect(warnings.filter((warning) => warning.includes('cannot fit'))).toEqual([]);
});

test('Keeps the markers when the style cannot be loaded', async ({ page }) => {
    const errors: Error[] = [];
    page.on('pageerror', (error) => errors.push(error));
    await page.route('**/ux-map-style.json', (route) => route.abort());

    await page.goto(FIT_BOUNDS_PAGE);

    await expect(getMarkers(page)).toHaveCount(2);
    expect(errors).toEqual([]);
});

test('Frees the map when it leaves the page', async ({ page }) => {
    await page.goto(FIT_BOUNDS_PAGE);
    await expectMapToBeVisible(page);

    const childrenCount = await page.getByTestId('map').evaluate(async (element) => {
        window.uxMapParent = element.parentElement;
        window.uxMapElement = element;
        element.remove();
        await new Promise((resolve) => setTimeout(resolve));

        return element.childElementCount;
    });
    await page.evaluate(() => window.uxMapParent.append(window.uxMapElement));

    expect(childrenCount).toBe(0);
    await expectMapToBeVisible(page);
    await expect(getMarkers(page)).toHaveCount(2);
});

test('Restores a map from a cached copy of the page', async ({ page }) => {
    await page.goto(FIT_BOUNDS_PAGE);
    await expectMapToBeVisible(page);

    await page.getByTestId('map').evaluate((element) => element.replaceWith(element.cloneNode(true)));

    await expect
        .poll(() => page.evaluate(() => window.uxMapEvents.filter((type) => 'ux:map:connect' === type).length))
        .toBe(2);
    await expectMapToBeVisible(page);
    await expect(getMarkers(page)).toHaveCount(2);
});

test('Applies a change made while the map was detached', async ({ page }) => {
    await page.goto(FIT_BOUNDS_PAGE);
    await expectMapToBeVisible(page);

    await page.getByTestId('map').evaluate(
        async (element, [name, value]) => {
            const parent = element.parentElement;
            element.remove();
            await new Promise((resolve) => setTimeout(resolve));
            window.uxMapEvents = [];
            element.setAttribute(name, value);
            await new Promise((resolve) => setTimeout(resolve));
            parent.append(element);
        },
        [`${VALUE_PREFIX}-markers-value`, JSON.stringify([createMarkerDefinition('lille', 'Lille', 50.6292, 3.0573)])]
    );

    await expect(getMarkers(page)).toHaveCount(1);
    await expect(getMarkers(page)).toHaveAttribute('title', 'Lille');
    const events = await page.evaluate(() => window.uxMapEvents);
    expect(events).toEqual(['ux:map:marker:after-create', 'ux:map:connect']);
});

test('Follows the center and the zoom', async ({ page }) => {
    await page.goto('/ux-map/basic?renderer=maplibre');
    await expectMapToBeVisible(page);

    await page.getByTestId('map').evaluate((element, prefix) => {
        element.setAttribute(`${prefix}-center-value`, JSON.stringify({ lat: 45.764, lng: 4.8357 }));
        element.setAttribute(`${prefix}-zoom-value`, '9');
    }, VALUE_PREFIX);

    await expect
        .poll(() =>
            page.evaluate(() => {
                const { lat, lng } = window.uxMap.map.getCenter();

                return { lat, lng, zoom: window.uxMap.map.getZoom() };
            })
        )
        .toEqual({ lat: 45.764, lng: 4.8357, zoom: 9 });
});

test('Applies a zoom changed while the map was detached', async ({ page }) => {
    const errors: Error[] = [];
    page.on('pageerror', (error) => errors.push(error));
    page.on('console', (message) => 'error' === message.type() && errors.push(new Error(message.text())));
    await page.goto('/ux-map/basic?renderer=maplibre');
    await expectMapToBeVisible(page);

    await page.getByTestId('map').evaluate(async (element, prefix) => {
        const parent = element.parentElement;
        element.remove();
        await new Promise((resolve) => setTimeout(resolve));
        element.setAttribute(`${prefix}-zoom-value`, '9');
        parent.append(element);
    }, VALUE_PREFIX);

    await expect.poll(() => page.evaluate(() => window.uxMap.map.getZoom())).toBe(9);
    expect(errors).toEqual([]);
});

test('Uses the worker URL set by the application', async ({ page }) => {
    await page.addInitScript(() => {
        document.addEventListener('ux:map:pre-connect', (event) => {
            const { imports } = JSON.parse(document.querySelector('script[type="importmap"]').textContent);
            const { maplibregl } = event.detail;
            maplibregl.setWorkerUrl(`${imports['maplibre-gl/dist/maplibre-gl-worker.mjs']}?custom`);
        });
    });

    await page.goto('/ux-map/basic?renderer=maplibre');
    await expectMapToBeVisible(page);

    const workerUrl = await page.evaluate(() => window.uxMap.maplibregl.getWorkerUrl());
    expect(workerUrl).toMatch(/\?custom$/);
});

test('Loads its worker', async ({ page }) => {
    const errors: string[] = [];
    page.on('console', (message) => 'error' === message.type() && errors.push(message.text()));

    await page.goto('/ux-map/with-polygons?renderer=maplibre');
    await expectMapToBeVisible(page);
    await waitForIdle(page);

    const featuresCount = await page.evaluate(() => window.uxMap.map.queryRenderedFeatures().length);
    expect(featuresCount).toBeGreaterThan(0);
    expect(errors).toEqual([]);
});

test('Can render markers and info windows', async ({ page }) => {
    await page.goto('/ux-map/with-markers-and-info-windows?renderer=maplibre');
    await expectMapToBeVisible(page);
    await expect(getMarkers(page)).toHaveCount(2);

    await expectOneInfoWindowToBeOpenedAndContainText(page, 'Capital of France');

    await getMarkers(page).nth(1).click();
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'Famous for its gastronomy');
});

test('Opens the info window of a marker with the keyboard', async ({ page }) => {
    await page.goto('/ux-map/with-markers-and-info-windows?renderer=maplibre');
    await expectMapToBeVisible(page);

    await getMarkers(page).nth(1).focus();
    await page.keyboard.press('Enter');

    await expectOneInfoWindowToBeOpenedAndContainText(page, 'Famous for its gastronomy');
});

test('Can render polygons', async ({ page }) => {
    await page.goto('/ux-map/with-polygons?renderer=maplibre');
    await expectMapToBeVisible(page);
    await waitForIdle(page);

    await clickAt(page, [6, 47.5]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A weird shape on France');

    await page.evaluate(() => window.uxMap.map.jumpTo({ center: [12, 43] }));
    await waitForIdle(page);
    await clickAt(page, [11.5, 44]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A polygon covering some of the main cities in Italy');
});

test('Does not open the info window of a polygon from its hole', async ({ page }) => {
    await page.goto('/ux-map/with-polygons?renderer=maplibre');
    await expectMapToBeVisible(page);
    await waitForIdle(page);

    await clickAt(page, [3, 47.3]);

    await expect(getPopups(page)).toHaveCount(0);
});

test('Can render polylines', async ({ page }) => {
    await page.goto('/ux-map/with-polylines?renderer=maplibre');
    await expectMapToBeVisible(page);
    await waitForIdle(page);
    const paris = await getScreenPosition(page, [2.3522, 48.8566]);
    const lyon = await getScreenPosition(page, [4.8357, 45.764]);

    await page.mouse.click((paris.x + lyon.x) / 2, (paris.y + lyon.y) / 2);

    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A line passing through Paris, Lyon, Marseille, Bordeaux');
});

test('Can render circles', async ({ page }) => {
    await page.goto('/ux-map/with-circles?renderer=maplibre');
    await expectMapToBeVisible(page);
    await waitForIdle(page);

    await clickAt(page, [2.3522, 48.8566]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A 50km radius circle centered on Paris');

    await clickAt(page, [4.8357, 45.764]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A 30km radius circle centered on Lyon');
});

test('Can render rectangles', async ({ page }) => {
    await page.goto('/ux-map/with-rectangles?renderer=maplibre');
    await expectMapToBeVisible(page);
    await waitForIdle(page);

    await clickAt(page, [2.7, 49.7]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A rectangle from Paris to Lille');

    await clickAt(page, [2, 45.5]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A rectangle from Bordeaux to Lyon');
});

test('Opens only the info window of a marker placed over a polygon', async ({ page }) => {
    await page.goto('/ux-map/with-polygons?renderer=maplibre');
    await expectMapToBeVisible(page);
    await setValue(page, 'markers', [
        createMarkerDefinition('dijon', 'Dijon', 47.5, 6, createInfoWindowDefinition('A marker')),
    ]);
    await waitForIdle(page);

    await getMarkers(page).click();

    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A marker');
});

test('Opens only the topmost of two overlapping shapes', async ({ page }) => {
    await page.goto('/ux-map/with-polygons?renderer=maplibre');
    await expectMapToBeVisible(page);
    await setValue(page, 'polygons', [
        createSquareDefinition('large', [0, 46, 5, 50], createInfoWindowDefinition('The large one')),
        createSquareDefinition('small', [1, 47, 4, 49], createInfoWindowDefinition('The small one')),
    ]);
    await waitForIdle(page);

    await clickAt(page, [2, 48]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'The small one');

    await clickAt(page, [0.4, 46.4]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'The large one');
});

test('Moves the info window of a shape to the last click', async ({ page }) => {
    await page.goto('/ux-map/with-polygons?renderer=maplibre');
    await expectMapToBeVisible(page);
    await setValue(page, 'polygons', [
        createSquareDefinition('large', [-3, 45, 7, 51], createInfoWindowDefinition('A square')),
    ]);
    await waitForIdle(page);

    await clickAt(page, [2, 48]);
    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A square');
    await clickAt(page, [5, 46]);

    await expectOneInfoWindowToBeOpenedAndContainText(page, 'A square');
    const lng = await page.evaluate(() => window.uxMap.infoWindows.at(-1).getLngLat().lng);
    expect(lng).toBeCloseTo(5, 0);
});

test('Closes the info window of a shape when the map is clicked', async ({ page }) => {
    await page.goto('/ux-map/with-circles?renderer=maplibre');
    await expectMapToBeVisible(page);
    await waitForIdle(page);
    await clickAt(page, [2.3522, 48.8566]);
    await expect(getPopups(page)).toHaveCount(1);

    await clickAt(page, [-2, 46]);

    await expect(getPopups(page)).toHaveCount(0);
});

test('Keeps an info window open when autoClose is off', async ({ page }) => {
    await page.goto('/ux-map/with-markers-and-zoomed-on-paris?renderer=maplibre');
    await expectMapToBeVisible(page);
    await setValue(page, 'markers', [
        createMarkerDefinition('1', 'One', 48.85, 2.2, createInfoWindowDefinition('One', { autoClose: false })),
        createMarkerDefinition('2', 'Two', 48.85, 2.5, createInfoWindowDefinition('Two', { autoClose: false })),
    ]);

    await getMarkers(page).nth(0).click();
    await getMarkers(page).nth(1).click();

    await expect(getPopups(page)).toHaveCount(2);
});

test('Opens the info window of a polygon at first', async ({ page }) => {
    await page.goto('/ux-map/with-polygons?renderer=maplibre');
    await expectMapToBeVisible(page);

    await setValue(page, 'polygons', [
        createSquareDefinition('opened', [0, 46, 5, 50], createInfoWindowDefinition('Opened', { opened: true })),
    ]);

    await expectOneInfoWindowToBeOpenedAndContainText(page, 'Opened');
});

test('Shows a pointer over a shape with an info window', async ({ page }) => {
    await page.goto('/ux-map/with-circles?renderer=maplibre');
    await expectMapToBeVisible(page);
    await waitForIdle(page);

    await hoverAt(page, [2.3522, 48.8566]);
    await expect.poll(() => getCursor(page)).toBe('pointer');

    await hoverAt(page, [-2, 46]);
    await expect.poll(() => getCursor(page)).toBe('');
});

test('Keeps the shapes when the style is replaced', async ({ page }) => {
    await page.goto('/ux-map/with-circles?renderer=maplibre');
    await expectMapToBeVisible(page);
    const layers = await getShapeLayers(page);

    await page.evaluate(() => window.uxMap.map.setStyle('/ux-map-style.json', { diff: false }));
    await setValue(page, 'polylines', [
        {
            points: [
                { lat: 48, lng: 0 },
                { lat: 48, lng: 5 },
            ],
            title: null,
            infoWindow: null,
            extra: [],
            id: null,
            '@id': 'added-while-loading',
        },
    ]);

    expect(layers).toHaveLength(4);
    await expect.poll(async () => (await getShapeLayers(page)).length).toBe(5);
    expect(await getShapeLayers(page)).toEqual(expect.arrayContaining(layers));
});

test('Removes a shape', async ({ page }) => {
    await page.goto('/ux-map/with-circles?renderer=maplibre');
    await expectMapToBeVisible(page);

    await setValue(page, 'circles', []);

    await expect.poll(() => getShapeLayers(page)).toEqual([]);
});

test('Keeps the focus on the page when an info window is opened at first', async ({ page }) => {
    await page.goto('/ux-map/with-markers-and-zoomed-on-paris?renderer=maplibre');
    await expectMapToBeVisible(page);
    await page.evaluate(() => {
        const input = document.createElement('input');
        input.dataset.testid = 'search';
        input.style.marginBottom = '3000px';
        document.body.prepend(input);
        input.focus({ preventScroll: true });
    });

    await setValue(page, 'markers', [
        createMarkerDefinition('1', 'One', 48.85, 2.35, createInfoWindowDefinition('One', { opened: true })),
    ]);

    await expect(getPopups(page)).toHaveCount(1);
    await expect(page.getByTestId('search')).toBeFocused();
    expect(await page.evaluate(() => window.scrollY)).toBe(0);
});

test('Moves the focus to an info window opened with the keyboard', async ({ page }) => {
    await page.goto('/ux-map/with-markers-and-info-windows?renderer=maplibre');
    await expectMapToBeVisible(page);
    const paris = getMarkers(page).nth(0);
    await expect(getPopups(page)).toHaveCount(1);
    await paris.press('Enter');
    await expect(getPopups(page)).toHaveCount(0);

    await paris.press('Enter');

    await expect(getPopups(page).locator('.maplibregl-popup-close-button')).toBeFocused();
});

test('Keeps the rotation of the map when it fits the markers', async ({ page }) => {
    await page.goto(FIT_BOUNDS_PAGE);
    await expectMapToBeVisible(page);
    await page.evaluate(() => window.uxMap.map.setBearing(40));

    await setValue(page, 'markers', [
        createMarkerDefinition('lille', 'Lille', 50.6292, 3.0573),
        createMarkerDefinition('nice', 'Nice', 43.7102, 7.262),
    ]);

    await expect(getMarkers(page).nth(0)).toHaveAttribute('title', 'Lille');
    for (const marker of await getMarkers(page).all()) {
        await expect(marker).toBeInViewport();
    }
    expect(await page.evaluate(() => window.uxMap.map.getBearing())).toBeCloseTo(40);
});

test('Can render shapes without points', async ({ page }) => {
    const errors: Error[] = [];
    page.on('pageerror', (error) => errors.push(error));
    await page.goto('/ux-map/basic?renderer=maplibre');
    await expectMapToBeVisible(page);

    await page.getByTestId('map').evaluate((element, prefix) => {
        const infoWindow = { headerContent: null, content: 'Empty', opened: true, autoClose: true, extra: [] };
        const definition = { points: [], title: null, infoWindow, extra: [], id: null, '@id': 'empty' };
        const clone = element.cloneNode(true);
        clone.setAttribute(`${prefix}-polylines-value`, JSON.stringify([definition]));
        clone.setAttribute(`${prefix}-polygons-value`, JSON.stringify([definition]));
        element.replaceWith(clone);
    }, VALUE_PREFIX);

    await expect
        .poll(() => page.evaluate(() => window.uxMapEvents.filter((type) => 'ux:map:connect' === type).length))
        .toBe(2);
    await expect(getPopups(page)).toHaveCount(0);
    expect(errors).toEqual([]);
});
