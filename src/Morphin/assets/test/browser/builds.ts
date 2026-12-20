import { test } from '@playwright/test';

declare global {
    interface Window {
        morph: typeof import('../../src/morphin').morph;
    }
}

export function forEachBuild(suite: (file: string) => void) {
    for (const file of ['morphin.js', 'morphin.min.js']) {
        test.describe(file, () => {
            test.beforeEach(async ({ page }) => {
                const url = 'https://morphin.test/';
                await page.route(url, (route) =>
                    route.fulfill({ contentType: 'text/html', body: '<!doctype html><main></main>' })
                );
                await page.route(url + file, (route) =>
                    route.fulfill({ path: 'dist/' + file, contentType: 'text/javascript' })
                );
                await page.goto(url);
                await page.evaluate(async (path) => {
                    const module = await import(path);
                    window.morph = module.morph;
                }, url + file);
            });

            suite(file);
        });
    }
}
