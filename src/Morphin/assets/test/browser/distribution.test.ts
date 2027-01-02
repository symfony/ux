import { expect, test } from '@playwright/test';
import { forEachBuild } from './builds';

forEachBuild((file) => {
    test('exports only the morph function', async ({ page }) => {
        const exports = await page.evaluate(async (path) => {
            const module = await import(path);
            return Object.entries(module).map(([name, value]) => [name, typeof value]);
        }, '/' + file);
        expect(exports).toEqual([['morph', 'function']]);
    });
});
