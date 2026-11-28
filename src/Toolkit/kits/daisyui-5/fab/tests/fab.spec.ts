import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('daisyui-5/fab', () => {
    for (const [example, trigger, item] of [
        ['default', 'F', 'A'],
        ['with-svg-icons', 'New', 'Camera'],
        ['with-labels', 'F', 'A'],
        ['with-rectangle-buttons', 'F', 'Button A'],
        ['with-labels-and-close-button', 'F', 'A'],
        ['with-labels-and-main-action-button', 'F', 'M'],
        ['flower', 'F', 'M'],
        ['flower-without-main-action-button', 'F', 'A'],
        ['flower-with-svg-icons', 'New', 'New post'],
        ['flower-with-tooltip', 'F', 'M'],
    ]) {
        testState(`opens the ${example} example on click`, {
            example,
            state: 'open',
            act: async (page) => {
                const button = page.getByRole('button', { name: trigger, exact: true });
                await expect(page.getByRole('button', { name: item, exact: true })).toBeHidden();

                await button.click();
                await page.mouse.move(0, 0);

                await expect(page.getByRole('button', { name: item, exact: true })).toBeVisible();
                await expect(button).toHaveAttribute('aria-expanded', 'true');
            },
        });
    }

    testState('opens the RTL example on click', {
        example: 'rtl',
        state: 'open',
        act: async (page) => {
            const arabic = page.getByRole('button', { name: 'ج', exact: true });
            const hebrew = page.getByRole('button', { name: 'ח', exact: true });

            await arabic.click();
            await page.mouse.move(0, 0);

            await expect(page.getByRole('button', { name: 'أ', exact: true })).toBeVisible();
            await expect(arabic).toHaveAttribute('aria-expanded', 'true');
            await expect(hebrew).toHaveAttribute('aria-expanded', 'false');
        },
    });

    test('starts closed', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/fab/default');

        await expect(page.getByRole('button', { name: 'F', exact: true })).toHaveAttribute('aria-expanded', 'false');
        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeHidden();
    });

    test('opens on focus and lets Tab reach the buttons', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/fab/default');
        const trigger = page.getByRole('button', { name: 'F', exact: true });

        await page.keyboard.press('Tab');

        await expect(trigger).toBeFocused();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');

        await page.keyboard.press('Tab');

        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeFocused();
        await expect(page.getByRole('button', { name: 'C', exact: true })).toBeVisible();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
    });

    test('closes on Escape', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/fab/default');
        const trigger = page.getByRole('button', { name: 'F', exact: true });
        await trigger.click();
        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeVisible();
        await page.keyboard.press('Tab');
        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeFocused();

        await page.keyboard.press('Escape');

        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });

    test('closes on a click outside', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/fab/default');
        const trigger = page.getByRole('button', { name: 'F', exact: true });
        await trigger.click();
        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeVisible();

        await page.mouse.click(5, 5);

        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });

    test('closes on a click on the close button', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/fab/with-labels-and-close-button');
        const trigger = page.getByRole('button', { name: 'F', exact: true });
        await trigger.click();
        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeVisible();

        await page.getByText('Close').click();

        await expect(page.getByRole('button', { name: 'A', exact: true })).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });
});
