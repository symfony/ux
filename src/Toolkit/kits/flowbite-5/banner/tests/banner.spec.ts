import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/banner', () => {
    testState('hides the banner when its close button is clicked', {
        example: 'default',
        state: 'dismissed',
        act: async (page) => {
            const banner = page.locator('[data-controller="banner"]');

            await page.getByRole('button', { name: 'Close banner' }).click();
            await page.mouse.move(0, 0);

            await expect(banner).toBeHidden();
        },
    });

    test('dismisses the banner with the keyboard', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/banner/informational-banner');
        const banner = page.locator('[data-controller="banner"]');
        await page.getByRole('button', { name: 'Close banner' }).focus();

        await page.keyboard.press('Enter');

        await expect(banner).toBeHidden();
    });

    test('sticks to the top by default and to the bottom on demand', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/banner/default');
        const top = page.locator('[data-controller="banner"]');
        await expect(top).toHaveClass(/(^|\s)top-0(\s|$)/);
        await expect(top).toHaveClass(/(^|\s)fixed(\s|$)/);

        await gotoExample('flowbite-5/banner/bottom-banner-position');
        const bottom = page.locator('[data-controller="banner"]');

        await expect(bottom).toHaveClass(/(^|\s)bottom-0(\s|$)/);
        await expect(bottom).not.toHaveClass(/(^|\s)top-0(\s|$)/);
    });

    test('dismisses the marketing banner from the close icon on wide screens', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/banner/marketing-cta-banner');
        const banner = page.locator('[data-controller="banner"]');
        await expect(page.getByRole('button', { name: 'Close', exact: true })).toHaveCount(0);

        await page.getByRole('button', { name: 'Close banner' }).click();

        await expect(banner).toBeHidden();
    });

    test('dismisses the marketing banner from the text button on small screens', async ({ page, gotoExample }) => {
        await page.setViewportSize({ width: 600, height: 800 });
        await gotoExample('flowbite-5/banner/marketing-cta-banner');
        const banner = page.locator('[data-controller="banner"]');
        await expect(page.getByRole('button', { name: 'Close banner' })).toHaveCount(0);

        await page.getByRole('button', { name: 'Close', exact: true }).click();

        await expect(banner).toBeHidden();
    });
});
