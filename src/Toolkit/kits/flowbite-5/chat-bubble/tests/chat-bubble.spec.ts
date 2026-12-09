import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/chat-bubble', () => {
    testState('opens the menu on a click on the more actions button', {
        example: 'default',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'More actions' });

            await trigger.click();
            await page.mouse.move(0, 0);

            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('menuitem', { name: 'Reply' })).toBeVisible();
        },
    });

    test('closes the menu with Escape and gives focus back to the button', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/chat-bubble/default');
        const trigger = page.getByRole('button', { name: 'More actions' });
        await trigger.click();
        await expect(page.getByRole('menu')).toBeVisible();

        await page.keyboard.press('Escape');

        await expect(page.getByRole('menu')).toBeHidden();
        await expect(trigger).toBeFocused();
    });
});
