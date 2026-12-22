import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/select', () => {
    testState('shows the focus ring on the focused select', {
        example: 'default',
        state: 'focused',
        act: async (page) => {
            const control = page.getByRole('combobox', { name: 'Select an option' });

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
