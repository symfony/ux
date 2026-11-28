import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

const EXAMPLE = 'collapsible-submenu-with-class-names';

describeRecipe('daisyui-5/menu', () => {
    testState('opens a submenu on click', {
        example: EXAMPLE,
        state: 'open',
        act: async (page) => {
            const menu = page.locator('ul.menu').first();
            const toggle = menu.getByRole('button', { name: 'Parent' });
            await expect(menu.getByRole('button', { name: 'Submenu 1' })).toBeHidden();

            await toggle.click();
            await page.mouse.move(0, 0);

            await expect(menu.getByRole('button', { name: 'Submenu 1' })).toBeVisible();
            await expect(toggle).toHaveAttribute('aria-expanded', 'true');
            await expect(toggle).toHaveClass(/menu-dropdown-show/);
        },
    });

    test('renders a submenu open and closes it on click', async ({ page, gotoExample }) => {
        await gotoExample(`daisyui-5/menu/${EXAMPLE}`);
        const menu = page.locator('ul.menu').nth(1);
        const toggle = menu.getByRole('button', { name: 'Parent' });
        await expect(menu.getByRole('button', { name: 'Submenu 1' })).toBeVisible();
        await expect(toggle).toHaveAttribute('aria-expanded', 'true');

        await toggle.click();

        await expect(menu.getByRole('button', { name: 'Submenu 1' })).toBeHidden();
        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(toggle).not.toHaveClass(/menu-dropdown-show/);
    });

    test('toggles a submenu with Enter and Space', async ({ page, gotoExample }) => {
        await gotoExample(`daisyui-5/menu/${EXAMPLE}`);
        const menu = page.locator('ul.menu').first();
        const toggle = menu.getByRole('button', { name: 'Parent' });
        await toggle.focus();

        await page.keyboard.press('Enter');

        await expect(menu.getByRole('button', { name: 'Submenu 1' })).toBeVisible();
        await expect(toggle).toHaveAttribute('aria-expanded', 'true');

        await page.keyboard.press('Space');

        await expect(menu.getByRole('button', { name: 'Submenu 1' })).toBeHidden();
        await expect(toggle).toHaveAttribute('aria-expanded', 'false');
        await expect(toggle).toBeFocused();
    });

    test('keeps the submenus of a menu independent', async ({ page, gotoExample }) => {
        await gotoExample(`daisyui-5/menu/${EXAMPLE}`);
        const first = page.locator('ul.menu').first();
        const second = page.locator('ul.menu').nth(1);

        await first.getByRole('button', { name: 'Parent' }).click();

        await expect(first.getByRole('button', { name: 'Submenu 1' })).toBeVisible();
        await expect(second.getByRole('button', { name: 'Submenu 1' })).toBeVisible();
        await expect(second.getByRole('button', { name: 'Parent' })).toHaveAttribute('aria-expanded', 'true');
    });
});
