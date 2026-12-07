import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/toast', () => {
    testState('hides a toast when its close button is clicked', {
        example: 'colors',
        state: 'danger-dismissed',
        act: async (page) => {
            const toast = page.getByRole('alert').filter({ hasText: 'Item has been deleted.' });

            await toast.getByRole('button', { name: 'Close' }).click();
            await page.mouse.move(0, 0);

            await expect(toast).toBeHidden();
            await expect(page.getByRole('alert')).toHaveCount(2);
        },
    });

    test('dismisses each toast independently', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/toast/colors');
        const toasts = page.getByRole('alert');
        const success = toasts.filter({ hasText: 'Item moved successfully.' });
        const warning = toasts.filter({ hasText: 'Improve password difficulty.' });
        await expect(toasts).toHaveCount(3);

        await success.getByRole('button', { name: 'Close' }).click();
        await warning.getByRole('button', { name: 'Close' }).click();

        await expect(success).toBeHidden();
        await expect(warning).toBeHidden();
        await expect(toasts).toHaveCount(1);
        await expect(toasts.filter({ hasText: 'Item has been deleted.' })).toBeVisible();
    });

    test('dismisses a toast with the keyboard', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/toast/default');
        const toast = page.getByRole('alert');
        await toast.getByRole('button', { name: 'Close' }).focus();

        await page.keyboard.press('Enter');

        await expect(toast).toBeHidden();
    });

    test('dismisses a toast from a text button', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/toast/push-notification');
        const toast = page.getByRole('alert');

        await toast.getByRole('button', { name: 'Close', exact: true }).click();

        await expect(toast).toBeHidden();
    });

    test('dismisses a warning toast from its icon button and from its text button', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/toast/toast-warning-alert');
        const toast = page.getByRole('alert');

        await toast.getByRole('button', { name: 'Remind me later' }).click();

        await expect(toast).toBeHidden();
    });

    test('keeps a toast without a close button on screen', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/toast/positioning');
        const toasts = page.getByRole('alert');

        await expect(toasts).toHaveCount(4);
        await expect(toasts.filter({ hasText: 'Top left positioning.' })).toBeVisible();
        await expect(toasts.filter({ hasText: 'Bottom right positioning.' })).toBeVisible();
    });
});
