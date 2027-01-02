import type { Page } from '@playwright/test';
import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

const choice = (page: Page) => page.evaluate(() => localStorage.getItem('theme'));
const html = (page: Page) => page.locator('html');

describeRecipe('common/theme-switcher', () => {
    testState('applies the chosen theme', {
        example: 'default',
        state: 'dark-chosen',
        act: async (page) => {
            await page.getByText('Dark', { exact: true }).click();
            await page.mouse.move(0, 0);

            await expect(page.getByRole('radio', { name: 'Dark' })).toBeChecked();
            await expect(html(page)).toHaveClass('dark');
            await expect(html(page)).toHaveCSS('color-scheme', 'dark');
        },
    });

    testState('sets the attribute of the theme', {
        example: 'data-attribute',
        state: 'dark-chosen',
        act: async (page) => {
            await page.getByRole('radio', { name: 'Dark' }).check();
            await page.mouse.move(0, 0);

            await expect(html(page)).toHaveAttribute('data-theme', 'dark');
        },
    });

    test('follows the system until a theme is chosen', async ({ page, gotoExample }) => {
        await gotoExample('common/theme-switcher/default');
        await expect(page.getByRole('radio', { name: 'System' })).toBeChecked();

        await page.emulateMedia({ colorScheme: 'dark' });
        await expect(html(page)).toHaveClass('dark');

        await page.getByText('Light', { exact: true }).click();
        await expect(html(page)).not.toHaveClass('dark');

        await page.emulateMedia({ colorScheme: 'light' });
        await page.emulateMedia({ colorScheme: 'dark' });
        await expect(html(page)).not.toHaveClass('dark');

        await page.getByText('System', { exact: true }).click();
        await expect(html(page)).toHaveClass('dark');
        expect(await choice(page)).toBeNull();
    });

    test('remembers the choice', async ({ page, gotoExample }) => {
        await gotoExample('common/theme-switcher/default');
        await page.getByText('Dark', { exact: true }).click();

        await page.reload();

        await expect(html(page)).toHaveClass('dark');
        await expect(page.getByRole('radio', { name: 'Dark' })).toBeChecked();
    });

    test('ignores a saved choice it does not know', async ({ page, gotoExample }) => {
        await gotoExample('common/theme-switcher/default');
        // The color mode script of the Bootstrap documentation saves `auto` under the same key.
        await page.evaluate(() => localStorage.setItem('theme', 'auto'));
        await page.emulateMedia({ colorScheme: 'dark' });

        await page.reload();

        await expect(html(page)).toHaveClass('dark');
        await expect(page.getByRole('radio', { name: 'System' })).toBeChecked();
    });

    test('is used with the keyboard', async ({ page, gotoExample }) => {
        await gotoExample('common/theme-switcher/default');

        await page.keyboard.press('Tab');
        await expect(page.getByRole('radio', { name: 'System' })).toBeFocused();
        await page.keyboard.press('ArrowLeft');

        await expect(page.getByRole('radio', { name: 'Dark' })).toBeFocused();
        await expect(html(page)).toHaveClass('dark');
    });

    test('updates the other tabs', async ({ page, gotoExample }) => {
        await gotoExample('common/theme-switcher/select');
        const otherTab = await page.context().newPage();
        await otherTab.goto('/common/theme-switcher/default?theme=light');

        await page.getByLabel('Appearance').selectOption('Dark');

        await expect(html(page)).toHaveClass('dark');
        await expect(html(otherTab)).toHaveClass('dark');
        await expect(otherTab.getByRole('radio', { name: 'Dark' })).toBeChecked();
    });

    test('applies the choice made since the page was left', async ({ page, gotoExample }) => {
        await gotoExample('common/theme-switcher/default');

        // Saving the choice from the page itself sends it no `storage` event.
        await page.evaluate(() => {
            localStorage.setItem('theme', 'dark');
            window.dispatchEvent(new PageTransitionEvent('pageshow', { persisted: true }));
        });

        await expect(html(page)).toHaveClass('dark');
        await expect(page.getByRole('radio', { name: 'Dark' })).toBeChecked();
    });

    test('toggles the theme, and follows the system again once back to its theme', async ({ page, gotoExample }) => {
        await gotoExample('common/theme-switcher/toggle-button');

        await page.getByRole('button', { name: 'Switch to the dark theme' }).click();
        await expect(html(page)).toHaveClass('dark');
        expect(await choice(page)).toBe('dark');

        await page.getByRole('button', { name: 'Switch to the light theme' }).click();
        await expect(html(page)).not.toHaveClass('dark');
        expect(await choice(page)).toBeNull();
    });
});
