import type { Page } from '@playwright/test';
import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

// The distance between the inline start of an item and the inline start of its carousel.
function offsetOf(page: Page, id: string): Promise<number> {
    return page.locator(`#${id}`).evaluate((item) => {
        const box = item.parentElement!.getBoundingClientRect();
        const target = item.getBoundingClientRect();

        return Math.round(
            'rtl' === getComputedStyle(item).direction ? box.right - target.right : target.left - box.left
        );
    });
}

describeRecipe('daisyui-5/carousel', () => {
    testState('scrolls to the item of an indicator', {
        example: 'rtl',
        state: 'third-slide',
        act: async (page) => {
            await page.getByRole('link', { name: 'الشريحة 3' }).click();

            await expect.poll(() => offsetOf(page, 'ar-slide3')).toBe(0);
            await expect(page.getByText('الشريحة 3', { exact: true })).toBeInViewport();
        },
    });

    test('scrolls the carousel only, without changing the URL', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/carousel/with-indicator-buttons');
        const url = page.url();

        await page.getByRole('link', { name: 'Slide 3' }).click();

        await expect.poll(() => offsetOf(page, 'item3')).toBe(0);
        expect(page.url()).toBe(url);
        expect(await page.evaluate(() => window.scrollY)).toBe(0);
    });

    test('goes to the previous and the next item', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/carousel/with-next-and-previous-buttons');

        await page.locator('#slide1').getByRole('link', { name: 'Previous slide' }).click();
        await expect.poll(() => offsetOf(page, 'slide4')).toBe(0);

        await page.locator('#slide4').getByRole('link', { name: 'Next slide' }).click();
        await expect.poll(() => offsetOf(page, 'slide1')).toBe(0);
    });

    test('follows a link activated with the keyboard', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/carousel/with-indicator-buttons');
        const url = page.url();

        await page.getByRole('link', { name: 'Slide 2' }).focus();
        await page.keyboard.press('Enter');

        await expect.poll(() => offsetOf(page, 'item2')).toBe(0);
        expect(page.url()).toBe(url);
    });
});
