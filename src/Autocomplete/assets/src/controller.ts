import { Controller } from '@hotwired/stimulus';
import TomSelect from 'tom-select';
import type { TPluginHash } from 'tom-select/dist/types/contrib/microplugin';
import type {
    RecursivePartial,
    TomLoadCallback,
    TomOption,
    TomSettings,
    TomTemplates,
} from 'tom-select/dist/types/types';
import type { escape_html } from 'tom-select/dist/types/utils';

export interface AutocompletePreConnectOptions {
    options: any;
}
export interface AutocompleteConnectOptions {
    tomSelect: TomSelect;
    options: any;
}
interface OptionDataStructure {
    value: string;
    text: string;
}

// Keeps the URL under the 8 KB limit of common web servers, together with the other query parameters
const MAX_EXCLUDED_QUERY_LENGTH = 4000;

export default class extends Controller {
    static values = {
        url: String,
        optionsAsHtml: Boolean,
        loadingMoreText: String,
        noResultsFoundText: String,
        noMoreResultsText: String,
        createOptionText: String,
        minCharacters: Number,
        maxOptions: Number,
        tomSelectOptions: Object,
        preload: String,
        resetOnFocus: Boolean,
    };

    declare readonly urlValue: string;
    declare readonly optionsAsHtmlValue: boolean;
    declare readonly loadingMoreTextValue: string;
    declare readonly noMoreResultsTextValue: string;
    declare readonly noResultsFoundTextValue: string;
    declare readonly createOptionTextValue: string;
    declare readonly minCharactersValue: number;
    declare readonly maxOptionsValue: number;
    declare readonly hasMaxOptionsValue: boolean;
    declare readonly hasMinCharactersValue: boolean;
    declare readonly tomSelectOptionsValue: object;
    declare readonly hasPreloadValue: boolean;
    declare readonly preloadValue: string;
    declare readonly resetOnFocusValue: boolean;
    tomSelect: TomSelect | undefined;

    private mutationObserver: MutationObserver;
    private isObserving = false;
    private hasLoadedChoicesPreviously = false;
    private originalOptions: Array<OptionDataStructure> = [];

    initialize() {
        if (!this.mutationObserver) {
            this.mutationObserver = new MutationObserver((mutations: MutationRecord[]) => {
                this.onMutations(mutations);
            });
        }
    }

    connect() {
        this.initializeFromElement();
        this.element.addEventListener('turbo:before-morph-element', this.onBeforeMorph);
    }

    private initializeFromElement(): void {
        if (this.selectElement) {
            this.originalOptions = this.createOptionsDataStructure(this.selectElement);
        }

        this.initializeTomSelect();
    }

    initializeTomSelect() {
        // live components support: morphing the options causes issues, due
        // to the fact that TomSelect reorders the options when you select them
        if (this.selectElement) {
            this.selectElement.setAttribute('data-skip-morph', '');
        }

        if (this.urlValue) {
            this.tomSelect = this.#createAutocompleteWithRemoteData(
                this.urlValue,
                this.hasMinCharactersValue ? this.minCharactersValue : null
            );

            return;
        }

        if (this.optionsAsHtmlValue) {
            this.tomSelect = this.#createAutocompleteWithHtmlContents();

            return;
        }

        this.tomSelect = this.#createAutocomplete();
        this.startMutationObserver();
    }

    disconnect() {
        this.element.removeEventListener('turbo:before-morph-element', this.onBeforeMorph);
        this.stopMutationObserver();
        this.destroyTomSelect();
    }

    private destroyTomSelect(): void {
        if (!this.tomSelect) {
            return;
        }

        // TomSelect.destroy() resets the element to its original HTML. This
        // causes the selected value to be lost. We store it.
        let currentSelectedValues: string[] = [];
        let currentHtml = '';
        if (this.selectElement) {
            currentHtml = this.selectElement.innerHTML;
            if (this.selectElement.multiple) {
                // For multiple selects, store the array of selected values
                currentSelectedValues = Array.from(this.selectElement.options)
                    .filter((option) => option.selected)
                    .map((option) => option.value);
            } else {
                // For single select, store the single value
                currentSelectedValues = [this.selectElement.value];
            }
        }

        this.tomSelect.destroy();
        this.tomSelect = undefined;

        if (this.selectElement) {
            this.selectElement.innerHTML = currentHtml;
            if (this.selectElement.multiple) {
                // Restore selections for multiple selects
                Array.from(this.selectElement.options).forEach((option) => {
                    option.selected = currentSelectedValues.includes(option.value);
                });
            } else {
                // Restore selection for single select
                this.selectElement.value = currentSelectedValues[0];
            }
        }
    }

    urlValueChanged() {
        this.resetTomSelect();
    }

    #getCommonConfig(): Partial<TomSettings> {
        const plugins: TPluginHash = {};

        // multiple values excepted if this is NOT A select (i.e. input) or a multiple select
        const isMultiple = !this.selectElement || this.selectElement.multiple;
        const hasEmptyOption = Array.from(this.selectElement?.options ?? []).some((option) => option.value === '');
        if (!this.formElement.disabled && !isMultiple && hasEmptyOption) {
            plugins.clear_button = { title: '' };
        }

        if (isMultiple) {
            plugins.remove_button = { title: '' };
        }

        if (this.urlValue) {
            plugins.virtual_scroll = {};
        }

        const render: Partial<TomTemplates> = {
            no_results: (_data: TomOption, escapeData: typeof escape_html): string => {
                return `<div class="no-results">${escapeData(this.noResultsFoundTextValue)}</div>`;
            },
            option_create: (data: TomOption, escapeData: typeof escape_html): string => {
                return `<div class="create">${escapeData(this.createOptionTextValue).replace('%placeholder%', `<strong>${escapeData(data.input)}</strong>`)}</div>`;
            },
        };

        const config: RecursivePartial<TomSettings> = {
            render,
            plugins,
            // clear the text input after selecting a value
            onItemAdd: () => {
                this.tomSelect?.setTextboxValue('');
            },
            closeAfterSelect: true,
            // fix positioning (in the dropdown) of options added through addOption()
            onOptionAdd: (value: string, data: { [key: string]: any }) => {
                if (!this.tomSelect) {
                    return;
                }

                let parentElement = this.tomSelect.input as Element;
                let optgroupData = null;

                const optgroup = data[this.tomSelect.settings.optgroupField];
                if (optgroup && this.tomSelect.optgroups) {
                    optgroupData = this.tomSelect.optgroups[optgroup];
                    if (optgroupData) {
                        const optgroupElement = parentElement.querySelector(
                            `optgroup[label="${CSS.escape(optgroupData.label)}"]`
                        );
                        if (optgroupElement) {
                            parentElement = optgroupElement;
                        }
                    }
                }

                const optionElement = document.createElement('option');
                optionElement.value = value;
                optionElement.text = data[this.tomSelect.settings.labelField];

                const optionOrder = data.$order;
                let orderedOption = null;

                for (const [, tomSelectOption] of Object.entries(this.tomSelect.options)) {
                    if (tomSelectOption.$order === optionOrder) {
                        orderedOption = parentElement.querySelector(
                            `:scope > option[value="${CSS.escape(tomSelectOption[this.tomSelect.settings.valueField])}"]`
                        );

                        break;
                    }
                }

                if (orderedOption) {
                    orderedOption.insertAdjacentElement('afterend', optionElement);
                } else if (optionOrder >= 0) {
                    parentElement.append(optionElement);
                } else {
                    parentElement.prepend(optionElement);
                }
            },
        };

        // for non-autocompleting input elements, avoid the "No results" message that always shows
        if (!this.selectElement && !this.urlValue) {
            config.shouldLoad = () => false;
        }

        return this.#mergeConfigs(config, this.tomSelectOptionsValue);
    }

    #createAutocomplete(): TomSelect {
        const config = this.#mergeConfigs(this.#getCommonConfig(), {
            maxOptions: this.getMaxOptions(),
        });

        return this.#createTomSelect(config);
    }

    #createAutocompleteWithHtmlContents(): TomSelect {
        const commonConfig = this.#getCommonConfig();
        const labelField = commonConfig.labelField ?? 'text';

        const config = this.#mergeConfigs(commonConfig, {
            maxOptions: this.getMaxOptions(),
            score: (search: string) => {
                const scoringFunction = this.tomSelect?.getScoreFunction(search);
                return (item: any) => {
                    // strip HTML tags from each option's searchable text
                    return scoringFunction?.({ ...item, text: this.#stripTags(item[labelField]) });
                };
            },
            render: {
                ...commonConfig.render,
                item: (item: any) => `<div>${item[labelField]}</div>`,
                option: (item: any) => `<div>${item[labelField]}</div>`,
            },
        });

        return this.#createTomSelect(config);
    }

    #createAutocompleteWithRemoteData(autocompleteEndpointUrl: string, minCharacterLength: number | null): TomSelect {
        const commonConfig = this.#getCommonConfig();
        const labelField = commonConfig.labelField ?? 'text';
        let loadedQuery = '';
        let hasSelectionChanged = false;
        let hasLoadedOptions = false;
        const clearRemoteOptions = (tomSelect: TomSelect): void => {
            tomSelect.clearOptions();
            // Defined by the virtual_scroll plugin
            if (typeof tomSelect['clearPagination'] === 'function') {
                tomSelect['clearPagination']();
            }
            loadedQuery = '';
            hasSelectionChanged = false;
            hasLoadedOptions = false;
        };

        const config: RecursivePartial<TomSettings> = this.#mergeConfigs(commonConfig, {
            // use 'function' to access the TomSelect instance, also available while it is
            // being constructed (e.g. when preloading), unlike this.tomSelect
            firstUrl: function (this: TomSelect, query: string) {
                const separator = autocompleteEndpointUrl.includes('?') ? '&' : '?';
                // TomSelect hides the selected options: exclude them server-side too, so that
                // they are not paginated (the next pages URL keep the same excluded values)
                const excludedValues = this.settings.hideSelected ? this.items : [];
                const excluded = excludedValues.map((value) => `&excluded[]=${encodeURIComponent(value)}`).join('');

                return `${autocompleteEndpointUrl}${separator}query=${encodeURIComponent(query)}${excluded.length <= MAX_EXCLUDED_QUERY_LENGTH ? excluded : ''}`;
            },
            // VERY IMPORTANT: use 'function (query, callback) { ... }' instead of the
            // '(query, callback) => { ... }' syntax because, otherwise,
            // the 'this.XXX' calls inside this method fail
            load: function (query: string, callback: TomLoadCallback) {
                const url = this.getUrl(query);
                fetch(url)
                    .then((response) => response.json())
                    // important: next_url must be set before invoking callback()
                    .then((json) => {
                        this.setNextUrl(query, json.next_page);
                        loadedQuery = query;
                        hasLoadedOptions = true;
                        callback(json.results.options || json.results, json.results.optgroups || []);
                    })
                    .catch(() => callback([], []));
            },
            shouldLoad: (query: string) => {
                // if min length is specified, always use it
                if (null !== minCharacterLength) {
                    return query.length >= minCharacterLength;
                }

                // otherwise, default to 3, but always load after the first request
                // this gives nice behavior when the user deletes characters and
                // goes below the minimum length, it will still load fresh choices

                if (this.hasLoadedChoicesPreviously) {
                    return true;
                }

                // mark that the choices have loaded (but avoid initial load)
                if (query.length > 0) {
                    this.hasLoadedChoicesPreviously = true;
                }

                return query.length >= 3;
            },
            optgroupField: 'group_by',
            // omitted when unset, so TomSelect's own default applies and `tom_select_options` still wins
            ...(this.hasMaxOptionsValue ? { maxOptions: this.maxOptionsValue } : {}),
            // avoid extra filtering after results are returned
            score: (_search: string) => (_item: any) => 1,
            render: {
                option: (item: any, escape: typeof escape_html) =>
                    `<div>${this.optionsAsHtmlValue ? item[labelField] : escape(item[labelField])}</div>`,
                item: (item: any, escape: typeof escape_html) =>
                    `<div>${this.optionsAsHtmlValue ? item[labelField] : escape(item[labelField])}</div>`,
                loading_more: (_data: TomOption, escapeData: typeof escape_html): string => {
                    return `<div class="loading-more-results">${escapeData(this.loadingMoreTextValue)}</div>`;
                },
                no_more_results: (_data: TomOption, escapeData: typeof escape_html): string => {
                    return `<div class="no-more-results">${escapeData(this.noMoreResultsTextValue)}</div>`;
                },
                no_results: (_data: TomOption, escapeData: typeof escape_html): string => {
                    return `<div class="no-results">${escapeData(this.noResultsFoundTextValue)}</div>`;
                },
                option_create: (data: TomOption, escapeData: typeof escape_html): string => {
                    return `<div class="create">${escapeData(this.createOptionTextValue).replace('%placeholder%', `<strong>${escapeData(data.input)}</strong>`)}</div>`;
                },
            },
            onFocus: () => {
                if (this.resetOnFocusValue && this.tomSelect) {
                    const query = this.tomSelect.control_input.value.trim();
                    if (query === '') {
                        clearRemoteOptions(this.tomSelect);
                        this.tomSelect.load('');
                    }
                }
            },
            // selecting an option or closing the dropdown empties the input without loading its options,
            // and the loaded options were fetched with the previous selection excluded
            onDropdownOpen: () => {
                if (!this.tomSelect) {
                    return;
                }

                const query = this.tomSelect.inputValue();
                const isStaleSelection = hasSelectionChanged && hasLoadedOptions;
                const isStaleQuery = loadedQuery !== '' && query === '';

                if (!isStaleSelection && !isStaleQuery) {
                    return;
                }

                clearRemoteOptions(this.tomSelect);
                // the default shouldLoad() rejects short queries until the user typed one, but options were already loaded here
                if (
                    (query === '' && null === minCharacterLength) ||
                    this.tomSelect.settings.shouldLoad.call(this.tomSelect, query)
                ) {
                    this.tomSelect.load(query);
                }
            },
            preload: this.preload,
        });

        const tomSelect = this.#createTomSelect(config);

        if (tomSelect.settings.hideSelected) {
            tomSelect.on('item_add', () => {
                hasSelectionChanged = true;
            });
            tomSelect.on('item_remove', () => {
                hasSelectionChanged = true;
            });
        }

        return tomSelect;
    }

    private getMaxOptions(): number {
        if (this.hasMaxOptionsValue) {
            return this.maxOptionsValue;
        }

        return this.selectElement ? this.selectElement.options.length : 50;
    }

    #stripTags(string: string): string {
        return string.replace(/(<([^>]+)>)/gi, '');
    }

    #mergeConfigs(config1: any, config2: any): any {
        return {
            ...config1,
            ...config2,
            // Plugins from both configs should be merged together.
            plugins: this.#normalizePlugins({
                ...this.#normalizePluginsToHash(config1.plugins || {}),
                ...this.#normalizePluginsToHash(config2.plugins || {}),
            }),
        };
    }

    /**
     * Normalizes the plugins to a hash, so that we can merge them easily.
     */
    #normalizePluginsToHash = (plugins: TomSettings['plugins']): TPluginHash => {
        if (Array.isArray(plugins)) {
            return plugins.reduce((acc, plugin) => {
                if (typeof plugin === 'string') {
                    acc[plugin] = {};
                }

                if (typeof plugin === 'object' && plugin.name) {
                    acc[plugin.name] = plugin.options || {};
                }

                return acc;
            }, {} as TPluginHash);
        }

        return plugins;
    };

    #normalizePlugins(plugins: TPluginHash): TPluginHash {
        return Object.entries(plugins).reduce((acc, [pluginName, pluginOptions]) => {
            if (pluginOptions !== false) {
                acc[pluginName] = pluginOptions;
            }

            return acc;
        }, {} as TPluginHash);
    }

    /**
     * Returns the element, but only if it's a select element.
     */
    get selectElement(): HTMLSelectElement | null {
        if (!(this.element instanceof HTMLSelectElement)) {
            return null;
        }

        return this.element;
    }

    /**
     * Getter to help typing.
     */
    get formElement(): HTMLInputElement | HTMLSelectElement {
        if (!(this.element instanceof HTMLInputElement) && !(this.element instanceof HTMLSelectElement)) {
            throw new Error('Autocomplete Stimulus controller can only be used on an <input> or <select>.');
        }

        return this.element;
    }

    #createTomSelect(options: RecursivePartial<TomSettings>): TomSelect {
        const preConnectPayload: AutocompletePreConnectOptions = { options };
        this.dispatchEvent('pre-connect', preConnectPayload);
        const tomSelect = new TomSelect(this.formElement, options);
        // Keep Turbo from matching generated widget nodes to server-rendered siblings.
        tomSelect.wrapper.id = `${this.element.id}-ts-wrapper`;
        if (!tomSelect.wrapper.contains(tomSelect.dropdown)) {
            tomSelect.dropdown.id = `${this.element.id}-ts-dropdown-wrapper`;
        }
        const connectPayload: AutocompleteConnectOptions = { tomSelect, options };
        this.dispatchEvent('connect', connectPayload);

        return tomSelect;
    }

    private dispatchEvent(name: string, payload: any): void {
        this.dispatch(name, { detail: payload, prefix: 'autocomplete' });
    }

    get preload() {
        if (!this.hasPreloadValue) {
            return 'focus';
        }

        if (this.preloadValue === 'false') {
            return false;
        }

        if (this.preloadValue === 'true') {
            return true;
        }

        return this.preloadValue;
    }

    private onBeforeMorph = (event: Event): void => {
        const { detail } = event as CustomEvent<{ newElement?: Element }>;
        if (event.target !== this.element || !detail?.newElement || event.defaultPrevented || !this.tomSelect) {
            return;
        }

        const previous = this.tomSelect;
        const document = this.element.ownerDocument;
        const wasObserving = this.isObserving;
        const wasFocused = document.activeElement === previous.control_input;
        const query = previous.control_input.value;
        const wasOpen = previous.isOpen;
        const url = this.urlValue;
        this.stopMutationObserver();

        queueMicrotask(() => {
            if (!this.element.isConnected || this.tomSelect !== previous) {
                return;
            }

            if (event.defaultPrevented) {
                if (wasObserving) {
                    this.startMutationObserver();
                }

                return;
            }

            // TomSelect's destroy restores its initial tabindex. Keep the morphed one.
            const tabindex = this.element.getAttribute('tabindex');
            this.destroyTomSelect();
            if (tabindex === null) {
                this.element.removeAttribute('tabindex');
            } else {
                this.element.setAttribute('tabindex', tabindex);
            }
            this.initializeFromElement();

            const { activeElement } = document;
            if (
                wasFocused &&
                (activeElement === document.body || activeElement === this.element) &&
                this.tomSelect &&
                this.tomSelect.settings.mode === previous.settings.mode &&
                this.urlValue === url &&
                !this.formElement.disabled
            ) {
                this.tomSelect.focus();
                this.tomSelect.setTextboxValue(query);
                if (query && this.tomSelect.settings.shouldLoad.call(this.tomSelect, query)) {
                    this.tomSelect.load(query);
                }
                this.tomSelect.refreshOptions(wasOpen);
            }
        });
    };

    private resetTomSelect(): void {
        if (this.tomSelect) {
            this.dispatchEvent('before-reset', { tomSelect: this.tomSelect });
            this.stopMutationObserver();

            // Grab the current HTML then restore it after destroying TomSelect
            // This is needed because TomSelect's destroy revert the element to
            // its original HTML.
            const currentHtml = this.element.innerHTML;
            const currentValue: any = this.tomSelect.getValue();
            this.tomSelect.destroy();
            this.element.innerHTML = currentHtml;
            this.initializeTomSelect();
            this.tomSelect.setValue(currentValue);
        }
    }

    private changeTomSelectDisabledState(isDisabled: boolean): void {
        if (!this.tomSelect) {
            return;
        }

        this.stopMutationObserver();
        if (isDisabled) {
            this.tomSelect.disable();
        } else {
            this.tomSelect.enable();
        }
        this.startMutationObserver();
    }

    private startMutationObserver(): void {
        if (!this.isObserving && this.mutationObserver) {
            this.mutationObserver.observe(this.element, {
                childList: true,
                subtree: true,
                attributes: true,
                characterData: true,
                attributeOldValue: true,
            });
            this.isObserving = true;
        }
    }

    private stopMutationObserver(): void {
        if (this.isObserving && this.mutationObserver) {
            this.mutationObserver.disconnect();
            this.isObserving = false;
        }
    }

    private onMutations(mutations: MutationRecord[]): void {
        let changeDisabledState = false;
        let requireReset = false;

        mutations.forEach((mutation) => {
            switch (mutation.type) {
                case 'attributes':
                    if (mutation.target === this.element && mutation.attributeName === 'disabled') {
                        changeDisabledState = true;

                        break;
                    }

                    if (mutation.target === this.element && mutation.attributeName === 'multiple') {
                        const isNowMultiple = this.element.hasAttribute('multiple');
                        const wasMultiple = mutation.oldValue === 'multiple';
                        if (isNowMultiple !== wasMultiple) {
                            requireReset = true;
                        }

                        break;
                    }

                    break;
            }
        });

        const newOptions = this.selectElement ? this.createOptionsDataStructure(this.selectElement) : [];
        const areOptionsEquivalent = this.areOptionsEquivalent(newOptions);
        if (!areOptionsEquivalent || requireReset) {
            this.originalOptions = newOptions;
            this.resetTomSelect();
        }

        if (changeDisabledState) {
            this.changeTomSelectDisabledState(this.formElement.disabled);
        }
    }

    private createOptionsDataStructure(selectElement: HTMLSelectElement): Array<OptionDataStructure> {
        return Array.from(selectElement.options).map((option) => {
            return {
                value: option.value,
                text: option.text,
            };
        });
    }

    private areOptionsEquivalent(newOptions: Array<OptionDataStructure>): boolean {
        // remove the empty option, which is added by TomSelect so may be missing from new options
        const filteredOriginalOptions = this.originalOptions.filter((option) => option.value !== '');
        const filteredNewOptions = newOptions.filter((option) => option.value !== '');

        const originalPlaceholderOption = this.originalOptions.find((option) => option.value === '');
        const newPlaceholderOption = newOptions.find((option) => option.value === '');

        if (
            originalPlaceholderOption &&
            newPlaceholderOption &&
            originalPlaceholderOption.text !== newPlaceholderOption.text
        ) {
            return false;
        }

        if (filteredOriginalOptions.length !== filteredNewOptions.length) {
            return false;
        }

        const normalizeOption = (option: OptionDataStructure) => `${option.value}-${option.text}`;
        const originalOptionsSet = new Set(filteredOriginalOptions.map(normalizeOption));
        const newOptionsSet = new Set(filteredNewOptions.map(normalizeOption));

        return (
            originalOptionsSet.size === newOptionsSet.size &&
            [...originalOptionsSet].every((option) => newOptionsSet.has(option))
        );
    }
}
