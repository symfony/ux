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

        this.restoreDirtyValuesOfFieldsMappedViaForm(component);
        this.synchronizeValueOfSelectsMappedViaForm(component);
    }

    /**
     * Restores the fields bound by their "name" inside a <form data-model> whose model was set while the request was pending.
     *
     * The response was rendered without these values, so the morph may have reverted the fields.
     */
    private restoreDirtyValuesOfFieldsMappedViaForm(component: Component): void {
        const dirtyProps = component.valueStore.getDirtyProps();
        if (Object.keys(dirtyProps).length === 0) {
            return;
        }

        const unsyncedModels = component.getUnsyncedModels();

        component.element
            .querySelectorAll<HTMLElement>(
                // setting the value of a hidden input changes its attribute, which would count as an external change
                'form[data-model] :is(input:not([type="hidden"]), select, textarea)[name]:not([data-model])'
            )
            .forEach((element) => {
                if (!elementBelongsToThisComponent(element, component)) {
                    return;
                }

                const modelName = getModelDirectiveFromElement(element, false)?.action;
                if (!modelName || !(modelName in dirtyProps) || unsyncedModels.includes(modelName)) {
                    return;
                }

                setValueOnElement(element, dirtyProps[modelName]);
            });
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
