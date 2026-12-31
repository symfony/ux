import { expect, type Page, test } from '@playwright/test';

test('Can render basic map', async ({ page }) => {
    await page.goto('/ux-map/basic?renderer=google', { waitUntil: 'domcontentloaded' });

    const map = page.getByTestId('map');
    await expect(map).toBeVisible();

    // CI has no reliable API key, so Google Maps may render normally or fail depending on the current key restrictions.
    const googleMapsContent = map
        .locator('.gm-style')
        .or(map.getByText(/Map data|Oops! Something went wrong\.|This page didn't load Google Maps correctly/));
    await expect(googleMapsContent.first()).toBeVisible({ timeout: 20_000 });
});

async function stubGoogleMaps(page: Page) {
    await page.addInitScript(() => {
        window.createdMaps = 0;
        const loaded = new Promise((resolve) => {
            window.finishLoadingGoogleMaps = resolve;
        });

        window.google = {
            maps: {
                importLibrary: () => {
                    window.isLoadingGoogleMaps = true;

                    return loaded;
                },
                Map: class {
                    constructor() {
                        window.createdMaps++;
                    }
                },
            },
        };
    });
}

for (const { name, reattachBeforeLoad } of [
    { name: 'before', reattachBeforeLoad: true },
    { name: 'after', reattachBeforeLoad: false },
]) {
    test(`Creates one map when its element is moved while the API loads, and is back ${name} the end of the loading`, async ({
        page,
    }) => {
        await stubGoogleMaps(page);
        await page.goto('/ux-map/basic?renderer=google');
        await page.waitForFunction(() => window.isLoadingGoogleMaps);

        const createdMaps = await page.getByTestId('map').evaluate(async (element, reattachBeforeLoad) => {
            const wait = () => new Promise((resolve) => setTimeout(resolve, 50));
            const parent = element.parentElement;

            element.remove();
            await wait();
            if (reattachBeforeLoad) {
                parent.append(element);
                await wait();
                window.finishLoadingGoogleMaps();
            } else {
                window.finishLoadingGoogleMaps();
                await wait();
                parent.append(element);
            }
            await wait();

            return window.createdMaps;
        }, reattachBeforeLoad);

        expect(createdMaps).toBe(1);
    });
}
