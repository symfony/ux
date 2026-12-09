import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/speed-dial', () => {
    testState('shows the actions on hover', {
        example: 'default',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Open actions menu' });

            await trigger.hover();

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.locator('#speed-dial-menu-default')).toBeVisible();
            await expect(page.getByRole('button', { name: 'Share' })).toBeVisible();
        },
    });

    testState('shows the menu items on hover', {
        example: 'dropdown-menu',
        state: 'open',
        act: async (page) => {
            const trigger = page.locator('[aria-controls="speed-dial-menu-dropdown"]');

            await trigger.hover();

            await expect(page.locator('#speed-dial-menu-dropdown')).toBeVisible();
            await expect(page.locator('#speed-dial-menu-dropdown').getByRole('link', { name: 'Share' })).toBeVisible();
        },
    });

    test('hides the actions on load and links the trigger with them', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/speed-dial/default');
        const trigger = page.getByRole('button', { name: 'Open actions menu' });

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(trigger).toHaveAttribute('aria-controls', 'speed-dial-menu-default');
        await expect(page.locator('#speed-dial-menu-default')).toBeHidden();
        await expect(page.locator('#speed-dial-menu-default')).toHaveClass(/(^|\s)hidden(\s|$)/);
    });

    test('hides the actions when the pointer leaves the speed dial', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/speed-dial/default');
        const trigger = page.getByRole('button', { name: 'Open actions menu' });
        await trigger.hover();
        await expect(page.locator('#speed-dial-menu-default')).toBeVisible();

        await page.mouse.move(0, 0);

        await expect(page.locator('#speed-dial-menu-default')).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });

    test('shows the actions on keyboard focus', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/speed-dial/default');
        const trigger = page.getByRole('button', { name: 'Open actions menu' });

        await trigger.focus();

        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(page.locator('#speed-dial-menu-default')).toBeVisible();
    });

    test('shows the tooltip of an action on hover', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/speed-dial/default');
        await page.getByRole('button', { name: 'Open actions menu' }).hover();
        const share = page.getByRole('button', { name: 'Share' });

        await share.hover();

        await expect(page.locator('#tooltip-default-share')).toBeVisible();
        await expect(page.locator('#tooltip-default-share')).toHaveText('Share');
        await expect(share).toHaveAttribute('aria-describedby', 'tooltip-default-share');
    });

    test('opens on click and not on hover when the trigger type is click', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/speed-dial/click');
        const trigger = page.getByRole('button', { name: 'Open actions menu' });

        await trigger.hover();

        await expect(page.locator('#speed-dial-menu-click')).toBeHidden();

        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(page.locator('#speed-dial-menu-click')).toBeVisible();
    });

    test('lays the actions out in a row in the horizontal variant', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/speed-dial/horizontal');
        await page.getByRole('button', { name: 'Open actions menu' }).hover();
        const share = page.getByRole('button', { name: 'Share' });
        const print = page.getByRole('button', { name: 'Print' });

        const shareBox = await share.boundingBox();
        const printBox = await print.boundingBox();

        expect(shareBox?.y).toBe(printBox?.y);
        expect(shareBox?.x).not.toBe(printBox?.x);
    });

    test('keeps the label of an action visible in the text inside variant', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/speed-dial/text-inside-button');
        await page.locator('[aria-controls="speed-dial-menu-text-inside"]').hover();

        await expect(page.locator('#speed-dial-menu-text-inside').getByRole('button', { name: 'Share' })).toBeVisible();
        await expect(page.locator('#speed-dial-menu-text-inside').getByText('Share')).toBeVisible();
    });
});
