import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/timepicker', () => {
    testState('shows the time range when the toggle is clicked', {
        example: 'timerange-picker-with-toggle',
        state: 'open',
        act: async (page) => {
            const toggle = page.getByRole('button', { name: 'Select time' });

            await toggle.click();
            await page.mouse.move(0, 0);

            await expect(toggle).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByLabel('Start time:')).toBeVisible();
            await expect(page.getByLabel('End time:')).toBeVisible();
        },
    });

    testState('lists the durations when the dropdown button is clicked', {
        example: 'timepicker-with-dropdown',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Duration' });

            await trigger.click();
            await page.mouse.move(0, 0);

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('menuitem', { name: '30 minutes' })).toBeVisible();
            await expect(page.getByRole('menuitem', { name: '2 hours' })).toBeVisible();
        },
    });

    test('hides the time range on load', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/timepicker/timerange-picker-with-toggle');
        const toggle = page.getByRole('button', { name: 'Select time' });

        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(page.getByLabel('Start time:')).toBeHidden();
    });

    test('selects a time slot with the radio buttons', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/timepicker/inline-timepicker-buttons');
        const slot = page.locator('#inline-10-30-am');

        await page.getByText('10:30 AM').click();

        await expect(slot).toBeChecked();
        await expect(page.locator('#inline-12-am')).not.toBeChecked();
    });

    testState('keeps the focus ring of the attached time input above the select', {
        example: 'timepicker-with-select',
        state: 'focused',
        threshold: 0.05,
        act: async (page) => {
            const control = page.getByLabel('Select time:');

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
