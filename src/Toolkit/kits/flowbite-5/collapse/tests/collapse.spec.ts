import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/collapse', () => {
    testState('shows the content on a click on the trigger', {
        example: 'default',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Toggle details' });

            await trigger.click();
            await page.mouse.move(0, 0);

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.locator('#collapse-default')).toBeVisible();
        },
    });

    testState('shows the nested list of a multi-level menu', {
        example: 'multi-level-menu',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'E-commerce' });

            await trigger.click();
            await page.mouse.move(0, 0);

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('link', { name: 'Products' })).toBeVisible();
        },
    });

    test('hides the content on load', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/collapse/default');
        const trigger = page.getByRole('button', { name: 'Toggle details' });

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(trigger).toHaveAttribute('aria-controls', 'collapse-default');
        await expect(page.locator('#collapse-default')).toBeHidden();
    });

    test('hides the content again on a second click', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/collapse/default');
        const trigger = page.getByRole('button', { name: 'Toggle details' });

        await trigger.click();
        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(page.locator('#collapse-default')).toBeHidden();
    });

    test('toggles the content with Enter and Space', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/collapse/default');
        const trigger = page.getByRole('button', { name: 'Toggle details' });
        const content = page.locator('#collapse-default');

        await trigger.focus();
        await page.keyboard.press('Enter');
        await expect(content).toBeVisible();

        await page.keyboard.press('Space');
        await expect(content).toBeHidden();
    });

    test('hides the content that is open by default', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/collapse/open-by-default');
        const trigger = page.getByRole('button', { name: 'Toggle details' });
        const content = page.locator('#collapse-open');
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(content).toBeVisible();

        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(content).toBeHidden();
    });
});
