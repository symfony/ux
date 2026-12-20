import { expect, test } from '@playwright/test';
import { forEachBuild } from './builds';

forEachBuild(() => {
    for (const keepFocus of [true, false]) {
        test(`replaces the active field with keepFocus=${keepFocus}`, async ({ page }) => {
            await page.setContent('<input id="draft" value="abcdef">');
            await page.locator('input').focus();
            const state = await page.evaluate((keepFocus) => {
                const input = document.querySelector('input')!;
                input.setSelectionRange(1, 4);
                window.morph(input, '<textarea id="draft">abcdef</textarea>', { keepFocus });
                const field = document.querySelector('textarea')!;
                return {
                    focused: document.activeElement === field,
                    start: field.selectionStart,
                    end: field.selectionEnd,
                };
            }, keepFocus);
            expect(state.focused).toBe(keepFocus);
            if (keepFocus) expect([state.start, state.end]).toEqual([1, 4]);
        });
    }

    test('keeps focus and listeners across a move between parents', async ({ page }) => {
        await page.setContent('<main><div><input id="a"></div><aside></aside></main>');
        const field = page.locator('#a');
        await field.focus();
        const retained = await page.evaluate(() => {
            const input = document.querySelector('input')!;
            input.addEventListener('input', () => {
                input.dataset.edited = 'true';
            });
            window.morph(document.querySelector('main')!, '<div></div><aside><input id="a"></aside>', {
                contentOnly: true,
            });
            return document.querySelector('aside input') === input;
        });
        expect(retained).toBe(true);
        await expect(field).toBeFocused();
        await field.fill('draft');
        await expect(field).toHaveAttribute('data-edited', 'true');
    });
});
