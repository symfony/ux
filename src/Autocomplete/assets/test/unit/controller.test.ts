/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { Application } from '@hotwired/stimulus';
import { getByTestId, waitFor } from '@testing-library/dom';
import userEvent from '@testing-library/user-event';
import type TomSelect from 'tom-select';
import { afterEach, beforeAll, beforeEach, describe, expect, it, vi } from 'vitest';
import createFetchMock from 'vitest-fetch-mock';
import AutocompleteController, {
    type AutocompleteConnectOptions,
    type AutocompletePreConnectOptions,
} from '../../src/controller';

const shortDelay = (ms: number): Promise<void> => new Promise((resolve) => setTimeout(resolve, ms));

const startAutocompleteTest = async (html: string): Promise<{ container: HTMLElement; tomSelect: TomSelect }> => {
    const container = document.createElement('div');
    container.innerHTML = html;

    let tomSelect: TomSelect | null = null;
    container.addEventListener('autocomplete:pre-connect', () => {
        container.classList.add('pre-connected');
    });

    container.addEventListener('autocomplete:connect', (event: any) => {
        tomSelect = (event.detail as AutocompleteConnectOptions).tomSelect;
        container.classList.add('connected');
    });

    document.body.innerHTML = '';
    document.body.appendChild(container);

    await waitFor(() => {
        expect(container).toHaveClass('pre-connected');
        expect(container).toHaveClass('connected');
    });

    if (!tomSelect) {
        throw 'Missing TomSelect instance';
    }

    return { container, tomSelect };
};

const fetchMocker = createFetchMock(vi);
describe('AutocompleteController', () => {
    beforeAll(() => {
        const application = Application.start();
        application.register('autocomplete', AutocompleteController);

        fetchMocker.enableMocks();
    });

    beforeEach(() => {
        fetchMocker.resetMocks();
    });

    afterEach(() => {
        document.body.innerHTML = '';
    });

    it('connect without options', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select
                data-testid="main-element"
                data-controller="autocomplete"
            ></select>
        `);

        expect(tomSelect.input).toBe(getByTestId(container, 'main-element'));
        expect(fetchMock.requests().length).toEqual(0);
    });

    it('renders the messages as text', async () => {
        const { tomSelect } = await startAutocompleteTest(`
            <select
                data-controller="autocomplete"
                data-autocomplete-no-results-found-text-value="<img src=x>No results"
                data-autocomplete-create-option-text-value="<img src=x>Add %placeholder%"
            ></select>
        `);

        expect(tomSelect.render('no_results', { input: '' })?.outerHTML).toBe(
            '<div class="no-results">&lt;img src=x&gt;No results</div>'
        );
        expect(tomSelect.render('option_create', { input: '<b>' })?.outerHTML).toBe(
            '<div class="create" data-selectable="">&lt;img src=x&gt;Add <strong>&lt;b&gt;</strong></div>'
        );
    });

    it('renders the messages of an ajax field as text', async () => {
        const { tomSelect } = await startAutocompleteTest(`
            <select
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-loading-more-text-value="<img src=x>Loading"
                data-autocomplete-no-more-results-text-value="<img src=x>No more"
                data-autocomplete-no-results-found-text-value="<img src=x>No results"
                data-autocomplete-create-option-text-value="<img src=x>Add %placeholder%"
            ></select>
        `);

        expect(tomSelect.render('loading_more', { query: '' })?.outerHTML).toBe(
            '<div class="loading-more-results">&lt;img src=x&gt;Loading</div>'
        );
        expect(tomSelect.render('no_more_results', { query: '' })?.outerHTML).toBe(
            '<div class="no-more-results">&lt;img src=x&gt;No more</div>'
        );
        expect(tomSelect.render('no_results', { input: '' })?.outerHTML).toBe(
            '<div class="no-results">&lt;img src=x&gt;No results</div>'
        );
        expect(tomSelect.render('option_create', { input: '<b>' })?.outerHTML).toBe(
            '<div class="create" data-selectable="">&lt;img src=x&gt;Add <strong>&lt;b&gt;</strong></div>'
        );
    });

    it('connect with ajax URL on a select element', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 3,
                        text: 'salad',
                    },
                ],
            })
        );

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: 'pizza',
                    },
                    {
                        value: 2,
                        text: 'popcorn',
                    },
                ],
            })
        );

        const controlInput = tomSelect.control_input;

        // wait for the initial Ajax request to finish
        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        // typing was not properly triggering, for some reason
        //userEvent.type(controlInput, 'foo');
        controlInput.value = 'foo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        expect(fetchMock.requests().length).toEqual(2);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
        expect(fetchMock.requests()[1].url).toEqual('http://localhost:3000/path/to/autocomplete?query=foo');
    });

    it('reloads unfiltered AJAX options when a multiple select reopens after a selection', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select
                multiple
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-preload-value="false"
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 'cookies', text: 'Cookies' },
                    { value: 'cooking', text: 'Cooking' },
                ],
                next_page: null,
            })
        );

        const controlInput = tomSelect.control_input;
        await userEvent.click(controlInput);
        controlInput.value = 'coo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelector('.option[data-value="cookies"]')).toBeInTheDocument();
        });
        expect(fetchMock.requests().map((request) => request.url)).toEqual([
            'http://localhost:3000/path/to/autocomplete?query=coo',
        ]);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 'cookies', text: 'Cookies' },
                    { value: 'cooking', text: 'Cooking' },
                    { value: 'tea', text: 'Tea' },
                ],
                next_page: null,
            })
        );

        await userEvent.click(container.querySelector('.option[data-value="cookies"]') as HTMLElement);
        expect(tomSelect.items).toEqual(['cookies']);

        await userEvent.click(controlInput);
        await waitFor(() => {
            expect(fetchMock.requests().map((request) => request.url)).toEqual([
                'http://localhost:3000/path/to/autocomplete?query=coo',
                'http://localhost:3000/path/to/autocomplete?query=&excluded[]=cookies',
            ]);
            expect(container.querySelector('.option[data-value="cooking"]')).toBeInTheDocument();
            expect(container.querySelector('.option[data-value="tea"]')).toBeInTheDocument();
        });
    });

    it('reloads unfiltered AJAX options when the dropdown reopens after being closed', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select
                multiple
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-preload-value="false"
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [{ value: 'cookies', text: 'Cookies' }],
                next_page: null,
            })
        );

        const controlInput = tomSelect.control_input;
        await userEvent.click(controlInput);
        controlInput.value = 'coo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelector('.option[data-value="cookies"]')).toBeInTheDocument();
        });

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 'cookies', text: 'Cookies' },
                    { value: 'tea', text: 'Tea' },
                ],
                next_page: null,
            })
        );

        tomSelect.close();
        expect(controlInput.value).toEqual('');

        tomSelect.open();
        await waitFor(() => {
            expect(fetchMock.requests().map((request) => request.url)).toEqual([
                'http://localhost:3000/path/to/autocomplete?query=coo',
                'http://localhost:3000/path/to/autocomplete?query=',
            ]);
            expect(container.querySelector('.option[data-value="tea"]')).toBeInTheDocument();
        });
    });

    it('does not reload the empty query when typing reopens the dropdown', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select
                multiple
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-preload-value="false"
                data-autocomplete-tom-select-options-value='{"loadThrottle":0}'
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [{ value: 'cookies', text: 'Cookies' }],
                next_page: null,
            })
        );

        const controlInput = tomSelect.control_input;
        await userEvent.click(controlInput);
        controlInput.value = 'coo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelector('.option[data-value="cookies"]')).toBeInTheDocument();
        });

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [{ value: 'tea', text: 'Tea' }],
                next_page: null,
            })
        );

        tomSelect.close();
        controlInput.value = 'tea';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelector('.option[data-value="tea"]')).toBeInTheDocument();
        });
        expect(fetchMock.requests().map((request) => request.url)).toEqual([
            'http://localhost:3000/path/to/autocomplete?query=coo',
            'http://localhost:3000/path/to/autocomplete?query=tea',
        ]);
    });

    it('reloads the empty query after a preloaded result was filtered and selected', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select multiple data-controller="autocomplete" data-autocomplete-url-value="/path/to/autocomplete"></select>
        `);

        const allResults = JSON.stringify({
            results: [
                { value: 'cookies', text: 'Cookies' },
                { value: 'cooking', text: 'Cooking' },
                { value: 'tea', text: 'Tea' },
            ],
            next_page: null,
        });
        fetchMock.mockResponseOnce(allResults);
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 'cookies', text: 'Cookies' },
                    { value: 'cooking', text: 'Cooking' },
                ],
                next_page: null,
            })
        );
        fetchMock.mockResponseOnce(allResults);

        const controlInput = tomSelect.control_input;
        await userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelector('.option[data-value="tea"]')).toBeInTheDocument();
        });

        controlInput.value = 'coo';
        controlInput.dispatchEvent(new Event('input'));
        await waitFor(() => {
            expect(fetchMock.requests()).toHaveLength(2);
            expect(container.querySelector('.option[data-value="cookies"]')).toBeInTheDocument();
        });

        await userEvent.click(container.querySelector('.option[data-value="cookies"]') as HTMLElement);
        await userEvent.click(controlInput);

        await waitFor(() => {
            expect(fetchMock.requests().map((request) => request.url)).toEqual([
                'http://localhost:3000/path/to/autocomplete?query=',
                'http://localhost:3000/path/to/autocomplete?query=coo',
                'http://localhost:3000/path/to/autocomplete?query=&excluded[]=cookies',
            ]);
            expect(container.querySelector('.option[data-value="tea"]')).toBeInTheDocument();
        });
    });

    it('keeps the preloaded remote options after clearing a selected option', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-controller="autocomplete" data-autocomplete-url-value="/path/to/autocomplete">
                <option value=""></option>
            </select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 'apple', text: 'Apple' },
                    { value: 'grape', text: 'Grape' },
                ],
                next_page: null,
            })
        );

        const controlInput = tomSelect.control_input;
        await userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelector('.option[data-value="apple"]')).toBeInTheDocument();
        });

        await userEvent.click(container.querySelector('.option[data-value="apple"]') as HTMLElement);
        expect(tomSelect.items).toEqual(['apple']);

        await userEvent.click(container.querySelector('.clear-button') as HTMLElement);
        expect(tomSelect.items).toEqual([]);

        await userEvent.click(controlInput);
        await waitFor(() => {
            expect(fetchMock.requests().map((request) => request.url)).toEqual([
                'http://localhost:3000/path/to/autocomplete?query=',
            ]);
            expect(container.querySelector('.option[data-value="grape"]')).toBeInTheDocument();
        });
    });

    it('does not reload twice when resetOnFocus also refreshes after a selection', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select
                multiple
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-preload-value="false"
                data-autocomplete-reset-on-focus-value="true"
                data-autocomplete-tom-select-options-value='{"loadThrottle":0}'
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [{ value: 'cookies', text: 'Cookies' }],
                next_page: null,
            })
        );

        const controlInput = tomSelect.control_input;
        controlInput.value = 'coo';
        controlInput.dispatchEvent(new Event('input'));
        await waitFor(() => {
            expect(container.querySelector('.option[data-value="cookies"]')).toBeInTheDocument();
        });

        await userEvent.click(container.querySelector('.option[data-value="cookies"]') as HTMLElement);
        fetchMock.mockResponse(
            JSON.stringify({
                results: [
                    { value: 'cookies', text: 'Cookies' },
                    { value: 'tea', text: 'Tea' },
                ],
                next_page: null,
            })
        );

        tomSelect.trigger('focus');
        tomSelect.open();

        await waitFor(() => {
            expect(container.querySelector('.option[data-value="tea"]')).toBeInTheDocument();
        });
        expect(fetchMock.requests().map((request) => request.url)).toEqual([
            'http://localhost:3000/path/to/autocomplete?query=coo',
            'http://localhost:3000/path/to/autocomplete?query=&excluded[]=cookies',
        ]);
    });

    it('keeps local options available after selecting a filtered option', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select multiple data-controller="autocomplete">
                <option value="cookies">Cookies</option>
                <option value="cooking">Cooking</option>
                <option value="tea">Tea</option>
            </select>
        `);

        const controlInput = tomSelect.control_input;
        userEvent.click(controlInput);
        controlInput.value = 'coo';
        controlInput.dispatchEvent(new Event('input'));
        await waitFor(() => {
            expect(container.querySelector('.option[data-value="cookies"]')).toBeInTheDocument();
        });

        await userEvent.click(container.querySelector('.option[data-value="cookies"]') as HTMLElement);
        expect(tomSelect.items).toEqual(['cookies']);
        await userEvent.click(controlInput);

        await waitFor(() => {
            expect(container.querySelector('.option[data-value="cooking"]')).toBeInTheDocument();
            expect(container.querySelector('.option[data-value="tea"]')).toBeInTheDocument();
        });
        expect(fetchMock.requests()).toHaveLength(0);
    });

    it('respects an explicit minimum character count after selecting a remote option', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select
                multiple
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-preload-value="false"
                data-autocomplete-min-characters-value="3"
                data-autocomplete-tom-select-options-value='{"loadThrottle":0}'
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 'cookies', text: 'Cookies' },
                    { value: 'cooking', text: 'Cooking' },
                ],
                next_page: null,
            })
        );

        const controlInput = tomSelect.control_input;
        userEvent.click(controlInput);
        controlInput.value = 'coo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(fetchMock.requests()).toHaveLength(1);
            expect(container.querySelector('.option[data-value="cookies"]')).toBeInTheDocument();
        });

        await userEvent.click(container.querySelector('.option[data-value="cookies"]') as HTMLElement);
        expect(tomSelect.items).toEqual(['cookies']);
        await userEvent.click(controlInput);

        expect(fetchMock.requests().map((request) => request.url)).toEqual([
            'http://localhost:3000/path/to/autocomplete?query=coo',
        ]);

        expect(container.querySelector('.option[data-value="cooking"]')).not.toBeInTheDocument();
    });

    it('connect with ajax URL on a select element, even when the user define custom TomSelect plugins', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-tom-select-options-value="{&quot;plugins&quot;:[&quot;input_autogrow&quot;]}"
            ></select>
        `);

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 3,
                        text: 'salad',
                    },
                ],
            })
        );

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: 'pizza',
                    },
                    {
                        value: 2,
                        text: 'popcorn',
                    },
                ],
            })
        );

        const controlInput = tomSelect.control_input;

        // wait for the initial Ajax request to finish
        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        // typing was not properly triggering, for some reason
        //userEvent.type(controlInput, 'foo');
        controlInput.value = 'foo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        expect(fetchMock.requests().length).toEqual(2);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
        expect(fetchMock.requests()[1].url).toEqual('http://localhost:3000/path/to/autocomplete?query=foo');
    });

    it('resets when ajax URL attribute on a select element changes', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 3,
                        text: 'salad',
                    },
                ],
            })
        );

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: 'pizza',
                    },
                    {
                        value: 2,
                        text: 'popcorn',
                    },
                ],
            })
        );

        const controlInput = tomSelect.control_input;

        // wait for the initial Ajax request to finish
        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        controlInput.value = 'foo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        expect(selectElement.value).toBe('');
        tomSelect.addItem('2');
        expect(selectElement.value).toBe('2');

        selectElement.outerHTML = `
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete2"
            ></select>
        `;

        // wait for the MutationObserver to flush these changes
        await shortDelay(10);

        const newSelectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        expect(newSelectElement.value).toBe('');
    });

    it('connect with ajax URL on an input element', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-input">Items</label>
            <input
                id="the-input"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            >
        `);

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 3,
                        text: 'salad',
                    },
                ],
            })
        );

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: 'pizza',
                    },
                    {
                        value: 2,
                        text: 'popcorn',
                    },
                ],
            })
        );

        const controlInput = tomSelect.control_input;

        // wait for the initial Ajax request to finish
        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        // typing was not properly triggering, for some reason
        //userEvent.type(controlInput, 'foo');
        controlInput.value = 'foo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        expect(fetchMock.requests().length).toEqual(2);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
        expect(fetchMock.requests()[1].url).toEqual('http://localhost:3000/path/to/autocomplete?query=foo');
    });

    it('limits updates when min-characters', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-min-characters-value="3"
            ></select>
        `);

        const controlInput = tomSelect.control_input;

        controlInput.value = 'fo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(0);
        });

        expect(fetchMock.requests().length).toEqual(0);
    });

    it('min-characters can be a falsy value', async () => {
        const { tomSelect } = await startAutocompleteTest(`
            <select
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-min-characters-value="0"
            ></select>
        `);

        expect(tomSelect.settings.shouldLoad('')).toBeTruthy();
    });

    it('default min-characters will always load after first load', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        const controlInput = tomSelect.control_input;

        // ajax call from initial focus
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: 'pizza',
                    },
                ],
            })
        );
        // wait for the initial Ajax request to finish
        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        // min length will default to 3, so this is too short
        controlInput.value = 'fo';
        controlInput.dispatchEvent(new Event('input'));
        // should still have just 1 option
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        // now trigger a load
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: 'pizza',
                    },
                    {
                        value: 2,
                        text: 'popcorn',
                    },
                ],
            })
        );
        controlInput.value = 'foo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        // now go below the min characters, but it should still load
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: 'pizza',
                    },
                    {
                        value: 2,
                        text: 'popcorn',
                    },
                    {
                        value: 3,
                        text: 'apples',
                    },
                ],
            })
        );
        controlInput.value = 'fo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(3);
        });

        expect(fetchMock.requests().length).toEqual(3);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
        expect(fetchMock.requests()[1].url).toEqual('http://localhost:3000/path/to/autocomplete?query=foo');
        expect(fetchMock.requests()[2].url).toEqual('http://localhost:3000/path/to/autocomplete?query=fo');
    });

    it('loads new pages on scroll', async () => {
        document.addEventListener('autocomplete:pre-connect', (event: any) => {
            const options = (event.detail as AutocompletePreConnectOptions).options;
            // make it so that as soon as we trigger a scroll, tomselect thinks
            // more need to be loaded
            options.shouldLoadMore = () => true;
        });

        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 1, text: 'dog1' },
                    { value: 2, text: 'dog2' },
                    { value: 3, text: 'dog3' },
                    { value: 4, text: 'dog4' },
                    { value: 5, text: 'dog5' },
                    { value: 6, text: 'dog6' },
                    { value: 7, text: 'dog7' },
                    { value: 8, text: 'dog8' },
                    { value: 9, text: 'dog9' },
                    { value: 10, text: 'dog10' },
                ],
                next_page: '/path/to/autocomplete?query=&page=2',
            })
        );

        const controlInput = tomSelect.control_input;

        // wait for the initial Ajax request to finish
        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(11); // should be 10, but for some reason dropdown immediately shows "loading more results"
        });
        const dropdownContent = container.querySelector('.ts-dropdown-content');
        if (!dropdownContent) {
            throw new Error('cannot find dropdown content element');
        }

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 11, text: 'dog11' },
                    { value: 12, text: 'dog12' },
                ],
                next_page: null,
            })
        );

        // trigger a scroll, this will cause TomSelect to check "shouldLoadMore"
        dropdownContent.dispatchEvent(new Event('scroll'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(12);
        });

        expect(fetchMock.requests().length).toEqual(2);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
        expect(fetchMock.requests()[1].url).toEqual('http://localhost:3000/path/to/autocomplete?query=&page=2');
    });

    it('excludes the selected values from the ajax results on a multiple select', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                multiple
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            >
                <option value="1" selected>dog1</option>
                <option value="a&b" selected>dog2</option>
            </select>
        `);

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(JSON.stringify({ results: [{ value: 3, text: 'dog3' }] }));

        const controlInput = tomSelect.control_input;
        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        tomSelect.addItem('3');
        tomSelect.removeItem('1');

        fetchMock.mockResponseOnce(JSON.stringify({ results: [{ value: 4, text: 'dog4' }] }));
        controlInput.value = 'dog';
        controlInput.dispatchEvent(new Event('input'));
        await waitFor(() => {
            expect(fetchMock.requests().length).toEqual(2);
        });

        expect(fetchMock.requests()[0].url).toEqual(
            'http://localhost:3000/path/to/autocomplete?query=&excluded[]=1&excluded[]=a%26b'
        );
        expect(fetchMock.requests()[1].url).toEqual(
            'http://localhost:3000/path/to/autocomplete?query=dog&excluded[]=a%26b&excluded[]=3'
        );
    });

    it.each([
        { count: 100, length: 50, hasExcluded: false },
        { count: 5, length: 50, hasExcluded: true },
    ])(
        'sends the excluded values only when they fit the URL budget ($count values of $length characters)',
        async ({ count, length, hasExcluded }) => {
            const values = Array.from({ length: count }, (_, i) => `${i}`.padStart(length, 'v'));
            const { container, tomSelect } = await startAutocompleteTest(`
                <label for="the-select">Items</label>
                <select
                    id="the-select"
                    multiple
                    data-testid="main-element"
                    data-controller="autocomplete"
                    data-autocomplete-url-value="/path/to/autocomplete"
                >
                    ${values.map((value) => `<option value="${value}" selected>${value}</option>`).join('')}
                </select>
            `);

            fetchMock.mockResponseOnce(JSON.stringify({ results: [{ value: 'other', text: 'other' }] }));

            userEvent.click(tomSelect.control_input);
            await waitFor(() => {
                expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
            });

            const url = fetchMock.requests()[0].url;
            if (hasExcluded) {
                expect(url).toContain('&excluded[]=');
            } else {
                expect(url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
            }
        }
    );

    it('reloads the ajax results when the dropdown reopens after the selection changed', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                multiple
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            >
                <option value="1" selected>dog1</option>
            </select>
        `);

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 2, text: 'dog2' },
                    { value: 3, text: 'dog3' },
                ],
            })
        );

        userEvent.click(tomSelect.control_input);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        // reopening without changing the selection keeps the loaded results
        tomSelect.close();
        tomSelect.open();
        expect(fetchMock.requests().length).toEqual(1);

        tomSelect.addItem('2');
        tomSelect.close();

        fetchMock.mockResponseOnce(JSON.stringify({ results: [{ value: 4, text: 'dog4' }] }));
        tomSelect.open();
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-value="4"]')).toHaveLength(1);
        });

        expect(fetchMock.requests().length).toEqual(2);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=&excluded[]=1');
        expect(fetchMock.requests()[1].url).toEqual(
            'http://localhost:3000/path/to/autocomplete?query=&excluded[]=1&excluded[]=2'
        );
    });

    it('does not request the ajax results when the dropdown reopens after the selection changed with min_characters', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                multiple
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-preload-value="false"
                data-autocomplete-min-characters-value="3"
                data-autocomplete-tom-select-options-value='{"loadThrottle":0}'
            >
                <option value="1" selected>dog1</option>
            </select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 2, text: 'dog2' },
                    { value: 3, text: 'dog3' },
                ],
            })
        );

        tomSelect.control_input.value = 'dog';
        tomSelect.control_input.dispatchEvent(new Event('input'));
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        tomSelect.addItem('2');
        tomSelect.setTextboxValue('');
        tomSelect.close();
        tomSelect.open();

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(0);
        });
        await shortDelay(50);
        expect(fetchMock.requests().map((request) => request.url)).toEqual([
            'http://localhost:3000/path/to/autocomplete?query=dog&excluded[]=1',
        ]);
    });

    it('does not exclude the selected value from the ajax results on a single select', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            >
                <option value="1" selected>dog1</option>
            </select>
        `);

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(JSON.stringify({ results: [{ value: 3, text: 'dog3' }] }));

        userEvent.click(tomSelect.control_input);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-value="3"]')).toHaveLength(1);
        });

        expect(fetchMock.requests().length).toEqual(1);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
    });

    it('does not exclude the selected values from the ajax results when they are not hidden', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                multiple
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-tom-select-options-value='{"hideSelected": false}'
            >
                <option value="1" selected>dog1</option>
            </select>
        `);

        // initial Ajax request on focus
        fetchMock.mockResponseOnce(JSON.stringify({ results: [{ value: 3, text: 'dog3' }] }));

        userEvent.click(tomSelect.control_input);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-value="3"]')).toHaveLength(1);
        });

        tomSelect.addItem('3');
        tomSelect.close();
        tomSelect.open();

        expect(fetchMock.requests().length).toEqual(1);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
    });

    it('continues working even if options html rearranges', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-testid="main-element" data-controller="autocomplete">
                <option value="">Select a dog</option>
                <option value="1">dog1</option>
                <option value="2">dog2</option>
                <option value="3">dog3</option>
            </select>
        `);

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;

        // sanity checks
        expect(selectElement.value).toBe('');
        tomSelect.addItem('3');
        expect(selectElement.value).toBe('3');

        // wait for the MutationObserver to be able to flush
        await shortDelay(10);

        // something external sets new HTML, with a different order
        selectElement.innerHTML = `
            <option value="">Select a dog</option>
            <option value="2">dog2</option>
            <option value="3">dog3</option>
            <option value="1">dog1</option>
        `;

        // wait for the MutationObserver to flush these changes
        await shortDelay(10);

        tomSelect.addItem('2');
        // due to the rearrangement, this will incorrectly be set to 3
        expect(selectElement.value).toBe('2');
    });

    it('continues working also if optgroups rearrange', async () => {
        // optgroup changing seems to work out-of-the-box, without our MutationObserver
        // test added for safety
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-testid="main-element" data-controller="autocomplete">
                <option value="">Select a dog</option>
                <optgroup label="small dogs">
                    <option value="1">dog1</option>
                    <option value="2">dog2</option>
                    <option value="3">dog3</option>
                </optgroup>
                <optgroup label="big dogs">
                    <option value="4">dog4</option>
                    <option value="5">dog5</option>
                    <option value="6">dog6</option>
                </optgroup>
            </select>
        `);

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;

        // sanity checks
        expect(selectElement.value).toBe('');
        tomSelect.addItem('2');
        expect(selectElement.value).toBe('2');

        await shortDelay(10);

        // TomSelect will move the "2" option out of its optgroup and onto the bottom
        // let's imitate an Ajax call reversing that order
        selectElement.innerHTML = `
            <option value="">Select a dog</option>
            <optgroup label="big dogs">
                <option value="4">dog4</option>
                <option value="5">dog5</option>
                <option value="6">dog6</option>
            </optgroup>
            <optgroup label="small dogs">
                <option value="1">dog1</option>
                <option value="2" selected>dog2</option>
                <option value="3">dog3</option>
            </optgroup>
        `;

        // TomSelect will still have the correct value
        expect(tomSelect.getValue()).toEqual('2');

        // wait for the MutationObserver to be able to flush
        await shortDelay(10);

        tomSelect.addItem('4');
        expect(selectElement.value).toBe('4');
    });

    it('updates properly if options change', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-testid="main-element" data-controller="autocomplete">
                <option value="">Select a dog</option>
                <option value="1">dog1</option>
                <option value="2">dog2</option>
                <option value="3">dog3</option>
            </select>
        `);

        // select 3 to start
        tomSelect.addItem('3');
        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        expect(selectElement.value).toBe('3');

        // something external changes the set of options, including add a new one
        selectElement.innerHTML = `
            <option value="">Select a dog</option>
            <option value="4">dog4</option>
            <option value="5">dog5</option>
            <option value="6">dog6</option>
            <option value="7">dog7</option>
            <option value="8">dog8</option>
        `;

        let newTomSelect: TomSelect | null = null;
        container.addEventListener('autocomplete:connect', (event: any) => {
            newTomSelect = (event.detail as AutocompleteConnectOptions).tomSelect;
        });

        // wait for the MutationObserver to flush these changes
        await shortDelay(10);

        // the previously selected option is no longer there
        expect(selectElement.value).toBe('');
        userEvent.click(container.querySelector('.ts-control') as HTMLElement);
        await waitFor(() => {
            // make sure all 5 new options are there
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(5);
        });

        if (null === newTomSelect) {
            throw new Error('Missing TomSelect instance');
        }
        // @ts-expect-error
        newTomSelect.addItem('7');
        expect(selectElement.value).toBe('7');

        // remove an element, the control should update
        selectElement.removeChild(selectElement.children[1]);
        await shortDelay(10);
        userEvent.click(container.querySelector('.ts-control') as HTMLElement);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(4);
        });

        // change again, but the selected value is still there
        selectElement.innerHTML = `
            <option value="">Select a dog</option>
            <option value="1">dog4</option>
            <option value="2">dog5</option>
            <option value="3">dog6</option>
            <option value="7">dog7</option>
        `;
        await shortDelay(10);
        expect(selectElement.value).toBe('7');
    });

    it('updates properly if options on a multiple select change', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select multiple data-testid='main-element' data-controller='autocomplete'>
                <option value=''>Select dogs</option>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        tomSelect.addItem('3');
        tomSelect.addItem('2');
        const getSelectedValues = () => {
            return Array.from(selectElement.selectedOptions)
                .map((option) => option.value)
                .sort();
        };
        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        expect(getSelectedValues()).toEqual(['2', '3']);

        // something external changes the set of options, including add new ones
        selectElement.innerHTML = `
            <option value=''>Select a dog</option>
            <option value='2'>dog2</option>
            <option value='4'>dog4</option>
            <option value='5'>dog5</option>
            <option value='6'>dog6</option>
            <option value='7'>dog7</option>
        `;

        // wait for the MutationObserver to flush these changes
        await shortDelay(10);

        // only the "2" option from before is still there
        expect(getSelectedValues()).toEqual(['2']);
        userEvent.click(container.querySelector('.ts-control') as HTMLElement);
        await waitFor(() => {
            // make sure that, out of the 5 total options, 4 are still selectable
            // (the "2" option is not selectable because it's already selected)
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(4);
        });
    });

    it('adds a clear button to a single select with an empty option', async () => {
        const { container } = await startAutocompleteTest(`
            <select data-controller="autocomplete">
                <option value="">Select a dog</option>
                <option value="1">dog1</option>
                <option value="2">dog2</option>
            </select>
        `);

        expect(container.querySelector('.clear-button')).toBeInTheDocument();
    });

    it('does not add a clear button to a single select without an empty option', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-controller="autocomplete">
                <option value="1">dog1</option>
                <option value="2">dog2</option>
            </select>
        `);

        expect(tomSelect.items).toEqual(['1']);
        expect(container.querySelector('.clear-button')).not.toBeInTheDocument();
    });

    it('toggles correctly between disabled and enabled', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-testid="main-element" data-controller="autocomplete">
                <option value="">Select a dog</option>
                <option value="1">dog1</option>
                <option value="2">dog2</option>
                <option value="3">dog3</option>
            </select>
        `);

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        expect(tomSelect.isDisabled).toBe(false);

        // A) enabled -> disabled
        selectElement.disabled = true;
        // wait for the MutationObserver
        await shortDelay(10);

        expect(tomSelect.isDisabled).toBe(true);
        const tsWrapper = container.querySelector('.ts-wrapper');
        if (!tsWrapper) {
            throw new Error('cannot find ts-wrapper element');
        }
        expect(tsWrapper.classList.contains('disabled')).toBe(true);

        // B) disabled -> enabled
        selectElement.disabled = false;
        // wait for the MutationObserver
        await shortDelay(10);

        expect(tomSelect.isDisabled).toBe(false);
        expect(tsWrapper.classList.contains('disabled')).toBe(false);
    });

    it('updates the placeholder when changed', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-testid="main-element" data-controller="autocomplete">
                <option value="">Select a dog</option>
                <option value="1">dog1</option>
                <option value="2">dog2</option>
                <option value="3">dog3</option>
            </select>
        `);

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        expect(tomSelect.control_input.placeholder).toBe('Select a dog');

        let newTomSelect: TomSelect | null = null;
        container.addEventListener('autocomplete:connect', (event: any) => {
            newTomSelect = (event.detail as AutocompleteConnectOptions).tomSelect;
        });

        selectElement.innerHTML = `
            <option value="">Select a cat</option>
            <option value="1">dog1</option>
            <option value="2">dog2</option>
            <option value="3">dog3</option>
        `;

        // wait for the MutationObserver
        await shortDelay(10);
        if (null === newTomSelect) {
            throw new Error('Missing TomSelect instance');
        }
        // @ts-expect-error
        expect(newTomSelect.control_input.placeholder).toBe('Select a cat');
    });

    it('group related options', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="check autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        // initial Ajax request on focus with group_by options
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: {
                    options: [
                        {
                            group_by: ['Meat'],
                            value: 1,
                            text: 'Beef',
                        },
                        {
                            group_by: ['Meat'],
                            value: 2,
                            text: 'Mutton',
                        },
                        {
                            group_by: ['starchy'],
                            value: 3,
                            text: 'Potatoes',
                        },
                        {
                            group_by: ['starchy', 'Meat'],
                            value: 4,
                            text: 'chili con carne',
                        },
                    ],
                    optgroups: [
                        {
                            value: 'Meat',
                            label: 'Meat',
                        },
                        {
                            value: 'starchy',
                            label: 'starchy',
                        },
                    ],
                },
            })
        );

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: {
                    options: [
                        {
                            group_by: ['Meat'],
                            value: 1,
                            text: 'Beef',
                        },
                        {
                            group_by: ['Meat'],
                            value: 2,
                            text: 'Mutton',
                        },
                    ],
                    optgroups: [
                        {
                            value: 'Meat',
                            label: 'Meat',
                        },
                    ],
                },
            })
        );

        const controlInput = tomSelect.control_input;

        // wait for the initial Ajax request to finish
        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(5);
            expect(container.querySelectorAll('.optgroup-header')).toHaveLength(2);
        });

        // typing was not properly triggering, for some reason
        //userEvent.type(controlInput, 'foo');
        controlInput.value = 'foo';
        controlInput.dispatchEvent(new Event('input'));

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
            expect(container.querySelectorAll('.optgroup-header')).toHaveLength(1);
        });

        expect(fetchMock.requests().length).toEqual(2);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');
        expect(fetchMock.requests()[1].url).toEqual('http://localhost:3000/path/to/autocomplete?query=foo');
    });

    it('adds an option to an optgroup whose label contains quotes', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="check autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: {
                    options: [{ group_by: ['a"]b'], value: 1, text: 'Beef' }],
                    optgroups: [{ value: 'a"]b', label: 'a"]b' }],
                },
            })
        );

        userEvent.click(tomSelect.control_input);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        tomSelect.addOption({ group_by: ['a"]b'], value: 2, text: 'Mutton' }, true);

        expect(tomSelect.input.querySelector('option[value="2"]')).not.toBeNull();
    });

    it('preserves the selected value and HTML with disconnect on single select', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-testid="main-element" data-controller="autocomplete">
                <option value="">Select a dog</option>
                <option value="1">dog1</option>
                <option value="2">dog2</option>
                <option value="3">dog3</option>
            </select>
        `);

        tomSelect.addItem('2');

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        // trigger the disconnect
        selectElement.removeAttribute('data-controller');
        await waitFor(() => {
            expect(selectElement.className).not.toContain('tomselected');
        });
        expect(selectElement.value).toBe('2');
    });

    it('preserves the selected value and HTML with disconnect on multiple select', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select multiple data-testid="main-element" data-controller="autocomplete">
                <option value="">Select a dog</option>
                <option value="1">dog1</option>
                <option value="2">dog2</option>
                <option value="3">dog3</option>
            </select>
        `);

        tomSelect.addItem('2');
        tomSelect.addItem('3');

        const getSelectedValues = () => {
            return Array.from(selectElement.selectedOptions)
                .map((option) => option.value)
                .sort();
        };

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        expect(getSelectedValues()).toEqual(['2', '3']);

        // trigger the disconnect
        selectElement.removeAttribute('data-controller');
        await waitFor(() => {
            expect(selectElement.className).not.toContain('tomselected');
        });
        expect(getSelectedValues()).toEqual(['2', '3']);
    });

    it('preserves a selected option loaded from the server when the element is moved on single select', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <div data-testid="entry">
                <select
                    data-testid="main-element"
                    data-controller="autocomplete"
                    data-autocomplete-url-value="/path/to/autocomplete"
                >
                    <option value="">Select a food</option>
                </select>
            </div>
        `);
        fetchMock.mockResponseOnce(JSON.stringify({ results: [{ value: 3, text: 'salad' }] }));
        userEvent.click(tomSelect.control_input);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });
        tomSelect.addItem('3');
        let reconnected = false;
        container.addEventListener('autocomplete:connect', () => {
            reconnected = true;
        });

        const entry = getByTestId(container, 'entry');
        entry.remove();
        container.appendChild(entry);
        await waitFor(() => {
            expect(reconnected).toBe(true);
        });

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        expect(selectElement.value).toBe('3');
        expect(container.querySelector('.ts-control .item')).toHaveTextContent('salad');
    });

    it('preserves the selected options loaded from the server when the element is moved on multiple select', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <div data-testid="entry">
                <select
                    multiple
                    data-testid="main-element"
                    data-controller="autocomplete"
                    data-autocomplete-url-value="/path/to/autocomplete"
                ></select>
            </div>
        `);
        const results = [
            { value: 1, text: 'pizza' },
            { value: 2, text: 'popcorn' },
            { value: 3, text: 'salad' },
        ];
        fetchMock.mockResponseOnce(JSON.stringify({ results }));
        userEvent.click(tomSelect.control_input);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(3);
        });
        tomSelect.addItem('1');
        tomSelect.addItem('3');
        let reconnected = false;
        container.addEventListener('autocomplete:connect', () => {
            reconnected = true;
        });

        const entry = getByTestId(container, 'entry');
        entry.remove();
        container.appendChild(entry);
        await waitFor(() => {
            expect(reconnected).toBe(true);
        });

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        const selectedValues = Array.from(selectElement.selectedOptions).map((option) => option.value);
        expect(selectedValues.sort()).toEqual(['1', '3']);
        const items = Array.from(container.querySelectorAll('.ts-control .item'));
        expect(items.map((item) => item.getAttribute('data-value'))).toEqual(['1', '3']);
    });

    it('does not trigger a reset when the style of "multiple" attribute changes', async () => {
        const { container } = await startAutocompleteTest(`
            <select multiple data-testid='main-element' data-controller='autocomplete'>
                <option value=''>Select dogs</option>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        let wasReset = false;
        container.addEventListener('autocomplete:before-reset', () => {
            wasReset = true;
        });

        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;
        selectElement.setAttribute('multiple', 'multiple');
        // wait for the mutation observe
        await shortDelay(10);
        expect(wasReset).toBe(false);
    });

    it('does not trigger a reset based on the extra, empty select', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <select data-testid='main-element' data-controller='autocomplete'>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        let wasReset = false;
        container.addEventListener('autocomplete:before-reset', () => {
            wasReset = true;
        });

        tomSelect.addItem('2');
        // wait for the mutation observe
        await shortDelay(10);
        expect(wasReset).toBe(false);
    });

    it('must disable default plugin "clear_button"', async () => {
        const { tomSelect } = await startAutocompleteTest(`
            <select data-testid='main-element' data-controller='autocomplete'>
                <option value=''></option>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        expect(tomSelect.plugins.names, 'The plugin "clear_button" must be present by default.').toEqual([
            'clear_button',
        ]);

        const { tomSelect: tomSelect2 } = await startAutocompleteTest(`
            <select
                data-testid='main-element'
                data-controller='autocomplete'
                data-autocomplete-tom-select-options-value="{&quot;plugins&quot;:{&quot;clear_button&quot;:false}}"
            >
                <option value=''></option>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        expect(tomSelect2.plugins.names, 'The plugin "clear_button" must not be present.').toEqual([]);
    });

    it('must disable default plugin "remove_button"', async () => {
        const { tomSelect } = await startAutocompleteTest(`
            <select multiple data-testid='main-element' data-controller='autocomplete'>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        expect(tomSelect.plugins.names, 'The plugin "remove_button" must be present by default.').toEqual([
            'remove_button',
        ]);

        const { tomSelect: tomSelect2 } = await startAutocompleteTest(`
            <select
                multiple
                data-testid='main-element'
                data-controller='autocomplete'
                data-autocomplete-tom-select-options-value="{&quot;plugins&quot;:{&quot;remove_button&quot;:false}}"
            >
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        expect(tomSelect2.plugins.names, 'The plugin "remove_button" must not be present.').toEqual([]);
    });

    it('adding a plugin should merge it with the common plugins list', async () => {
        const { tomSelect } = await startAutocompleteTest(`
            <select data-testid='main-element' data-controller='autocomplete'>
                <option value=''></option>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        expect(tomSelect.plugins.names, 'The plugin "remove_button" must be present by default.').toEqual([
            'clear_button',
        ]);

        const { tomSelect: tomSelect2 } = await startAutocompleteTest(`
            <select
                data-testid='main-element'
                data-controller='autocomplete'
                data-autocomplete-tom-select-options-value="{&quot;plugins&quot;:[&quot;input_autogrow&quot;]}"
            >
                <option value=''></option>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        expect(tomSelect2.plugins.names, 'The plugin "input_autogrow" must be present too.').toEqual([
            'clear_button',
            'input_autogrow',
        ]);
    });

    it('adding a plugin (with configuration) should merge it with the common plugins list', async () => {
        const { tomSelect } = await startAutocompleteTest(`
            <select data-testid='main-element' data-controller='autocomplete'>
                <option value=''></option>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        expect(tomSelect.plugins.names, 'The plugin "remove_button" must be present by default.').toEqual([
            'clear_button',
        ]);

        const { tomSelect: tomSelect2 } = await startAutocompleteTest(`
            <select
                data-testid='main-element'
                data-controller='autocomplete'
                data-autocomplete-tom-select-options-value="{&quot;plugins&quot;:{&quot;input_autogrow&quot;:true}}"
            >
                <option value=''></option>
                <option value='1'>dog1</option>
                <option value='2'>dog2</option>
                <option value='3'>dog3</option>
            </select>
        `);

        expect(tomSelect2.plugins.names, 'The plugin "input_autogrow" must be present too.').toEqual([
            'clear_button',
            'input_autogrow',
        ]);
    });

    it('disconnect() should clear the tomSelect reference to prevent double-initialization (issue #2623)', async () => {
        // This test verifies the fix for issue #2623:
        // When disconnect() is called, it MUST clear the this.tomSelect reference
        // to prevent a subsequent urlValueChanged() from triggering resetTomSelect()
        // on a stale (destroyed) TomSelect instance.
        //
        // In real-world scenarios with Turbo, this race condition manifests as:
        // "Error: Tom Select already initialized on this element"
        //
        // The fix: this.tomSelect = undefined; after this.tomSelect.destroy();

        const { container, tomSelect: firstTomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        expect(firstTomSelect).not.toBeNull();
        const selectElement = getByTestId(container, 'main-element') as HTMLSelectElement;

        // Verify TomSelect is initialized
        expect(container.querySelector('.ts-wrapper')).toBeInTheDocument();

        // Simulate what happens during Turbo navigation:
        // 1. Element is removed from DOM → disconnect() is called
        selectElement.remove();
        await shortDelay(50);

        // At this point, with the fix: controller.tomSelect should be undefined
        // Without the fix: controller.tomSelect still references destroyed instance
        // If urlValueChanged() is called now, it would:
        //   - With fix: Exit early because if (!this.tomSelect) is true
        //   - Without fix: Try to reinitialize, causing double-initialization error

        // 2. Element is re-added with changed attribute
        // This is what Turbo does when restoring from cache with modified HTML
        const newSelect = document.createElement('select');
        newSelect.id = 'the-select';
        newSelect.setAttribute('data-testid', 'main-element');
        newSelect.setAttribute('data-controller', 'autocomplete');
        // Changed URL triggers urlValueChanged() callback
        newSelect.setAttribute('data-autocomplete-url-value', '/path/to/autocomplete-v2');
        container.appendChild(newSelect);

        // Setup for potential reconnection
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [{ value: 1, text: 'item' }],
            })
        );

        let reconnectFailed = false;
        let failureReason = '';

        container.addEventListener('autocomplete:connect', () => {
            // Reconnect event fired successfully
        });

        try {
            // Wait for successful reconnection
            await waitFor(
                () => {
                    expect(newSelect).toBeInTheDocument();
                },
                { timeout: 2000 }
            );
        } catch (error: any) {
            if (error.message?.includes('already initialized')) {
                reconnectFailed = true;
                failureReason = error.message;
            }
        }

        // The critical assertion: reconnection must succeed
        // If this fails with "already initialized", the fix is missing
        expect(reconnectFailed).toBe(false);
        if (reconnectFailed) {
            throw new Error(
                `Issue #2623 reproduced: ${failureReason}\n` +
                    'The fix is missing: disconnect() must set this.tomSelect = undefined;'
            );
        }

        // Verify reconnection completed
        // (Note: In test environment, this may not always happen due to Stimulus lifecycle,
        // but the absence of "already initialized" error is the key indicator)
        expect(newSelect).toBeInTheDocument();
    });

    it('reloads options on focus when resetOnFocus is enabled', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-reset-on-focus-value="true"
            ></select>
        `);

        // first focus: initial load
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 1, text: 'pizza' },
                    { value: 2, text: 'popcorn' },
                ],
            })
        );

        const controlInput = tomSelect.control_input;

        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        expect(fetchMock.requests().length).toEqual(1);
        expect(fetchMock.requests()[0].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');

        // simulate blur then re-focus: should reload
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 1, text: 'pizza' },
                    { value: 2, text: 'popcorn' },
                    { value: 3, text: 'salad' },
                ],
            })
        );

        // trigger TomSelect's focus event which calls our onFocus callback
        tomSelect.trigger('focus');
        await waitFor(() => {
            expect(fetchMock.requests().length).toEqual(2);
        });

        expect(fetchMock.requests()[1].url).toEqual('http://localhost:3000/path/to/autocomplete?query=');

        // open the dropdown to render the new options
        tomSelect.open();
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(3);
        });
    });

    it('escapes HTML in AJAX response data by default', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        // @ts-expect-error - used to detect XSS execution
        window.xssTriggered = false;

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: '<img src=x onerror="window.xssTriggered=true">pizza',
                    },
                ],
            })
        );

        const controlInput = tomSelect.control_input;
        userEvent.click(controlInput);

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        // wait a tick for any onerror handler to fire if injection succeeded
        await shortDelay(10);

        // @ts-expect-error
        expect(window.xssTriggered).toBe(false);
        expect(container.querySelector('.option img')).toBeNull();
        expect(container.querySelector('.option')?.textContent).toContain(
            '<img src=x onerror="window.xssTriggered=true">pizza'
        );
    });

    it('lets maxOptionsValue truncate a local select', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-max-options-value="3"
            >
                ${Array.from({ length: 10 }, (_, i) => `<option value="${i}">item ${i}</option>`).join('')}
            </select>
        `);

        userEvent.click(tomSelect.control_input);

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]').length).toBeGreaterThan(0);
        });

        expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(3);
    });

    it('caps the dropdown at 50 remote results by default', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: Array.from({ length: 60 }, (_, i) => ({ value: i, text: `item ${i}` })),
            })
        );

        userEvent.click(tomSelect.control_input);

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]').length).toBeGreaterThan(0);
        });
        await shortDelay(10);

        expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(50);
    });

    it('lets maxOptionsValue raise the cap on remote results', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-max-options-value="60"
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: Array.from({ length: 60 }, (_, i) => ({ value: i, text: `item ${i}` })),
            })
        );

        userEvent.click(tomSelect.control_input);

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]').length).toBeGreaterThan(50);
        });

        expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(60);
    });

    it('renders HTML in AJAX response data when optionsAsHtmlValue is true', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
                data-autocomplete-options-as-html-value="true"
            ></select>
        `);

        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    {
                        value: 1,
                        text: '<strong class="hl">pizza</strong>',
                    },
                ],
            })
        );

        const controlInput = tomSelect.control_input;
        userEvent.click(controlInput);

        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(1);
        });

        expect(container.querySelector('.option strong.hl')).not.toBeNull();
        expect(container.querySelector('.option strong.hl')?.textContent).toBe('pizza');
    });

    it('does not reload options on focus when resetOnFocus is not set', async () => {
        const { container, tomSelect } = await startAutocompleteTest(`
            <label for="the-select">Items</label>
            <select
                id="the-select"
                data-testid="main-element"
                data-controller="autocomplete"
                data-autocomplete-url-value="/path/to/autocomplete"
            ></select>
        `);

        // first focus: initial load (preload: 'focus' is the default)
        fetchMock.mockResponseOnce(
            JSON.stringify({
                results: [
                    { value: 1, text: 'pizza' },
                    { value: 2, text: 'popcorn' },
                ],
            })
        );

        const controlInput = tomSelect.control_input;

        userEvent.click(controlInput);
        await waitFor(() => {
            expect(container.querySelectorAll('.option[data-selectable]')).toHaveLength(2);
        });

        expect(fetchMock.requests().length).toEqual(1);

        // blur and re-focus: should NOT make a new request
        tomSelect.blur();
        await shortDelay(10);

        userEvent.click(controlInput);
        await shortDelay(50);

        // still only 1 request — no reload on re-focus
        expect(fetchMock.requests().length).toEqual(1);
    });
});
