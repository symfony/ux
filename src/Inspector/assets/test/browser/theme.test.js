import { test, expect } from '@playwright/test';

test('the theme button cycles the color scheme and keeps the choice after a reload', async ({ page }) => {
    await page.emulateMedia({ colorScheme: 'light' });
    await page.goto('/a');
    const host = page.locator('ux-inspector');
    await expect(host).toHaveAttribute('ready', '');
    await page.keyboard.type('ux');
    const footer = host.locator('footer');
    const light = 'oklch(0.955 0.004 270)';
    const dark = 'oklch(0.19 0.006 270)';
    await expect(footer).toHaveCSS('background-color', light);

    await host.getByRole('button', { name: 'Theme: Auto' }).click();
    await host.getByRole('button', { name: 'Theme: Light' }).click();
    await expect(footer).toHaveCSS('background-color', dark);

    await page.reload();
    await expect(host).toHaveAttribute('ready', '');
    await page.keyboard.type('ux');
    await expect(host.getByRole('button', { name: 'Theme: Dark' })).toBeVisible();
    await expect(footer).toHaveCSS('background-color', dark);

    await host.getByRole('button', { name: 'Theme: Dark' }).click();
    await expect(host.getByRole('button', { name: 'Theme: Auto' })).toBeVisible();
    await expect(footer).toHaveCSS('background-color', light);
});
