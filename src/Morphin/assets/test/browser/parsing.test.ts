import { expect, test } from '@playwright/test';
import { forEachBuild } from './builds';

forEachBuild(() => {
    test('updates a document from a full page without running its scripts', async ({ page }) => {
        await page.setContent('<!doctype html><title>Old</title><main>Old</main>');
        const state = await page.evaluate(async () => {
            const body = document.body;
            window.morph(
                document,
                '<!doctype html><html><head><title>New</title></head>' +
                    '<body class="new"><main>New</main><script>document.body.dataset.ran = "1"</script>' +
                    '<img src="data:," onerror="this.dataset.failed = 1"></body></html>'
            );
            await new Promise((resolve) => setTimeout(resolve, 50));
            return { sameBody: document.body === body, ran: body.dataset.ran ?? null, title: document.title };
        });
        expect(state).toEqual({ sameBody: true, ran: null, title: 'New' });
        await expect(page.locator('body.new main')).toHaveText('New');
        await expect(page.locator('img')).toHaveAttribute('data-failed', '1');
    });

    test('keeps noscript content inert', async ({ page }) => {
        await page.setContent('<!doctype html><head></head><body></body>');
        const elements = await page.evaluate(() => {
            const markup =
                '<!doctype html><html><head><noscript><style>body{display:none}</style></noscript></head>' +
                '<body><noscript><iframe></iframe></noscript><p>New</p></body></html>';
            window.morph(document, markup);
            return document.querySelectorAll('noscript *, iframe, style').length;
        });
        expect(elements).toBe(0);
        await expect(page.locator('p')).toBeVisible();
    });

    test('does not load resources of nodes it never inserts', async ({ page }) => {
        await page.setContent('<div data-morphin="false">x</div>');
        const fired = await page.evaluate(async () => {
            window.morph(
                document.body,
                '<body><div data-morphin="false"><img src="data:," onerror="window.fired = 1"></div></body>'
            );
            await new Promise((resolve) => setTimeout(resolve, 100));
            return (window as unknown as { fired?: number }).fired ?? 0;
        });
        expect(fired).toBe(0);
    });
});
