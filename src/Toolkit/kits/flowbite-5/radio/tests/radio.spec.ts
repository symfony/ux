import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/radio', () => {
    testState('shows the focus ring on the focused radio', {
        example: 'default',
        state: 'focused',
        act: async (page) => {
            const control = page.getByRole('radio', { name: 'Default radio' });

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
