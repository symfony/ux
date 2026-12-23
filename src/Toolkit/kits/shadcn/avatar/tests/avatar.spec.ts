import { describeRecipe, expect, test } from '../../../../assets/test/browser/fixtures';

describeRecipe('shadcn/avatar', () => {
    test('gives the image its alternative text', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/avatar/basic');

        await expect(page.getByRole('img', { name: '@shadcn' })).toBeVisible();
    });

    test('hides the fallback of an image loaded before the fallback is parsed', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/avatar/basic');

        await page.evaluate(async () => {
            const html = await (await fetch(location.href)).text();
            const fallbackIndex = html.indexOf('<span', html.indexOf('data-slot="avatar-image"'));
            document.open();
            document.write(html.slice(0, fallbackIndex));
            await new Promise((resolve) =>
                document.querySelector('[data-slot="avatar-image"]')!.addEventListener('load', resolve)
            );
            document.write(html.slice(fallbackIndex));
            document.close();
        });

        await expect(page.locator('[data-slot="avatar-image"]').first()).toBeVisible();
        await expect(page.locator('[data-slot="avatar-fallback"]').first()).toBeHidden();
    });
});
