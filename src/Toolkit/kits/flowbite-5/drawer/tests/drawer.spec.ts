import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/drawer', () => {
    testState('opens on click', {
        example: 'default',
        state: 'open',
        act: async (page) => {
            await page.getByRole('button', { name: 'Show drawer' }).click();

            await expect(page.getByRole('dialog', { name: 'Drawer heading' })).toBeVisible();
            await page.mouse.move(0, 0);
        },
    });

    testState('opens the navigation drawer on click', {
        example: 'drawer-navigation',
        state: 'open',
        act: async (page) => {
            await page.getByRole('button', { name: 'Show navigation' }).click();

            await expect(page.getByRole('dialog', { name: 'Navigation' })).toBeVisible();
            await page.mouse.move(0, 0);
        },
    });

    testState('opens the right drawer on click', {
        example: 'right-drawer',
        state: 'open',
        act: async (page) => {
            await page.getByRole('button', { name: 'Show right drawer' }).click();

            await expect(page.getByRole('dialog', { name: 'Right drawer' })).toBeVisible();
            await page.mouse.move(0, 0);
        },
    });

    testState('opens the bottom drawer on click', {
        example: 'bottom-drawer',
        state: 'open',
        act: async (page) => {
            await page.getByRole('button', { name: 'Show bottom drawer' }).click();

            await expect(page.getByRole('dialog', { name: 'Bottom drawer' })).toBeVisible();
            await page.mouse.move(0, 0);
        },
    });

    testState('opens the swipeable drawer from its edge', {
        example: 'swipeable-edge',
        state: 'open',
        act: async (page) => {
            await page.getByText('Add widget').click();

            await expect(page.getByRole('dialog', { name: 'Add widget' })).toBeVisible();
            await page.mouse.move(0, 0);
        },
    });

    test('is closed and hidden from assistive technologies until opened', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/default');

        const drawer = page.locator('#drawer-default');

        await expect(drawer).toBeHidden();
        await expect(drawer).toHaveClass(/-translate-x-full/);
        await expect(page.getByRole('dialog')).toHaveCount(0);
    });

    test('keeps the focus out of a closed drawer', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/drawer-navigation');
        await page.evaluate(() => document.body.insertAdjacentHTML('beforeend', '<button>Next</button>'));
        const next = page.getByRole('button', { name: 'Next' });
        const trigger = page.getByRole('button', { name: 'Show navigation' });

        await trigger.press('Tab');
        await expect(next).toBeFocused();

        await trigger.press('Enter');
        await page.getByRole('link', { name: 'Dashboard' }).press('Escape');
        await expect(trigger).toBeFocused();

        await expect(page.locator('#drawer-navigation')).toBeHidden();
        await trigger.press('Tab');
        await expect(next).toBeFocused();
    });

    test('shows the drawer and a backdrop, and locks the page scroll', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/default');
        const drawer = page.locator('#drawer-default');

        await page.getByRole('button', { name: 'Show drawer' }).click();

        await expect(drawer).toBeVisible();
        await expect(drawer).toHaveAttribute('aria-modal', 'true');
        await expect(drawer).toHaveClass(/transform-none/);
        await expect(page.locator('[drawer-backdrop]')).toHaveCount(1);
        await expect(page.locator('body')).toHaveClass(/overflow-hidden/);
    });

    test('closes with the close button', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/default');
        await page.getByRole('button', { name: 'Show drawer' }).click();
        await expect(page.getByRole('dialog')).toBeVisible();

        await page.getByRole('button', { name: 'Close menu' }).click();

        await expect(page.locator('#drawer-default')).toBeHidden();
        await expect(page.locator('[drawer-backdrop]')).toHaveCount(0);
        await expect(page.locator('body')).not.toHaveClass(/overflow-hidden/);
    });

    test('closes on Escape', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/default');
        await page.getByRole('button', { name: 'Show drawer' }).click();
        await expect(page.getByRole('dialog')).toBeVisible();

        await page.keyboard.press('Escape');

        await expect(page.locator('#drawer-default')).toBeHidden();
    });

    test('stays visible while it slides out', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/default');
        await page.getByRole('button', { name: 'Show drawer' }).click();

        const transitions = await page.locator('#drawer-default').evaluate((panel) => {
            document.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape' }));

            return panel.getAnimations().map((animation) => (animation as CSSTransition).transitionProperty);
        });

        expect(transitions.sort()).toEqual(['translate', 'visibility']);
    });

    test('closes on a click on the backdrop', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/default');
        await page.getByRole('button', { name: 'Show drawer' }).click();
        await expect(page.getByRole('dialog')).toBeVisible();

        await page.mouse.click(600, 300);

        await expect(page.locator('#drawer-default')).toBeHidden();
        await expect(page.locator('[drawer-backdrop]')).toHaveCount(0);
    });

    test('keeps its state in sync over several openings', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/default');

        for (let i = 0; i < 3; i++) {
            await page.getByRole('button', { name: 'Show drawer' }).click();
            await expect(page.locator('#drawer-default')).toHaveClass(/transform-none/);

            await page.keyboard.press('Escape');
            await expect(page.locator('#drawer-default')).toHaveClass(/-translate-x-full/);
        }
    });

    test('slides in from the right', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/right-drawer');
        const drawer = page.locator('#drawer-right');

        await expect(drawer).toHaveClass(/translate-x-full/);

        await page.getByRole('button', { name: 'Show right drawer' }).click();

        await expect(drawer).toHaveClass(/transform-none/);
    });

    test('does not show a backdrop when it is disabled', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/backdrop-disabled');

        await page.getByRole('button', { name: 'Show drawer without backdrop' }).click();

        await expect(page.getByRole('dialog')).toBeVisible();
        await expect(page.locator('[drawer-backdrop]')).toHaveCount(0);
    });

    test('keeps the page scrollable when body scrolling is enabled', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/body-scrolling-enabled');

        await page.getByRole('button', { name: 'Show body scrolling' }).click();

        await expect(page.getByRole('dialog')).toBeVisible();
        await expect(page.locator('body')).not.toHaveClass(/overflow-hidden/);
    });

    test('expands its collapsible menu item', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/drawer-navigation');
        await page.getByRole('button', { name: 'Show navigation' }).click();

        await page.getByRole('button', { name: 'E-commerce' }).click();

        await expect(page.getByRole('link', { name: 'Billing' })).toBeVisible();
    });

    test('toggles from its visible edge', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/drawer/swipeable-edge');
        const drawer = page.locator('#drawer-edge');

        await expect(drawer).toHaveClass(/bottom-\[60px\]/);

        await page.getByText('Add widget').click();

        await expect(drawer).toHaveClass(/transform-none/);

        await page.getByText('Add widget').click();

        await expect(drawer).toHaveClass(/translate-y-full/);
    });
});
