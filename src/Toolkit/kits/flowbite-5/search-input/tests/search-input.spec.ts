import { describeRecipe, expect, testState } from '../../../../assets/test/browser/fixtures';

describeRecipe('flowbite-5/search-input', () => {
    testState('keeps the focus ring of the grouped input above its neighbours', {
        example: 'search-with-dropdown',
        state: 'focused',
        threshold: 0.05,
        act: async (page) => {
            const control = page.getByRole('searchbox', { name: 'Search' });

            await control.focus();

            await expect(control).toBeFocused();
        },
    });
});
