import type Component from './Component';
import type ValueStore from './Component/ValueStore';
import { type Directive, parseDirectives } from './Directive/directives_parser';
import { normalizeModelName } from './string_utils';
import getElementAsTagText from './Util/getElementAsTagText';

/**
 * Return the "value" of any given element.
 *
 * This takes into account that the element may be a "multiple"
 * value input, like an <input type="checkbox"> where there are multiple
 * elements. In those cases, it will return the "full", final value
 * for the model, which includes previously-selected values.
 */
export function getValueFromElement(element: HTMLElement, valueStore: ValueStore): string | string[] | null | boolean {
    if (element instanceof HTMLInputElement) {
        if (element.type === 'checkbox') {
            const modelNameData = getModelDirectiveFromElement(element, false);
            if (modelNameData !== null) {
                // if there's a model - try to determine if it's an array
                const modelValue = valueStore.get(modelNameData.action);
                if (Array.isArray(modelValue)) {
                    return getMultipleCheckboxValue(element, modelValue);
                }
                if (Object(modelValue) === modelValue) {
                    // we might get objects of values from forms, like {'1': 'foo', '2': 'bar'}
                    // this occurs in symfony forms with expanded ChoiceType when first checked options get unchecked
                    return getMultipleCheckboxValue(element, Object.values(modelValue));
                }
            }

            // read the attribute directly to avoid the default "on" value
            if (element.hasAttribute('value')) {
                // if the checkbox has a value="", then the unchecked value is null
                return element.checked ? element.getAttribute('value') : null;
            }

            return element.checked;
        }

        return inputValue(element);
    }

    if (element instanceof HTMLSelectElement) {
        if (element.multiple) {
            // Select elements with `multiple` option require mapping chosen options to their values
            return Array.from(element.selectedOptions).map((el) => el.value);
        }

        return element.value;
    }

    // element is some other element
    if (element.hasAttribute('data-value')) {
        return element.dataset.value;
    }

    // e.g. a textarea
    if ('value' in element) {
        // the "as" is a cheap way to hint to TypeScript that the value property exists
        return (element as HTMLInputElement).value;
    }

    if (element.hasAttribute('value')) {
        return element.getAttribute('value');
    }

    return null;
}

/**
 * Adapted from https://github.com/livewire/livewire
 */
export function setValueOnElement(element: HTMLElement, value: any): void {
    if (element instanceof HTMLInputElement) {
        if (element.type === 'file') {
            return;
        }

        if (element.type === 'radio') {
            // biome-ignore lint/suspicious/noDoubleEquals: need fuzzy matching
            element.checked = element.value == value;

            return;
        }

        if (element.type === 'checkbox') {
            if (Array.isArray(value)) {
                const checkboxValue = element.value;
                // Because of Numeric/String mis-casting,
                // we want the "includes" to be "fuzzy".
                // biome-ignore lint/suspicious/noDoubleEquals: need fuzzy matching
                element.checked = value.some((val) => val == checkboxValue);
            } else if (element.hasAttribute('value')) {
                // if the checkbox has a value="", then check if it matches
                // biome-ignore lint/suspicious/noDoubleEquals: need fuzzy matching
                element.checked = element.value == value;
            } else {
                // no value, treat it like a boolean
                element.checked = value;
            }
            return;
        }
    }

    if (element instanceof HTMLSelectElement) {
        const arrayWrappedValue = [].concat(value).map((value) => {
            return `${value}`;
        });

        Array.from(element.options).forEach((option) => {
            option.selected = arrayWrappedValue.includes(option.value);
        });

        return;
    }

    value = value === undefined ? '' : value;

    // silencing the typescript warning
    (element as HTMLInputElement).value = value;
}

/**
 * Fetches *all* "data-model" directives for a given element.
 *
 * @param element
 */
export function getAllModelDirectiveFromElements(element: HTMLElement): Directive[] {
    if (!element.dataset.model) {
        return [];
    }

    const directives = parseDirectives(element.dataset.model);

    directives.forEach((directive) => {
        if (directive.args.length > 0) {
            throw new Error(
                `The data-model="${element.dataset.model}" format is invalid: it does not support passing arguments to the model.`
            );
        }

        directive.action = normalizeModelName(directive.action);
    });

    return directives;
}

function isCsrfProtectionInput(element: HTMLElement): boolean {
    if (!(element instanceof HTMLInputElement) || element.type !== 'hidden') {
        return false;
    }

    const controllers = (element.getAttribute('data-controller') || '').split(/\s+/);
    const name = element.getAttribute('name') || '';

    return (
        controllers.includes('csrf-protection') ||
        name === '_token' ||
        name === '_csrf_token' ||
        /(?:^|\[)_token\]$/.test(name)
    );
}

export function getModelDirectiveFromElement(element: HTMLElement, throwOnMissing = true): null | Directive {
    const dataModelDirectives = getAllModelDirectiveFromElements(element);
    if (dataModelDirectives.length > 0) {
        const directive = dataModelDirectives[0];
        if (directive.action !== '*') {
            return directive;
        }

        if (isCsrfProtectionInput(element)) {
            return null;
        }

        // A wildcard is a delegation mechanism: it means that the model name
        // must be inferred from the element's name. On a form, it activates
        // automatic binding for the form's fields, but the form itself is not
        // a concrete model.
        if (!(element instanceof HTMLFormElement) && element.getAttribute('name')) {
            directive.action = normalizeModelName(element.getAttribute('name') as string);

            return directive;
        }

        if (!throwOnMissing) {
            return null;
        }

        throw new Error(
            `The wildcard model on "${getElementAsTagText(
                element
            )}" cannot be used directly: use it on a form to bind its fields, or add a "name" attribute to the element.`
        );
    }

    if (element.getAttribute('name')) {
        const formElement = element.closest('form');
        // require a <form data-model="*"> around elements in order to
        // activate automatic "data binding" via the "name" attribute
        if (formElement && 'model' in formElement.dataset) {
            if (isCsrfProtectionInput(element)) {
                return null;
            }

            const directives = parseDirectives(formElement.dataset.model || '*');
            const directive = directives[0];

            if (directive.args.length > 0) {
                throw new Error(
                    `The data-model="${formElement.dataset.model}" format is invalid: it does not support passing arguments to the model.`
                );
            }

            // use the actual field's name as the "action"
            directive.action = normalizeModelName(element.getAttribute('name') as string);

            return directive;
        }
    }

    if (!throwOnMissing) {
        return null;
    }

    throw new Error(
        `Cannot determine the model name for "${getElementAsTagText(
            element
        )}": the element must either have a "data-model" (or "name" attribute living inside a <form data-model="*">).`
    );
}

/**
 * Does the given element "belong" to the given component.
 *
 * To "belong" the element needs to:
 *      A) Live inside the component element (of course)
 *      B) NOT also live inside a child component
 */
export function elementBelongsToThisComponent(element: Element, component: Component): boolean {
    if (component.element === element) {
        return true;
    }

    if (!component.element.contains(element)) {
        return false;
    }

    const closestLiveComponent = element.closest('[data-controller~="live"]');

    return closestLiveComponent === component.element;
}

export function cloneHTMLElement(element: HTMLElement): HTMLElement {
    const newElement = element.cloneNode(true);
    if (!(newElement instanceof HTMLElement)) {
        throw new Error('Could not clone element');
    }

    return newElement;
}

// https://stackoverflow.com/questions/494143/creating-a-new-dom-element-from-an-html-string-using-built-in-dom-methods-or-pro#answer-35385518
export function htmlToElement(html: string): HTMLElement {
    const template = document.createElement('template');
    html = html.trim();
    template.innerHTML = html;

    if (template.content.childElementCount > 1) {
        throw new Error(
            `Component HTML contains ${template.content.childElementCount} elements, but only 1 root element is allowed.`
        );
    }

    const child = template.content.firstElementChild;
    if (!child) {
        throw new Error('Child not found');
    }

    // enforcing this for type simplicity: in practice, this is only use for HTMLElements
    if (!(child instanceof HTMLElement)) {
        throw new Error(`Created element is not an HTMLElement: ${html.trim()}`);
    }

    return child;
}

const getMultipleCheckboxValue = (element: HTMLInputElement, currentValues: Array<string>): Array<string> => {
    const finalValues = [...currentValues];
    const value = inputValue(element);
    const index = currentValues.indexOf(value);

    if (element.checked) {
        // Add value to an array if it's not in it already
        if (index === -1) {
            finalValues.push(value);
        }

        return finalValues;
    }

    // Remove value from an array
    if (index > -1) {
        finalValues.splice(index, 1);
    }

    return finalValues;
};

const inputValue = (element: HTMLInputElement): string =>
    element.dataset.value ? element.dataset.value : element.value;

/**
 * Checks whether the given element is a textual input (input[type=text/email/...]).
 */
export function isTextualInputElement(el: HTMLElement): el is HTMLInputElement {
    return el instanceof HTMLInputElement && ['text', 'email', 'password', 'search', 'tel', 'url'].includes(el.type);
}

/**
 * Checks whether the given element is a textarea.
 */
export function isTextareaElement(el: HTMLElement): el is HTMLTextAreaElement {
    return el instanceof HTMLTextAreaElement;
}

/**
 * Checks whether the given element is a numerical input (input[type=number] or input[type=range]).
 */
export function isNumericalInputElement(element: Element): element is HTMLInputElement {
    return element instanceof HTMLInputElement && ['number', 'range'].includes(element.type);
}
