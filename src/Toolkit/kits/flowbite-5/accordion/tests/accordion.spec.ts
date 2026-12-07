import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/accordion', () => {
    testState('opens another item and closes the open one', {
        example: 'default',
        state: 'figma-open',
        act: async (page) => {
            const flowbite = page.getByRole('button', { name: 'What is Flowbite?' });
            const figma = page.getByRole('button', { name: 'Is there a Figma file available?' });

            await figma.click();
            await page.mouse.move(0, 0);

            await expect(figma).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('region', { name: 'Is there a Figma file available?' })).toBeVisible();
            await expect(flowbite).toHaveAttribute('aria-expanded', 'false');
            await expect(page.getByRole('region', { name: 'What is Flowbite?' })).toBeHidden();
        },
    });

    testState('keeps several items open when always open', {
        example: 'always-open',
        state: 'all-open',
        act: async (page) => {
            const figma = page.getByRole('button', { name: 'Is there a Figma file available?' });
            const differences = page.getByRole('button', {
                name: 'What are the differences between Flowbite and Tailwind UI?',
            });

            await figma.click();
            await differences.click();
            await page.mouse.move(0, 0);

            await expect(page.getByRole('button', { name: 'What is Flowbite?' })).toHaveAttribute(
                'aria-expanded',
                'true'
            );
            await expect(figma).toHaveAttribute('aria-expanded', 'true');
            await expect(differences).toHaveAttribute('aria-expanded', 'true');
            await expect(page.getByRole('region')).toHaveCount(3);
        },
    });

    test('shows only the open item on load', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/accordion/default');

        await expect(page.getByRole('button', { name: 'What is Flowbite?' })).toHaveAttribute('aria-expanded', 'true');
        await expect(page.getByRole('region')).toHaveCount(1);
        await expect(page.getByRole('region', { name: 'What is Flowbite?' })).toBeVisible();
    });

    test('closes the open item on a click on its trigger', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/accordion/default');
        const flowbite = page.getByRole('button', { name: 'What is Flowbite?' });

        await flowbite.click();

        await expect(flowbite).toHaveAttribute('aria-expanded', 'false');
        await expect(page.getByRole('region')).toHaveCount(0);
    });

    test('toggles an item with Enter and Space', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/accordion/default');
        const figma = page.getByRole('button', { name: 'Is there a Figma file available?' });

        await figma.press('Enter');

        await expect(page.getByRole('region', { name: 'Is there a Figma file available?' })).toBeVisible();

        await figma.press('Space');

        await expect(page.getByRole('region', { name: 'Is there a Figma file available?' })).toBeHidden();
    });

    test('swaps the active and inactive classes of the triggers', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/accordion/color-options');
        const flowbite = page.getByRole('button', { name: 'What is Flowbite?' });
        const figma = page.getByRole('button', { name: 'Is there a Figma file available?' });
        await expect(flowbite).toHaveClass(/(^|\s)bg-brand-softer(\s|$)/);
        await expect(figma).toHaveClass(/(^|\s)bg-neutral-primary(\s|$)/);

        await figma.click();

        await expect(figma).toHaveClass(/(^|\s)bg-brand-softer(\s|$)/);
        await expect(figma).not.toHaveClass(/(^|\s)bg-neutral-primary(\s|$)/);
        await expect(flowbite).toHaveClass(/(^|\s)bg-neutral-primary(\s|$)/);
        await expect(flowbite).not.toHaveClass(/(^|\s)bg-brand-softer(\s|$)/);
    });

    test('rotates the default arrow with the item', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/accordion/default');
        const figma = page.getByRole('button', { name: 'Is there a Figma file available?' });
        const arrow = figma.locator('svg');
        await expect(arrow).toHaveClass(/rotate-180/);

        await figma.click();

        await expect(arrow).not.toHaveClass(/rotate-180/);
    });

    test('leaves a custom icon as it is', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/accordion/arrow-style');
        const trigger = page.getByRole('button', { name: 'Accordion without arrow rotation' });
        const icon = trigger.locator('svg');

        await trigger.click();

        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
        await expect(icon).not.toHaveClass(/rotate-180/);
        await expect(page.getByRole('button', { name: 'Accordion without an arrow' }).locator('svg')).toHaveCount(0);
    });

    test('keeps the parent item open when a nested item toggles', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/accordion/nesting-accordions');
        const parent = page.locator('#accordion-parent-1-trigger');
        const nestedFigma = page.locator('#accordion-nested-2-trigger');

        await nestedFigma.click();

        await expect(nestedFigma).toHaveAttribute('aria-expanded', 'true');
        await expect(page.locator('#accordion-nested-1-trigger')).toHaveAttribute('aria-expanded', 'false');
        await expect(parent).toHaveAttribute('aria-expanded', 'true');
        await expect(page.locator('#accordion-nested-2-content')).toBeVisible();
    });
});
