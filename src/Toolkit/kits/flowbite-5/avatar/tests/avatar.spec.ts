import { describeRecipe, expect, test } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/avatar', () => {
    test('hides the fallback of an image loaded before the fallback is parsed', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/avatar/default');

        await page.evaluate(async () => {
            const html = await (await fetch(location.href)).text();
            const fallbackIndex = html.indexOf('<span', html.indexOf('data-avatar-image'));
            document.open();
            document.write(html.slice(0, fallbackIndex));
            await new Promise((resolve) =>
                document.querySelector('[data-avatar-image]')!.addEventListener('load', resolve)
            );
            document.write(html.slice(fallbackIndex));
            document.close();
        });

        await expect(page.locator('[data-avatar-image]').first()).toBeVisible();
        await expect(page.locator('[data-avatar-fallback]').first()).toBeHidden();
    });
});
