import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/tooltip', () => {
    testState('shows on hover', {
        example: 'default',
        state: 'hover',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Default tooltip' });

            await trigger.hover();

            await expect(page.getByRole('tooltip')).toBeVisible();
            await expect(page.getByRole('tooltip')).toHaveText('Tooltip content');
        },
    });

    testState('shows the light style on hover', {
        example: 'tooltip-styles',
        state: 'light-hover',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Light tooltip' });

            await trigger.hover();

            await expect(page.locator('#tooltip-tooltip-styles-light')).toBeVisible();
            await expect(page.locator('#tooltip-tooltip-styles-light')).toHaveClass(/bg-neutral-primary-medium/);
        },
    });

    test('is hidden on load and links its trigger with aria-describedby', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/tooltip/default');

        await expect(page.getByRole('tooltip')).toBeHidden();
        await expect(page.getByRole('button', { name: 'Default tooltip' })).toHaveAttribute(
            'aria-describedby',
            'tooltip-default'
        );
    });

    test('hides when the pointer leaves the trigger', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/tooltip/default');
        const trigger = page.getByRole('button', { name: 'Default tooltip' });
        await trigger.hover();
        await expect(page.getByRole('tooltip')).toBeVisible();

        await page.mouse.move(0, 0);

        await expect(page.getByRole('tooltip')).toBeHidden();
    });

    test('shows on keyboard focus and hides on Escape', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/tooltip/default');

        await page.keyboard.press('Tab');

        await expect(page.getByRole('tooltip')).toBeVisible();

        await page.keyboard.press('Escape');

        await expect(page.getByRole('tooltip')).toBeHidden();
    });

    test('shows on click when the trigger type is click', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/tooltip/triggering');
        const trigger = page.getByRole('button', { name: 'Tooltip click' });

        await page.getByRole('button', { name: 'Tooltip hover' }).hover();
        await expect(page.locator('#tooltip-tooltip-triggering-hover')).toBeVisible();
        await page.mouse.move(0, 0);

        await trigger.click();

        await expect(page.locator('#tooltip-tooltip-triggering-click')).toBeVisible();
    });

    test('positions the tooltip according to its placement', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/tooltip/placement');

        await page.getByRole('button', { name: 'Tooltip right' }).hover();

        await expect(page.locator('#tooltip-tooltip-placement-right')).toHaveAttribute(
            'data-popper-placement',
            'right'
        );
    });

    test('renders no arrow when disabled', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/tooltip/disable-arrow');

        await expect(page.locator('[data-popper-arrow]')).toHaveCount(0);
    });
});
