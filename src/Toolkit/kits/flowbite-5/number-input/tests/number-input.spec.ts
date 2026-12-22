import { describeRecipe, expect, test, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/number-input', () => {
    testState('increments the quantity with the control buttons', {
        example: 'control-buttons',
        state: 'incremented',
        act: async (page) => {
            const input = page.getByRole('textbox', { name: 'Choose quantity:' });

            await page.getByRole('button', { name: 'Increase value' }).click();
            await page.getByRole('button', { name: 'Increase value' }).click();
            await page.mouse.move(0, 0);

            await expect(input).toHaveValue('2');
        },
    });

    testState('fills the pin code digit by digit', {
        example: 'pin-code-input',
        state: 'filled',
        act: async (page) => {
            await page.getByRole('textbox', { name: 'First code' }).fill('4');
            await page.getByRole('textbox', { name: 'Second code' }).fill('2');
            await page.mouse.move(0, 0);

            await expect(page.getByRole('textbox', { name: 'Third code' })).toBeFocused();
        },
    });

    testState('shows the focus ring on the quantity input above the control buttons', {
        example: 'control-buttons',
        state: 'focused',
        act: async (page) => {
            const input = page.getByRole('textbox', { name: 'Choose quantity:' });

            await input.focus();

            await expect(input).toBeFocused();
        },
    });

    test('decrements from the current value', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/counter-input');
        const input = page.getByRole('textbox', { name: 'Choose quantity:' });

        await page.getByRole('button', { name: 'Decrease value' }).click();

        await expect(input).toHaveValue('11');
    });

    test('stops at the maximum value', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/control-buttons-with-icon');
        const input = page.getByRole('textbox', { name: 'Choose quantity:' });

        await page.getByRole('button', { name: 'Increase value' }).click();
        await page.getByRole('button', { name: 'Increase value' }).click();
        await page.getByRole('button', { name: 'Increase value' }).click();

        await expect(input).toHaveValue('5');
    });

    test('stops at the minimum value', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/control-buttons-with-icon');
        const input = page.getByRole('textbox', { name: 'Choose quantity:' });
        await input.fill('1');

        await page.getByRole('button', { name: 'Decrease value' }).click();

        await expect(input).toHaveValue('1');
    });

    test('clamps a typed value to the limits and drops non-digit characters', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/min-and-max-values');
        const input = page.getByRole('textbox', { name: 'Choose quantity:' });

        await input.fill('99');

        await expect(input).toHaveValue('50');

        await input.fill('1a2');

        await expect(input).toHaveValue('12');
    });

    test('counts each counter independently', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/advanced-control-buttons');
        const bedrooms = page.getByRole('textbox', { name: 'Choose bedrooms number:' });
        const nights = page.getByRole('textbox', { name: 'Choose number of nights:' });

        await page.getByRole('button', { name: 'Increase value' }).first().click();

        await expect(bedrooms).toHaveValue('3');
        await expect(nights).toHaveValue('7');
    });

    test('moves the focus to the next digit once a digit is typed', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/pin-code-input');

        await page.getByRole('textbox', { name: 'First code' }).pressSequentially('7');

        await expect(page.getByRole('textbox', { name: 'Second code' })).toBeFocused();
    });

    test('moves the focus back with Backspace on an empty digit', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/pin-code-input');
        const second = page.getByRole('textbox', { name: 'Second code' });
        await second.focus();

        await second.press('Backspace');

        await expect(page.getByRole('textbox', { name: 'First code' })).toBeFocused();
    });

    test('spreads a pasted code over the digits', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/pin-code-input');
        const first = page.getByRole('textbox', { name: 'First code' });
        await first.focus();

        await first.evaluate((element) => {
            const data = new DataTransfer();
            data.setData('text', '12-34 56');
            element.dispatchEvent(
                new ClipboardEvent('paste', { clipboardData: data, bubbles: true, cancelable: true })
            );
        });

        await expect(page.getByRole('textbox', { name: 'First code' })).toHaveValue('1');
        await expect(page.getByRole('textbox', { name: 'Fourth code' })).toHaveValue('4');
        await expect(page.getByRole('textbox', { name: 'Sixth code' })).toHaveValue('6');
        await expect(page.getByRole('textbox', { name: 'Sixth code' })).toBeFocused();
    });

    test('copies the value of the slider to the amount', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/number-input-with-slider');
        const amount = page.getByRole('spinbutton', { name: 'Amount' });

        await page.getByRole('slider', { name: 'Default range' }).fill('500');

        await expect(amount).toHaveValue('500');
    });

    test('opens the country code menu', async ({ page, gotoExample }) => {
        await gotoExample('flowbite-5/number-input/phone-number');
        const trigger = page.getByRole('button', { name: '+1' });

        await trigger.click();

        await expect(page.getByRole('menu')).toBeVisible();
        await expect(page.getByRole('menuitem', { name: 'France (+33)' })).toBeVisible();
        await expect(trigger).toHaveAttribute('aria-expanded', 'true');
    });

    testState('keeps the focus ring of the amount input above the currency button', {
        example: 'currency-input',
        state: 'focused',
        threshold: 0.05,
        act: async (page) => {
            const control = page.getByLabel('Amount');

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
