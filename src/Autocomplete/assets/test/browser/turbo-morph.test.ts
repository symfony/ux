import { expect, type Page, test } from '@playwright/test';

type AlertPosition = 'before' | 'after';

function pageUrl(remote: boolean, alert: AlertPosition, path = ''): string {
    return `/test-autocomplete/turbo-morph${path}?remote=${remote ? 1 : 0}&alert=${alert}`;
}

async function expectAutocompleteWithInitialMovie(page: Page) {
    await expect(page.locator('.ts-control')).toBeVisible();
    await expect(page.locator('#movie')).toHaveValue('movie_1');
}

async function expectAutocompleteWithUpdatedMovie(page: Page) {
    await expect(page.getByRole('alert')).toHaveText('Choose again');
    await expect(page.locator('.hint')).toHaveText('A movie you like');
    await expect(page.locator('#movie')).toHaveValue('movie_2');
    await expect(page.locator('.ts-control .item')).toHaveText('Inception (2010)');
    await expect(page.locator('.ts-wrapper')).toHaveCount(1);
}

for (const remote of [false, true]) {
    const kind = remote ? 'remote' : 'local';

    for (const alert of ['before', 'after'] as const) {
        test(`keeps ${kind} autocomplete and an alert ${alert} the field after a 422 morph`, async ({ page }) => {
            await page.goto(pageUrl(remote, alert));
            await expectAutocompleteWithInitialMovie(page);

            const failedSubmission = page.waitForResponse((response) => response.status() === 422);
            await page.getByRole('button', { name: 'Save' }).click();
            await failedSubmission;

            await expectAutocompleteWithUpdatedMovie(page);
        });
    }

    test(`restores ${kind} autocomplete focus and query after a Turbo Stream morph`, async ({ page }) => {
        await page.goto(pageUrl(remote, 'after'));
        await expectAutocompleteWithInitialMovie(page);
        const search = page.locator('.ts-control input');
        const matchingOption = page.locator('.ts-dropdown .option[data-value="movie_2"]');
        await page.locator('.ts-control').click();
        await search.fill('Inc');
        await expect(search).toBeFocused();
        await expect(matchingOption).toBeVisible();
        const stream = await page.request.get(pageUrl(remote, 'after', '/stream'));

        await page.evaluate((html) => document.body.insertAdjacentHTML('beforeend', html), await stream.text());

        await expect(page.getByRole('alert')).toHaveText('Choose again');
        await expect(page.locator('#movie')).toHaveValue('movie_1');
        await expect(search).toHaveValue('Inc');
        await expect(search).toBeFocused();
        await expect(matchingOption).toBeVisible();
        await expect(page.locator('.ts-wrapper')).toHaveCount(1);
    });
}

test('keeps autocomplete after a Turbo Frame morph reload', async ({ page, baseURL }) => {
    await page.goto(`${pageUrl(false, 'before')}&frame=1`);
    await expectAutocompleteWithInitialMovie(page);
    await page.context().addCookies([{ name: 'autocomplete_turbo_morph_updated', value: '1', url: baseURL }]);

    await page.locator('turbo-frame').evaluate((frame: HTMLElement & { reload: () => void }) => frame.reload());

    await expectAutocompleteWithUpdatedMovie(page);
});
