import {
    elementBelongsToThisComponent,
    getModelDirectiveFromElement,
    getValueFromElement,
    setValueOnElement,
} from '../../dom_utils';
import type Component from '../index';
import type { PluginInterface } from './PluginInterface';

/**
 * Handles setting the "value" onto data-model fields automatically from the data store.
 */
export default class implements PluginInterface {
    attachToComponent(component: Component): void {
        this.synchronizeValueOfModelFields(component);
        component.on('render:finished', () => {
            this.synchronizeValueOfModelFields(component);
        });
    }

    /**
     * Sets the "value" of all model fields to the component data.
     *
     * This is called when the component initializes and after re-render.
     * Take the following element:
     *
     *      <input data-model="firstName">
     *
     * This method will set the "value" of that element to the value of
     * the "firstName" model.
     */
    private synchronizeValueOfModelFields(component: Component): void {
        const unsyncedModels = component.getUnsyncedModels();
        const values = new Map<string, any>();

        component.element.querySelectorAll('[data-model]').forEach((element: Element) => {
            if (!(element instanceof HTMLElement)) {
                throw new Error('Invalid element using data-model.');
            }

            if (element instanceof HTMLFormElement) {
                return;
            }

            if (!elementBelongsToThisComponent(element, component)) {
                return;
            }

            const modelDirective = getModelDirectiveFromElement(element);
            if (!modelDirective) {
                return;
            }

            const modelName = modelDirective.action;

            // skip any elements whose model name is currently in an unsynced state
            if (unsyncedModels.includes(modelName)) {
                return;
            }

            // reading a nested model copies it: do it once per model, not once per checkbox
            if (!values.has(modelName)) {
                values.set(modelName, component.valueStore.get(modelName));
            }
            const value = values.get(modelName);
            if (value !== undefined) {
                setValueOnElement(element, value);
            }

            // for select elements without a blank value, one might be selected automatically
            // https://github.com/symfony/ux/issues/469
            if (element instanceof HTMLSelectElement && !element.multiple) {
                component.valueStore.set(modelName, getValueFromElement(element, component.valueStore));
                values.delete(modelName);
            }
        });

        this.synchronizeValueOfSelectsMappedViaForm(component);
    }

    /**
     * Reads back the value of single selects bound by their "name" inside a
     * <form data-model>: after a re-render, the selected option may be gone
     * (or another one selected automatically), and the browser does not
     * dispatch a "change" event for that.
     *
     * https://github.com/symfony/ux/issues/3529
     */
    private synchronizeValueOfSelectsMappedViaForm(component: Component): void {
        const unsyncedModels = component.getUnsyncedModels();

        component.element
            .querySelectorAll('form[data-model] select[name]:not([data-model])')
            .forEach((element: Element) => {
                if (!(element instanceof HTMLSelectElement) || element.multiple) {
                    return;
                }

                if (!elementBelongsToThisComponent(element, component)) {
                    return;
                }

                const modelDirective = getModelDirectiveFromElement(element, false);
                if (!modelDirective) {
                    return;
                }

                const modelName = modelDirective.action;

                if (unsyncedModels.includes(modelName) || component.valueStore.get(modelName) === undefined) {
                    return;
                }

                component.valueStore.set(modelName, getValueFromElement(element, component.valueStore));
            });
    }
}
