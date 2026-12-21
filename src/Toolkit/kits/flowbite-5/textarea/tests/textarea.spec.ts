import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/textarea', () => {
    testState('shows the focus ring on the focused textarea', {
        example: 'default',
        state: 'focused',
        act: async (page) => {
            const control = page.getByRole('textbox', { name: 'Your message' });

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
