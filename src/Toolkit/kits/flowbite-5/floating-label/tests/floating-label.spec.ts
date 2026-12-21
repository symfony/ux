import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/floating-label', () => {
    for (const variant of ['outlined', 'standard']) {
        testState(`marks the focused ${variant} input`, {
            example: 'default',
            state: `${variant}-focused`,
            act: async (page) => {
                const control = page.getByRole('textbox', { name: `Floating ${variant}` });

                await control.focus();

                await expect(control).toBeFocused();
            },
        });
    }
});
