import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

const mobile = { width: 375, height: 700 };

describeRecipe('flowbite-5/sidebar', () => {
    testState('opens a multi-level menu', {
        example: 'multi-level-menu',
        state: 'menu-open',
        fullPage: false,
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'E-commerce' });

            await trigger.click();
            await page.mouse.move(0, 0);

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('link', { name: 'Billing' })).toBeVisible();
        },
    });

    testState('opens the sidebar on a small screen', {
        example: 'default',
        state: 'mobile-open',
        fullPage: false,
        act: async (page) => {
            await page.setViewportSize(mobile);

            await page.getByRole('button', { name: 'Open sidebar' }).click();
            await page.mouse.move(0, 0);

            await expect(page.locator('#drawer-default-sidebar')).toBeInViewport();
            await expect(page.locator('[drawer-backdrop]')).toBeVisible();
        },
    });

    test('shows the sidebar next to the content on a large screen', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/sidebar/default');

        await expect(page.locator('#drawer-default-sidebar')).toBeInViewport();
        await expect(page.getByRole('button', { name: 'Open sidebar' })).toBeHidden();
    });

    test('exposes the sidebar to assistive technologies on a large screen', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/sidebar/default');

        await expect(page.getByRole('complementary', { name: 'Sidebar' })).toBeVisible();
    });

    test('keeps the focus out of the closed sidebar on a small screen', async ({ page, gotoExample }) => {
        await page.setViewportSize(mobile);
        await gotoExample('flowbite-5/sidebar/default');
        await page.evaluate(() => document.body.insertAdjacentHTML('beforeend', '<button>Next</button>'));

        await page.getByRole('button', { name: 'Open sidebar' }).press('Tab');

        await expect(page.getByRole('button', { name: 'Next' })).toBeFocused();
    });

    test('hides the sidebar off-canvas on a small screen', async ({ page, gotoExample }) => {
        await page.setViewportSize(mobile);

        await gotoExample('flowbite-5/sidebar/default');

        await expect(page.locator('#drawer-default-sidebar')).not.toBeInViewport();
        await expect(page.getByRole('button', { name: 'Open sidebar' })).toHaveAttribute(
            'aria-controls',
            'drawer-default-sidebar'
        );
    });

    test('closes the off-canvas sidebar on Escape', async ({ page, gotoExample }) => {
        await page.setViewportSize(mobile);
        await gotoExample('flowbite-5/sidebar/default');
        const sidebar = page.locator('#drawer-default-sidebar');
        await page.getByRole('button', { name: 'Open sidebar' }).click();
        await expect(sidebar).toBeInViewport();

        await page.keyboard.press('Escape');

        await expect(sidebar).not.toBeInViewport();
        await expect(page.locator('[drawer-backdrop]')).toHaveCount(0);
    });

    test('stays visible while it slides out on a small screen', async ({ page, gotoExample }) => {
        await page.setViewportSize(mobile);
        await gotoExample('flowbite-5/sidebar/default');
        await page.getByRole('button', { name: 'Open sidebar' }).click();

        const transitions = await page.locator('#drawer-default-sidebar').evaluate((panel) => {
            document.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape' }));

            return panel.getAnimations().map((animation) => (animation as CSSTransition).transitionProperty);
        });

        expect(transitions.sort()).toEqual(['translate', 'visibility']);
    });

    test('closes the off-canvas sidebar on a click on the backdrop', async ({ page, gotoExample }) => {
        await page.setViewportSize(mobile);
        await gotoExample('flowbite-5/sidebar/default');
        const sidebar = page.locator('#drawer-default-sidebar');
        await page.getByRole('button', { name: 'Open sidebar' }).click();
        await expect(sidebar).toBeInViewport();

        await page.locator('[drawer-backdrop]').click({ position: { x: mobile.width - 10, y: mobile.height - 10 } });

        await expect(sidebar).not.toBeInViewport();
    });

    test('hides the submenu on load and toggles it on a click', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/sidebar/multi-level-menu');
        const trigger = page.getByRole('button', { name: 'E-commerce' });
        const submenu = page.locator('#multi-level-sidebar-ecommerce');
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(submenu).toBeHidden();

        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(submenu).toBeVisible();
        await expect(submenu.getByRole('link', { name: 'Products' })).toBeVisible();

        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(submenu).toBeHidden();
    });

    test('dismisses the call to action box', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/sidebar/cta-button');
        const box = page.getByRole('alert');
        await expect(box).toBeVisible();

        await box.getByRole('button', { name: 'Close' }).click();

        await expect(box).toBeHidden();
    });

    test('opens the user menu of the navbar', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/sidebar/sidebar-with-navbar');
        const trigger = page.getByRole('button', { name: 'Open user menu' });

        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(page.getByRole('menuitem', { name: 'Sign out' })).toBeVisible();
    });

    test('opens the navigation drawer and its submenu', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/sidebar/off-canvas-sidebar');
        await page.getByRole('button', { name: 'Show navigation' }).click();
        const drawer = page.getByRole('dialog', { name: 'Navigation' });
        await expect(drawer).toBeVisible();

        await drawer.getByRole('button', { name: 'E-commerce' }).click();

        await expect(drawer.getByRole('link', { name: 'Invoice' })).toBeVisible();

        await drawer.getByRole('button', { name: 'Close menu' }).click();

        await expect(drawer).toBeHidden();
    });
});
