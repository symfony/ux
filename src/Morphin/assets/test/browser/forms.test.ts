import { expect, test } from '@playwright/test';
import { forEachBuild } from './builds';
import { widget } from '../fixtures/islands';

forEachBuild(() => {
    test('updates a form whose controls shadow DOM properties', async ({ page }) => {
        const fields = ['id', 'name', 'children', 'childNodes', 'attributes', 'querySelectorAll']
            .map((name) => `<input name="${name}">`)
            .join('');
        await page.setContent(`<main><form id="profile">${fields}</form></main>`);
        await page.locator('[name=id]').fill('draft');
        const retained = await page.evaluate((fields) => {
            const form = document.forms[0];
            const input = document.querySelector('[name=id]');
            window.morph(
                document.querySelector('main')!,
                `<aside><form id="profile" class="updated">${fields}<output>Saved</output></form></aside>`,
                { contentOnly: true, keepValue: true }
            );
            return document.forms[0] === form && document.querySelector('[name=id]') === input;
        }, fields);
        expect(retained).toBe(true);
        await expect(page.locator('aside form.updated output')).toHaveText('Saved');
        await expect(page.locator('[name=id]')).toHaveValue('draft');
    });

    test('preserves the active field and its selection while refreshing a form', async ({ page }) => {
        await page.setContent('<form><input><output>12</output></form>');
        const field = page.locator('input');
        await field.fill('draft');
        await field.selectText();
        await page.evaluate(() => {
            const active = document.activeElement;
            window.morph(document.forms[0], '<form><input value="server"><output>13</output></form>', {
                keepValue: (field) => field === active,
            });
        });
        await expect(page.locator('output')).toHaveText('13');
        await expect(field).toBeFocused();
        await expect(field).toHaveValue('draft');
        expect(await field.evaluate((input: HTMLInputElement) => [input.selectionStart, input.selectionEnd])).toEqual([
            0, 5,
        ]);
    });

    test('updates an island without losing a local edit', async ({ page }) => {
        await page.setContent('<main>' + widget.before + '</main>');
        await page.locator('input').fill('draft');
        await page.evaluate(
            ({ incoming, options }) => window.morph(document.querySelector('main')!, incoming, options),
            widget
        );
        await expect(page.locator('input')).toHaveValue('draft');
        await expect(page.locator('output')).toHaveText('13');
    });
});
