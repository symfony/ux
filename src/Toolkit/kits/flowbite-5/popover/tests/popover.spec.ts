import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/popover', () => {
    testState('opens on hover', {
        example: 'default',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Default popover' });

            await trigger.hover();

            const popover = page.getByRole('tooltip');
            await expect(popover).toBeVisible();
            await expect(popover).toHaveCSS('opacity', '1');
            await expect(popover).toContainText('Popover title');
            await expect(trigger).toHaveAttribute('aria-describedby', 'popover-default');
        },
    });

    testState('opens on a click', {
        example: 'triggering',
        state: 'click-open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Click popover' });

            await trigger.click();

            const popover = page.locator('#popover-triggering-click');
            await expect(popover).toBeVisible();
            await expect(popover).toHaveCSS('opacity', '1');
        },
    });

    testState('opens when the password field gets the focus', {
        example: 'password-strength',
        state: 'open',
        act: async (page) => {
            await page.getByLabel('Your password').focus();

            const popover = page.getByRole('tooltip');
            await expect(popover).toBeVisible();
            await expect(popover).toHaveCSS('opacity', '1');
            await expect(popover).toContainText('Must have at least 6 characters');
        },
    });

    test('is hidden on load', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/popover/default');

        await expect(page.locator('#popover-default')).toBeHidden();
        await expect(page.getByRole('tooltip')).toHaveCount(0);
    });

    test('closes when the pointer leaves the trigger', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/popover/default');
        await page.getByRole('button', { name: 'Default popover' }).hover();
        await expect(page.getByRole('tooltip')).toBeVisible();

        await page.mouse.move(0, 0);

        await expect(page.locator('#popover-default')).toBeHidden();
    });

    test('opens on focus and closes with Escape', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/popover/default');
        const trigger = page.getByRole('button', { name: 'Default popover' });

        await trigger.focus();

        await expect(page.getByRole('tooltip')).toBeVisible();

        await page.keyboard.press('Escape');

        await expect(page.locator('#popover-default')).toBeHidden();
    });

    test('opens a click popover only on a click and closes it on an outside click', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/popover/triggering');
        const trigger = page.getByRole('button', { name: 'Click popover' });
        const popover = page.locator('#popover-triggering-click');

        await trigger.hover();

        await expect(popover).toBeHidden();

        await trigger.click();

        await expect(popover).toBeVisible();

        await page.mouse.click(5, 5);

        await expect(popover).toBeHidden();
    });

    test('places the popover on the requested side', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/popover/placement');

        await page.getByRole('button', { name: 'Right popover' }).hover();

        const popover = page.locator('#popover-placement-right');
        await expect(popover).toBeVisible();
        await expect(popover).toHaveAttribute('data-popper-placement', 'right');
    });

    test('renders the arrow unless it is disabled', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/popover/disable-arrow');

        await expect(page.locator('#popover-no-arrow')).toHaveCount(1);
        await expect(page.locator('#popover-no-arrow [data-popper-arrow]')).toHaveCount(0);

        await gotoExample('flowbite-5/popover/default');

        await expect(page.locator('#popover-default [data-popper-arrow]')).toHaveCount(1);
    });
});
