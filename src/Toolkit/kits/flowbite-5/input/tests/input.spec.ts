import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/input', () => {
    testState('shows the focus ring on the focused input', {
        example: 'default',
        state: 'focused',
        act: async (page) => {
            const control = page.getByRole('textbox', { name: 'First name' });

            await control.focus();

            await expect(control).toBeFocused();
        },
    });

    testState('keeps the focus ring of the input above the attached button', {
        example: 'with-button',
        state: 'focused',
        threshold: 0.05,
        act: async (page) => {
            const control = page.getByRole('textbox');

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
