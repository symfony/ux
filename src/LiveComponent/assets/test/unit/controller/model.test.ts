/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { getByLabelText, getByTestId, getByText, waitFor } from '@testing-library/dom';
import userEvent from '@testing-library/user-event';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { createTest, initComponent, shutdownTests } from '../../tools';

const user = userEvent.setup({ delay: null });

describe('LiveController data-model Tests', () => {
    afterEach(() => {
        shutdownTests();
    });

    it('sends data and re-renders correctly when data-model element is changed', async () => {
        const test = await createTest(
            { name: 'Ryan' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input
                    data-model="name"
                    value="${data.name}"
                >

                Name is: ${data.name}
            </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({ name: 'Ryan Weaver' });

        await userEvent.type(test.queryByDataModel('name'), ' Weaver', {
            // this tests the debounce: characters have a 10ms delay
            // in between, but the debouncing prevents multiple calls
            delay: 10,
        });

        await waitFor(() => expect(test.element).toHaveTextContent('Name is: Ryan Weaver'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ name: 'Ryan Weaver' });

        // assert the input is still focused after rendering
        expect(document.activeElement).toBeInstanceOf(HTMLElement);
        expect((document.activeElement as HTMLElement).dataset.model).toEqual('name');
    });

    it('updates the data without re-rendering if "norender" is used', async () => {
        const test = await createTest(
            { name: 'Ryan' },
            (data: any) => `
            <div ${initComponent(data, { debounce: 1 })}>
                <input
                    data-model="norender|name"
                    value="${data.name}"
                >

                Name is: ${data.name}
            </div>
        `
        );

        await userEvent.type(test.queryByDataModel('name'), ' Weaver', {
            // debounce is only 1, so this "would" send MANY Ajax requests
            // if "norender" were NOT used
            delay: 10,
        });

        // component never re-rendered
        expect(test.element).toHaveTextContent('Name is: Ryan');
        // but the value was updated
        expect(test.component.valueStore.get('name')).toEqual('Ryan Weaver');
    });

    it('ignores the change of the CSRF field, and keeps the generated token in the field on the next render', async () => {
        const test = await createTest(
            { form: { _token: 'csrf-token', name: 'Ryan' } },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="on(change)|*">
                    <input name="form[name]" value="${data.form.name}">
                    <input type="hidden" name="form[_token]" value="csrf-token" data-controller="csrf-protection">
                </form>

                Name is: ${data.form.name}
            </div>
        `
        );
        const csrfField = test.queryByNameAttribute('form[_token]') as HTMLInputElement;

        csrfField.defaultValue = 'generated-token';
        csrfField.dispatchEvent(new Event('change', { bubbles: true }));
        await new Promise((resolve) => setTimeout(resolve, 20));

        expect(test.component.valueStore.get('form._token')).toEqual('csrf-token');

        test.expectsAjaxCall().serverWillChangeProps((data: any) => {
            data.form.name = 'Kevin';
        });
        await test.component.render();

        await waitFor(() => expect(test.element).toHaveTextContent('Name is: Kevin'));
        expect(csrfField.value).toEqual('generated-token');
    });

    it('updates the model of a CSRF field that has its own data-model', async () => {
        const test = await createTest(
            { token: 'csrf-token' },
            (data: any) => `
            <div ${initComponent(data)}>
                <form>
                    <input type="hidden" name="_csrf_token" value="csrf-token" data-controller="csrf-protection" data-model="norender|token">
                </form>
            </div>
        `
        );
        const csrfField = test.queryByNameAttribute('_csrf_token') as HTMLInputElement;

        csrfField.defaultValue = 'generated-token';
        csrfField.dispatchEvent(new Event('change', { bubbles: true }));

        await waitFor(() => expect(test.component.valueStore.get('token')).toEqual('generated-token'));
    });

    it.each(['form', 'input[type="hidden"]'])(
        'ignores a change event on %s with a wildcard data-model',
        async (selector) => {
            const test = await createTest(
                { form: { _token: 'csrf-token', name: 'Ryan' } },
                (data: any) => `
            <div ${initComponent(data)}>
                <form name="form" data-model="norender|*">
                    <input name="form[name]" value="${data.form.name}">
                    <input type="hidden" name="form[_token]" value="csrf-token" data-controller="csrf-protection" data-model="norender|*">
                </form>
            </div>
        `
            );
            const setModel = vi.spyOn(test.component, 'set');
            const element = test.element.querySelector(selector) as HTMLElement;

            element.dispatchEvent(new Event('change', { bubbles: true }));

            expect(setModel).not.toHaveBeenCalled();
        }
    );

    it('waits to update data and rerender until change event with on(change)', async () => {
        const test = await createTest(
            { name: 'Ryan' },
            (data: any) => `
            <div ${initComponent(data, { debounce: 1 })}>
                <input
                    data-model="on(change)|name"
                    value="${data.name}"
                >

                Name is: ${data.name}
                <button>Do nothing</button>
            </div>
        `
        );

        await userEvent.type(test.queryByDataModel('name'), ' Weaver', {
            // debounce is only 1, so this "would" send MANY Ajax requests
            // if on(change) were NOT used (each character only triggers an "input" event)
            delay: 10,
        });

        // component has not *yet* re-rendered
        expect(test.element).toHaveTextContent('Name is: Ryan');
        // the read-only props have not *yet* been updated
        expect(test.component.valueStore.getOriginalProps()).toEqual({ name: 'Ryan' });

        // NOW we expect the render
        test.expectsAjaxCall().expectUpdatedData({ name: 'Ryan Weaver' });

        // this will cause the input to "blur" and trigger the change event
        await user.click(getByText(test.element, 'Do nothing'));

        await waitFor(() => expect(test.element).toHaveTextContent('Name is: Ryan Weaver'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ name: 'Ryan Weaver' });
    });

    it('renders correctly with data-value and live#update on a non-input', async () => {
        const test = await createTest(
            { name: 'Ryan' },
            (data: any) => `
            <div ${initComponent(data)}>
                <a
                    data-action="live#update"
                    data-model="name"
                    data-value="Jan"
                >Change name to Jan</a>

                <a
                    data-action="live#update"
                    data-model="name"
                    data-value="Dan"
                ><span>Change name to Dan</span></a>

                Name is: ${data.name}
            </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({ name: 'Jan' });

        await user.click(getByText(test.element, 'Change name to Jan'));

        await waitFor(() => expect(test.element).toHaveTextContent('Name is: Jan'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ name: 'Jan' });

        test.expectsAjaxCall().expectUpdatedData({ name: 'Dan' });

        await user.click(getByText(test.element, 'Change name to Dan'));

        await waitFor(() => expect(test.element).toHaveTextContent('Name is: Dan'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ name: 'Dan' });
    });

    it('falls back to using the name attribute when no data-model is present and <form data-model> is ancestor', async () => {
        const test = await createTest(
            { color: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model>
                    <input
                        name="color"
                        value="${data.color}"
                    >
                </form>

                Favorite color: ${data.color}
            </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({ color: 'orange' });

        await user.type(test.queryByNameAttribute('color'), 'orange');

        await waitFor(() => expect(test.element).toHaveTextContent('Favorite color: orange'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ color: 'orange' });
    });

    it('uses data-model when both name and data-model is present', async () => {
        const test = await createTest(
            { name: '', firstName: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <input
                        name="name"
                        data-model="firstName"
                    >
                </form>

                First name: ${data.firstName}
            </div>
        `
        );

        test.expectsAjaxCall()
            // firstName is the model that is matched and updated
            .expectUpdatedData({ firstName: 'Ryan' });

        await user.type(test.queryByDataModel('firstName'), 'Ryan');

        await waitFor(() => expect(test.element).toHaveTextContent('First name: Ryan'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ firstName: 'Ryan', name: '' });
    });

    it('uses data-value when both value and data-value is present', async () => {
        const test = await createTest(
            { sport: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input
                    data-model="sport"
                    data-value="cross country"
                >

                Sport: ${data.sport}
            </div>
        `
        );

        test.expectsAjaxCall()
            // "cross country" takes precedence over real value
            .expectUpdatedData({ sport: 'cross country' });

        await user.type(test.queryByDataModel('sport'), 'steeple chase');

        await waitFor(() => expect(test.element).toHaveTextContent('Sport: cross country'));
    });

    it('standardizes user[name] style models into user.name', async () => {
        const test = await createTest(
            { user: { name: 'Ryan' } },
            (data: any) => `
            <div ${initComponent(data)}>
                <input
                    data-model="user[name]"
                >

                Name: ${data.user.name}
            </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({ 'user.name': 'Ryan Weaver' });

        await user.type(test.queryByDataModel('user[name]'), ' Weaver');

        await waitFor(() => expect(test.element).toHaveTextContent('Name: Ryan Weaver'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ user: { name: 'Ryan Weaver' } });
    });

    it('can use models from nested props', async () => {
        const test = await createTest(
            { user: 5, 'user.name': 'Ryan' },
            (props: any) => `
                <div ${initComponent(props)}>
                    <input
                        data-model="user.name"
                    >

                    Name: ${props['user.name']}
                </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({ 'user.name': 'Ryan Weaver' });

        await user.type(test.queryByDataModel('user.name'), ' Weaver');

        await waitFor(() => expect(test.element).toHaveTextContent('Name: Ryan Weaver'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ user: 5, 'user.name': 'Ryan Weaver' });
    });

    it('sends correct data for checkbox fields', async () => {
        const test = await createTest(
            {
                form: {
                    check1: false,
                    check2: false,
                },
            },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <label>
                        Checkbox 1: <input type="checkbox" name="form[check1]" value="1" ${data.form.check1 ? 'checked' : ''} />
                    </label>

                    <label>
                        Checkbox 2: <input type="checkbox" name="form[check2]" value="1" ${data.form.check2 ? 'checked' : ''} />
                    </label>
                </form>

                Checkbox 2 is ${data.form.check2 ? 'checked' : 'unchecked'}
            </div>
        `
        );

        const check1Element = getByLabelText(test.element, 'Checkbox 1:');
        const check2Element = getByLabelText(test.element, 'Checkbox 2:');

        // only 1 Ajax call will be made thanks to debouncing
        test.expectsAjaxCall().expectUpdatedData({ 'form.check1': '1', 'form.check2': '1' });

        await user.click(check2Element);
        await user.click(check1Element);

        await waitFor(() => expect(test.element).toHaveTextContent('Checkbox 2 is checked'));

        expect(test.component.valueStore.getOriginalProps()).toEqual({ form: { check1: '1', check2: '1' } });
    });

    it('sends correct data for initially checked checkbox fields', async () => {
        const test = await createTest(
            {
                form: {
                    check1: '1',
                    check2: false,
                },
            },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <label>
                        Checkbox 1: <input type="checkbox" name="form[check1]" value="1" ${data.form.check1 ? 'checked' : ''} />
                    </label>

                    <label>
                        Checkbox 2: <input type="checkbox" name="form[check2]" value="1" ${data.form.check2 ? 'checked' : ''} />
                    </label>
                </form>

                Checkbox 1 is ${data.form.check1 ? 'checked' : 'unchecked'}
            </div>
        `
        );

        const check1Element = getByLabelText(test.element, 'Checkbox 1:');
        const check2Element = getByLabelText(test.element, 'Checkbox 2:');

        // only 1 Ajax call will be made thanks to debouncing
        test.expectsAjaxCall().expectUpdatedData({ 'form.check1': null, 'form.check2': '1' });

        await user.click(check2Element);
        await user.click(check1Element);
        await waitFor(() => expect(test.element).toHaveTextContent('Checkbox 1 is unchecked'));

        expect(test.component.valueStore.getOriginalProps()).toEqual({ form: { check1: null, check2: '1' } });
    });

    it('syncs a checkbox the server disabled and cleared: unchecked and disabled', async () => {
        const test = await createTest(
            { check1: '1', isDisabled: false },
            (data: any) => `
            <div ${initComponent(data)}>
                <label>
                    Checkbox 1: <input type="checkbox" data-model="check1" value="1" ${data.check1 ? 'checked' : ''} ${data.isDisabled ? 'disabled' : ''} />
                </label>
            </div>
        `
        );

        const check1Element = getByLabelText(test.element, 'Checkbox 1:') as HTMLInputElement;
        expect(check1Element.checked).toBe(true);
        expect(check1Element.disabled).toBe(false);

        // the server disables the checkbox and clears its data
        test.expectsAjaxCall().serverWillChangeProps((data: any) => {
            data.check1 = null;
            data.isDisabled = true;
        });

        await test.component.render();

        expect(check1Element.checked).toBe(false);
        expect(check1Element.disabled).toBe(true);
        expect(test.component.valueStore.getOriginalProps()).toEqual({ check1: null, isDisabled: true });
    });

    it('sends correct data for array valued checkbox fields', async () => {
        const test = await createTest(
            { form: { check: [] } },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <label>
                        Checkbox 1: <input type="checkbox" name="form[check][]" value="foo" ${data.form.check.indexOf('foo') > -1 ? 'checked' : ''} />
                    </label>

                    <label>
                        Checkbox 2: <input type="checkbox" name="form[check][]" value="bar" ${data.form.check.indexOf('bar') > -1 ? 'checked' : ''} />
                    </label>
                </form>

                Checkbox 2 is ${data.form.check.indexOf('bar') > -1 ? 'checked' : 'unchecked'}
            </div>
        `
        );

        const check1Element = getByLabelText(test.element, 'Checkbox 1:');
        const check2Element = getByLabelText(test.element, 'Checkbox 2:');

        // only 1 Ajax call will be made thanks to debouncing
        test.expectsAjaxCall().expectUpdatedData({ 'form.check': ['foo', 'bar'] });

        await user.click(check1Element);
        await user.click(check2Element);

        await waitFor(() => expect(test.element).toHaveTextContent('Checkbox 2 is checked'));

        expect(test.component.valueStore.getOriginalProps()).toEqual({ form: { check: ['foo', 'bar'] } });
    });

    it('sends correct data for array valued checkbox fields with non-form object', async () => {
        const test = await createTest(
            { check: [] },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <label>
                        Checkbox 1: <input type="checkbox" name="check[]" value="foo" ${data.check.indexOf('foo') > -1 ? 'checked' : ''} />
                    </label>

                    <label>
                        Checkbox 2: <input type="checkbox" name="check[]" value="bar" ${data.check.indexOf('bar') > -1 ? 'checked' : ''} />
                    </label>
                </form>

                Checkbox 2 is ${data.check.indexOf('bar') > -1 ? 'checked' : 'unchecked'}
            </div>
        `
        );

        const check1Element = getByLabelText(test.element, 'Checkbox 1:');
        const check2Element = getByLabelText(test.element, 'Checkbox 2:');

        // only 1 Ajax call will be made thanks to debouncing
        test.expectsAjaxCall().expectUpdatedData({ check: ['foo', 'bar'] });

        await user.click(check1Element);
        await user.click(check2Element);

        await waitFor(() => expect(test.element).toHaveTextContent('Checkbox 2 is checked'));

        expect(test.component.valueStore.getOriginalProps()).toEqual({ check: ['foo', 'bar'] });
    });

    it('sends correct data for array valued checkbox fields with initial data', async () => {
        const test = await createTest(
            { form: { check: ['foo'] } },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <label>
                        Checkbox 1: <input type="checkbox" name="form[check][]" value="foo" ${data.form.check.indexOf('foo') > -1 ? 'checked' : ''} />
                    </label>

                    <label>
                        Checkbox 2: <input type="checkbox" name="form[check][]" value="bar" ${data.form.check.indexOf('bar') > -1 ? 'checked' : ''} />
                    </label>
                </form>

                Checkbox 1 is ${data.form.check.indexOf('foo') > -1 ? 'checked' : 'unchecked'}
            </div>
        `
        );

        const check1Element = getByLabelText(test.element, 'Checkbox 1:');
        const check2Element = getByLabelText(test.element, 'Checkbox 2:');

        // only 1 Ajax call will be made thanks to debouncing
        test.expectsAjaxCall().expectUpdatedData({ 'form.check': ['bar'] });

        await user.click(check2Element);
        await user.click(check1Element);

        await waitFor(() => expect(test.element).toHaveTextContent('Checkbox 1 is unchecked'));

        expect(test.component.valueStore.getOriginalProps()).toEqual({ form: { check: ['bar'] } });
    });

    it('sends correct data for checkbox fields bound to an array of integers', async () => {
        const test = await createTest(
            { ids: [1, 3] },
            (data: any) => `
            <div ${initComponent(data)}>
                ${[1, 2, 3]
                    .map(
                        (id) => `<input
                            type="checkbox"
                            data-model="ids[]"
                            value="${id}"
                            aria-label="Item ${id}"
                            ${data.ids.some((selectedId: any) => Number(selectedId) === id) ? 'checked' : ''}
                        >`
                    )
                    .join('')}

                Ids: ${data.ids.join(',')}
            </div>
        `
        );

        expect(getByLabelText(test.element, 'Item 1')).toBeChecked();

        test.expectsAjaxCall().expectUpdatedData({ ids: [3] });
        await user.click(getByLabelText(test.element, 'Item 1'));
        await waitFor(() => expect(test.element).toHaveTextContent('Ids: 3'));
        expect(getByLabelText(test.element, 'Item 1')).not.toBeChecked();

        test.expectsAjaxCall().expectUpdatedData({ ids: [3, '2'] });
        await user.click(getByLabelText(test.element, 'Item 2'));
        await waitFor(() => expect(test.element).toHaveTextContent('Ids: 3,2'));

        test.expectsAjaxCall().expectUpdatedData({ ids: [3] });
        await user.click(getByLabelText(test.element, 'Item 2'));
        await waitFor(() => expect(test.element).not.toHaveTextContent('Ids: 3,2'));
        expect(getByLabelText(test.element, 'Item 2')).not.toBeChecked();
        expect(getByLabelText(test.element, 'Item 3')).toBeChecked();
    });

    it('sends correct data for array valued checkbox fields with non-form object and with initial data', async () => {
        const test = await createTest(
            { check: ['foo'] },
            (data: any) => `
            <div ${initComponent(data)}>
                <label>
                    Checkbox 1: <input type="checkbox" data-model="check[]" value="foo" ${data.check.indexOf('foo') > -1 ? 'checked' : ''} />
                </label>

                <label>
                    Checkbox 2: <input type="checkbox" data-model="check[]" value="bar" ${data.check.indexOf('bar') > -1 ? 'checked' : ''} />
                </label>

                Checkbox 1 is ${data.check.indexOf('foo') > -1 ? 'checked' : 'unchecked'}
            </div>
        `
        );

        const check1Element = getByLabelText(test.element, 'Checkbox 1:');
        const check2Element = getByLabelText(test.element, 'Checkbox 2:');

        // only 1 Ajax call will be made thanks to debouncing
        test.expectsAjaxCall().expectUpdatedData({ check: ['bar'] });

        await user.click(check1Element);
        await user.click(check2Element);

        await waitFor(() => expect(test.element).toHaveTextContent('Checkbox 1 is unchecked'));

        expect(test.component.valueStore.getOriginalProps()).toEqual({ check: ['bar'] });
    });

    it('keeps the checked checkboxes of an array with non-sequential keys', async () => {
        const test = await createTest(
            { check: { 1: 'bar', 2: 'baz' } },
            (data: any) => `
            <div ${initComponent(data)}>
                ${['foo', 'bar', 'baz']
                    .map(
                        (value) => `<input
                            type="checkbox"
                            data-model="check[]"
                            value="${value}"
                            aria-label="${value}"
                            ${Object.values(data.check).includes(value) ? 'checked' : ''}
                        >`
                    )
                    .join('')}

                Check: ${Object.values(data.check).join(',')}
            </div>
        `
        );

        expect(getByLabelText(test.element, 'foo')).not.toBeChecked();
        expect(getByLabelText(test.element, 'bar')).toBeChecked();
        expect(getByLabelText(test.element, 'baz')).toBeChecked();

        test.expectsAjaxCall().expectUpdatedData({ check: ['bar', 'baz', 'foo'] });
        await user.click(getByLabelText(test.element, 'foo'));

        await waitFor(() => expect(test.element).toHaveTextContent('Check: bar,baz,foo'));
    });

    it('keeps the selected options of an array with non-sequential keys', async () => {
        const test = await createTest(
            { select: { 1: 'bar', 2: 'baz' } },
            (data: any) => `
            <div ${initComponent(data)}>
                <select data-model="select" aria-label="Select" multiple>
                    ${['foo', 'bar', 'baz']
                        .map(
                            (value) =>
                                `<option value="${value}" ${Object.values(data.select).includes(value) ? 'selected' : ''}>${value}</option>`
                        )
                        .join('')}
                </select>

                Selected: ${Object.values(data.select).join(',')}
            </div>
        `
        );
        const select = getByLabelText(test.element, 'Select');

        expect(select).toHaveValue(['bar', 'baz']);

        test.expectsAjaxCall().expectUpdatedData({ select: ['foo', 'bar', 'baz'] });
        await user.selectOptions(select, 'foo');

        await waitFor(() => expect(test.element).toHaveTextContent('Selected: foo,bar,baz'));
    });

    it('sends correct data for select multiple field', async () => {
        const test = await createTest(
            { form: { select: [] } },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <label>
                        Select:
                        <select name="form[select][]" multiple>
                            <option value="foo" ${data.form.select?.indexOf('foo') > -1 ? 'selected' : ''}>foo</option>
                            <option value="bar" ${data.form.select?.indexOf('bar') > -1 ? 'selected' : ''}>bar</option>
                        </select>
                    </label>
                </form>

                Option 2 is ${data.form.select?.indexOf('bar') > -1 ? 'selected' : 'unselected'}
            </div>
        `
        );

        // only 1 Ajax call will be made thanks to debouncing
        test.expectsAjaxCall().expectUpdatedData({ 'form.select': ['foo', 'bar'] });

        const selectElement = getByLabelText(test.element, 'Select:');
        await user.selectOptions(selectElement, 'foo');
        await user.selectOptions(selectElement, 'bar');

        await waitFor(() => expect(test.element).toHaveTextContent('Select: foo bar Option 2 is selected'));

        expect(test.component.valueStore.getOriginalProps()).toEqual({ form: { select: ['foo', 'bar'] } });
    });

    it('sends correct data for select multiple field with initial data', async () => {
        const test = await createTest(
            { form: { select: ['foo'] } },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <label>
                        Select:
                        <select name="form[select][]" multiple>
                            <option value="foo" ${data.form.select?.indexOf('foo') > -1 ? 'selected' : ''}>foo</option>
                            <option value="bar" ${data.form.select?.indexOf('bar') > -1 ? 'selected' : ''}>bar</option>
                        </select>
                    </label>
                </form>

                Option 2 is ${data.form.select?.indexOf('bar') > -1 ? 'selected' : 'unselected'}
            </div>
        `
        );

        // only 1 Ajax call will be made thanks to debouncing
        test.expectsAjaxCall().expectUpdatedData({ 'form.select': ['bar'] });

        const selectElement = getByLabelText(test.element, 'Select:');
        await user.selectOptions(selectElement, 'bar');
        await user.deselectOptions(selectElement, 'foo');

        await waitFor(() => expect(test.element).toHaveTextContent('Select: foo bar Option 2 is selected'));

        test.expectsAjaxCall().expectUpdatedData({ 'form.select': [] });
        await user.deselectOptions(selectElement, 'bar');

        await waitFor(() => expect(test.element).toHaveTextContent('Select: foo bar Option 2 is unselected'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ form: { select: [] } });
    });

    it('tracks which fields should be validated and sends, without forgetting previous fields', async () => {
        // start with one field in validatedFields
        const test = await createTest(
            { treat: '', validatedFields: ['otherField'] },
            (data: any) => `
            <div ${initComponent(data)}>
                <input
                    data-model="treat"
                >

                Treat: ${data.treat}
            </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({
            treat: 'ice cream',
            validatedFields: ['otherField', 'treat'],
        });

        await user.type(test.queryByDataModel('treat'), 'ice cream');

        await waitFor(() => expect(test.element).toHaveTextContent('Treat: ice cream'));
    });

    it('data changed on server should be noticed by controller and used in dataValue', async () => {
        const test = await createTest(
            { pizzaTopping: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input
                    data-model="pizzaTopping"
                >

                Mmmm ${data.pizzaTopping} pizza
            </div>
        `
        );

        test.expectsAjaxCall()
            .expectUpdatedData({ pizzaTopping: 'mushroom' })
            .serverWillChangeProps((data) => {
                // sneaky server changes the data!
                data.pizzaTopping = 'pineapple';
            });

        await user.type(test.queryByDataModel('pizzaTopping'), 'mushroom');

        await waitFor(() => expect(test.element).toHaveTextContent('Mmmm pineapple pizza'));
        // the controller sees the new data and adopts it
        expect(test.component.valueStore.getOriginalProps()).toEqual({ pizzaTopping: 'pineapple' });
    });

    it('sends a render request without debounce for change events', async () => {
        const test = await createTest(
            { firstName: '', lastName: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="on(change)|firstName">
                <input data-model="on(change)|lastName">

                <button>Do nothing</button>

                First Name: ${data.firstName}
                Last Name: ${data.lastName}
            </div>
        `
        );

        // TWO requests because debouncing doesn't prevent the 2nd
        test.expectsAjaxCall().expectUpdatedData({ firstName: 'Ryan' });
        test.expectsAjaxCall().expectUpdatedData({ lastName: 'Weaver' });

        await user.type(test.queryByDataModel('firstName'), 'Ryan');
        await userEvent.type(test.queryByDataModel('lastName'), 'Weaver', {
            // delay *slightly* to give the previous Ajax request time to start
            // but this is still far less than the debounce. So if debouncing
            // WERE happening, this would still be fast enough to prevent the
            // first request
            delay: 1,
        });
        // triggers the "change" event on the 2nd field
        await user.click(getByText(test.element, 'Do nothing'));

        await waitFor(() => expect(test.element).toHaveTextContent('First Name: Ryan'));
        await waitFor(() => expect(test.element).toHaveTextContent('Last Name: Weaver'));
    });

    it('notices the "real" value of a select without an empty value', async () => {
        const test = await createTest(
            { food: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <select data-model="food">
                    <option value="carrot">🥕</option>
                    <option value="brocolli">🥦</option>
                </select>

                Food: ${data.food}

                <button data-action="live#$render">Reload</button>
            </div>
        `
        );

        // "carrot" is sent because, in practice, that's what's selected
        test.expectsAjaxCall().expectUpdatedData({ food: 'carrot' });

        getByText(test.element, 'Reload').click();
        await waitFor(() => expect(test.element).toHaveTextContent('Food: carrot'));
    });

    it('gives the "real" value of a select without an empty value to the next field of the same model', async () => {
        const test = await createTest(
            { food: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <select data-model="food">
                    <option value="carrot">🥕</option>
                    <option value="brocolli">🥦</option>
                </select>

                <input data-model="food" data-testid="food-copy">
            </div>
        `
        );

        const copy = getByTestId(test.element, 'food-copy');

        expect(copy).toHaveValue('carrot');
    });

    it('notices when the selected option of a select mapped via a form is removed on re-render', async () => {
        const test = await createTest(
            { food: 'carrot', diet: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="*">
                    <select name="food">
                        <option value="">choose a food</option>
                        ${data.diet === 'no-carrot' ? '' : `<option value="carrot" ${data.food === 'carrot' ? 'selected' : ''}>🥕</option>`}
                        <option value="brocolli" ${data.food === 'brocolli' ? 'selected' : ''}>🥦</option>
                    </select>
                </form>

                Diet: ${data.diet}

                <button data-action="live#$render">Reload</button>
            </div>
        `
        );

        // the server removes the selected option from the list
        test.expectsAjaxCall().serverWillChangeProps((data: any) => {
            data.diet = 'no-carrot';
        });

        getByText(test.element, 'Reload').click();
        await waitFor(() => expect(test.element).toHaveTextContent('Diet: no-carrot'));

        // nothing is selected anymore, so the next request must not send "carrot" again
        test.expectsAjaxCall().expectUpdatedData({ food: '' });

        getByText(test.element, 'Reload').click();
        await waitFor(() => expect(test.component.valueStore.get('food')).toEqual(''));
    });

    it('keeps the option set on a select mapped via a form while a request is pending', async () => {
        const test = await createTest(
            { food: 'carrot', isSaved: false },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="on(change)|*">
                    <select name="food" class="${data.isSaved ? 'is-valid' : ''}">
                        <option value="carrot" ${data.food === 'carrot' ? 'selected' : ''}>🥕</option>
                        <option value="brocolli" ${data.food === 'brocolli' ? 'selected' : ''}>🥦</option>
                    </select>
                </form>

                Food: ${data.food}
            </div>
        `
        );

        test.expectsAjaxCall()
            .expectActionCalled('save')
            .serverWillChangeProps((data: any) => {
                data.isSaved = true;
            })
            .delayResponse(20);
        const savePromise = test.component.action('save');

        const foodSelect = test.queryByNameAttribute('food') as HTMLSelectElement;
        await waitFor(() => expect(test.element).toHaveAttribute('aria-busy', 'true'));
        foodSelect.value = 'brocolli';
        foodSelect.dispatchEvent(new Event('change', { bubbles: true }));

        test.expectsAjaxCall().expectUpdatedData({ food: 'brocolli' });

        await savePromise;
        expect(foodSelect).toHaveClass('is-valid');
        expect(foodSelect).toHaveValue('brocolli');

        await waitFor(() => expect(test.element).toHaveTextContent('Food: brocolli'));
    });

    it('keeps the fields mapped via a form that changed while a request was pending', async () => {
        const test = await createTest(
            { name: '', foods: [], diet: 'none', isSaved: false },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="norender|*">
                    <input name="name" value="${data.name}" class="${data.isSaved ? 'is-valid' : ''}">
                    ${['carrot', 'brocolli', 'leek']
                        .map(
                            (food) => `<input
                                type="checkbox"
                                name="foods[]"
                                value="${food}"
                                aria-label="${food}"
                                class="${data.isSaved ? 'is-valid' : ''}"
                                ${data.foods.includes(food) ? 'checked' : ''}
                            >`
                        )
                        .join('')}
                    ${['none', 'vegan']
                        .map(
                            (diet) => `<input
                                type="radio"
                                name="diet"
                                value="${diet}"
                                aria-label="${diet}"
                                class="${data.isSaved ? 'is-valid' : ''}"
                                ${data.diet === diet ? 'checked' : ''}
                            >`
                        )
                        .join('')}
                </form>
            </div>
        `
        );

        test.expectsAjaxCall()
            .expectActionCalled('save')
            .serverWillChangeProps((data: any) => {
                data.isSaved = true;
            })
            .delayResponse(100);
        const savePromise = test.component.action('save');
        await waitFor(() => expect(test.element).toHaveAttribute('aria-busy', 'true'));

        const nameInput = test.queryByNameAttribute('name') as HTMLInputElement;
        nameInput.value = 'Ryan';
        nameInput.dispatchEvent(new Event('change', { bubbles: true }));
        await user.click(getByLabelText(test.element, 'carrot'));
        await user.click(getByLabelText(test.element, 'brocolli'));
        await user.click(getByLabelText(test.element, 'vegan'));

        await savePromise;
        expect(nameInput).toHaveClass('is-valid');
        expect(nameInput).toHaveValue('Ryan');
        expect(getByLabelText(test.element, 'carrot')).toBeChecked();
        expect(getByLabelText(test.element, 'brocolli')).toBeChecked();
        expect(getByLabelText(test.element, 'leek')).not.toBeChecked();
        expect(getByLabelText(test.element, 'vegan')).toBeChecked();
        expect(getByLabelText(test.element, 'none')).not.toBeChecked();
        expect(test.component.valueStore.getDirtyProps()).toEqual({
            name: 'Ryan',
            foods: ['carrot', 'brocolli'],
            diet: 'vegan',
        });
    });

    it('keeps what is typed after a change event while a request is pending', async () => {
        const test = await createTest(
            { name: '', isSaved: false },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="on(change)|*">
                    <input name="name" value="${data.name}" class="${data.isSaved ? 'is-valid' : ''}">
                </form>

                Name: ${data.name}
            </div>
        `
        );

        test.expectsAjaxCall()
            .expectActionCalled('save')
            .serverWillChangeProps((data: any) => {
                data.isSaved = true;
            })
            .delayResponse(50);
        const savePromise = test.component.action('save');
        await waitFor(() => expect(test.element).toHaveAttribute('aria-busy', 'true'));

        const nameInput = test.queryByNameAttribute('name') as HTMLInputElement;
        nameInput.value = 'Ry';
        nameInput.dispatchEvent(new Event('input', { bubbles: true }));
        nameInput.dispatchEvent(new Event('change', { bubbles: true }));
        nameInput.value = 'Ryan';
        nameInput.dispatchEvent(new Event('input', { bubbles: true }));

        test.expectsAjaxCall().expectUpdatedData({ name: 'Ry' });

        await savePromise;
        expect(nameInput).toHaveClass('is-valid');
        expect(nameInput).toHaveValue('Ryan');

        await waitFor(() => expect(test.element).toHaveTextContent('Name: Ry'));
        expect(nameInput).toHaveValue('Ryan');
    });

    it('takes the value the server gives to a hidden input set while a request was pending', async () => {
        const test = await createTest(
            { color: 'red' },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model="norender|*">
                    <input type="hidden" name="color" value="${data.color}">
                </form>
            </div>
        `
        );

        test.expectsAjaxCall().delayResponse(20);
        const renderPromise = test.component.render();
        test.component.set('color', 'Blue');
        await renderPromise;

        test.expectsAjaxCall()
            .expectUpdatedData({ color: 'Blue' })
            .serverWillChangeProps((data: any) => {
                data.color = 'blue';
            });
        await test.component.render();

        expect(test.queryByNameAttribute('color')).toHaveValue('blue');
    });

    it('allows model fields to be set manually and rolled into a single request', async () => {
        const test = await createTest(
            { food: '', dessert: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <!-- using "change" because it has 0 debounce, which is the more -->
                <!-- complex case for trying to get both model updates into 1 request -->
                <select data-model="on(change)|food" data-testid="food-select">
                    <option value="carrot">🥕</option>
                    <option value="brocolli">🥦</option>
                </select>

                <select data-model="on(change)|dessert" data-testid="dessert-select">
                    <option value="">choose a dessert</option>
                    <option value="carrot_cake">carrot cake</option>
                    <option value="ice_cream">ice creamoption>
                </select>

                Food: ${data.food}
                Dessert: ${data.dessert}
            </div>
        `
        );

        // just 1 request with both model changes
        test.expectsAjaxCall().expectUpdatedData({ food: 'carrot', dessert: 'carrot_cake' });

        const foodSelect = getByTestId(test.element, 'food-select');

        // when food changes, manually change the dessert
        foodSelect.addEventListener('change', () => {
            const dessertSelect = getByTestId(test.element, 'dessert-select');
            if (!(dessertSelect instanceof HTMLSelectElement)) {
                throw new Error('wrong element');
            }
            dessertSelect.value = 'carrot_cake';
            dessertSelect.dispatchEvent(new Event('change', { bubbles: true }));
        });

        await user.selectOptions(foodSelect, 'carrot');

        await waitFor(() => expect(test.element).toHaveTextContent('Food: carrot'));
        expect(test.element).toHaveTextContent('Dessert: carrot_cake');
    });

    it('sets the value of data-model elements initially and after render', async () => {
        const test = await createTest(
            { food: 'carrot', comment: 'mmmm' },
            (data: any) => `
            <div ${initComponent(data)}>
                <select data-model="food">
                    <option value="">choose a food</option>
                    <option value="carrot">🥕</option>
                    <option value="brocolli" selected>🥦</option>
                </select>

                <textarea data-model="comment"></textarea>

                Comment: ${data.comment}
            </div>
        `
        );

        const foodSelect = test.queryByDataModel('food');
        if (!(foodSelect instanceof HTMLSelectElement)) {
            throw new Error('wrong type');
        }
        expect(foodSelect.selectedOptions.length).toEqual(1);
        expect(foodSelect.selectedOptions[0].value).toEqual('carrot');

        const commentField = test.queryByDataModel('comment');
        if (!(commentField instanceof HTMLTextAreaElement)) {
            throw new Error('wrong type');
        }
        expect(commentField.value).toEqual('mmmm');

        // NOW we will re-render
        test.expectsAjaxCall()
            .expectUpdatedData({ comment: 'mmmm so good' })
            // change the data to be extra tricky
            .serverWillChangeProps((data) => {
                data.food = 'brocolli';
                data.comment = data.comment.toUpperCase();
            });

        await user.type(commentField, ' so good');
        await waitFor(() => expect(test.element).toHaveTextContent('Comment: MMMM SO GOOD'));

        expect(foodSelect.selectedOptions.length).toEqual(1);
        expect(foodSelect.selectedOptions[0].value).toEqual('brocolli');
        expect(commentField.value).toEqual('MMMM SO GOOD');
    });

    it('does not try to set the value of inputs inside a child component', async () => {
        const test = await createTest(
            { comment: 'cookie', childComment: 'mmmm', skipChild: false },
            (data: any) => `
            <div ${initComponent(data)}>
                <textarea data-model="comment" id="parent-comment"></textarea>

                <div
                    ${initComponent({ comment: data.childComment })}
                    id="the-child-id"
                    ${data.skipChild ? 'data-live-preserve' : ''}
                >
                    <textarea data-model="comment" id="child-comment"></textarea>
                </div>
            </div>
        `
        );

        const commentField = test.element.querySelector('#parent-comment');
        if (!(commentField instanceof HTMLTextAreaElement)) {
            throw new Error('wrong type');
        }
        expect(commentField.value).toEqual('cookie');

        const childCommentField = test.element.querySelector('#child-comment');
        if (!(childCommentField instanceof HTMLTextAreaElement)) {
            throw new Error('wrong type');
        }
        expect(childCommentField.value).toEqual('mmmm');

        // NOW we will re-render
        test.expectsAjaxCall()
            // change the data to be extra tricky
            .serverWillChangeProps((data) => {
                data.comment = 'i like apples';
                data.skipChild = true;
            });

        await test.component.render();

        expect(commentField.value).toEqual('i like apples');
        // child component should not have been re-rendered
        expect(childCommentField.value).toEqual('mmmm');
    });

    it('keeps the unsynced value of an input on re-render, but accepts other changes to the field', async () => {
        const test = await createTest(
            {
                comment: 'Live components',
                unmappedTextareaValue: 'no data-model',
                fieldClass: 'initial-class',
            },
            (data: any) => `
           <div ${initComponent(data)}>
               <textarea data-model="on(change)|comment" class="${data.fieldClass}"></textarea>

               <textarea class="${data.fieldClass}" data-testid="unmappedTextarea">${data.unmappedTextareaValue}</textarea>

               FieldClass: ${data.fieldClass}

              <button data-action="live#$render">Reload</button>
           </div>
       `
        );

        test.expectsAjaxCall()
            .serverWillChangeProps((data) => {
                data.fieldClass = 'changed-class';
            })
            // delay slightly so we can type in the textarea
            .delayResponse(10);

        getByText(test.element, 'Reload').click();
        const commentField = test.queryByDataModel('comment');
        if (!(commentField instanceof HTMLTextAreaElement)) {
            throw new Error('wrong type');
        }
        // mimic changing the field, but without (yet) triggering the change event
        commentField.value = `${commentField.value} ftw!`;
        commentField.dispatchEvent(new Event('input', { bubbles: true }));

        // also type into the unmapped field - but no worry about the model sync'ing this time
        await user.type(getByTestId(test.element, 'unmappedTextarea'), ' here!');

        await waitFor(() => expect(test.element).toHaveTextContent('FieldClass: changed-class'));
        // re-find in case the element itself has changed by morphdom
        const commentFieldAfterRender = test.queryByDataModel('comment');
        if (!(commentFieldAfterRender instanceof HTMLTextAreaElement)) {
            throw new Error('wrong type');
        }
        // the newly-typed characters have been kept
        expect(commentFieldAfterRender.value).toEqual('Live components ftw!');
        // double-check that the model hasn't been updated yet (else bug in test)
        expect(test.component.valueStore.get('comment')).toEqual('Live components');
        expect(commentFieldAfterRender.getAttribute('class')).toEqual('changed-class');

        const unmappedTextarea = getByTestId(test.element, 'unmappedTextarea');
        if (!(unmappedTextarea instanceof HTMLTextAreaElement)) {
            throw new Error('wrong type');
        }
        // the newly-typed characters have been kept
        expect(unmappedTextarea.value).toEqual('no data-model here!');
        expect(unmappedTextarea.getAttribute('class')).toEqual('changed-class');
    });

    it('keeps the unsynced value of a model field mapped via a form', async () => {
        const test = await createTest(
            {
                comment: 'Live components',
            },
            (data: any) => `
            <div ${initComponent(data)}>
                <form data-model>
                    <textarea name="comment" data-testid="comment">${data.comment}</textarea>
                </form>

                <input data-testid="other-input">
           </div>
       `
        );

        test.expectsAjaxCall()
            .serverWillChangeProps((data) => {
                data.comment = 'server tries to change comment, but it will be modified client side';
            })
            // delay slightly so we can type in the textarea
            .delayResponse(10);

        const renderPromise = test.component.render();
        // mimic changing the field, but without (yet) triggering the change event
        const commentField = getByTestId(test.element, 'comment');
        const inputField = getByTestId(test.element, 'other-input');
        await user.type(commentField, ' ftw!');
        // To make the test more robust, make the textarea NOT the active element.
        // The active element's value is ignored during morphing. Here, we want
        // to test that even if the morph system *does* want to update the value
        // of the textarea, the value will be kept.
        await user.type(inputField, 'making this element active');

        await renderPromise;

        expect(commentField).toHaveValue('Live components ftw!');

        // refresh again, the value should now be in sync and accept the changed
        // value from the server
        test.expectsAjaxCall()
            .expectUpdatedData({ comment: 'Live components ftw!' })
            .serverWillChangeProps((data) => {
                data.comment = 'server changed comment';
            });

        await test.component.render();

        expect(commentField).toHaveValue('server changed comment');
    });

    it('allows model fields to be manually set as long as change event is dispatched', async () => {
        const test = await createTest(
            { food: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <!-- specifically using on(input) then we will trigger a "change" event -->
                <select data-model="on(input)|food" data-testid="food-select">
                    <option value="">choose a food</option>
                    <option value="carrot">🥕</option>
                    <option value="brocolli">🥦</option>
                </select>

                Food: ${data.food}
            </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({ food: 'carrot' });

        const foodSelect = getByTestId(test.element, 'food-select');
        if (!(foodSelect instanceof HTMLSelectElement)) {
            throw new Error('wrong type');
        }

        foodSelect.value = 'carrot';
        foodSelect.dispatchEvent(new Event('change', { bubbles: true }));

        await waitFor(() => expect(test.element).toHaveTextContent('Food: carrot'));
    });

    it('keeps dirty data if an initial request fails', async () => {
        const test = await createTest(
            { food: '', rating: 0 },
            (data: any) => `
            <div ${initComponent(data)}>
                Food is: ${data.food}
                Rating is: ${data.rating}
            </div>
        `
        );

        test.expectsAjaxCall()
            .expectUpdatedData({ food: 'Popcorn' })
            // delay so we can set another prop
            .delayResponse(10)
            .serverWillReturnCustomResponse(
                500,
                `
                <html><head><title>Error!</title></head><body><h1>Now is a good time to panic!</h1></body></html>
            `
            );

        test.component.set('food', 'Popcorn');
        // start the failed request
        const promise = test.component.render();
        test.component.set('rating', 5);
        // while the request is happening, set another model
        await promise;

        // value stays & is dirty
        expect(test.component.getData('food')).toEqual('Popcorn');
        expect(test.component.valueStore.getDirtyProps()).toEqual({ food: 'Popcorn', rating: 5 });

        test.expectsAjaxCall().expectUpdatedData({ food: 'Popcorn', rating: 5 });
        await test.component.render();
        expect(test.element).toHaveTextContent('Food is: Popcorn');
        expect(test.element).toHaveTextContent('Rating is: 5');
    });

    it('does not update model if input value length is less than min_length', async () => {
        const test = await createTest(
            { username: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="min_length(3)|username" value="${data.username}" />
                Username: ${data.username}
            </div>
        `
        );

        await user.type(test.queryByDataModel('username'), 'ab');
        expect(test.component.valueStore.getOriginalProps()).toEqual({ username: '' });
    });

    it('updates model if input value length satisfies min_length', async () => {
        const test = await createTest(
            { username: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="min_length(3)|username" value="${data.username}" />
                Username: ${data.username}
            </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({ username: 'abc' });

        await user.type(test.queryByDataModel('username'), 'abc');
        await waitFor(() => expect(test.element).toHaveTextContent('Username: abc'));
    });

    it('does not update model if input value length exceeds max_length', async () => {
        const test = await createTest(
            { username: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="max_length(5)|username" value="${data.username}" />
                Username: ${data.username}
            </div>
        `
        );

        await user.type(test.queryByDataModel('username'), 'abcdef');
        expect(test.component.valueStore.getOriginalProps()).toEqual({ username: '' });
    });

    it('updates model if number input value is within min_value/max_value range', async () => {
        const test = await createTest(
            { age: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="min_value(18)|max_value(65)|age" type="number" />
                Age: ${data.age}
            </div>
        `
        );

        test.expectsAjaxCall().expectUpdatedData({ age: '30' });

        const input = test.queryByDataModel('age');
        await user.clear(input);
        await user.type(input, '30');

        await waitFor(() => expect(test.element).toHaveTextContent('Age: 30'));
    });

    it('does not update model if number input value is less than min_value', async () => {
        const test = await createTest(
            { age: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="min_value(18)|age" type="number" />
                Age: ${data.age}
            </div>
        `
        );

        const input = test.queryByDataModel('age');
        await user.clear(input);
        await user.type(input, '15');

        expect(test.component.valueStore.getOriginalProps()).toEqual({ age: '' });
    });

    it('does not update model if number input value exceeds max_value', async () => {
        const test = await createTest(
            { age: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="max_value(65)|age" type="number" />
                Age: ${data.age}
            </div>
        `
        );

        const input = test.queryByDataModel('age');
        await user.clear(input);
        await user.type(input, '70');

        expect(test.component.valueStore.getOriginalProps()).toEqual({ age: '' });
    });

    it('does not update model if value is shorter than min_length or longer than max_length', async () => {
        const test = await createTest(
            { username: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="min_length(3)|max_length(5)|username" value="${data.username}" />
                Username: ${data.username}
            </div>
        `
        );

        // too short
        await user.type(test.queryByDataModel('username'), 'ab');
        expect(test.component.valueStore.getOriginalProps()).toEqual({ username: '' });

        // too long
        await user.clear(test.queryByDataModel('username'));
        await user.type(test.queryByDataModel('username'), 'abcdef');
        expect(test.component.valueStore.getOriginalProps()).toEqual({ username: '' });

        // valid
        test.expectsAjaxCall().expectUpdatedData({ username: 'abc' });
        await user.clear(test.queryByDataModel('username'));
        await user.type(test.queryByDataModel('username'), 'abc');
        await waitFor(() => expect(test.element).toHaveTextContent('Username: abc'));
    });

    it('does not update model if number is less than min_value or greater than max_value', async () => {
        const test = await createTest(
            { age: '' },
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="min_value(18)|max_value(65)|age" type="number" />
                Age: ${data.age}
            </div>
        `
        );

        const input = test.queryByDataModel('age');

        // too low
        await user.clear(input);
        await user.type(input, '17');
        expect(test.component.valueStore.getOriginalProps()).toEqual({ age: '' });

        // too high
        await user.clear(input);
        await user.type(input, '70');
        expect(test.component.valueStore.getOriginalProps()).toEqual({ age: '' });

        // valid
        test.expectsAjaxCall().expectUpdatedData({ age: '30' });
        await user.clear(input);
        await user.type(input, '30');
        await waitFor(() => expect(test.element).toHaveTextContent('Age: 30'));
    });

    it('bypasses min_length validation and updates model when input is cleared', async () => {
        const test = await createTest(
            { username: 'starting_name' }, // Set an initial value
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="min_length(3)|username" value="${data.username}" />
                Username: ${data.username}
            </div>
        `
        );

        // 1. First, try entering an invalid value (2 characters)
        const input = test.queryByDataModel('username');
        await user.clear(input);
        await user.type(input, 'ab');

        // Model SHOULD NOT be updated, state should remain the same
        expect(test.component.valueStore.getOriginalProps()).toEqual({ username: 'starting_name' });

        // 2. Now completely clear the input
        // An empty value ('') should bypass the min_length rule and be sent to the server
        test.expectsAjaxCall().expectUpdatedData({ username: '' });

        await user.clear(input);

        // FIX: Ensure the old value is completely gone from the DOM to confirm re-render
        await waitFor(() => expect(test.element).not.toHaveTextContent('starting_name'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ username: '' });
    });

    it('bypasses min_value validation and updates model when number input is cleared', async () => {
        const test = await createTest(
            { age: '30' }, // Set a valid initial value
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="min_value(18)|age" type="number" value="${data.age}" />
                Age: ${data.age}
            </div>
        `
        );

        // 1. First, enter an invalid value (<18)
        const input = test.queryByDataModel('age');
        await user.clear(input);
        await user.type(input, '15');

        // Model SHOULD NOT be updated
        expect(test.component.valueStore.getOriginalProps()).toEqual({ age: '30' });

        // 2. Completely clear the input
        test.expectsAjaxCall().expectUpdatedData({ age: '' });

        await user.clear(input);

        // FIX: Ensure the old value '30' is no longer in the DOM
        await waitFor(() => expect(test.element).not.toHaveTextContent('Age: 30'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ age: '' });
    });

    it('bypasses max_length validation and updates model when input is cleared', async () => {
        const test = await createTest(
            { username: 'starting_name' }, // Set an initial value
            (data: any) => `
            <div ${initComponent(data)}>
                <input data-model="max_length(5)|username" value="${data.username}" />
                Username: ${data.username}
            </div>
        `
        );

        // 1. First, try entering an invalid value (6 characters)
        const input = test.queryByDataModel('username');
        await user.clear(input);
        await user.type(input, 'abcdef');

        // Model SHOULD NOT be updated, state should remain the same
        expect(test.component.valueStore.getOriginalProps()).toEqual({ username: 'starting_name' });

        // 2. Now completely clear the input
        // An empty value ('') should bypass the max_length rule and be sent to the server
        test.expectsAjaxCall().expectUpdatedData({ username: '' });

        await user.clear(input);

        // FIX: Ensure the old value is completely gone from the DOM to confirm re-render
        await waitFor(() => expect(test.element).not.toHaveTextContent('starting_name'));
        expect(test.component.valueStore.getOriginalProps()).toEqual({ username: '' });
    });
});
