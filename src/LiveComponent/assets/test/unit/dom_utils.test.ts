import { describe, expect, it, vi } from 'vitest';
import Backend from '../../src/Backend/Backend';
import Component from '../../src/Component';
import ValueStore from '../../src/Component/ValueStore';
import {
    cloneHTMLElement,
    elementBelongsToThisComponent,
    getModelDirectiveFromElement,
    getValueFromElement,
    htmlToElement,
    isCsrfTokenElement,
    isNumericalInputElement,
    isTextareaElement,
    isTextualInputElement,
    setValueOnElement,
} from '../../src/dom_utils';
import { noopElementDriver } from '../tools';

const createStore = (props: any = {}): ValueStore => new ValueStore(props);

describe('getValueFromElement', () => {
    it('Correctly adds data from valued checked checkbox', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = true;
        input.dataset.model = 'foo';
        input.value = 'the_checkbox_value';

        expect(getValueFromElement(input, createStore())).toEqual('the_checkbox_value');

        expect(getValueFromElement(input, createStore({ foo: [] }))).toEqual(['the_checkbox_value']);

        expect(getValueFromElement(input, createStore({ foo: ['bar'] }))).toEqual(['bar', 'the_checkbox_value']);

        expect(getValueFromElement(input, createStore({ foo: { '1': 'bar' } }))).toEqual(['bar', 'the_checkbox_value']);
    });

    it('Correctly removes data from valued unchecked checkbox', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = false;
        input.dataset.model = 'foo';
        input.value = 'the_checkbox_value';

        expect(getValueFromElement(input, createStore())).toEqual(null);
        expect(getValueFromElement(input, createStore({ foo: ['the_checkbox_value'] }))).toEqual([]);
        // unchecked value already was not in store
        expect(getValueFromElement(input, createStore({ foo: ['bar'] }))).toEqual(['bar']);
        expect(getValueFromElement(input, createStore({ foo: ['bar', 'the_checkbox_value'] }))).toEqual(['bar']);
        expect(getValueFromElement(input, createStore({ foo: { '1': 'bar', '2': 'the_checkbox_value' } }))).toEqual([
            'bar',
        ]);
    });

    it('Correctly handles boolean checkbox', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = true;
        input.dataset.model = 'foo';

        expect(getValueFromElement(input, createStore())).toEqual(true);

        input.checked = false;

        expect(getValueFromElement(input, createStore())).toEqual(false);
    });

    it('Correctly returns for non-model checkboxes', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = true;
        input.value = 'the_checkbox_value';

        expect(getValueFromElement(input, createStore())).toEqual('the_checkbox_value');

        input.checked = false;
        expect(getValueFromElement(input, createStore())).toEqual(null);
    });

    it('Correctly sets data from select multiple', () => {
        const select = document.createElement('select');
        select.multiple = true;

        const fooOption = document.createElement('option');
        fooOption.value = 'foo';
        select.add(fooOption);
        const barOption = document.createElement('option');
        barOption.value = 'bar';
        select.add(barOption);

        // nothing selected
        expect(getValueFromElement(select, createStore())).toEqual([]);

        fooOption.selected = true;
        expect(getValueFromElement(select, createStore())).toEqual(['foo']);

        barOption.selected = true;
        expect(getValueFromElement(select, createStore())).toEqual(['foo', 'bar']);
    });

    it('Grabs data-value attribute for other elements', () => {
        const div = document.createElement('div');
        div.dataset.value = 'the_value';

        expect(getValueFromElement(div, createStore())).toEqual('the_value');
    });

    it('Grabs value attribute for other elements', () => {
        const div = document.createElement('div');
        div.setAttribute('value', 'the_value_from_attribute');

        expect(getValueFromElement(div, createStore())).toEqual('the_value_from_attribute');
    });

    it('Returns empty string for data-value=""', () => {
        const btn = document.createElement('button');
        // simulate the attribute explicitly present but empty
        btn.dataset.value = '';
        // also set a value on the button to ensure data-value takes precedence
        btn.value = 'should_not_be_used';
        expect(getValueFromElement(btn, createStore())).toBe('');
    });

    it('Returns "0" for data-value="0" (falsy but valid)', () => {
        const el = document.createElement('div');
        el.dataset.value = '0';
        expect(getValueFromElement(el, createStore())).toBe('0');
    });

    it('Prefers data-value over value attribute when both are present', () => {
        const el = document.createElement('div');
        el.dataset.value = 'from_data_value';
        el.setAttribute('value', 'from_value_attribute');
        expect(getValueFromElement(el, createStore())).toBe('from_data_value');
    });

    it('Falls back to value attribute when data-value is absent', () => {
        const el = document.createElement('div');
        el.setAttribute('value', '');
        // No data-value set
        expect(getValueFromElement(el, createStore())).toBe('');
    });

    it('Returns null when neither data-value nor value attribute nor value property is present', () => {
        const el = document.createElement('div');
        expect(getValueFromElement(el, createStore())).toBe(null);
    });
});

describe('setValueOnElement', () => {
    it('Checks checkbox with scalar value', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.value = 'the_checkbox_value';

        setValueOnElement(input, 'the_checkbox_value');
        expect(input.checked).toBeTruthy();
    });

    it('Checks checkbox with array value', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.value = 'the_checkbox_value';

        setValueOnElement(input, ['dinosaur', 'the_checkbox_value']);
        expect(input.checked).toBeTruthy();
    });

    it('Checks and unchecks checkbox with object value', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.value = 'the_checkbox_value';

        setValueOnElement(input, { '1': 'dinosaur', '2': 'the_checkbox_value' });
        expect(input.checked).toBe(true);

        setValueOnElement(input, { '1': 'other_value', '2': 'foo' });
        expect(input.checked).toBe(false);

        setValueOnElement(input, {});
        expect(input.checked).toBe(false);
    });

    it('Checks checkbox with object containing numeric IDs', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.value = '3';

        setValueOnElement(input, { '1': 2, '2': 3 });
        expect(input.checked).toBe(true);
    });

    it('Reads the checkbox value once when matching numeric IDs', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.value = '3';
        const readValue = vi.spyOn(input, 'value', 'get');

        setValueOnElement(input, [1, 2, 3]);

        expect(input.checked).toBe(true);
        expect(readValue).toHaveBeenCalledTimes(1);
    });

    it('Unchecks checkbox with scalar value', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = true;
        input.value = 'the_checkbox_value';

        setValueOnElement(input, 'other_value');
        expect(input.checked).toBeFalsy();
    });

    it('Unchecks checkbox with array value', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = true;
        input.value = 'the_checkbox_value';

        setValueOnElement(input, ['other_value', 'foo']);
        expect(input.checked).toBeFalsy();
    });

    it('Checks checkbox with boolean value', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = false;

        setValueOnElement(input, true);
        expect(input.checked).toBeTruthy();
    });

    it('Unchecks checkbox with boolean value', () => {
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.checked = true;

        setValueOnElement(input, false);
        expect(input.checked).toBeFalsy();
    });

    it('Sets data onto select multiple', () => {
        const select = document.createElement('select');
        select.multiple = true;

        const fooOption = document.createElement('option');
        fooOption.value = 'foo';
        select.add(fooOption);
        const barOption = document.createElement('option');
        barOption.value = 'bar';
        select.add(barOption);

        setValueOnElement(select, ['not matching']);
        expect(fooOption.selected).toBeFalsy();
        expect(barOption.selected).toBeFalsy();

        setValueOnElement(select, ['bar']);
        expect(fooOption.selected).toBeFalsy();
        expect(barOption.selected).toBeTruthy();

        setValueOnElement(select, ['bar', 'foo']);
        expect(fooOption.selected).toBeTruthy();
        expect(barOption.selected).toBeTruthy();

        setValueOnElement(select, ['foo']);
        expect(fooOption.selected).toBeTruthy();
        expect(barOption.selected).toBeFalsy();
    });

    it('Sets data onto select multiple with object value', () => {
        const select = document.createElement('select');
        select.multiple = true;

        const fooOption = document.createElement('option');
        fooOption.value = 'foo';
        select.add(fooOption);
        const barOption = document.createElement('option');
        barOption.value = 'bar';
        select.add(barOption);

        setValueOnElement(select, { '1': 'bar' });
        expect(fooOption.selected).toBe(false);
        expect(barOption.selected).toBe(true);

        setValueOnElement(select, { '1': 'bar', '2': 'foo' });
        expect(fooOption.selected).toBe(true);
        expect(barOption.selected).toBe(true);

        setValueOnElement(select, {});
        expect(fooOption.selected).toBe(false);
        expect(barOption.selected).toBe(false);
    });

    it('Sets value on other elements', () => {
        const input = document.createElement('input');
        input.value = 'some thing else';

        setValueOnElement(input, 'new value');

        expect(input.value).toEqual('new value');
    });
});

describe('getModelDirectiveFromInput', () => {
    it('reads data-model correctly', () => {
        const element = htmlToElement('<input data-model="firstName">');

        const directive = getModelDirectiveFromElement(element);
        expect(directive).not.toBeNull();
        expect(directive?.action).toBe('firstName');
    });

    it('reads data-model normalized name', () => {
        const element = htmlToElement('<input data-model="user[firstName]">');

        const directive = getModelDirectiveFromElement(element);
        expect(directive).not.toBeNull();
        expect(directive?.action).toBe('user.firstName');
    });

    it('reads name attribute if form[data-model] is present', () => {
        const formElement = htmlToElement('<form data-model="*"></form>');
        const element = htmlToElement('<input name="user[firstName]">');
        formElement.appendChild(element);

        const directive = getModelDirectiveFromElement(element);
        expect(directive).not.toBeNull();
        expect(directive?.action).toBe('user.firstName');
    });

    it('reads the name attribute of a field with a wildcard data-model', () => {
        const formElement = htmlToElement('<form data-model="on(change)|*"></form>');
        const element = htmlToElement('<input data-model="*" name="user[firstName]">');
        formElement.appendChild(element);

        const directive = getModelDirectiveFromElement(element);

        expect(directive?.action).toBe('user.firstName');
    });

    it.each(['<form name="user" data-model="norender|*"></form>', '<div data-model="*"></div>'])(
        'finds no model on %s',
        (html) => {
            const element = htmlToElement(html);

            const directive = getModelDirectiveFromElement(element);

            expect(directive).toBeNull();
        }
    );

    it('does NOT reads name attribute if form[data-model] is NOT present', () => {
        const formElement = htmlToElement('<form></form>');
        const element = htmlToElement('<input name="user[firstName]">');
        formElement.appendChild(element);

        const directive = getModelDirectiveFromElement(element, false);
        expect(directive).toBeNull();
    });

    it('throws error if no data-model found', () => {
        const element = htmlToElement('<input>');

        expect(() => {
            getModelDirectiveFromElement(element);
        }).toThrow('Cannot determine the model name');
    });
});

describe('elementBelongsToThisComponent', () => {
    const createComponent = (html: string) => {
        const component = new Component(
            htmlToElement(html),
            'some-component',
            {},
            [],
            null,
            new Backend(''),
            new noopElementDriver()
        );
        component.connect();

        return component;
    };

    it('returns false if element lives outside of controller', () => {
        const targetElement = htmlToElement('<input name="user[firstName]">');
        const component = createComponent('<div></div>');

        expect(elementBelongsToThisComponent(targetElement, component)).toBeFalsy();
    });

    it('returns true if element lives inside of a div', () => {
        const targetElement = htmlToElement('<input name="user[firstName]"/>');
        const component = createComponent('<div></div>');
        component.element.appendChild(targetElement);

        expect(elementBelongsToThisComponent(targetElement, component)).toBeFalsy();
    });

    it('returns true if element lives inside of live controller', () => {
        const targetElement = htmlToElement('<input name="user[firstName]"/>');
        const component = createComponent('<div data-controller="live" data-live-name-value="parentLabel"></div>');
        component.element.appendChild(targetElement);

        expect(elementBelongsToThisComponent(targetElement, component)).toBeTruthy();
    });

    it('returns false if element lives inside of child controller', () => {
        const targetElement = htmlToElement('<input name="user[firstName]">');
        const childComponent = createComponent('<div class="child"></div>');
        childComponent.element.appendChild(targetElement);

        const component = createComponent('<div class="parent"></div>');
        component.element.appendChild(childComponent.element);

        expect(elementBelongsToThisComponent(targetElement, component)).toBeFalsy();
    });

    it('returns false if element *is* a child controller element', () => {
        const childComponent = createComponent('<div class="child"></div>');

        const component = createComponent('<div class="parent"></div>');
        component.element.appendChild(childComponent.element);

        expect(elementBelongsToThisComponent(childComponent.element, component)).toBeFalsy();
    });
});

describe('htmlToElement', () => {
    it('allows to clone HTMLElement', () => {
        const element = htmlToElement('<div class="foo">bar</div>');
        expect(element).toBeInstanceOf(HTMLElement);
        expect(element.outerHTML).toEqual('<div class="foo">bar</div>');
    });
});

describe('cloneHTMLElement', () => {
    it('allows to clone HTMLElement', () => {
        const element = htmlToElement('<div class="foo"></div>');
        const clone = cloneHTMLElement(element);

        expect(clone.outerHTML).toEqual('<div class="foo"></div>');
    });
});

describe('isTextualInputElement', () => {
    describe.each([
        ['text', true],
        ['email', true],
        ['password', true],
        ['search', true],
        ['tel', true],
        ['url', true],
        ['number', false],
        ['range', false],
        ['file', false],
        ['date', false],
        ['checkbox', false],
        ['radio', false],
        ['submit', false],
        ['reset', false],
        ['color', false],
        ['datetime-local', false],
        ['hidden', false],
        ['image', false],
        ['month', false],
        ['time', false],
        ['week', false],
    ])('input[type="%s"] should return %s', (type, expected) => {
        it(`returns ${expected}`, () => {
            const input = document.createElement('input');
            if (typeof type === 'string') {
                input.type = type;
            }
            expect(isTextualInputElement(input)).toBe(expected);
        });
    });

    it('returns false for <textarea>', () => {
        const textarea = document.createElement('textarea');
        expect(isTextualInputElement(textarea)).toBe(false);
    });

    it('returns false for non-input elements', () => {
        const div = document.createElement('div');
        expect(isTextualInputElement(div)).toBe(false);
    });
});

describe('isTextareaElement', () => {
    it('returns true for <textarea>', () => {
        const textarea = document.createElement('textarea');
        expect(isTextareaElement(textarea)).toBe(true);
    });

    it('returns false for <input>', () => {
        const input = document.createElement('input');
        input.type = 'text';
        expect(isTextareaElement(input)).toBe(false);
    });

    it('returns false for other elements', () => {
        const span = document.createElement('span');
        expect(isTextareaElement(span)).toBe(false);
    });
});

describe('isNumericalInputElement', () => {
    describe.each([
        ['number', true],
        ['range', true],
        ['text', false],
        ['email', false],
        ['checkbox', false],
        ['submit', false],
    ])('input[type="%s"] should return %s', (type, expected) => {
        it(`returns ${expected}`, () => {
            const input = document.createElement('input');
            if (typeof type === 'string') {
                input.type = type;
            }
            expect(isNumericalInputElement(input)).toBe(expected);
        });
    });

    it('returns false for non-input elements', () => {
        const div = document.createElement('div');
        expect(isNumericalInputElement(div)).toBe(false);

        const textarea = document.createElement('textarea');
        expect(isNumericalInputElement(textarea)).toBe(false);
    });
});

describe('isCsrfTokenElement', () => {
    it.each([
        ['<input type="hidden" name="form[_token]" data-controller="csrf-protection">', true],
        ['<input type="hidden" name="_csrf_token">', true],
        ['<input type="hidden" name="form[_token]">', false],
        ['<input type="hidden" name="form[name]" data-controller="autocomplete">', false],
        ['<div data-controller="csrf-protection"></div>', false],
    ])('%s returns %s', (html, expected) => {
        const element = htmlToElement(html);

        const result = isCsrfTokenElement(element);

        expect(result).toBe(expected);
    });
});
