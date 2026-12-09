import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/mega-menu', () => {
    testState('opens the dropdown on a click on the menu item', {
        example: 'default',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Company' });

            await trigger.click();
            await page.mouse.move(0, 0);

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('link', { name: 'About Us' })).toBeVisible();
        },
    });

    testState('opens the full width panel on a click on the menu item', {
        example: 'full-width-dropdown',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Company' });

            await trigger.click();
            await page.mouse.move(0, 0);

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.locator('#mega-menu-full-dropdown')).toBeVisible();
        },
    });

    test('hides the full width panel on load', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/mega-menu/full-width-dropdown');
        const trigger = page.getByRole('button', { name: 'Company' });

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(trigger).toHaveAttribute('aria-controls', 'mega-menu-full-dropdown');
        await expect(page.locator('#mega-menu-full-dropdown')).toBeHidden();
    });

    test('hides the full width panel again on a second click', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/mega-menu/full-width-dropdown');
        const trigger = page.getByRole('button', { name: 'Company' });

        await trigger.click();
        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(page.locator('#mega-menu-full-dropdown')).toBeHidden();
    });

    test('opens the full width panel inside the hamburger menu on a small screen', async ({ page, gotoExample }) => {
        await page.setViewportSize({ width: 400, height: 800 });
        await gotoExample('flowbite-5/mega-menu/full-width-with-cta');
        const panel = page.locator('#mega-menu-full-cta-dropdown');
        await page.getByRole('button', { name: 'Open main menu' }).click();

        await page.getByRole('button', { name: 'Company' }).click();

        await expect(panel).toBeVisible();
        await expect(page.getByRole('link', { name: 'Explore our brands' })).toBeVisible();
    });
});
