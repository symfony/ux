import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/phone-input', () => {
    testState('keeps the focus ring of the grouped input above both buttons', {
        example: 'advanced-phone-verification',
        state: 'focused',
        threshold: 0.05,
        act: async (page) => {
            const control = page.getByRole('textbox', { name: 'Phone number:' });

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
