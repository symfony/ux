import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/toggle', () => {
    testState('shows the focus ring on the focused toggle', {
        example: 'default',
        state: 'focused',
        act: async (page) => {
            const control = page.getByRole('checkbox', { name: 'Toggle me' });

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
