import { Controller } from "@hotwired/stimulus";
import TomSelect from "tom-select";
const MAX_EXCLUDED_QUERY_LENGTH = 4e3;
var controller_default = class extends Controller {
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
		resetOnFocus: Boolean
	};
	tomSelect;
	mutationObserver;
	isObserving = false;
	hasLoadedChoicesPreviously = false;
	originalOptions = [];
	initialize() {
		if (!this.mutationObserver) this.mutationObserver = new MutationObserver((mutations) => {
			this.onMutations(mutations);
		});
	}
	connect() {
		this.initializeFromElement();
		this.element.addEventListener("turbo:before-morph-element", this.onBeforeMorph);
	}
	initializeFromElement() {
		if (this.selectElement) this.originalOptions = this.createOptionsDataStructure(this.selectElement);
		this.initializeTomSelect();
	}
	initializeTomSelect() {
		if (this.selectElement) this.selectElement.setAttribute("data-skip-morph", "");
		if (this.urlValue) {
			this.tomSelect = this.#createAutocompleteWithRemoteData(this.urlValue, this.hasMinCharactersValue ? this.minCharactersValue : null);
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
		this.element.removeEventListener("turbo:before-morph-element", this.onBeforeMorph);
		this.stopMutationObserver();
		this.destroyTomSelect();
	}
	destroyTomSelect() {
		if (!this.tomSelect) return;
		let currentSelectedValues = [];
		let currentHtml = "";
		if (this.selectElement) {
			currentHtml = this.selectElement.innerHTML;
			if (this.selectElement.multiple) currentSelectedValues = Array.from(this.selectElement.options).filter((option) => option.selected).map((option) => option.value);
			else currentSelectedValues = [this.selectElement.value];
		}
		this.tomSelect.destroy();
		this.tomSelect = void 0;
		if (this.selectElement) {
			this.selectElement.innerHTML = currentHtml;
			if (this.selectElement.multiple) Array.from(this.selectElement.options).forEach((option) => {
				option.selected = currentSelectedValues.includes(option.value);
			});
			else this.selectElement.value = currentSelectedValues[0];
		}
	}
	urlValueChanged() {
		this.resetTomSelect();
	}
	#getCommonConfig() {
		const plugins = {};
		const isMultiple = !this.selectElement || this.selectElement.multiple;
		const hasEmptyOption = Array.from(this.selectElement?.options ?? []).some((option) => option.value === "");
		if (!this.formElement.disabled && !isMultiple && hasEmptyOption) plugins.clear_button = { title: "" };
		if (isMultiple) plugins.remove_button = { title: "" };
		if (this.urlValue) plugins.virtual_scroll = {};
		const config = {
			render: {
				no_results: (_data, escapeData) => {
					return `<div class="no-results">${escapeData(this.noResultsFoundTextValue)}</div>`;
				},
				option_create: (data, escapeData) => {
					return `<div class="create">${escapeData(this.createOptionTextValue).replace("%placeholder%", `<strong>${escapeData(data.input)}</strong>`)}</div>`;
				}
			},
			plugins,
			onItemAdd: () => {
				this.tomSelect?.setTextboxValue("");
			},
			closeAfterSelect: true,
			onOptionAdd: (value, data) => {
				if (!this.tomSelect) return;
				let parentElement = this.tomSelect.input;
				let optgroupData = null;
				const optgroup = data[this.tomSelect.settings.optgroupField];
				if (optgroup && this.tomSelect.optgroups) {
					optgroupData = this.tomSelect.optgroups[optgroup];
					if (optgroupData) {
						const optgroupElement = parentElement.querySelector(`optgroup[label="${CSS.escape(optgroupData.label)}"]`);
						if (optgroupElement) parentElement = optgroupElement;
					}
				}
				const optionElement = document.createElement("option");
				optionElement.value = value;
				optionElement.text = data[this.tomSelect.settings.labelField];
				const optionOrder = data.$order;
				let orderedOption = null;
				for (const [, tomSelectOption] of Object.entries(this.tomSelect.options)) if (tomSelectOption.$order === optionOrder) {
					orderedOption = parentElement.querySelector(`:scope > option[value="${CSS.escape(tomSelectOption[this.tomSelect.settings.valueField])}"]`);
					break;
				}
				if (orderedOption) orderedOption.insertAdjacentElement("afterend", optionElement);
				else if (optionOrder >= 0) parentElement.append(optionElement);
				else parentElement.prepend(optionElement);
			}
		};
		if (!this.selectElement && !this.urlValue) config.shouldLoad = () => false;
		return this.#mergeConfigs(config, this.tomSelectOptionsValue);
	}
	#createAutocomplete() {
		const config = this.#mergeConfigs(this.#getCommonConfig(), { maxOptions: this.getMaxOptions() });
		return this.#createTomSelect(config);
	}
	#createAutocompleteWithHtmlContents() {
		const commonConfig = this.#getCommonConfig();
		const labelField = commonConfig.labelField ?? "text";
		const config = this.#mergeConfigs(commonConfig, {
			maxOptions: this.getMaxOptions(),
			score: (search) => {
				const scoringFunction = this.tomSelect?.getScoreFunction(search);
				return (item) => {
					return scoringFunction?.({
						...item,
						text: this.#stripTags(item[labelField])
					});
				};
			},
			render: {
				...commonConfig.render,
				item: (item) => `<div>${item[labelField]}</div>`,
				option: (item) => `<div>${item[labelField]}</div>`
			}
		});
		return this.#createTomSelect(config);
	}
	#createAutocompleteWithRemoteData(autocompleteEndpointUrl, minCharacterLength) {
		const commonConfig = this.#getCommonConfig();
		const labelField = commonConfig.labelField ?? "text";
		let loadedQuery = "";
		let hasSelectionChanged = false;
		let hasLoadedOptions = false;
		const clearRemoteOptions = (tomSelect) => {
			tomSelect.clearOptions();
			if (typeof tomSelect["clearPagination"] === "function") tomSelect["clearPagination"]();
			loadedQuery = "";
			hasSelectionChanged = false;
			hasLoadedOptions = false;
		};
		const config = this.#mergeConfigs(commonConfig, {
			firstUrl: function(query) {
				const separator = autocompleteEndpointUrl.includes("?") ? "&" : "?";
				const excluded = (this.settings.hideSelected ? this.items : []).map((value) => `&excluded[]=${encodeURIComponent(value)}`).join("");
				return `${autocompleteEndpointUrl}${separator}query=${encodeURIComponent(query)}${excluded.length <= MAX_EXCLUDED_QUERY_LENGTH ? excluded : ""}`;
			},
			load: function(query, callback) {
				const url = this.getUrl(query);
				fetch(url).then((response) => response.json()).then((json) => {
					this.setNextUrl(query, json.next_page);
					loadedQuery = query;
					hasLoadedOptions = true;
					callback(json.results.options || json.results, json.results.optgroups || []);
				}).catch(() => callback([], []));
			},
			shouldLoad: (query) => {
				if (null !== minCharacterLength) return query.length >= minCharacterLength;
				if (this.hasLoadedChoicesPreviously) return true;
				if (query.length > 0) this.hasLoadedChoicesPreviously = true;
				return query.length >= 3;
			},
			optgroupField: "group_by",
			...this.hasMaxOptionsValue ? { maxOptions: this.maxOptionsValue } : {},
			score: (_search) => (_item) => 1,
			render: {
				option: (item, escape) => `<div>${this.optionsAsHtmlValue ? item[labelField] : escape(item[labelField])}</div>`,
				item: (item, escape) => `<div>${this.optionsAsHtmlValue ? item[labelField] : escape(item[labelField])}</div>`,
				loading_more: (_data, escapeData) => {
					return `<div class="loading-more-results">${escapeData(this.loadingMoreTextValue)}</div>`;
				},
				no_more_results: (_data, escapeData) => {
					return `<div class="no-more-results">${escapeData(this.noMoreResultsTextValue)}</div>`;
				},
				no_results: (_data, escapeData) => {
					return `<div class="no-results">${escapeData(this.noResultsFoundTextValue)}</div>`;
				},
				option_create: (data, escapeData) => {
					return `<div class="create">${escapeData(this.createOptionTextValue).replace("%placeholder%", `<strong>${escapeData(data.input)}</strong>`)}</div>`;
				}
			},
			onFocus: () => {
				if (this.resetOnFocusValue && this.tomSelect) {
					if (this.tomSelect.control_input.value.trim() === "") {
						clearRemoteOptions(this.tomSelect);
						this.tomSelect.load("");
					}
				}
			},
			onDropdownOpen: () => {
				if (!this.tomSelect) return;
				const query = this.tomSelect.inputValue();
				if (!(hasSelectionChanged && hasLoadedOptions) && !(loadedQuery !== "" && query === "")) return;
				clearRemoteOptions(this.tomSelect);
				if (query === "" && null === minCharacterLength || this.tomSelect.settings.shouldLoad.call(this.tomSelect, query)) this.tomSelect.load(query);
			},
			preload: this.preload
		});
		const tomSelect = this.#createTomSelect(config);
		if (tomSelect.settings.hideSelected) {
			tomSelect.on("item_add", () => {
				hasSelectionChanged = true;
			});
			tomSelect.on("item_remove", () => {
				hasSelectionChanged = true;
			});
		}
		return tomSelect;
	}
	getMaxOptions() {
		if (this.hasMaxOptionsValue) return this.maxOptionsValue;
		return this.selectElement ? this.selectElement.options.length : 50;
	}
	#stripTags(string) {
		return string.replace(/(<([^>]+)>)/gi, "");
	}
	#mergeConfigs(config1, config2) {
		return {
			...config1,
			...config2,
			plugins: this.#normalizePlugins({
				...this.#normalizePluginsToHash(config1.plugins || {}),
				...this.#normalizePluginsToHash(config2.plugins || {})
			})
		};
	}
	#normalizePluginsToHash = (plugins) => {
		if (Array.isArray(plugins)) return plugins.reduce((acc, plugin) => {
			if (typeof plugin === "string") acc[plugin] = {};
			if (typeof plugin === "object" && plugin.name) acc[plugin.name] = plugin.options || {};
			return acc;
		}, {});
		return plugins;
	};
	#normalizePlugins(plugins) {
		return Object.entries(plugins).reduce((acc, [pluginName, pluginOptions]) => {
			if (pluginOptions !== false) acc[pluginName] = pluginOptions;
			return acc;
		}, {});
	}
	get selectElement() {
		if (!(this.element instanceof HTMLSelectElement)) return null;
		return this.element;
	}
	get formElement() {
		if (!(this.element instanceof HTMLInputElement) && !(this.element instanceof HTMLSelectElement)) throw new Error("Autocomplete Stimulus controller can only be used on an <input> or <select>.");
		return this.element;
	}
	#createTomSelect(options) {
		const preConnectPayload = { options };
		this.dispatchEvent("pre-connect", preConnectPayload);
		const tomSelect = new TomSelect(this.formElement, options);
		tomSelect.wrapper.id = `${this.element.id}-ts-wrapper`;
		if (!tomSelect.wrapper.contains(tomSelect.dropdown)) tomSelect.dropdown.id = `${this.element.id}-ts-dropdown-wrapper`;
		const connectPayload = {
			tomSelect,
			options
		};
		this.dispatchEvent("connect", connectPayload);
		return tomSelect;
	}
	dispatchEvent(name, payload) {
		this.dispatch(name, {
			detail: payload,
			prefix: "autocomplete"
		});
	}
	get preload() {
		if (!this.hasPreloadValue) return "focus";
		if (this.preloadValue === "false") return false;
		if (this.preloadValue === "true") return true;
		return this.preloadValue;
	}
	onBeforeMorph = (event) => {
		const { detail } = event;
		if (event.target !== this.element || !detail?.newElement || event.defaultPrevented || !this.tomSelect) return;
		const previous = this.tomSelect;
		const document = this.element.ownerDocument;
		const wasObserving = this.isObserving;
		const wasFocused = document.activeElement === previous.control_input;
		const query = previous.control_input.value;
		const wasOpen = previous.isOpen;
		const url = this.urlValue;
		this.stopMutationObserver();
		queueMicrotask(() => {
			if (!this.element.isConnected || this.tomSelect !== previous) return;
			if (event.defaultPrevented) {
				if (wasObserving) this.startMutationObserver();
				return;
			}
			const tabindex = this.element.getAttribute("tabindex");
			this.destroyTomSelect();
			if (tabindex === null) this.element.removeAttribute("tabindex");
			else this.element.setAttribute("tabindex", tabindex);
			this.initializeFromElement();
			const { activeElement } = document;
			if (wasFocused && (activeElement === document.body || activeElement === this.element) && this.tomSelect && this.tomSelect.settings.mode === previous.settings.mode && this.urlValue === url && !this.formElement.disabled) {
				this.tomSelect.focus();
				this.tomSelect.setTextboxValue(query);
				if (query && this.tomSelect.settings.shouldLoad.call(this.tomSelect, query)) this.tomSelect.load(query);
				this.tomSelect.refreshOptions(wasOpen);
			}
		});
	};
	resetTomSelect() {
		if (this.tomSelect) {
			this.dispatchEvent("before-reset", { tomSelect: this.tomSelect });
			this.stopMutationObserver();
			const currentHtml = this.element.innerHTML;
			const currentValue = this.tomSelect.getValue();
			this.tomSelect.destroy();
			this.element.innerHTML = currentHtml;
			this.initializeTomSelect();
			this.tomSelect.setValue(currentValue);
		}
	}
	changeTomSelectDisabledState(isDisabled) {
		if (!this.tomSelect) return;
		this.stopMutationObserver();
		if (isDisabled) this.tomSelect.disable();
		else this.tomSelect.enable();
		this.startMutationObserver();
	}
	startMutationObserver() {
		if (!this.isObserving && this.mutationObserver) {
			this.mutationObserver.observe(this.element, {
				childList: true,
				subtree: true,
				attributes: true,
				characterData: true,
				attributeOldValue: true
			});
			this.isObserving = true;
		}
	}
	stopMutationObserver() {
		if (this.isObserving && this.mutationObserver) {
			this.mutationObserver.disconnect();
			this.isObserving = false;
		}
	}
	onMutations(mutations) {
		let changeDisabledState = false;
		let requireReset = false;
		mutations.forEach((mutation) => {
			switch (mutation.type) {
				case "attributes":
					if (mutation.target === this.element && mutation.attributeName === "disabled") {
						changeDisabledState = true;
						break;
					}
					if (mutation.target === this.element && mutation.attributeName === "multiple") {
						if (this.element.hasAttribute("multiple") !== (mutation.oldValue === "multiple")) requireReset = true;
						break;
					}
			}
		});
		const newOptions = this.selectElement ? this.createOptionsDataStructure(this.selectElement) : [];
		if (!this.areOptionsEquivalent(newOptions) || requireReset) {
			this.originalOptions = newOptions;
			this.resetTomSelect();
		}
		if (changeDisabledState) this.changeTomSelectDisabledState(this.formElement.disabled);
	}
	createOptionsDataStructure(selectElement) {
		return Array.from(selectElement.options).map((option) => {
			return {
				value: option.value,
				text: option.text
			};
		});
	}
	areOptionsEquivalent(newOptions) {
		const filteredOriginalOptions = this.originalOptions.filter((option) => option.value !== "");
		const filteredNewOptions = newOptions.filter((option) => option.value !== "");
		const originalPlaceholderOption = this.originalOptions.find((option) => option.value === "");
		const newPlaceholderOption = newOptions.find((option) => option.value === "");
		if (originalPlaceholderOption && newPlaceholderOption && originalPlaceholderOption.text !== newPlaceholderOption.text) return false;
		if (filteredOriginalOptions.length !== filteredNewOptions.length) return false;
		const normalizeOption = (option) => `${option.value}-${option.text}`;
		const originalOptionsSet = new Set(filteredOriginalOptions.map(normalizeOption));
		const newOptionsSet = new Set(filteredNewOptions.map(normalizeOption));
		return originalOptionsSet.size === newOptionsSet.size && [...originalOptionsSet].every((option) => newOptionsSet.has(option));
	}
};
export { controller_default as default };
