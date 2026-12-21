import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/checkbox', () => {
    testState('shows the focus ring on the focused checkbox', {
        example: 'default',
        state: 'focused',
        act: async (page) => {
            const control = page.getByRole('checkbox', { name: 'Default checkbox' });

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
