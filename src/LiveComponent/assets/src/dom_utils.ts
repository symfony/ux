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
export function getValueFromElement(
    element: HTMLElement,
    valueStore: ValueStore
): string | Array<string | number> | null | boolean {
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
            if (Object(value) === value) {
                const checkboxValue = element.value;
                const values = Array.isArray(value) ? value : Object.values(value);
                // Because of Numeric/String mis-casting,
                // we want the "includes" to be "fuzzy".
                // biome-ignore lint/suspicious/noDoubleEquals: need fuzzy matching
                element.checked = values.some((val) => val == checkboxValue);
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
        const values = Object(value) === value ? Object.values(value) : [value];
        const arrayWrappedValue = values.map((value) => {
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

export function getModelDirectiveFromElement(element: HTMLElement, throwOnMissing = true): null | Directive {
    const ownDirective = getAllModelDirectiveFromElements(element)[0];
    if (ownDirective && ownDirective.action !== '*') {
        return ownDirective;
    }

    // live requests accept the form token rendered by the server, but reject a generated one once its cookie is removed
    if (element.getAttribute('name') && !(element instanceof HTMLFormElement) && !isCsrfTokenElement(element)) {
        const formElement = element.closest('form');
        // require a <form data-model="*"> around elements in order to
        // activate automatic "data binding" via the "name" attribute
        if (formElement && 'model' in formElement.dataset) {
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

    // a wildcard names no model by itself
    if (!throwOnMissing || ownDirective) {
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

const getMultipleCheckboxValue = (
    element: HTMLInputElement,
    currentValues: Array<string | number>
): Array<string | number> => {
    const finalValues = [...currentValues];
    const value = inputValue(element);
    // loose comparison: the model may hold integers, see setValueOnElement()
    const index = currentValues.findIndex((currentValue) => currentValue == value);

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

/**
 * Checks whether the given element is a CSRF field handled by the "csrf-protection" script of the StimulusBundle recipe.
 */
export function isCsrfTokenElement(element: Element): element is HTMLInputElement {
    return element.matches('input[data-controller~="csrf-protection"], input[name="_csrf_token"]');
}
