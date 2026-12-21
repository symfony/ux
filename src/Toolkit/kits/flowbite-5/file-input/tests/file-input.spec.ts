import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/file-input', () => {
    testState('shows the focus ring on the focused file input', {
        example: 'default',
        state: 'focused',
        act: async (page) => {
            const control = page.getByLabel('Upload file');

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
