import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/carousel', () => {
    testState('slides to the next item', {
        example: 'controls',
        state: 'next',
        act: async (page) => {
            const items = page.locator('[data-carousel-target="item"]');

            await page.getByRole('button', { name: 'Next' }).click();
            await page.mouse.move(0, 0);

            await expect(items.nth(2)).toHaveClass(/(^|\s)translate-x-0(\s|$)/);
            await expect(items.nth(2)).not.toHaveClass(/(^|\s)hidden(\s|$)/);
            await expect(items.nth(1)).not.toHaveClass(/(^|\s)translate-x-0(\s|$)/);
        },
    });

    testState('slides to the item of an indicator', {
        example: 'indicators',
        state: 'slide-4',
        act: async (page) => {
            const indicator = page.getByRole('button', { name: 'Slide 4' });

            await indicator.click();
            await page.mouse.move(0, 0);

            await expect(indicator).toHaveAttribute('aria-current', 'true');
            await expect(page.getByRole('button', { name: 'Slide 1' })).toHaveAttribute('aria-current', 'false');
            await expect(page.locator('[data-carousel-target="item"]').nth(3)).toHaveClass(/(^|\s)translate-x-0(\s|$)/);
        },
    });

    test('shows the active item on load', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/carousel/controls');
        const items = page.locator('[data-carousel-target="item"]');

        await expect(items.nth(1)).toHaveClass(/(^|\s)translate-x-0(\s|$)/);
        await expect(items.nth(1)).not.toHaveClass(/(^|\s)hidden(\s|$)/);
        await expect(items.nth(0)).not.toHaveClass(/(^|\s)translate-x-0(\s|$)/);
    });

    test('slides to the previous item and wraps around', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/carousel/indicators');
        const items = page.locator('[data-carousel-target="item"]');

        await page.getByRole('button', { name: 'Previous' }).click();

        await expect(items.nth(4)).toHaveClass(/(^|\s)translate-x-0(\s|$)/);
        await expect(page.getByRole('button', { name: 'Slide 5' })).toHaveAttribute('aria-current', 'true');
    });

    test('keeps a static carousel still', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/carousel/controls');
        const items = page.locator('[data-carousel-target="item"]');

        await page.waitForTimeout(3500);

        await expect(items.nth(1)).toHaveClass(/(^|\s)translate-x-0(\s|$)/);
    });

    test('cycles through the items on its own in slide mode', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/carousel/default');
        const items = page.locator('[data-carousel-target="item"]');
        await expect(items.nth(0)).toHaveClass(/(^|\s)translate-x-0(\s|$)/);

        await expect(items.nth(1)).toHaveClass(/(^|\s)translate-x-0(\s|$)/, { timeout: 5000 });

        await expect(page.getByRole('button', { name: 'Slide 2' })).toHaveAttribute('aria-current', 'true');
    });
});
