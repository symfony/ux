import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/clipboard', () => {
    testState('shows the success content after a copy', {
        example: 'default',
        state: 'copied',
        act: async (page) => {
            await page.clock.install();

            await page.getByRole('button', { name: 'Copy' }).click();
            await page.mouse.move(0, 0);

            await expect(page.getByRole('button', { name: 'Copied!' })).toBeVisible();
            await expect(page.getByText('Copied!')).toBeVisible();
            await expect(page.getByText('Copy', { exact: true })).toBeHidden();
        },
    });

    testState('shows the success icon and the success tooltip after a copy', {
        example: 'input-with-copy-button',
        state: 'copied',
        act: async (page) => {
            await page.clock.install();

            await page.getByRole('button', { name: 'Copy to clipboard' }).click();

            const tooltip = page.getByRole('tooltip');
            await expect(tooltip).toBeVisible();
            await expect(tooltip.getByText('Copied!')).toBeVisible();
            await expect(tooltip.getByText('Copy to clipboard')).toBeHidden();
            await expect(page.getByRole('button', { name: 'Copied!' })).toBeVisible();
        },
    });

    test('shows the default content on load', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/default');

        await expect(page.getByRole('button', { name: 'Copy' })).toBeVisible();
        await expect(page.getByText('Copied!')).toBeHidden();
    });

    test('goes back to the default content after the reset delay', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/default');
        await page.clock.install();
        await page.getByRole('button', { name: 'Copy' }).click();
        await expect(page.getByRole('button', { name: 'Copied!' })).toBeVisible();

        await page.clock.runFor(2000);

        await expect(page.getByRole('button', { name: 'Copy' })).toBeVisible();
        await expect(page.getByText('Copied!')).toBeHidden();
    });

    test('copies with the keyboard', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/default');
        await page.clock.install();
        const trigger = page.getByRole('button', { name: 'Copy' });
        await trigger.focus();

        await trigger.press('Enter');

        await expect(page.getByRole('button', { name: 'Copied!' })).toBeVisible();
    });

    test('links the label to the element holding the text', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/input-group-with-copy');

        const input = page.getByLabel('Verify your website:');

        await expect(input).toHaveValue('https://flowbite.com');
        await expect(input).toHaveAttribute('data-clipboard-target', 'source');
    });

    test('swaps the icon of an input group', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/url-shortener-input-group');
        await page.clock.install();

        await page.getByRole('button', { name: 'Copy link' }).click();

        await expect(page.getByRole('button', { name: 'Copied!' })).toBeVisible();
    });

    test('copies a code block', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/copy-source-code-block');
        await page.clock.install();

        await page.getByRole('button', { name: 'Copy' }).click();

        await expect(page.getByRole('button', { name: 'Copied' })).toBeVisible();
        await expect(page.locator('#code-block')).toContainText("'use client'");
    });

    test('gives the feedback of the clicked button only', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/card-with-api-keys');
        await page.clock.install();

        await page.getByRole('button', { name: 'Copy API key' }).click();

        await expect(page.getByRole('button', { name: 'Copied!' })).toHaveCount(1);
        await expect(page.getByRole('button', { name: 'Copy account ID' })).toBeVisible();
        await expect(page.getByRole('button', { name: 'Copy role ARN' })).toBeVisible();
    });

    test('copies the contact details', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/copy-contact-details');
        await page.clock.install();

        await page.getByRole('button', { name: 'Copy contact details' }).click();

        await expect(page.getByRole('button', { name: 'Copied!' })).toBeVisible();
    });

    test('copies from inside a modal', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/copy-button-with-modal');
        await page.clock.install();
        await page.getByRole('button', { name: 'Share course' }).click();
        const dialog = page.getByRole('dialog', { name: 'Share course' });
        await expect(dialog).toBeVisible();

        await dialog.getByRole('button', { name: 'Copy course link' }).click();

        await expect(dialog.getByRole('button', { name: 'Copied!' })).toBeVisible();
    });

    test('gives the feedback of each RTL clipboard on its own', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/clipboard/rtl');
        await page.clock.install();

        await page.getByRole('button', { name: 'نسخ', exact: true }).click();

        await expect(page.getByRole('button', { name: 'تم النسخ!' })).toBeVisible();
        await expect(page.getByRole('button', { name: 'העתקה' })).toBeVisible();
    });
});
