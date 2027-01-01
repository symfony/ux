import { expect, type Page, test } from '@playwright/test';

test('Can filters examples from homepage', async ({ page }) => {
    await page.goto('/');
    await expect(page.getByText("Symfony UX's E2E App")).toBeVisible();

    // Ensure that some examples are initially visible
    await expect(page).toHaveURL('/');
    await expect(page.getByRole('heading', { name: 'UX Autocomplete' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Map' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Translator' })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Clear' })).toBeDisabled();

    // Filter examples by "autocomplete"
    let responsePromise = page.waitForResponse('/_components/LiveExamplesSearch');
    await page.getByRole('textbox', { name: 'Search for examples:' }).fill('autocomplete');
    await responsePromise;

    await expect(page.getByRole('heading', { name: 'UX Autocomplete' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Map' })).not.toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Translator' })).not.toBeVisible();
    await expect(page, 'The URL must be updated with the query value').toHaveURL('/?query=autocomplete');
    await expect(page.getByRole('button', { name: 'Clear' })).toBeEnabled();

    // Filter examples by "map"
    responsePromise = page.waitForResponse('/_components/LiveExamplesSearch');
    await page.getByRole('textbox', { name: 'Search for examples:' }).fill('map');
    await responsePromise;

    await expect(page.getByRole('heading', { name: 'UX Autocomplete' })).not.toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Map' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Translator' })).not.toBeVisible();
    await expect(page, 'The URL must be updated with the query value').toHaveURL('/?query=map');
    await expect(page.getByRole('button', { name: 'Clear' })).toBeEnabled();

    // Filter examples by a non-existing term
    responsePromise = page.waitForResponse('/_components/LiveExamplesSearch');
    await page
        .getByRole('textbox', { name: 'Search for examples:' })
        .fill("Les chaussettes de l'archiduchesse sont-elles sèches ou archi-sèches ?");
    await responsePromise;

    await expect(page.getByText('No results found.')).toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Autocomplete' })).not.toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Map' })).not.toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Translator' })).not.toBeVisible();
    await expect(page.getByRole('button', { name: 'Clear' })).toBeEnabled();

    // Reset the filter
    responsePromise = page.waitForResponse('/_components/LiveExamplesSearch/clearQuery');
    await page.getByRole('button', { name: 'Clear' }).click();
    await responsePromise;

    await expect(page.getByRole('heading', { name: 'UX Autocomplete' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Map' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'UX Translator' })).toBeVisible();
    await expect(page, 'The URL must be reset').toHaveURL('/?query=');
    await expect(page.getByRole('button', { name: 'Clear' })).toBeDisabled();
});

test('Can mutate a LiveProp(url: true), the state must be persisted in the URL, as a query parameter', async ({
    page,
}) => {
    await page.goto('/ux-live-component/counter');
    await expect(page.getByTestId('value')).toHaveText('0');
    await expect(page).toHaveURL('/ux-live-component/counter');

    // Increment the counter
    let responsePromise = page.waitForResponse('/_components/LiveCounter/increment');
    await page.getByRole('button', { name: '+' }).click();
    await responsePromise;
    await expect(page.getByTestId('value')).toHaveText('1');
    await expect(page).toHaveURL('/ux-live-component/counter?value=1');

    // Increment the counter again
    responsePromise = page.waitForResponse('/_components/LiveCounter/increment');
    await page.getByRole('button', { name: '+' }).click();
    await responsePromise;
    await expect(page.getByTestId('value')).toHaveText('2');
    await expect(page).toHaveURL('/ux-live-component/counter?value=2');

    // Decrement the counter
    responsePromise = page.waitForResponse('/_components/LiveCounter/decrement');
    await page.getByRole('button', { name: '-' }).click();
    await responsePromise;
    await expect(page.getByTestId('value')).toHaveText('1');
    await expect(page).toHaveURL('/ux-live-component/counter?value=1');

    // Reload the page to ensure state is preserved
    await page.reload();
    await expect(page.getByTestId('value')).toHaveText('1');
    await expect(page).toHaveURL('/ux-live-component/counter?value=1');
});

test('Can update the state with LiveResponse::noRender(), the HTML must be kept until the next render', async ({
    page,
}) => {
    await page.goto('/ux-live-component/counter');
    await expect(page.getByTestId('value')).toHaveText('0');

    // The state changes, the HTML is kept
    let responsePromise = page.waitForResponse('/_components/LiveCounter/incrementWithoutRender');
    await page.getByRole('button', { name: 'Increment without render' }).click();
    let response = await responsePromise;
    expect(response.headers()['x-live-no-render']).toBe('1');
    await expect(page).toHaveURL('/ux-live-component/counter?value=1');
    await expect(page.getByTestId('value')).toHaveText('0');

    // The next request sends the new state
    responsePromise = page.waitForResponse('/_components/LiveCounter/incrementWithoutRender');
    await page.getByRole('button', { name: 'Increment without render' }).click();
    response = await responsePromise;
    expect(response.status()).toBe(200);
    await expect(page).toHaveURL('/ux-live-component/counter?value=2');
    await expect(page.getByTestId('value')).toHaveText('0');

    // A rendered action shows the state of the skipped renders
    responsePromise = page.waitForResponse('/_components/LiveCounter/increment');
    await page.getByRole('button', { name: '+' }).click();
    await responsePromise;
    await expect(page.getByTestId('value')).toHaveText('3');
    await expect(page).toHaveURL('/ux-live-component/counter?value=3');
});

test('Can mutate a LiveProp(url: new UrlMapping(mapPath: true)), the state must be persisted in the URL, as a path parameter', async ({
    page,
}) => {
    await page.goto('/ux-live-component/fruits');

    const buttonPrevious = page.getByRole('button', { name: 'Previous' });
    const buttonNext = page.getByRole('button', { name: 'Next' });

    await expect(page.getByRole('heading', { name: 'Page 1' })).toBeVisible();
    await expect(page.getByText('Apple')).toBeVisible();
    await expect(page.getByText('Banana')).toBeVisible();
    await expect(page.getByText('Cherry')).toBeVisible();
    await expect(page.getByText('Coconut')).toBeVisible();
    await expect(page.getByText('Grape')).toBeVisible();
    await expect(buttonPrevious).toBeDisabled();
    await expect(buttonNext).toBeEnabled();

    // Go to next page
    let responsePromise = page.waitForResponse('/_components/LiveFruitsPagination/goToNextPage');
    await buttonNext.click();
    await responsePromise;
    await expect(page.getByRole('heading', { name: 'Page 2' })).toBeVisible();
    await expect(page.getByText('Kiwi')).toBeVisible();
    await expect(page.getByText('Lemon')).toBeVisible();
    await expect(page.getByText('Mango')).toBeVisible();
    await expect(page.getByText('Orange')).toBeVisible();
    await expect(page.getByText('Papaya')).toBeVisible();
    await expect(buttonPrevious).toBeEnabled();
    await expect(buttonNext).toBeEnabled();
    await expect(page).toHaveURL('/ux-live-component/fruits/2');

    // Go to next page
    responsePromise = page.waitForResponse('/_components/LiveFruitsPagination/goToNextPage');
    await buttonNext.click();
    await responsePromise;
    await expect(page.getByRole('heading', { name: 'Page 3' })).toBeVisible();
    await expect(page.getByText('Peach')).toBeVisible();
    await expect(page.getByText('Pineapple')).toBeVisible();
    await expect(page.getByText('Pear')).toBeVisible();
    await expect(page.getByText('Pomegranate')).toBeVisible();
    await expect(page.getByText('Pomelo')).toBeVisible();
    await expect(buttonPrevious).toBeEnabled();
    await expect(buttonNext).toBeDisabled();
    await expect(page).toHaveURL('/ux-live-component/fruits/3');

    // Go back to previous page
    responsePromise = page.waitForResponse('/_components/LiveFruitsPagination/goToPreviousPage');
    await buttonPrevious.click();
    await responsePromise;
    await expect(page.getByRole('heading', { name: 'Page 2' })).toBeVisible();
    await expect(page.getByText('Kiwi')).toBeVisible();
    await expect(page.getByText('Lemon')).toBeVisible();
    await expect(page.getByText('Mango')).toBeVisible();
    await expect(page.getByText('Orange')).toBeVisible();
    await expect(page.getByText('Papaya')).toBeVisible();
    await expect(buttonPrevious).toBeEnabled();
    await expect(buttonNext).toBeEnabled();
    await expect(page).toHaveURL('/ux-live-component/fruits/2');

    // Go explicitly to page 1
    await page.goto('/ux-live-component/fruits/1');
    await expect(page.getByRole('heading', { name: 'Page 1' })).toBeVisible();
    await expect(page.getByText('Apple')).toBeVisible();
    await expect(page.getByText('Banana')).toBeVisible();
    await expect(page.getByText('Cherry')).toBeVisible();
    await expect(page.getByText('Coconut')).toBeVisible();
    await expect(page.getByText('Grape')).toBeVisible();
    await expect(buttonPrevious).toBeDisabled();
    await expect(buttonNext).toBeEnabled();

    // Reload the page to ensure state is preserved
    await page.goto('/ux-live-component/fruits/1');
    await expect(page.getByRole('heading', { name: 'Page 1' })).toBeVisible();
    await expect(page.getByText('Apple')).toBeVisible();
    await expect(page.getByText('Banana')).toBeVisible();
    await expect(page.getByText('Cherry')).toBeVisible();
    await expect(page.getByText('Coconut')).toBeVisible();
    await expect(page.getByText('Grape')).toBeVisible();
    await expect(buttonPrevious).toBeDisabled();
    await expect(buttonNext).toBeEnabled();
});

test('Can mutate a LiveProp(url: new UrlMapping(mapPath: true)), the state must be persisted in the URL, as a path parameter, and unknown query parameters must be preserved', async ({
    page,
}) => {
    await page.goto('/ux-live-component/fruits/2?foo=bar');

    const buttonPrevious = page.getByRole('button', { name: 'Previous' });
    const buttonNext = page.getByRole('button', { name: 'Next' });

    await expect(page.getByRole('heading', { name: 'Page 2' })).toBeVisible();
    await expect(page.getByText('Kiwi')).toBeVisible();
    await expect(page.getByText('Lemon')).toBeVisible();
    await expect(page.getByText('Mango')).toBeVisible();
    await expect(page.getByText('Orange')).toBeVisible();
    await expect(page.getByText('Papaya')).toBeVisible();
    await expect(buttonPrevious).toBeEnabled();
    await expect(buttonNext).toBeEnabled();
    await expect(page).toHaveURL('/ux-live-component/fruits/2?foo=bar');

    // Go to next page
    const responsePromise = page.waitForResponse('/_components/LiveFruitsPagination/goToNextPage');
    await buttonNext.click();
    await responsePromise;
    await expect(page.getByRole('heading', { name: 'Page 3' })).toBeVisible();
    await expect(page.getByText('Peach')).toBeVisible();
    await expect(page.getByText('Pineapple')).toBeVisible();
    await expect(page.getByText('Pear')).toBeVisible();
    await expect(page.getByText('Pomegranate')).toBeVisible();
    await expect(page.getByText('Pomelo')).toBeVisible();
    await expect(buttonPrevious).toBeEnabled();
    await expect(buttonNext).toBeDisabled();
    await expect(page).toHaveURL('/ux-live-component/fruits/3?foo=bar');
});

test('Form auto-validation', async ({ page }) => {
    await page.goto('/ux-live-component/registration-form');

    const fieldEmail = page.getByRole('textbox', { name: 'Email' });
    const fieldPassword = page.getByRole('textbox', { name: 'Password' });
    const buttonSubmit = page.getByRole('button', { name: 'Register' });

    // Let's submit the form without filling in any values
    let responsePromise = page.waitForResponse('/_components/LiveRegistrationForm/saveRegistration');
    await buttonSubmit.click();
    await responsePromise;

    await expect(page.getByText('This value should not be blank.')).toHaveCount(2);
    await expect(buttonSubmit).toBeDisabled();

    // Fill the email only (with an invalid value)
    responsePromise = page.waitForResponse('/_components/LiveRegistrationForm');
    await fieldEmail.fill('invalid-email');
    await fieldEmail.blur();
    await responsePromise;

    await expect(page.getByText('This value is not a valid email address.')).toHaveCount(1);
    await expect(page.getByText('This value should not be blank.')).toHaveCount(1);
    await expect(buttonSubmit).toBeDisabled();

    // Fill the email with a valid value
    responsePromise = page.waitForResponse('/_components/LiveRegistrationForm');
    await fieldEmail.fill('hugo@alliau.me');
    await fieldEmail.blur();
    await responsePromise;

    await expect(page.getByText('This value is not a valid email address.')).toHaveCount(0);
    await expect(page.getByText('This value should not be blank.')).toHaveCount(1);
    await expect(buttonSubmit).toBeDisabled();

    // Fill the password with a too short value
    responsePromise = page.waitForResponse('/_components/LiveRegistrationForm');
    await fieldPassword.fill('short');
    await fieldPassword.blur();
    await responsePromise;

    await expect(page.getByText('This value is too short. It should have 8 characters or more.')).toHaveCount(1);
    await expect(page.getByRole('button', { name: 'Register' })).toBeDisabled();

    // Fill the password with a valid value
    responsePromise = page.waitForResponse('/_components/LiveRegistrationForm');
    await fieldPassword.fill('a-very-secure-password');
    await fieldPassword.blur();
    await responsePromise;

    await expect(page.getByText('This value is too short. It should have 8 characters or more.')).toHaveCount(0);
    await expect(buttonSubmit).toBeEnabled();

    // Submit the form
    responsePromise = page.waitForResponse('/_components/LiveRegistrationForm/saveRegistration');
    await buttonSubmit.click();
    await responsePromise;

    await expect(page.getByText('Registration successful!')).toBeVisible();
});

test('With a DTO as a LiveProp, correctly generates the query parameter', async ({ page }) => {
    await page.goto('/ux-live-component/with-dto');

    const fieldCountry = page.getByRole('textbox', { name: 'Country' });
    const fieldCity = page.getByRole('textbox', { name: 'City' });
    const output = page.locator('output');

    await expect(fieldCountry).toHaveValue('France');
    await expect(fieldCity).toHaveValue('Lyon');
    await expect(output).toHaveText(`
App\\Model\\Address Object
(
    [country] => France
    [city] => Lyon
)
`);
    await expect(page).toHaveURL('/ux-live-component/with-dto');

    // Update country
    let responsePromise = page.waitForResponse('/_components/LiveComponentWithDto');
    await fieldCountry.fill('South Korea');
    await responsePromise;

    await expect(fieldCountry).toHaveValue('South Korea');
    await expect(fieldCity).toHaveValue('Lyon');
    await expect(output).toHaveText(`
App\\Model\\Address Object
(
    [country] => South Korea
    [city] => Lyon
)
`);
    await expect(page).toHaveURL('/ux-live-component/with-dto?address%5Bcountry%5D=South+Korea&address%5Bcity%5D=Lyon');

    // Update city
    responsePromise = page.waitForResponse('/_components/LiveComponentWithDto');
    await fieldCity.fill('Seoul');
    await responsePromise;

    await expect(fieldCountry).toHaveValue('South Korea');
    await expect(fieldCity).toHaveValue('Seoul');
    await expect(output).toHaveText(`
App\\Model\\Address Object
(
    [country] => South Korea
    [city] => Seoul
)
`);
    await expect(page).toHaveURL(
        '/ux-live-component/with-dto?address%5Bcountry%5D=South+Korea&address%5Bcity%5D=Seoul'
    );
});

test('With a DTO as a LiveProp, initializes its state from the URL query parameter', async ({ page }) => {
    await page.goto('/ux-live-component/with-dto?address%5Bcountry%5D=Japan&address%5Bcity%5D=Tokyo');

    const fieldCountry = page.getByRole('textbox', { name: 'Country' });
    const fieldCity = page.getByRole('textbox', { name: 'City' });
    const output = page.locator('output');

    await expect(fieldCountry).toHaveValue('Japan');
    await expect(fieldCity).toHaveValue('Tokyo');
    await expect(output).toHaveText(`
App\\Model\\Address Object
(
    [country] => Japan
    [city] => Tokyo
)
`);
});

test('With a DTO as a LiveProp, keep unknown query parameters', async ({ page }) => {
    // We add an extra "foo=bar" query parameter that the component does not know about
    await page.goto('/ux-live-component/with-dto?address%5Bcountry%5D=Italy&address%5Bcity%5D=Rome&foo=bar');

    const fieldCountry = page.getByRole('textbox', { name: 'Country' });
    const fieldCity = page.getByRole('textbox', { name: 'City' });
    const output = page.locator('output');

    await expect(fieldCountry).toHaveValue('Italy');
    await expect(fieldCity).toHaveValue('Rome');
    await expect(output).toHaveText(`
App\\Model\\Address Object
(
    [country] => Italy
    [city] => Rome
)
`);

    // Update city
    const responsePromise = page.waitForResponse('/_components/LiveComponentWithDto');
    await fieldCity.fill('Milan');
    await responsePromise;

    await expect(fieldCountry).toHaveValue('Italy');
    await expect(fieldCity).toHaveValue('Milan');
    await expect(output).toHaveText(`
App\\Model\\Address Object
(
    [country] => Italy
    [city] => Milan
)
`);
    // The "foo=bar" query parameter must be preserved
    await expect(page).toHaveURL(
        '/ux-live-component/with-dto?address%5Bcountry%5D=Italy&address%5Bcity%5D=Milan&foo=bar'
    );
});

test('With a DTO Collection as a LiveProp, correctly generates the query parameter', async ({ page }) => {
    await page.goto('/ux-live-component/with-dto-collection');

    const buttonAddAddress = page.getByRole('button', { name: 'Add address' });
    const output = page.locator('output');

    await expect(output).toHaveText(`
Array
(
)
`);
    await expect(page).toHaveURL('/ux-live-component/with-dto-collection');

    // Add first address
    let responsePromise = page.waitForResponse('/_components/LiveComponentWithDtoCollection/addAddress');
    await buttonAddAddress.click();
    await responsePromise;

    await expect(output).toHaveText(`
Array
(
    [0] => App\\Model\\Address Object
        (
            [country] => France
            [city] => Lyon
        )

)
`);
    await expect(page).toHaveURL(
        '/ux-live-component/with-dto-collection?addresses%5B0%5D%5Bcountry%5D=France&addresses%5B0%5D%5Bcity%5D=Lyon'
    );

    // Add second address
    responsePromise = page.waitForResponse('/_components/LiveComponentWithDtoCollection/addAddress');
    await buttonAddAddress.click();
    await responsePromise;

    await expect(output).toHaveText(`
Array
(
    [0] => App\\Model\\Address Object
        (
            [country] => France
            [city] => Lyon
        )

    [1] => App\\Model\\Address Object
        (
            [country] => South Korea
            [city] => Seoul
        )

)
`);
    await expect(page).toHaveURL(
        '/ux-live-component/with-dto-collection?addresses%5B0%5D%5Bcountry%5D=France&addresses%5B0%5D%5Bcity%5D=Lyon&addresses%5B1%5D%5Bcountry%5D=South+Korea&addresses%5B1%5D%5Bcity%5D=Seoul'
    );

    // Reset
    responsePromise = page.waitForResponse('/_components/LiveComponentWithDtoCollection/reset');
    await page.getByRole('button', { name: 'Reset' }).click();
    await responsePromise;

    await expect(output).toHaveText(`
Array
(
)
`);
    await expect(page).toHaveURL('/ux-live-component/with-dto-collection');
});

test('With a DTO as a LiveProp, with the Symfony Serializer', async ({ page }) => {
    await page.goto('/ux-live-component/with-dto-and-serializer');

    const responsePromise = page.waitForResponse('/_components/LiveComponentWithDtoAndSerializer/initAddress');
    await page.getByRole('button', { name: 'Init address' }).click();
    await responsePromise;

    await expect(page.locator('output')).toHaveText(`
App\\Model\\Address Object
(
    [country] => France
    [city] => Lyon
)
`);
    await expect(page).toHaveURL(
        '/ux-live-component/with-dto-and-serializer?address%5Bserialized_country%5D=France&address%5Bserialized_city%5D=Lyon'
    );
});

test('With a DTO as a LiveProp, with custom methods to hydrate/dehydrate the DTO', async ({ page }) => {
    await page.goto('/ux-live-component/with-dto-and-custom-hydration-methods');

    const responsePromise = page.waitForResponse(
        '/_components/LiveComponentWithDtoAndCustomHydrationMethods/initAddress'
    );
    await page.getByRole('button', { name: 'Init address' }).click();
    await responsePromise;

    await expect(page.locator('output')).toHaveText(`
App\\Model\\Address Object
(
    [country] => France
    [city] => Lyon
)
`);
    await expect(page).toHaveURL(
        '/ux-live-component/with-dto-and-custom-hydration-methods?address%5Bx-country%5D=France&address%5Bx-city%5D=Lyon'
    );
});

test('With a DTO as a LiveProp, with custom hydration extension', async ({ page }) => {
    await page.goto('/ux-live-component/with-dto-and-hydration-extension');

    const responsePromise = page.waitForResponse('/_components/LiveComponentWithDtoAndHydrationExtension/initPoint');
    await page.getByRole('button', { name: 'Init point' }).click();
    await responsePromise;

    await expect(page.locator('output')).toHaveText(`
App\\Model\\Point Object
(
    [x] => 69.42
    [y] => -1.337
)
`);
    await expect(page).toHaveURL(
        '/ux-live-component/with-dto-and-hydration-extension?point%5Bpx%5D=69.42&point%5Bpy%5D=-1.337'
    );
});

test('Item list, can add item, modify item, remove a specific item or all items at once', async ({ page }) => {
    await page.goto('ux-live-component/item-list');

    const buttonAddItem = page.getByRole('button', { name: 'Add item' });
    const buttonDeleteAll = page.getByRole('button', { name: 'Delete all ' });

    await expect(page.getByText('No items.')).toBeVisible();

    // Add one item
    let responsePromise = page.waitForResponse('/_components/LiveItemList/addItem');
    await buttonAddItem.click();
    await responsePromise;

    await expect(page).toHaveURL('/ux-live-component/item-list?items%5B0%5D=');
    await expect(page.getByText('No items.')).not.toBeVisible();
    await expect(page.getByRole('textbox', { name: 'Item #0' })).toHaveValue('');

    responsePromise = page.waitForResponse('/_components/LiveItemList');
    await page.getByRole('textbox', { name: 'Item #0' }).fill('The first item');
    await responsePromise;

    await expect(page).toHaveURL('/ux-live-component/item-list?items%5B0%5D=The+first+item');
    await expect(page.getByRole('textbox', { name: 'Item #0' })).toHaveValue('The first item');

    // Add two more items
    responsePromise = page.waitForResponse('/_components/LiveItemList/addItem');
    await buttonAddItem.click();
    await responsePromise;
    responsePromise = page.waitForResponse('/_components/LiveItemList/addItem');
    await buttonAddItem.click();
    await responsePromise;

    await expect(page).toHaveURL(
        '/ux-live-component/item-list?items%5B0%5D=The+first+item&items%5B1%5D=&items%5B2%5D='
    );
    await expect(page.getByRole('textbox', { name: 'Item #0' })).toHaveValue('The first item');
    await expect(page.getByRole('textbox', { name: 'Item #1' })).toHaveValue('');
    await expect(page.getByRole('textbox', { name: 'Item #2' })).toHaveValue('');

    // Fill the last item
    responsePromise = page.waitForResponse('/_components/LiveItemList');
    await page.getByRole('textbox', { name: 'Item #2' }).fill('The last item');
    await responsePromise;

    await expect(page).toHaveURL(
        '/ux-live-component/item-list?items%5B0%5D=The+first+item&items%5B1%5D=&items%5B2%5D=The+last+item'
    );
    await expect(page.getByRole('textbox', { name: 'Item #2' })).toHaveValue('The last item');

    // Delete the 2nd item
    responsePromise = page.waitForResponse('/_components/LiveItemList/deleteItem');
    await page.getByTitle('Delete item #1').click();
    await responsePromise;

    await expect(page).toHaveURL('/ux-live-component/item-list?items%5B0%5D=The+first+item&items%5B2%5D=The+last+item');
    await expect(page.getByRole('textbox', { name: 'Item #0' })).toHaveValue('The first item');
    await expect(page.getByRole('textbox', { name: 'Item #2' })).toHaveValue('The last item');

    // Delete all items
    responsePromise = page.waitForResponse('/_components/LiveItemList/deleteItems');
    await buttonDeleteAll.click();
    await responsePromise;

    await expect(page).toHaveURL('/ux-live-component/item-list');
    await expect(page.getByText('No items.')).toBeVisible();
});

test('LiveProp should be aliased', async ({ page }) => {
    await page.goto('/ux-live-component/with-aliased-live-props');

    const fieldQuery = page.getByRole('textbox', { name: 'Query' });
    const fieldCategory = page.getByRole('textbox', { name: 'Category' });

    // Fill "query"
    let responsePromise = page.waitForResponse('/_components/LiveComponentWithAliasedLiveProps');
    await fieldQuery.fill('Symfony is great!');
    await responsePromise;

    await expect(page).toHaveURL('/ux-live-component/with-aliased-live-props?q=Symfony+is+great%21&cat=');

    // Fill "category"
    responsePromise = page.waitForResponse('/_components/LiveComponentWithAliasedLiveProps');
    await fieldCategory.fill('Web development');
    await responsePromise;

    await expect(page).toHaveURL(
        '/ux-live-component/with-aliased-live-props?q=Symfony+is+great%21&cat=Web+development'
    );
});

test('Preserves client IDs, classes and focus through model renders', async ({ page }) => {
    await page.goto('/ux-live-component/item-list?items[0]=hello');
    const component = page.locator('[data-live-name-value="LiveItemList"]');
    const field = component.locator('input[data-model="debounce(250)|items.0"]');
    await expect(field).toHaveValue('hello');
    const original = await field.elementHandle();
    await field.evaluate((element) => {
        element.id = 'client-field';
        element.classList.add('client-class');
    });

    for (const value of ['updated', 'again']) {
        const response = page.waitForResponse('/_components/LiveItemList');
        await field.fill(value);
        await field.evaluate((element: HTMLInputElement) => {
            element.setSelectionRange(2, 2);
        });
        await response;
        await expect(component).toHaveAttribute('data-live-props-value', new RegExp(value));
        await expect(component).not.toHaveAttribute('aria-busy');
        await expect(field).toHaveAttribute('id', 'client-field');
        await expect(field).toHaveClass(/client-class/);
        await expect(field).toBeFocused();
        expect(await field.evaluate((element: HTMLInputElement) => element.selectionStart)).toBe(2);
        expect(await original!.evaluate((element) => element === document.getElementById('client-field'))).toBe(true);
    }
});

test('Preserves an external widget while rendering new server siblings', async ({ page }) => {
    await page.goto('/ux-live-component/item-list?items[0]=hello');
    const component = page.locator('[data-live-name-value="LiveItemList"]');
    await expect(component.getByRole('textbox', { name: 'Item #0' })).toHaveValue('hello');
    const widget = await component.evaluateHandle((element) => {
        const widget = document.createElement('div');
        widget.dataset.testid = 'external-widget';
        const field = document.createElement('input');
        field.value = 'Client-only draft';
        widget.append(field);
        element.append(widget);
        return widget;
    });

    for (let render = 0; render < 2; render++) {
        const response = page.waitForResponse('/_components/LiveItemList/deleteItems');
        await component.getByRole('button', { name: 'Delete all' }).click();
        await response;
        await expect(component.getByText('No items.')).toBeVisible();
        await expect(component.getByTestId('external-widget').locator('input')).toHaveValue('Client-only draft');
        expect(
            await widget.evaluate((element) => element === document.querySelector('[data-testid="external-widget"]'))
        ).toBe(true);
        if (render === 0) {
            const addResponse = page.waitForResponse('/_components/LiveItemList/addItem');
            await component.getByRole('button', { name: 'Add item' }).click();
            await addResponse;
            await expect(component.getByRole('textbox', { name: 'Item #0' })).toBeVisible();
        }
    }
});

test('Preserves a child component whose root element is a form with a field named "id"', async ({ page }) => {
    await page.goto('/ux-live-component/with-form-child');
    const title = page.getByRole('textbox', { name: 'Title' });
    await title.fill('Client-only draft');
    const original = await title.elementHandle();

    for (const renders of ['1', '2']) {
        const response = page.waitForResponse('/_components/LiveComponentWithFormChild/rerender');
        await page.getByRole('button', { name: 'Re-render' }).click();
        await response;
        await expect(page.getByTestId('renders')).toHaveText(renders);
        await expect(title).toHaveValue('Client-only draft');
        expect(await original!.evaluate((element) => element.isConnected)).toBe(true);
    }
});

for (const { path, morphs } of [
    { path: '/ux-live-component/turbo-form', morphs: 0 },
    { path: '/ux-live-component/turbo-form-morph', morphs: 1 },
]) {
    test(`Form submitted through Turbo on ${path}, the CSRF token must not re-render the form nor invalidate the next live request`, async ({
        page,
    }) => {
        const liveRequests: string[] = [];
        page.on('request', (request) => {
            if (request.url().includes('/_components/')) {
                liveRequests.push(request.url());
            }
        });

        await page.goto(path);
        await page.evaluate(() => {
            (window as any).morphs = 0;
            document.addEventListener('turbo:morph', () => {
                (window as any).morphs++;
            });
        });
        const name = page.getByRole('textbox', { name: 'Name' });
        const save = page.getByRole('button', { name: 'Save' });

        await save.click();
        await expect(page.getByText('This value should not be blank.')).toBeVisible();
        expect(liveRequests).toEqual([]);
        expect(await page.evaluate(() => (window as any).morphs)).toBe(morphs);

        let response = page.waitForResponse('/_components/LiveTurboForm');
        await name.fill('Chair');
        await name.blur();
        await response;
        await expect(page.getByTestId('rendered-name')).toHaveText('Chair');
        liveRequests.length = 0;

        await save.click();
        await expect(page.getByText('Product "Chair" saved.')).toBeVisible();
        expect(liveRequests).toEqual([]);

        await page.getByRole('button', { name: 'Keep as draft' }).click();
        await expect(page.getByText('Draft saved.')).toBeVisible();

        response = page.waitForResponse('/_components/LiveTurboForm');
        await name.fill('Table');
        await name.blur();
        await response;
        await expect(page.getByTestId('rendered-name')).toHaveText('Table');

        await save.click();
        await expect(page.getByText('Product "Table" saved.')).toBeVisible();
    });
}

test.describe('Error page of a failed request', () => {
    const errorDialog = (page: Page) => page.getByRole('dialog', { name: 'Something broke' });
    const errorPage = (page: Page) => page.frameLocator('#live-component-error iframe');

    test.beforeEach(async ({ page }) => {
        await page.route('**/_components/LiveCounter/increment', (route) =>
            route.fulfill({
                status: 500,
                contentType: 'text/html',
                body: '<html><head><title>Something broke</title></head><body><button>Show the trace</button></body></html>',
            })
        );
        await page.goto('/ux-live-component/counter');
    });

    test('is displayed in a modal dialog', async ({ page }) => {
        await page.getByRole('button', { name: '+' }).click();

        await expect(errorPage(page).getByRole('button', { name: 'Show the trace' })).toBeVisible();
        await expect(errorPage(page).owner()).toHaveAttribute('title', 'Something broke');
        await expect(errorPage(page).owner()).toHaveCSS('background-color', 'rgb(255, 255, 255)');
        expect(await errorDialog(page).evaluate((dialog) => dialog.matches(':modal'))).toBe(true);
    });

    for (const [title, close] of Object.entries({
        'the close button': (page: Page) => errorDialog(page).getByRole('button', { name: 'Close' }).click(),
        Escape: (page: Page) => page.keyboard.press('Escape'),
        'Escape pressed in the error page': (page: Page) =>
            errorPage(page).getByRole('button', { name: 'Show the trace' }).press('Escape'),
        'a click around the error page': (page: Page) => page.mouse.click(5, 5),
    })) {
        test(`is closed by ${title}, and gives the focus back`, async ({ page }) => {
            await page.evaluate(() => document.body.style.setProperty('overflow', 'clip'));
            await page.getByRole('button', { name: '+' }).click();
            await expect(errorDialog(page)).toBeVisible();

            await close(page);

            await expect(page.locator('#live-component-error')).toHaveCount(0);
            await expect(page.getByRole('button', { name: '+' })).toBeFocused();
            await expect(page.locator('body')).toHaveCSS('overflow', 'clip');
        });
    }

    test('is displayed above an open modal dialog', async ({ page }) => {
        await page.locator('[data-controller~="live"]').evaluate((component) => {
            const dialog = document.createElement('dialog');
            component.before(dialog);
            dialog.append(component);
            dialog.showModal();
        });

        await page.getByRole('button', { name: '+' }).click();

        await errorPage(page).getByRole('button', { name: 'Show the trace' }).click();
        await errorDialog(page).getByRole('button', { name: 'Close' }).click();
        await expect(page.getByRole('dialog')).toHaveCount(1);
        await expect(page.getByRole('button', { name: '+' })).toBeFocused();
    });

    test('is replaced by the next one', async ({ page }) => {
        await page.getByRole('button', { name: '+' }).click();
        await expect(errorDialog(page)).toBeVisible();

        await page.getByRole('button', { name: '+', includeHidden: true }).dispatchEvent('click');

        await expect(page.locator('#live-component-error')).toHaveCount(1);
        await page.keyboard.press('Escape');
        await expect(page.locator('#live-component-error')).toHaveCount(0);
        await expect(page.getByRole('button', { name: '+' })).toBeFocused();
    });
});

for (const url of ['/ux-live-component/redirect-to-anchor', '/ux-live-component/redirect-to-anchor#saved']) {
    test(`Loads the page again when an action redirects from ${url} to an anchor of the same page`, async ({
        page,
    }) => {
        await page.goto(url);
        const renderedAt = page.getByTestId('rendered-at');
        const initialRender = await renderedAt.innerText();

        await page.getByRole('button', { name: 'Save' }).click();

        await expect(renderedAt).not.toHaveText(initialRender);
        await expect(page).toHaveURL('/ux-live-component/redirect-to-anchor#saved');
    });
}
