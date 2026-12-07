import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

const mobile = { width: 400, height: 800 };

describeRecipe('flowbite-5/navbar', () => {
    testState('opens the menu on a click on the hamburger button', {
        example: 'default',
        state: 'open',
        act: async (page) => {
            await page.setViewportSize(mobile);
            const toggle = page.getByRole('button', { name: 'Open main menu' });

            await toggle.click();
            await page.mouse.move(0, 0);

            await expect(toggle).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('link', { name: 'About' })).toBeVisible();
        },
    });

    testState('opens the user menu on a click on the avatar', {
        example: 'user-menu-dropdown',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Open user menu' });

            await trigger.click();
            await page.mouse.move(0, 0);

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('menuitem', { name: 'Dashboard' })).toBeVisible();
        },
    });

    test('keeps the menu hidden on a small screen until the hamburger button is clicked', async ({
        page,
        gotoExample,
    }) => {
        await page.setViewportSize(mobile);
        await gotoExample('flowbite-5/navbar/default');
        const toggle = page.getByRole('button', { name: 'Open main menu' });
        const link = page.getByRole('link', { name: 'About' });
        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(link).toBeHidden();

        await toggle.click();

        await expect(link).toBeVisible();

        await toggle.click();

        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(link).toBeHidden();
    });

    test('shows the links and hides the hamburger button on a wide screen', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/navbar/default');

        await expect(page.getByRole('link', { name: 'About' })).toBeVisible();
        await expect(page.getByRole('button', { name: 'Open main menu' })).toBeHidden();
    });

    test('marks the active link as the current page', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/navbar/default');

        const home = page.getByRole('link', { name: 'Home' });
        const about = page.getByRole('link', { name: 'About' });

        await expect(home).toHaveAttribute('aria-current', 'page');
        await expect(about).not.toHaveAttribute('aria-current', 'page');
    });

    test('keeps the hamburger button on a wide screen when the menu is always collapsed', async ({
        page,
        gotoExample,
    }) => {
        await gotoExample('flowbite-5/navbar/hamburger-menu');
        const toggle = page.getByRole('button', { name: 'Open main menu' });
        const link = page.getByRole('link', { name: 'Services' });
        await expect(toggle).toBeVisible();
        await expect(link).toBeHidden();

        await toggle.click();

        await expect(link).toBeVisible();
    });

    test('opens the menu from the search button on a small screen', async ({ page, gotoExample }) => {
        await page.setViewportSize(mobile);
        await gotoExample('flowbite-5/navbar/navbar-with-search');
        const link = page.getByRole('link', { name: 'About' });
        await expect(link).toBeHidden();

        await page.getByRole('button', { name: 'Search' }).click();

        await expect(link).toBeVisible();
        await expect(page.getByRole('button', { name: 'Open main menu' })).toHaveAttribute('aria-expanded', 'true');
    });

    test('opens the dropdown of a link', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/navbar/navbar-with-dropdown');
        const trigger = page.getByRole('button', { name: 'Dropdown' });
        await expect(page.getByRole('menu')).toBeHidden();

        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(page.getByRole('menuitem', { name: 'Settings' })).toBeVisible();
    });
});
