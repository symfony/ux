import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/datepicker', () => {
    testState('selects a date in the inline calendar', {
        example: 'inline-datepicker',
        state: 'date-selected',
        act: async (page) => {
            const day = page.locator('.datepicker-cell.day:not(.prev):not(.next)').getByText('10', { exact: true });
            await expect(page.locator('.datepicker-cell.selected')).toHaveText('25');

            await day.click();
            await page.mouse.move(0, 0);

            await expect(page.locator('.datepicker-cell.selected')).toHaveText('10');
            await expect(page.locator('.view-switch')).toHaveText('February 2024');
        },
    });

    test('opens the calendar when the input gets the focus', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/datepicker/default');
        const input = page.getByPlaceholder('Select date');
        await expect(page.locator('.datepicker-picker')).toBeHidden();

        await input.click();

        await expect(page.locator('.datepicker-picker')).toBeVisible();
    });

    test('fills the input with the selected date and keeps the calendar open', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/datepicker/default');
        const input = page.getByPlaceholder('Select date');
        await input.click();

        await page.locator('.datepicker-cell.day:not(.prev):not(.next)').getByText('10', { exact: true }).click();

        await expect(input).toHaveValue(/^\d{2}\/10\/\d{4}$/);
        await expect(page.locator('.datepicker-picker')).toBeVisible();
    });

    test('closes the calendar after a selection when autohide is set', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/datepicker/autohide');
        const input = page.getByPlaceholder('Select date');
        await input.click();

        await page.locator('.datepicker-cell.day:not(.prev):not(.next)').getByText('10', { exact: true }).click();

        await expect(input).toHaveValue(/^\d{2}\/10\/\d{4}$/);
        await expect(page.locator('.datepicker-picker')).toBeHidden();
    });

    test('selects today and clears the selection with the action buttons', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/datepicker/action-buttons');
        const input = page.getByPlaceholder('Select date');
        await input.click();

        await page.getByRole('button', { name: 'Today' }).click();

        await expect(input).toHaveValue(/^\d{2}\/\d{2}\/\d{4}$/);

        await page.getByRole('button', { name: 'Clear' }).click();

        await expect(input).toHaveValue('');
    });

    test('formats the date with the given format', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/datepicker/date-format');
        const input = page.getByPlaceholder('Select date');
        await input.click();

        await page.locator('.datepicker-cell.day:not(.prev):not(.next)').getByText('10', { exact: true }).click();

        await expect(input).toHaveValue(/^\d{2}-10-\d{4}$/);
    });

    test('shows the given title', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/datepicker/title');
        await page.getByPlaceholder('Select date').click();

        await expect(page.locator('.datepicker-title')).toHaveText('Flowbite datepicker');
    });

    test('selects a range of dates with two inputs', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/datepicker/date-range-picker');
        const start = page.getByPlaceholder('Select date start');
        const end = page.getByPlaceholder('Select date end');
        await start.click();

        await page
            .locator('.datepicker-picker:visible .datepicker-cell.day:not(.prev):not(.next)')
            .getByText('10', { exact: true })
            .click();
        await end.click();
        await page
            .locator('.datepicker-picker:visible .datepicker-cell.day:not(.prev):not(.next)')
            .getByText('20', { exact: true })
            .click();

        await expect(start).toHaveValue(/^\d{2}\/10\/\d{4}$/);
        await expect(end).toHaveValue(/^\d{2}\/20\/\d{4}$/);
    });

    test('renders a native time input', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/datepicker/timepicker');

        await expect(page.getByLabel('Select time:')).toHaveAttribute('type', 'time');
    });
});
