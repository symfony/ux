import type { Page } from '@playwright/test';
import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

// Waits for the sidebar to slide in, with the pointer away from its items, so that none of them shows its hover style.
const waitForSidebar = async (page: Page) => {
    await page.mouse.move(5, 595);
    await page
        .locator('.drawer-side')
        .evaluateAll((sides) =>
            Promise.all(
                sides.flatMap((side) => side.getAnimations({ subtree: true })).map((animation) => animation.finished)
            )
        );
    // The text of the panel can render differently in the frame right after its transition.
    await page.evaluate(() => new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve))));
};

describeRecipe('daisyui-5/drawer', () => {
    testState('opens on click', {
        example: 'default',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Open drawer' });
            await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeHidden();
            await expect(trigger).toHaveAttribute('aria-expanded', 'false');

            await trigger.click();

            await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeVisible();
            await expect(trigger).toHaveAttribute('aria-expanded', 'true');

            await waitForSidebar(page);
        },
    });

    for (const [title, example, triggerName, visible] of [
        ['opens from the navbar', 'navbar-menu-for-desktop-and-drawer-for-mobile', 'open sidebar', 'Sidebar Item 1'],
        ['opens on a small screen', 'responsive', 'Open drawer', 'Sidebar Item 1'],
        ['opens the icon-only sidebar', 'collapsible-icon-only-sidebar', 'open sidebar', 'Homepage'],
    ]) {
        testState(title, {
            example,
            state: 'open',
            act: async (page) => {
                const trigger = page.getByRole('button', { name: triggerName });

                await trigger.click();

                await expect(page.getByText(visible)).toBeVisible();
                await expect(trigger).toHaveAttribute('aria-expanded', 'true');

                await waitForSidebar(page);
            },
        });
    }

    testState('opens from the right', {
        example: 'opens-from-the-right',
        state: 'open',
        act: async (page) => {
            const trigger = page.getByRole('button', { name: 'Open drawer' });

            await trigger.click();

            const item = page.getByRole('button', { name: 'Sidebar Item 1' });
            await expect(item).toBeVisible();
            await expect(trigger).toHaveAttribute('aria-expanded', 'true');
            const box = await item.boundingBox();
            expect(box?.x).toBeGreaterThan(400);

            await waitForSidebar(page);
        },
    });

    // No screenshot: the Arabic text of the open sidebar does not render the same way on every run (cause not found).
    test('opens on the right in RTL', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/drawer/rtl');
        const trigger = page.getByRole('button', { name: 'فتح القائمة' });

        await trigger.click();

        const item = page.getByRole('button', { name: 'العنصر الأول' });
        await expect(item).toBeVisible();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        const box = await item.boundingBox();
        expect(box?.x).toBeGreaterThan(400);
    });

    test('toggles the icon-only rail on a large screen without moving the focus', async ({ page, gotoExample }) => {
        await page.setViewportSize({ width: 1280, height: 600 });
        await gotoExample('daisyui-5/drawer/collapsible-icon-only-sidebar');
        const trigger = page.getByRole('button', { name: 'open sidebar' });
        await expect(page.getByText('Homepage')).toBeHidden();

        await trigger.click();

        await expect(page.getByText('Homepage')).toBeVisible();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(trigger).toBeFocused();

        await page.keyboard.press('Escape');

        await expect(page.getByText('Homepage')).toBeVisible();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');

        await trigger.click();

        await expect(page.getByText('Homepage')).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
    });

    test('opens with the keyboard', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/drawer/default');
        const trigger = page.getByRole('button', { name: 'Open drawer' });
        await page.keyboard.press('Tab');
        await expect(trigger).toBeFocused();

        await page.keyboard.press('Enter');

        await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeFocused();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
    });

    test('closes on Escape and gives focus back to the trigger', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/drawer/default');
        const trigger = page.getByRole('button', { name: 'Open drawer' });
        await trigger.click();
        await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeFocused();

        await page.keyboard.press('Escape');

        await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(trigger).toBeFocused();
    });

    test('keeps the focus in the open sidebar', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/drawer/default');
        await page.getByRole('button', { name: 'Open drawer' }).click();
        await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeFocused();

        await page.keyboard.press('Tab');
        await expect(page.getByRole('button', { name: 'Sidebar Item 2' })).toBeFocused();
        await page.keyboard.press('Tab');

        await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeFocused();

        await page.keyboard.press('Shift+Tab');

        await expect(page.getByRole('button', { name: 'Sidebar Item 2' })).toBeFocused();
    });

    test('closes on a click on the overlay and gives focus back to the trigger', async ({ page, gotoExample }) => {
        await gotoExample('daisyui-5/drawer/default');
        const trigger = page.getByRole('button', { name: 'Open drawer' });
        await trigger.click();
        await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeVisible();

        await page.mouse.click(700, 300);

        await expect(page.getByRole('button', { name: 'Sidebar Item 1' })).toBeHidden();
        await expect(trigger).toHaveAttribute('aria-expanded', 'false');
        await expect(trigger).toBeFocused();
    });
});
