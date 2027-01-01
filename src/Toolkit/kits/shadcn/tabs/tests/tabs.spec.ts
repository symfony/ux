import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('shadcn/tabs', () => {
    testState('shows the panel of the clicked tab', {
        example: 'default',
        state: 'analytics',
        act: async (page) => {
            const analytics = page.getByRole('tab', { name: 'Analytics' });

            await analytics.click();
            await page.mouse.move(0, 0);

            await expect(analytics).toHaveAttribute('aria-selected', 'true');
            await expect(page.getByRole('tab', { name: 'Overview' })).toHaveAttribute('aria-selected', 'false');
            await expect(page.getByRole('tabpanel', { name: 'Analytics' })).toBeVisible();
            await expect(page.getByText('Page views are up 25% compared to last month.')).toBeVisible();
            await expect(page.getByText('You have 12 active projects and 3 pending tasks.')).toBeHidden();
        },
    });

    testState('moves the line indicator to the clicked tab', {
        example: 'line',
        state: 'reports',
        act: async (page) => {
            const reports = page.getByRole('tab', { name: 'Reports' });

            await reports.click();
            await page.mouse.move(0, 0);

            await expect(reports).toHaveAttribute('aria-selected', 'true');
            await expect(reports).toHaveAttribute('data-active', '');
            await expect(page.getByRole('tab', { name: 'Overview' })).toHaveAttribute('aria-selected', 'false');
            await expect(page.getByRole('tab', { name: 'Overview' })).not.toHaveAttribute('data-active');
        },
    });

    test('selects a tab with Enter and with Space', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/default');

        await page.getByRole('tab', { name: 'Analytics' }).press('Enter');

        await expect(page.getByRole('tab', { name: 'Analytics' })).toHaveAttribute('aria-selected', 'true');
        await expect(page.getByText('Page views are up 25% compared to last month.')).toBeVisible();

        await page.getByRole('tab', { name: 'Reports' }).press('Space');

        await expect(page.getByRole('tab', { name: 'Reports' })).toHaveAttribute('aria-selected', 'true');
        await expect(page.getByRole('tab', { name: 'Analytics' })).toHaveAttribute('aria-selected', 'false');
        await expect(page.getByText('You have 5 reports ready and available to export.')).toBeVisible();
        await expect(page.getByText('Page views are up 25% compared to last month.')).toBeHidden();
    });

    test('selects the tabs with the arrow, Home and End keys', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/default');
        const overview = page.getByRole('tab', { name: 'Overview' });
        const analytics = page.getByRole('tab', { name: 'Analytics' });
        const settings = page.getByRole('tab', { name: 'Settings' });

        await overview.press('ArrowRight');
        await expect(analytics).toBeFocused();
        await expect(analytics).toHaveAttribute('aria-selected', 'true');
        await expect(page.getByRole('tabpanel', { name: 'Analytics' })).toBeVisible();

        await analytics.press('ArrowLeft');
        await expect(overview).toBeFocused();

        await overview.press('ArrowLeft');
        await expect(settings).toBeFocused();

        await settings.press('ArrowRight');
        await expect(overview).toBeFocused();

        await overview.press('End');
        await expect(settings).toBeFocused();
        await expect(settings).toHaveAttribute('aria-selected', 'true');

        await settings.press('Home');
        await expect(overview).toBeFocused();
        await expect(overview).toHaveAttribute('aria-selected', 'true');
        await expect(page.getByRole('tabpanel')).toHaveCount(1);
    });

    test('leaves the other shortcuts alone', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/default');
        const overview = page.getByRole('tab', { name: 'Overview' });

        await overview.press('ArrowDown');
        await overview.press('Control+ArrowRight');

        await expect(overview).toBeFocused();
        await expect(overview).toHaveAttribute('aria-selected', 'true');
    });

    test('is a single tab stop, on the selected tab', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/default');
        await page.getByRole('tab', { name: 'Reports' }).click();
        await page.evaluate(() => {
            for (const position of ['afterbegin', 'beforeend'] as const) {
                document.body.insertAdjacentHTML(position, `<button>${position}</button>`);
            }
        });
        await page.getByRole('button', { name: 'afterbegin' }).focus();

        await page.keyboard.press('Tab');
        await expect(page.getByRole('tab', { name: 'Reports' })).toBeFocused();

        await page.keyboard.press('Tab');
        await expect(page.getByRole('button', { name: 'beforeend' })).toBeFocused();
    });

    test('is reachable with the Tab key without a selected tab', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/default');
        await page.locator('[data-slot="tabs"]').evaluate((tabs) => {
            tabs.setAttribute('data-tabs-active-tab-value', '');
        });

        await expect(page.getByRole('tab', { selected: true })).toHaveCount(0);
        await page.keyboard.press('Tab');

        await expect(page.getByRole('tab', { name: 'Overview' })).toBeFocused();
    });

    test('selects the tabs of a vertical list with the up and down arrow keys', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/vertical');
        const account = page.getByRole('tab', { name: 'Account' });
        const password = page.getByRole('tab', { name: 'Password' });
        await expect(page.getByRole('tablist')).toHaveAttribute('aria-orientation', 'vertical');

        await account.press('ArrowDown');
        await expect(password).toBeFocused();
        await expect(password).toHaveAttribute('aria-selected', 'true');

        await password.press('ArrowRight');
        await expect(password).toBeFocused();

        await password.press('ArrowUp');
        await expect(account).toBeFocused();
        await expect(account).toHaveAttribute('aria-selected', 'true');
    });

    test('follows the reading direction with the arrow keys', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/rtl');
        const tabs = page.getByRole('tablist').first().getByRole('tab');

        await tabs.nth(0).press('ArrowLeft');
        await expect(tabs.nth(1)).toBeFocused();
        await expect(tabs.nth(1)).toHaveAttribute('aria-selected', 'true');

        await tabs.nth(1).press('ArrowRight');
        await expect(tabs.nth(0)).toBeFocused();
        await expect(tabs.nth(0)).toHaveAttribute('aria-selected', 'true');
    });

    test('does not submit the form it is in', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/default');
        await page.locator('[data-slot="tabs"]').evaluate((tabs) => {
            const form = document.createElement('form');
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                form.dataset.submitted = '';
            });
            tabs.replaceWith(form);
            form.append(tabs);
        });

        await page.getByRole('tab', { name: 'Analytics' }).click();

        await expect(page.getByRole('tabpanel', { name: 'Analytics' })).toBeVisible();
        await expect(page.locator('form')).not.toHaveAttribute('data-submitted');
    });

    test('selects a tab of a vertical list', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/vertical');

        await page.getByRole('tab', { name: 'Password' }).click();

        await expect(page.getByRole('tab', { name: 'Password' })).toHaveAttribute('aria-selected', 'true');
        await expect(page.getByRole('tab', { name: 'Account' })).toHaveAttribute('aria-selected', 'false');
    });

    test('does not select a disabled tab', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/disabled');
        const disabled = page.getByRole('tab', { name: 'Disabled' });

        await disabled.click({ force: true });

        await expect(disabled).toBeDisabled();
        await expect(disabled).toHaveAttribute('aria-selected', 'false');
        await expect(page.getByRole('tab', { name: 'Home' })).toHaveAttribute('aria-selected', 'true');
    });

    test('skips a disabled tab with the arrow keys', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/disabled');
        const home = page.getByRole('tab', { name: 'Home' });

        await home.press('ArrowRight');

        await expect(home).toBeFocused();
        await expect(home).toHaveAttribute('aria-selected', 'true');
    });

    test('keeps each tab set independent', async ({ page, gotoExample }) => {
        await gotoExample('shadcn/tabs/rtl');

        await page.getByRole('tab', { name: 'التحليلات' }).click();

        await expect(page.getByRole('tab', { name: 'التحليلات' })).toHaveAttribute('aria-selected', 'true');
        await expect(page.getByText('زادت مشاهدات الصفحة بنسبة ٢٥٪ مقارنة بالشهر الماضي.')).toBeVisible();
        await expect(page.getByRole('tab', { name: 'סקירה כללית' })).toHaveAttribute('aria-selected', 'true');
        await expect(page.getByText('יש לך 12 מיזמים נגישים ו-3 משימות ממתינות.')).toBeVisible();
        await expect(page.getByText('הגידול עמד על 25% בהשוואה לחודש שעבר.')).toBeHidden();
    });
});
