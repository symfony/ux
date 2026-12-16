const defaultActionDescriptorFilters = {
	stop({ event, value }) {
		if (value) event.stopPropagation();
		return true;
	},
	prevent({ event, value }) {
		if (value) event.preventDefault();
		return true;
	},
	self({ event, value, element }) {
		if (value) return element === event.target;
		else return true;
	}
};
const nativeActionDescriptors = [
	"capture",
	"once",
	"passive"
];
const keyboardEventNames = [
	"keydown",
	"keyup",
	"keypress"
];
const descriptorPattern = /^(?:(?:([^.]+?)\+)?(.+?)(?:\.(.+?))?(?:@(window|document))?->)?(.+?)(?:#([^:]+?))(?::(.+))?$/;
function parseActionDescriptorString(descriptorString) {
	const matches = descriptorString.trim().match(descriptorPattern) || [];
	let eventName = matches[2];
	let keyFilter = matches[3];
	if (keyFilter && !keyboardEventNames.includes(eventName)) {
		eventName += `.${keyFilter}`;
		keyFilter = "";
	}
	return {
		eventTarget: parseEventTarget(matches[4]),
		eventName,
		eventOptions: matches[7] ? parseEventOptions(matches[7]) : {},
		identifier: matches[5],
		methodName: matches[6],
		keyFilter: matches[1] || keyFilter
	};
}
function parseEventTarget(eventTargetName) {
	if (eventTargetName == "window") return window;
	else if (eventTargetName == "document") return document;
}
function parseEventOptions(eventOptions) {
	return eventOptions.split(":").reduce((options, token) => Object.assign(options, { [token.replace(/^!/, "")]: !/^!/.test(token) }), {});
}
function stringifyEventTarget(eventTarget) {
	if (eventTarget == window) return "window";
	else if (eventTarget == document) return "document";
}
function camelize(value) {
	return value.replace(/(?:[_-])([a-z0-9])/g, (_, char) => char.toUpperCase());
}
function namespaceCamelize(value) {
	return camelize(value.replace(/--/g, "-").replace(/__/g, "_"));
}
function capitalize(value) {
	return value.charAt(0).toUpperCase() + value.slice(1);
}
function dasherize(value) {
	return value.replace(/([A-Z])/g, (_, char) => `-${char.toLowerCase()}`);
}
function tokenize(value) {
	return value.match(/[^\s]+/g) || [];
}
function isSomething(object) {
	return object !== null && object !== void 0;
}
function hasProperty(object, property) {
	return Object.prototype.hasOwnProperty.call(object, property);
}
function hasElementChildren(element) {
	return !!Reflect.get(Element.prototype, "firstElementChild", element);
}
function isElementNode(node) {
	try {
		return Reflect.get(Node.prototype, "nodeType", node) == Node.ELEMENT_NODE;
	} catch {
		return false;
	}
}
const allModifiers = [
	"meta",
	"ctrl",
	"alt",
	"shift"
];
var Action = class {
	static forToken(token, schema) {
		return new this(token.element, token.index, parseActionDescriptorString(token.content), schema);
	}
	constructor(element, index, descriptor, schema) {
		this.element = element;
		this.index = index;
		this.eventTarget = descriptor.eventTarget || element;
		this.eventName = descriptor.eventName || getDefaultEventNameForElement(element) || error("missing event name");
		this.eventOptions = descriptor.eventOptions || {};
		this.identifier = descriptor.identifier || error("missing identifier");
		this.methodName = descriptor.methodName || error("missing method name");
		this.keyFilter = descriptor.keyFilter || "";
		this.schema = schema;
	}
	toString() {
		const eventFilter = this.keyFilter ? `.${this.keyFilter}` : "";
		const eventTarget = this.eventTargetName ? `@${this.eventTargetName}` : "";
		return `${this.eventName}${eventFilter}${eventTarget}->${this.identifier}#${this.methodName}`;
	}
	shouldIgnoreKeyboardEvent(event) {
		if (!this.keyFilter) return false;
		if (!(event instanceof KeyboardEvent)) return true;
		const filters = this.keyFilter.split("+");
		if (this.keyFilterDissatisfied(event, filters)) return true;
		const standardFilter = filters.filter((key) => !allModifiers.includes(key))[0];
		if (!standardFilter) return false;
		if (!hasProperty(this.keyMappings, standardFilter)) error(`contains unknown key filter: ${this.keyFilter}`);
		const mappedKey = this.keyMappings[standardFilter].toLowerCase();
		const eventKey = event.key.toLowerCase();
		if (mappedKey === eventKey) return false;
		if (!matchesPhysicalLetter(event, mappedKey)) return true;
		return Object.getOwnPropertyNames(this.keyMappings).some((filter) => {
			const value = this.keyMappings[filter];
			return typeof value === "string" && value.toLowerCase() === eventKey;
		});
	}
	shouldIgnoreMouseEvent(event) {
		if (!this.keyFilter) return false;
		const filters = [this.keyFilter];
		if (this.keyFilterDissatisfied(event, filters)) return true;
		return false;
	}
	get params() {
		const params = {};
		const pattern = new RegExp(`^data-${this.identifier}-(.+)-param$`, "i");
		for (const { name, value } of Array.from(this.element.attributes)) {
			const match = name.match(pattern);
			const key = match && match[1];
			if (key) params[camelize(key)] = typecast(value);
		}
		return params;
	}
	get eventTargetName() {
		return stringifyEventTarget(this.eventTarget);
	}
	get keyMappings() {
		return this.schema.keyMappings;
	}
	keyFilterDissatisfied(event, filters) {
		const [meta, ctrl, alt, shift] = allModifiers.map((modifier) => filters.includes(modifier));
		return event.metaKey !== meta || event.ctrlKey !== ctrl || event.altKey !== alt || event.shiftKey !== shift;
	}
};
const defaultEventNames = {
	a: () => "click",
	button: () => "click",
	form: () => "submit",
	details: () => "toggle",
	input: (e) => e.getAttribute("type") == "submit" ? "click" : "input",
	select: () => "change",
	textarea: () => "input"
};
function getDefaultEventNameForElement(element) {
	const tagName = element.tagName.toLowerCase();
	if (tagName in defaultEventNames) return defaultEventNames[tagName](element);
}
function error(message) {
	throw new Error(message);
}
function typecast(value) {
	try {
		return JSON.parse(value);
	} catch (o_O) {
		return value;
	}
}
let nonLatinLetter;
function matchesPhysicalLetter(event, mappedKey) {
	if (!/^[a-z]$/.test(mappedKey) || event.code !== `Key${mappedKey.toUpperCase()}` || event.isComposing || event.keyCode === 229 || event.altKey || event.getModifierState("AltGraph")) return false;
	if (nonLatinLetter === void 0) try {
		nonLatinLetter = /* @__PURE__ */ new RegExp("^(?![\\p{Script=Latin}\\p{Script=Common}\\p{Script=Inherited}])\\p{Letter}$", "u");
	} catch {
		nonLatinLetter = null;
	}
	return nonLatinLetter?.test(event.key) ?? false;
}
function promiseForResult(result) {
	if (result != null && (typeof result == "object" || typeof result == "function")) return Promise.resolve(result);
}
var Binding = class {
	constructor(context, action) {
		this.context = context;
		this.action = action;
	}
	get index() {
		return this.action.index;
	}
	get eventTarget() {
		return this.action.eventTarget;
	}
	get eventOptions() {
		return this.action.eventOptions;
	}
	get identifier() {
		return this.context.identifier;
	}
	handleEvent(event) {
		const actionEvent = this.prepareActionEvent(event);
		if (this.willBeInvokedByEvent(event) && this.applyEventModifiers(actionEvent)) this.invokeWithEvent(actionEvent);
	}
	get eventName() {
		return this.action.eventName;
	}
	get method() {
		const { controller, methodName } = this;
		const method = controller[methodName];
		if (typeof method == "function") return method;
		if (!(methodName in controller)) {
			const handler = controller.actionHandlerMissing;
			if (typeof handler == "function") return function(event) {
				return handler.call(this, methodName, event);
			};
		}
		throw new Error(`Action "${this.action}" references undefined method "${methodName}"`);
	}
	applyEventModifiers(event) {
		const { element } = this.action;
		const { actionDescriptorFilters } = this.context.application;
		const { controller } = this.context;
		let passes = true;
		for (const [name, value] of Object.entries(this.eventOptions)) if (name in actionDescriptorFilters) {
			const filter = actionDescriptorFilters[name];
			passes = passes && filter({
				name,
				value,
				event,
				element,
				controller
			});
		} else continue;
		return passes;
	}
	prepareActionEvent(event) {
		return Object.assign(event, { params: this.action.params });
	}
	invokeWithEvent(event) {
		const { target, currentTarget } = event;
		try {
			promiseForResult(this.method.call(this.controller, event))?.catch((error) => this.handleActionError(error, event));
			this.context.logDebugActivity(this.methodName, {
				event,
				target,
				currentTarget,
				action: this.methodName
			});
		} catch (error) {
			this.handleActionError(error, event);
		}
	}
	handleActionError(error, event) {
		const { identifier, controller, element, index } = this;
		const detail = {
			identifier,
			controller,
			element,
			index,
			event
		};
		this.context.handleError(error, `invoking action "${this.action}"`, detail);
	}
	willBeInvokedByEvent(event) {
		const eventTarget = event.target;
		if ((event instanceof KeyboardEvent || keyboardEventNames.includes(event.type)) && this.action.shouldIgnoreKeyboardEvent(event)) return false;
		if (event instanceof MouseEvent && this.action.shouldIgnoreMouseEvent(event)) return false;
		if (this.element === eventTarget) return true;
		else if (isElement(eventTarget) && Node.prototype.contains.call(this.element, eventTarget)) return this.scope.containsElement(eventTarget);
		else return this.scope.containsElement(this.action.element);
	}
	get controller() {
		return this.context.controller;
	}
	get methodName() {
		return this.action.methodName;
	}
	get element() {
		return this.scope.element;
	}
	get scope() {
		return this.context.scope;
	}
};
function isElement(target) {
	if (target instanceof Element) return true;
	try {
		return target !== null && "nodeType" in target && Object.getOwnPropertyDescriptor(Node.prototype, "nodeType")?.get?.call(target) === Node.ELEMENT_NODE;
	} catch {
		return false;
	}
}
let pendingDispatch;
function dispatchWithBindings(element, event, bindings) {
	const previous = pendingDispatch;
	pendingDispatch = {
		event,
		bindings
	};
	try {
		element.dispatchEvent(event);
	} finally {
		pendingDispatch = previous;
	}
}
var EventListener = class {
	constructor(eventTarget, eventName, eventOptions) {
		this.eventTarget = eventTarget;
		this.eventName = eventName;
		this.eventOptions = eventOptions;
		this.unorderedBindings = /* @__PURE__ */ new Set();
	}
	connect() {
		this.eventTarget.addEventListener(this.eventName, this, this.eventOptions);
	}
	disconnect() {
		this.eventTarget.removeEventListener(this.eventName, this, this.eventOptions);
	}
	bindingConnected(binding) {
		this.unorderedBindings.add(binding);
	}
	bindingDisconnected(binding) {
		this.unorderedBindings.delete(binding);
	}
	handleEvent(event) {
		const pendingBindings = pendingDispatch?.event === event ? pendingDispatch.bindings.get(this) : void 0;
		const extendedEvent = extendEvent(event);
		const bindings = pendingBindings ? sortBindings([...this.unorderedBindings, ...pendingBindings]) : this.bindings;
		for (const binding of bindings) if (extendedEvent.immediatePropagationStopped) break;
		else binding.handleEvent(extendedEvent);
	}
	hasBindings() {
		return this.unorderedBindings.size > 0;
	}
	get bindings() {
		return sortBindings(Array.from(this.unorderedBindings));
	}
};
function sortBindings(bindings) {
	return bindings.sort((left, right) => left.index - right.index);
}
function extendEvent(event) {
	if ("immediatePropagationStopped" in event) return event;
	else {
		const { stopImmediatePropagation } = event;
		return Object.assign(event, {
			immediatePropagationStopped: false,
			stopImmediatePropagation() {
				this.immediatePropagationStopped = true;
				stopImmediatePropagation.call(this);
			}
		});
	}
}
function attributeValueContainsToken(attributeName, token) {
	return `[${attributeName}~="${token}"]`;
}
var Dispatcher = class {
	constructor(application) {
		this.application = application;
		this.eventListenerMaps = /* @__PURE__ */ new Map();
		this.started = false;
	}
	start() {
		if (!this.started) {
			this.started = true;
			this.eventListeners.forEach((eventListener) => eventListener.connect());
		}
	}
	stop() {
		if (this.started) {
			this.started = false;
			this.eventListeners.forEach((eventListener) => eventListener.disconnect());
		}
	}
	get eventListeners() {
		return Array.from(this.eventListenerMaps.values()).reduce((listeners, map) => listeners.concat(Array.from(map.values())), []);
	}
	bindingConnected(binding) {
		this.fetchEventListenerForBinding(binding).bindingConnected(binding);
	}
	bindingDisconnected(binding, clearEventListeners = false) {
		this.fetchEventListenerForBinding(binding).bindingDisconnected(binding);
		if (clearEventListeners) this.clearEventListenersForBinding(binding);
	}
	static dispatchWithPendingActions(dispatcher, element, event) {
		const actionAttribute = dispatcher.application.schema.actionAttribute;
		const descriptors = Element.prototype.getAttribute.call(element, actionAttribute);
		if (!dispatcher.started || !descriptors) {
			element.dispatchEvent(event);
			return;
		}
		const listeners = dispatcher.eventListenerMaps.get(element);
		const observedContexts = /* @__PURE__ */ new Set();
		for (const listener of listeners?.values() || []) for (const binding of listener.bindings) observedContexts.add(binding.context);
		const groups = /* @__PURE__ */ new Map();
		for (const [index, content] of tokenize(descriptors).entries()) {
			const action = dispatcher.parseAction(element, actionAttribute, index, content);
			if (!action || action.eventTarget !== element || action.eventName !== event.type || action.eventOptions.once) continue;
			const context = dispatcher.ancestorContextForAction(element, action.identifier);
			if (!context || observedContexts.has(context)) continue;
			const key = dispatcher.cacheKey(action.eventName, action.eventOptions);
			const binding = new PendingActionBinding(context, action);
			const group = groups.get(key);
			if (group) group.push(binding);
			else groups.set(key, [binding]);
		}
		if (!groups.size) {
			element.dispatchEvent(event);
			return;
		}
		const pendingBindings = /* @__PURE__ */ new Map();
		const releases = [];
		try {
			for (const [key, bindings] of groups) {
				const existing = listeners?.get(key);
				const { eventOptions } = bindings[0];
				const listener = existing ?? new EventListener(element, event.type, eventOptions);
				pendingBindings.set(listener, bindings);
				if (!existing) {
					const handleEvent = (received) => {
						if (received !== event || !dispatcher.started) return;
						const registered = dispatcher.eventListenerMaps.get(element)?.get(key);
						if (registered) {
							pendingBindings.delete(listener);
							pendingBindings.set(registered, bindings);
						} else listener.handleEvent(received);
					};
					releases.push(() => EventTarget.prototype.removeEventListener.call(element, event.type, handleEvent, eventOptions));
					EventTarget.prototype.addEventListener.call(element, event.type, handleEvent, eventOptions);
				}
			}
			dispatchWithBindings(element, event, pendingBindings);
		} finally {
			releases.forEach((release) => release());
		}
	}
	ancestorContextForAction(element, identifier) {
		const selector = attributeValueContainsToken(this.application.schema.controllerAttribute, CSS.escape(identifier));
		const receiver = Element.prototype.closest.call(element, selector);
		if (receiver && receiver !== element && Node.prototype.contains.call(this.application.element, receiver)) return this.application.router.getContextForElementAndIdentifier(receiver, identifier);
	}
	parseAction(element, attributeName, index, content) {
		try {
			return Action.forToken({
				element,
				attributeName,
				index,
				content
			}, this.application.schema);
		} catch {}
	}
	handleError(error, message, detail = {}) {
		this.application.handleError(error, `Error ${message}`, detail);
	}
	clearEventListenersForBinding(binding) {
		const eventListener = this.fetchEventListenerForBinding(binding);
		if (!eventListener.hasBindings()) {
			eventListener.disconnect();
			this.removeMappedEventListenerFor(binding);
		}
	}
	removeMappedEventListenerFor(binding) {
		const { eventTarget, eventName, eventOptions } = binding;
		const eventListenerMap = this.fetchEventListenerMapForEventTarget(eventTarget);
		const cacheKey = this.cacheKey(eventName, eventOptions);
		eventListenerMap.delete(cacheKey);
		if (eventListenerMap.size == 0) this.eventListenerMaps.delete(eventTarget);
	}
	fetchEventListenerForBinding(binding) {
		const { eventTarget, eventName, eventOptions } = binding;
		return this.fetchEventListener(eventTarget, eventName, eventOptions);
	}
	fetchEventListener(eventTarget, eventName, eventOptions) {
		const eventListenerMap = this.fetchEventListenerMapForEventTarget(eventTarget);
		const cacheKey = this.cacheKey(eventName, eventOptions);
		let eventListener = eventListenerMap.get(cacheKey);
		if (!eventListener) {
			eventListener = this.createEventListener(eventTarget, eventName, eventOptions);
			eventListenerMap.set(cacheKey, eventListener);
		}
		return eventListener;
	}
	createEventListener(eventTarget, eventName, eventOptions) {
		const eventListener = new EventListener(eventTarget, eventName, eventOptions);
		if (this.started) eventListener.connect();
		return eventListener;
	}
	fetchEventListenerMapForEventTarget(eventTarget) {
		let eventListenerMap = this.eventListenerMaps.get(eventTarget);
		if (!eventListenerMap) {
			eventListenerMap = /* @__PURE__ */ new Map();
			this.eventListenerMaps.set(eventTarget, eventListenerMap);
		}
		return eventListenerMap;
	}
	cacheKey(eventName, eventOptions) {
		const parts = [eventName.length, eventName];
		(eventOptions.once ? Object.keys(eventOptions).sort() : nativeActionDescriptors).filter((key) => key in eventOptions).forEach((key) => {
			parts.push(`${eventOptions[key] ? "" : "!"}${key}`);
		});
		return parts.join(":");
	}
};
var PendingActionBinding = class extends Binding {
	handleEvent(event) {
		const { application, element, identifier } = this.context;
		if (application.router.getContextForElementAndIdentifier(element, identifier) === this.context) super.handleEvent(event);
	}
};
const htmlDocuments = /* @__PURE__ */ new WeakMap();
function attributeNameMatches(element, name, observedName) {
	if (observedName == name) return true;
	return observedName.length == name.length && observedName == lowercaseASCII(name) && foldsAttributeNames(element);
}
function foldsAttributeNames(element) {
	return Reflect.get(Element.prototype, "namespaceURI", element) == "http://www.w3.org/1999/xhtml" && isHTMLDocument(Reflect.get(Node.prototype, "ownerDocument", element));
}
function lowercaseASCII(name) {
	return name.replace(/[A-Z]+/g, (letters) => letters.toLowerCase());
}
function isHTMLDocument(document) {
	let result = htmlDocuments.get(document);
	if (result === void 0) {
		result = document.createElement("A").localName == "a";
		htmlDocuments.set(document, result);
	}
	return result;
}
const targetIndexLimit = 8;
var TargetScopeRegistry = class {
	constructor() {
		this.observersByScopeElement = /* @__PURE__ */ new Map();
		this.ownersByTarget = /* @__PURE__ */ new WeakMap();
		this.targetIndex = typeof WeakRef == "function" ? new TargetReferenceIndex((target) => this.forgetUntrackedTarget(target)) : void 0;
	}
	get isEmpty() {
		return this.observersByScopeElement.size === 0;
	}
	registerObserver(element, observer) {
		this.observersByScopeElement.set(element, observer);
		return { observer };
	}
	unregisterObserver(element, observer) {
		if (this.observersByScopeElement.get(element) === observer) this.observersByScopeElement.delete(element);
	}
	refreshTargetsInTree(element, scopeSelector) {
		this.forEachKnownTargetInTree(element, (target, owner) => {
			const scopeElement = Element.prototype.closest.call(target, scopeSelector);
			const nextObserver = scopeElement ? this.observersByScopeElement.get(scopeElement) : void 0;
			const previousObserver = owner.observer;
			if (previousObserver !== nextObserver) previousObserver?.pauseTarget(target);
			nextObserver?.refreshTarget(target);
		});
	}
	refreshPreviousOwner(element, observer) {
		const previousObserver = this.ownersByTarget.get(element)?.observer;
		if (previousObserver && previousObserver !== observer) previousObserver.refreshTarget(element);
	}
	hasKnownTarget(element) {
		return this.ownersByTarget.has(element);
	}
	claimTarget(element, owner) {
		const previousOwner = this.ownersByTarget.get(element);
		if (previousOwner === owner) return;
		if (!previousOwner) this.indexTarget(element);
		this.ownersByTarget.set(element, owner);
		previousOwner?.observer?.pauseTarget(element);
	}
	forEachKnownTargetInTree(element, visit) {
		this.visitKnownTarget(element, visit);
		if (!hasElementChildren(element)) return;
		if (this.targetIndex) this.targetIndex.forEachDescendantCandidate(element, (target) => this.visitKnownTarget(target, visit));
		else this.forEachKnownDescendant(element, visit);
	}
	indexTarget(element) {
		if (this.targetIndex && !this.targetIndex.tryAdd(element)) this.targetIndex = void 0;
	}
	visitKnownTarget(element, visit) {
		const owner = this.ownersByTarget.get(element);
		if (owner) visit(element, owner);
	}
	forEachKnownDescendant(element, visit) {
		const descendants = Element.prototype.querySelectorAll.call(element, "*");
		for (let index = 0, length = descendants.length; index < length; index++) this.visitKnownTarget(descendants[index], visit);
	}
	forgetUntrackedTarget(target) {
		if (this.observersByScopeElement.size > targetIndexLimit) return false;
		for (const observer of this.observersByScopeElement.values()) if (observer.mayStillTrackTarget(target, targetIndexLimit)) return false;
		this.ownersByTarget.delete(target);
		return true;
	}
};
var TargetReferenceIndex = class {
	constructor(forgetUntrackedTarget) {
		this.forgetUntrackedTarget = forgetUntrackedTarget;
		this.references = [];
		this.reuseOnNextAddition = false;
	}
	tryAdd(element) {
		const index = this.isFull ? this.findReusableSlot() : this.references.length;
		if (index < 0) return false;
		this.references[index] = new WeakRef(element);
		return true;
	}
	forEachDescendantCandidate(element, visit) {
		const smallTree = this.isFull ? this.snapshotSmallTree(element) : void 0;
		if (smallTree) smallTree.forEach(visit);
		else for (const reference of this.references) {
			const target = reference.deref();
			if (target && isDescendantOf(target, element)) visit(target);
		}
	}
	findReusableSlot() {
		const index = this.reuseOnNextAddition ? this.references.findIndex((reference) => {
			const target = reference.deref();
			return !target || this.forgetUntrackedTarget(target);
		}) : -1;
		this.reuseOnNextAddition = false;
		return index;
	}
	snapshotSmallTree(element) {
		const descendants = Element.prototype.getElementsByTagName.call(element, "*");
		if (HTMLCollection.prototype.item.call(descendants, targetIndexLimit)) {
			this.reuseOnNextAddition = true;
			return;
		}
		return Array.from(descendants);
	}
	get isFull() {
		return this.references.length === targetIndexLimit;
	}
};
function isDescendantOf(element, root) {
	return element !== root && Node.prototype.contains.call(root, element);
}
const targetScopeRegistries = /* @__PURE__ */ new WeakMap();
const observerOptions = {
	attributes: true,
	characterData: true,
	childList: true,
	subtree: true
};
const pausedObserverOptions = { attributeFilter: [] };
var ChangeObserver = class {
	static refreshTargetsForScope(module, { element, identifier, schema }) {
		const registry = targetScopeRegistries.get(module);
		if (!registry) return;
		const selector = attributeValueContainsToken(schema.controllerAttribute, identifier);
		registry.refreshTargetsInTree(element, selector);
	}
	constructor(context) {
		this.context = context;
		this.stopped = false;
	}
	start() {
		if (hasChangeCallback(this.context.controller, "elementChanged") && !this.stopped) {
			this.elementObserver = new MutationObserver((records) => this.context.invokeControllerMethod("elementChanged", records));
			this.elementObserver.observe(this.context.element, observerOptions);
		}
	}
	stop() {
		this.stopped = true;
		this.elementObserver?.disconnect();
		if (this.targetTracking) {
			const { membershipObserver, owner, observersByName, registry } = this.targetTracking;
			membershipObserver.disconnect();
			owner.observer = void 0;
			this.targetTracking = void 0;
			observersByName.forEach((observer) => observer.stop());
			const { module, element } = this.context;
			registry.unregisterObserver(element, this);
			if (registry.isEmpty && targetScopeRegistries.get(module) === registry) targetScopeRegistries.delete(module);
		}
	}
	observeTarget(element, name) {
		targetScopeRegistries.get(this.context.module)?.refreshPreviousOwner(element, this);
		let observer = this.targetTracking?.observersByName.get(name);
		const methodName = `${name}TargetChanged`;
		if (!observer && !hasChangeCallback(this.context.controller, methodName)) return;
		const inScope = this.context.scope.containsElement(element);
		if (this.stopped || !inScope) return;
		if (!observer) {
			const targetTracking = this.targetTracking ??= this.startTrackingTargets();
			if (!targetTracking) return;
			observer = new TargetChangeObserver((records) => this.context.invokeControllerMethod(methodName, records));
			targetTracking.observersByName.set(name, observer);
		}
		this.claimTarget(element);
		observer.observe(element);
	}
	pauseTargetIfMissing(element, name) {
		this.observerForMissingTarget(element, name)?.pause(element);
	}
	unobserveTargetIfMissing(element, name) {
		this.observerForMissingTarget(element, name)?.unobserve(element);
	}
	refreshTarget(element) {
		const observersByName = this.targetTracking?.observersByName;
		if (!observersByName) return;
		let targetNames;
		let claimedTarget = false;
		for (const [name, observer] of observersByName) {
			if (!observer.tracks(element)) continue;
			targetNames ??= this.targetNamesInScope(element);
			if (!targetNames) return;
			if (targetNames.includes(name)) {
				if (!claimedTarget) {
					this.claimTarget(element);
					claimedTarget = true;
				}
				observer.resume(element);
			} else observer.pause(element);
		}
	}
	pauseTarget(element) {
		this.targetTracking?.observersByName.forEach((observer) => observer.pause(element));
	}
	mayStillTrackTarget(element, observerLimit) {
		const observersByName = this.targetTracking?.observersByName;
		if (!observersByName) return false;
		if (observersByName.size > observerLimit) return true;
		for (const observer of observersByName.values()) if (observer.tracks(element)) return true;
		return false;
	}
	startTrackingTargets() {
		const { module, element, identifier, schema } = this.context;
		const attributeName = schema.targetAttributeForScope(identifier);
		if (this.stopped) return;
		const lowercaseName = lowercaseASCII(attributeName);
		const attributeFilter = attributeName == lowercaseName ? [attributeName] : [attributeName, lowercaseName];
		const membershipObserver = new MutationObserver((records) => this.refreshTargetsForMutations(records));
		membershipObserver.observe(element, {
			attributeFilter,
			childList: true,
			subtree: true
		});
		let registry = targetScopeRegistries.get(module);
		if (!registry) {
			registry = new TargetScopeRegistry();
			targetScopeRegistries.set(module, registry);
		}
		const owner = registry.registerObserver(element, this);
		return {
			attributeName,
			selector: `[${attributeName}]`,
			membershipObserver,
			registry,
			owner,
			observersByName: /* @__PURE__ */ new Map()
		};
	}
	refreshTargetsForMutations(records) {
		let lastAttributeTarget;
		let lastTreeRoot;
		const refreshTree = (node) => {
			if (node === lastTreeRoot) return;
			lastTreeRoot = node;
			this.refreshTargetsInTree(node);
		};
		for (const record of records) if (record.type == "attributes") {
			const element = record.target;
			if (element === lastAttributeTarget) continue;
			lastAttributeTarget = element;
			this.refreshTarget(element);
		} else {
			lastAttributeTarget = void 0;
			record.removedNodes.forEach(refreshTree);
			record.addedNodes.forEach(refreshTree);
		}
	}
	refreshTargetsInTree(node) {
		if (!isElementNode(node) || !this.targetTracking) return;
		const { selector, registry } = this.targetTracking;
		if (registry.hasKnownTarget(node)) this.refreshTarget(node);
		if (hasElementChildren(node)) Element.prototype.querySelectorAll.call(node, selector).forEach((target) => {
			if (registry.hasKnownTarget(target)) this.refreshTarget(target);
		});
	}
	observerForMissingTarget(element, name) {
		const observer = this.targetTracking?.observersByName.get(name);
		if (observer?.tracks(element)) {
			const targetNames = this.targetNamesInScope(element);
			if (targetNames && !targetNames.includes(name)) return observer;
		}
	}
	targetNamesInScope(element) {
		const { targetTracking } = this;
		if (!targetTracking) return;
		const inScope = this.context.scope.containsElement(element);
		if (this.targetTracking !== targetTracking) return;
		const value = inScope ? Element.prototype.getAttribute.call(element, targetTracking.attributeName) : null;
		return value ? tokenize(value) : [];
	}
	claimTarget(element) {
		const { targetTracking } = this;
		targetTracking?.registry.claimTarget(element, targetTracking.owner);
	}
};
var TargetChangeObserver = class {
	constructor(callback) {
		this.targets = /* @__PURE__ */ new WeakMap();
		this.observer = new MutationObserver(callback);
	}
	tracks(element) {
		return this.targets.has(element);
	}
	observe(element) {
		if (this.targets.get(element) == "observing") return;
		this.observer.observe(element, observerOptions);
		this.targets.set(element, "observing");
	}
	pause(element) {
		if (this.targets.get(element) == "observing") {
			this.observer.observe(element, pausedObserverOptions);
			this.targets.set(element, "paused");
		}
	}
	resume(element) {
		if (this.targets.get(element) == "paused") this.observe(element);
	}
	unobserve(element) {
		this.pause(element);
		this.targets.delete(element);
	}
	stop() {
		this.observer.disconnect();
	}
};
function hasChangeCallback(controller, name) {
	try {
		if (!(name in controller)) return false;
		const visited = /* @__PURE__ */ new Set();
		for (let object = controller; object; object = Object.getPrototypeOf(object)) {
			if (visited.has(object)) return false;
			visited.add(object);
			const descriptor = Object.getOwnPropertyDescriptor(object, name);
			if (descriptor) return typeof descriptor.value == "function";
		}
	} catch {}
	return false;
}
var ElementObserver = class {
	constructor(element, delegate) {
		this.mutationObserverInit = {
			attributes: true,
			childList: true,
			subtree: true
		};
		this.element = element;
		this.started = false;
		this.delegate = delegate;
		this.elements = /* @__PURE__ */ new Set();
		this.mutationObserver = new MutationObserver((mutations) => this.processMutations(mutations));
	}
	start() {
		if (!this.started) {
			this.started = true;
			this.mutationObserver.observe(this.element, this.mutationObserverInit);
			this.refresh();
		}
	}
	pause(callback) {
		if (this.started) {
			this.mutationObserver.disconnect();
			this.started = false;
		}
		callback();
		if (!this.started) {
			this.mutationObserver.observe(this.element, this.mutationObserverInit);
			this.started = true;
		}
	}
	stop() {
		if (this.started) {
			this.mutationObserver.takeRecords();
			this.mutationObserver.disconnect();
			this.started = false;
		}
	}
	refresh() {
		if (this.started) {
			const matches = new Set(this.matchElementsInTree());
			for (const element of Array.from(this.elements)) if (!matches.has(element)) this.removeElement(element);
			for (const element of Array.from(matches)) this.addElement(element);
		}
	}
	processMutations(mutations) {
		if (this.started) for (const mutation of mutations) this.processMutation(mutation);
	}
	processMutation(mutation) {
		if (mutation.type == "attributes") this.processAttributeChange(mutation.target, mutation.attributeName);
		else if (mutation.type == "childList") {
			this.processRemovedNodes(mutation.removedNodes);
			this.processAddedNodes(mutation.addedNodes);
		}
	}
	processAttributeChange(element, attributeName) {
		if (this.elements.has(element)) {
			if (this.delegate.elementAttributeChanged && this.matchElement(element)) this.delegate.elementAttributeChanged(element, attributeName);
			else this.removeElement(element);
		} else if (this.matchElement(element)) this.addElement(element);
	}
	processRemovedNodes(nodes) {
		for (const node of Array.from(nodes)) if (isElementNode(node)) this.processTree(node, this.removeElement);
	}
	processAddedNodes(nodes) {
		for (const node of Array.from(nodes)) if (isElementNode(node) && this.elementIsActive(node)) this.processTree(node, this.addElement);
	}
	matchElement(element) {
		return this.delegate.matchElement(element);
	}
	matchElementsInTree(tree = this.element) {
		return this.delegate.matchElementsInTree(tree);
	}
	processTree(tree, processor) {
		for (const element of this.matchElementsInTree(tree)) processor.call(this, element);
	}
	elementIsActive(element) {
		if (element.isConnected != this.element.isConnected) return false;
		else return Node.prototype.contains.call(this.element, element);
	}
	addElement(element) {
		if (!this.elements.has(element)) {
			if (this.elementIsActive(element)) {
				this.elements.add(element);
				if (this.delegate.elementMatched) this.delegate.elementMatched(element);
			}
		}
	}
	removeElement(element) {
		if (this.elements.has(element)) {
			this.elements.delete(element);
			if (this.delegate.elementUnmatched) this.delegate.elementUnmatched(element);
		}
	}
};
var AttributeObserver = class {
	constructor(element, attributeName, delegate) {
		this.attributeName = attributeName;
		this.delegate = delegate;
		this.elementObserver = new ElementObserver(element, this);
	}
	get element() {
		return this.elementObserver.element;
	}
	get selector() {
		return `[${this.attributeName}]`;
	}
	start() {
		this.elementObserver.start();
	}
	pause(callback) {
		this.elementObserver.pause(callback);
	}
	stop() {
		this.elementObserver.stop();
	}
	refresh() {
		this.elementObserver.refresh();
	}
	get started() {
		return this.elementObserver.started;
	}
	matchElement(element) {
		return element.hasAttribute(this.attributeName);
	}
	matchElementsInTree(tree) {
		const match = this.matchElement(tree) ? [tree] : [];
		const matches = Array.from(tree.querySelectorAll(this.selector));
		return match.concat(matches);
	}
	elementMatched(element) {
		if (this.delegate.elementMatchedAttribute) this.delegate.elementMatchedAttribute(element, this.attributeName);
	}
	elementUnmatched(element) {
		if (this.delegate.elementUnmatchedAttribute) this.delegate.elementUnmatchedAttribute(element, this.attributeName);
	}
	elementAttributeChanged(element, attributeName) {
		if (this.delegate.elementAttributeValueChanged && attributeNameMatches(element, this.attributeName, attributeName)) this.delegate.elementAttributeValueChanged(element, this.attributeName);
	}
};
function add(map, key, value) {
	fetch(map, key).add(value);
}
function del(map, key, value) {
	fetch(map, key).delete(value);
	prune(map, key);
}
function fetch(map, key) {
	let values = map.get(key);
	if (!values) {
		values = /* @__PURE__ */ new Set();
		map.set(key, values);
	}
	return values;
}
function prune(map, key) {
	const values = map.get(key);
	if (values != null && values.size == 0) map.delete(key);
}
var Multimap = class {
	constructor() {
		this.valuesByKey = /* @__PURE__ */ new Map();
	}
	get keys() {
		return Array.from(this.valuesByKey.keys());
	}
	get values() {
		return Array.from(this.valuesByKey.values()).reduce((values, set) => values.concat(Array.from(set)), []);
	}
	get size() {
		return Array.from(this.valuesByKey.values()).reduce((size, set) => size + set.size, 0);
	}
	add(key, value) {
		add(this.valuesByKey, key, value);
	}
	delete(key, value) {
		del(this.valuesByKey, key, value);
	}
	has(key, value) {
		const values = this.valuesByKey.get(key);
		return values != null && values.has(value);
	}
	hasKey(key) {
		return this.valuesByKey.has(key);
	}
	hasValue(value) {
		return Array.from(this.valuesByKey.values()).some((set) => set.has(value));
	}
	getValuesForKey(key) {
		const values = this.valuesByKey.get(key);
		return values ? Array.from(values) : [];
	}
	getKeysForValue(value) {
		return Array.from(this.valuesByKey).filter(([_key, values]) => values.has(value)).map(([key, _values]) => key);
	}
};
var IndexedMultimap = class extends Multimap {
	constructor() {
		super();
		this.keysByValue = /* @__PURE__ */ new Map();
	}
	get values() {
		return Array.from(this.keysByValue.keys());
	}
	add(key, value) {
		super.add(key, value);
		add(this.keysByValue, value, key);
	}
	delete(key, value) {
		super.delete(key, value);
		del(this.keysByValue, value, key);
	}
	hasValue(value) {
		return this.keysByValue.has(value);
	}
	getKeysForValue(value) {
		const set = this.keysByValue.get(value);
		return set ? Array.from(set) : [];
	}
};
var SelectorObserver = class {
	constructor(element, selector, delegate, details) {
		this._selector = selector;
		this.details = details;
		this.elementObserver = new ElementObserver(element, this);
		this.delegate = delegate;
		this.matchesByElement = new Multimap();
	}
	get started() {
		return this.elementObserver.started;
	}
	get selector() {
		return this._selector;
	}
	set selector(selector) {
		this._selector = selector;
		this.refresh();
	}
	start() {
		this.elementObserver.start();
	}
	pause(callback) {
		this.elementObserver.pause(callback);
	}
	stop() {
		this.elementObserver.stop();
	}
	refresh() {
		this.elementObserver.refresh();
	}
	get element() {
		return this.elementObserver.element;
	}
	matchElement(element) {
		const { selector } = this;
		if (selector) {
			const matches = element.matches(selector);
			if (this.delegate.selectorMatchElement) return matches && this.delegate.selectorMatchElement(element, this.details);
			return matches;
		} else return false;
	}
	matchElementsInTree(tree) {
		const { selector } = this;
		if (selector) {
			const match = this.matchElement(tree) ? [tree] : [];
			const matches = Array.from(tree.querySelectorAll(selector)).filter((match) => this.matchElement(match));
			return match.concat(matches);
		} else return [];
	}
	elementMatched(element) {
		const { selector } = this;
		if (selector) this.selectorMatched(element, selector);
	}
	elementUnmatched(element) {
		const selectors = this.matchesByElement.getKeysForValue(element);
		for (const selector of selectors) this.selectorUnmatched(element, selector);
	}
	elementAttributeChanged(element, _attributeName) {
		const { selector } = this;
		if (selector) {
			const matches = this.matchElement(element);
			const matchedBefore = this.matchesByElement.has(selector, element);
			if (matches && !matchedBefore) this.selectorMatched(element, selector);
			else if (!matches && matchedBefore) this.selectorUnmatched(element, selector);
		}
	}
	selectorMatched(element, selector) {
		this.delegate.selectorMatched(element, selector, this.details);
		this.matchesByElement.add(selector, element);
	}
	selectorUnmatched(element, selector) {
		this.delegate.selectorUnmatched(element, selector, this.details);
		this.matchesByElement.delete(selector, element);
	}
};
var StringMapObserver = class {
	constructor(element, delegate) {
		this.element = element;
		this.delegate = delegate;
		this.started = false;
		this.stringMap = /* @__PURE__ */ new Map();
		this.mutationObserver = new MutationObserver((mutations) => this.processMutations(mutations));
	}
	start() {
		if (!this.started) {
			this.started = true;
			this.mutationObserver.observe(this.element, {
				attributes: true,
				attributeOldValue: true
			});
			this.refresh();
		}
	}
	stop() {
		if (this.started) {
			this.mutationObserver.takeRecords();
			this.mutationObserver.disconnect();
			this.started = false;
		}
	}
	refresh() {
		if (this.started) for (const attributeName of this.knownAttributeNames) this.refreshAttribute(attributeName, null);
	}
	processMutations(mutations) {
		if (this.started) for (const mutation of mutations) this.processMutation(mutation);
	}
	processMutation(mutation) {
		const attributeName = mutation.attributeName;
		if (attributeName) this.refreshAttribute(attributeName, mutation.oldValue);
	}
	refreshAttribute(attributeName, oldValue) {
		const key = this.delegate.getStringMapKeyForAttribute(attributeName);
		if (key != null) {
			if (!this.stringMap.has(attributeName)) this.stringMapKeyAdded(key, attributeName);
			const value = this.element.getAttribute(attributeName);
			if (this.stringMap.get(attributeName) != value) this.stringMapValueChanged(value, key, oldValue);
			if (value == null) {
				const oldValue = this.stringMap.get(attributeName);
				this.stringMap.delete(attributeName);
				if (oldValue) this.stringMapKeyRemoved(key, attributeName, oldValue);
			} else this.stringMap.set(attributeName, value);
		}
	}
	stringMapKeyAdded(key, attributeName) {
		if (this.delegate.stringMapKeyAdded) this.delegate.stringMapKeyAdded(key, attributeName);
	}
	stringMapValueChanged(value, key, oldValue) {
		if (this.delegate.stringMapValueChanged) this.delegate.stringMapValueChanged(value, key, oldValue);
	}
	stringMapKeyRemoved(key, attributeName, oldValue) {
		if (this.delegate.stringMapKeyRemoved) this.delegate.stringMapKeyRemoved(key, attributeName, oldValue);
	}
	get knownAttributeNames() {
		return Array.from(new Set(this.currentAttributeNames.concat(this.recordedAttributeNames)));
	}
	get currentAttributeNames() {
		return Array.from(this.element.attributes).map((attribute) => attribute.name);
	}
	get recordedAttributeNames() {
		return Array.from(this.stringMap.keys());
	}
};
var TokenListObserver = class {
	constructor(element, attributeName, delegate) {
		this.attributeObserver = new AttributeObserver(element, attributeName, this);
		this.delegate = delegate;
		this.tokensByElement = new Multimap();
	}
	get started() {
		return this.attributeObserver.started;
	}
	start() {
		this.attributeObserver.start();
	}
	pause(callback) {
		this.attributeObserver.pause(callback);
	}
	stop() {
		this.attributeObserver.stop();
	}
	refresh() {
		this.attributeObserver.refresh();
	}
	get element() {
		return this.attributeObserver.element;
	}
	get attributeName() {
		return this.attributeObserver.attributeName;
	}
	elementMatchedAttribute(element) {
		this.tokensMatched(this.readTokensForElement(element));
	}
	elementAttributeValueChanged(element) {
		const [unmatchedTokens, matchedTokens] = this.refreshTokensForElement(element);
		this.tokensUnmatched(unmatchedTokens);
		this.tokensMatched(matchedTokens);
	}
	elementUnmatchedAttribute(element) {
		this.tokensUnmatched(this.tokensByElement.getValuesForKey(element));
	}
	tokensMatched(tokens) {
		tokens.forEach((token) => this.tokenMatched(token));
	}
	tokensUnmatched(tokens) {
		tokens.forEach((token) => this.tokenUnmatched(token));
	}
	tokenMatched(token) {
		this.delegate.tokenMatched(token);
		this.tokensByElement.add(token.element, token);
	}
	tokenUnmatched(token) {
		this.delegate.tokenUnmatched(token);
		this.tokensByElement.delete(token.element, token);
	}
	refreshTokensForElement(element) {
		const previousTokens = this.tokensByElement.getValuesForKey(element);
		const currentTokens = this.readTokensForElement(element);
		const firstDifferingIndex = zip(previousTokens, currentTokens).findIndex(([previousToken, currentToken]) => !tokensAreEqual(previousToken, currentToken));
		if (firstDifferingIndex == -1) return [[], []];
		else return [previousTokens.slice(firstDifferingIndex), currentTokens.slice(firstDifferingIndex)];
	}
	readTokensForElement(element) {
		const attributeName = this.attributeName;
		return tokenize(Element.prototype.getAttribute.call(element, attributeName) || "").map((content, index) => ({
			element,
			attributeName,
			content,
			index
		}));
	}
};
function zip(left, right) {
	const length = Math.max(left.length, right.length);
	return Array.from({ length }, (_, index) => [left[index], right[index]]);
}
function tokensAreEqual(left, right) {
	return left && right && left.index == right.index && left.content == right.content;
}
var ValueListObserver = class {
	constructor(element, attributeName, delegate) {
		this.tokenListObserver = new TokenListObserver(element, attributeName, this);
		this.delegate = delegate;
		this.parseResultsByToken = /* @__PURE__ */ new WeakMap();
		this.valuesByTokenByElement = /* @__PURE__ */ new WeakMap();
	}
	get started() {
		return this.tokenListObserver.started;
	}
	start() {
		this.tokenListObserver.start();
	}
	stop() {
		this.tokenListObserver.stop();
	}
	refresh() {
		this.tokenListObserver.refresh();
	}
	get element() {
		return this.tokenListObserver.element;
	}
	get attributeName() {
		return this.tokenListObserver.attributeName;
	}
	tokenMatched(token) {
		const { element } = token;
		const { value } = this.fetchParseResultForToken(token);
		if (value) {
			this.fetchValuesByTokenForElement(element).set(token, value);
			this.delegate.elementMatchedValue(element, value);
		}
	}
	tokenUnmatched(token) {
		const { element } = token;
		const { value } = this.fetchParseResultForToken(token);
		if (value) {
			this.fetchValuesByTokenForElement(element).delete(token);
			this.delegate.elementUnmatchedValue(element, value);
		}
	}
	fetchParseResultForToken(token) {
		let parseResult = this.parseResultsByToken.get(token);
		if (!parseResult) {
			parseResult = this.parseToken(token);
			this.parseResultsByToken.set(token, parseResult);
		}
		return parseResult;
	}
	fetchValuesByTokenForElement(element) {
		let valuesByToken = this.valuesByTokenByElement.get(element);
		if (!valuesByToken) {
			valuesByToken = /* @__PURE__ */ new Map();
			this.valuesByTokenByElement.set(element, valuesByToken);
		}
		return valuesByToken;
	}
	parseToken(token) {
		try {
			return { value: this.delegate.parseValueForToken(token) };
		} catch (error) {
			return { error };
		}
	}
};
var BindingObserver = class {
	constructor(context, delegate) {
		this.context = context;
		this.delegate = delegate;
		this.bindingsByAction = /* @__PURE__ */ new Map();
	}
	start() {
		if (!this.valueListObserver) {
			this.valueListObserver = new ValueListObserver(this.element, this.actionAttribute, this);
			this.valueListObserver.start();
		}
	}
	stop() {
		if (this.valueListObserver) {
			this.valueListObserver.stop();
			delete this.valueListObserver;
			this.disconnectAllActions();
		}
	}
	get element() {
		return this.context.element;
	}
	get identifier() {
		return this.context.identifier;
	}
	get actionAttribute() {
		return this.schema.actionAttribute;
	}
	get schema() {
		return this.context.schema;
	}
	get bindings() {
		return Array.from(this.bindingsByAction.values());
	}
	connectAction(action) {
		const binding = new Binding(this.context, action);
		this.bindingsByAction.set(action, binding);
		this.delegate.bindingConnected(binding);
	}
	disconnectAction(action) {
		const binding = this.bindingsByAction.get(action);
		if (binding) {
			this.bindingsByAction.delete(action);
			this.delegate.bindingDisconnected(binding, !action.element.isConnected);
		}
	}
	disconnectAllActions() {
		this.bindings.forEach((binding) => this.delegate.bindingDisconnected(binding, true));
		this.bindingsByAction.clear();
	}
	parseValueForToken(token) {
		const action = Action.forToken(token, this.schema);
		if (action.identifier == this.identifier) return action;
	}
	elementMatchedValue(element, action) {
		this.connectAction(action);
	}
	elementUnmatchedValue(element, action) {
		this.disconnectAction(action);
	}
};
var ValueObserver = class {
	constructor(context, receiver) {
		this.context = context;
		this.receiver = receiver;
		this.stringMapObserver = new StringMapObserver(this.element, this);
		this.valueDescriptorMap = this.controller.valueDescriptorMap;
		for (const attributeName of Object.keys(this.valueDescriptorMap)) {
			const lowercaseName = lowercaseASCII(attributeName);
			if (lowercaseName !== attributeName) {
				const lowercaseMap = this.lowercaseValueDescriptorMap ??= Object.create(null);
				lowercaseMap[lowercaseName] = this.valueDescriptorMap[attributeName];
			}
		}
	}
	start() {
		this.stringMapObserver.start();
		this.invokeChangedCallbacksForDefaultValues();
	}
	stop() {
		this.stringMapObserver.stop();
	}
	get element() {
		return this.context.element;
	}
	get controller() {
		return this.context.controller;
	}
	getStringMapKeyForAttribute(attributeName) {
		return this.valueDescriptorForAttribute(attributeName)?.name;
	}
	stringMapKeyAdded(key, attributeName) {
		const descriptor = this.valueDescriptorForAttribute(attributeName);
		if (!this.hasValue(key)) this.invokeChangedCallback(key, descriptor.writer(this.receiver[key]), descriptor.writer(descriptor.defaultValue));
	}
	stringMapValueChanged(value, name, oldValue) {
		const descriptor = this.valueDescriptorNameMap[name];
		if (value === null) return;
		if (oldValue === null) oldValue = descriptor.writer(descriptor.defaultValue);
		this.invokeChangedCallback(name, value, oldValue);
	}
	stringMapKeyRemoved(key, attributeName, oldValue) {
		const descriptor = this.valueDescriptorNameMap[key];
		if (this.hasValue(key)) this.invokeChangedCallback(key, descriptor.writer(this.receiver[key]), oldValue);
		else this.invokeChangedCallback(key, descriptor.writer(descriptor.defaultValue), oldValue);
	}
	invokeChangedCallbacksForDefaultValues() {
		for (const { key, name, defaultValue, writer } of this.valueDescriptors) if (defaultValue != void 0 && !this.controller.data.has(key)) this.invokeChangedCallback(name, writer(defaultValue), void 0);
	}
	invokeChangedCallback(name, rawValue, rawOldValue) {
		const changedMethodName = `${name}Changed`;
		try {
			const changedMethod = this.receiver[changedMethodName];
			if (typeof changedMethod == "function") {
				const descriptor = this.valueDescriptorNameMap[name];
				const value = descriptor.reader(rawValue);
				let oldValue = rawOldValue;
				if (rawOldValue) oldValue = descriptor.reader(rawOldValue);
				promiseForResult(changedMethod.call(this.receiver, value, oldValue))?.catch((error) => this.handleChangedCallbackError(error, name));
			}
		} catch (error) {
			this.handleChangedCallbackError(error, name);
		}
	}
	handleChangedCallbackError(error, name) {
		try {
			if (error instanceof TypeError) error.message = `Synapse Value "${this.context.identifier}.${name}" - ${error.message}`;
		} catch {}
		this.context.handleError(error, `invoking "${name}Changed"`);
	}
	valueDescriptorForAttribute(attributeName) {
		if (attributeName in this.valueDescriptorMap) return this.valueDescriptorMap[attributeName];
		const descriptor = this.lowercaseValueDescriptorMap?.[attributeName];
		if (descriptor && foldsAttributeNames(this.element)) return descriptor;
	}
	get valueDescriptors() {
		const { valueDescriptorMap } = this;
		return Object.keys(valueDescriptorMap).map((key) => valueDescriptorMap[key]);
	}
	get valueDescriptorNameMap() {
		const descriptors = {};
		Object.keys(this.valueDescriptorMap).forEach((key) => {
			const descriptor = this.valueDescriptorMap[key];
			descriptors[descriptor.name] = descriptor;
		});
		return descriptors;
	}
	hasValue(attributeName) {
		const descriptor = this.valueDescriptorNameMap[attributeName];
		const hasMethodName = `has${capitalize(descriptor.name)}`;
		return this.receiver[hasMethodName];
	}
};
var TargetObserver = class {
	constructor(context, delegate) {
		this.context = context;
		this.delegate = delegate;
		this.targetsByName = new Multimap();
	}
	start() {
		if (!this.tokenListObserver) {
			this.tokenListObserver = new TokenListObserver(this.element, this.attributeName, this);
			this.tokenListObserver.start();
		}
	}
	stop() {
		if (this.tokenListObserver) {
			this.disconnectAllTargets();
			this.tokenListObserver.stop();
			delete this.tokenListObserver;
		}
	}
	tokenMatched({ element, content: name }) {
		if (this.scope.containsElement(element)) this.connectTarget(element, name);
	}
	tokenUnmatched({ element, content: name }) {
		this.disconnectTarget(element, name);
	}
	connectTarget(element, name) {
		if (!this.targetsByName.has(name, element)) {
			this.targetsByName.add(name, element);
			this.tokenListObserver?.pause(() => this.delegate.targetConnected(element, name));
		}
	}
	disconnectTarget(element, name) {
		if (this.targetsByName.has(name, element)) {
			this.targetsByName.delete(name, element);
			this.tokenListObserver?.pause(() => this.delegate.targetDisconnected(element, name));
		}
	}
	disconnectAllTargets() {
		for (const name of this.targetsByName.keys) for (const element of this.targetsByName.getValuesForKey(name)) this.disconnectTarget(element, name);
	}
	get attributeName() {
		return this.context.schema.targetAttributeForScope(this.context.identifier);
	}
	get element() {
		return this.context.element;
	}
	get scope() {
		return this.context.scope;
	}
};
function readInheritableStaticArrayValues(constructor, propertyName) {
	const ancestors = getAncestorsForConstructor(constructor);
	return Array.from(ancestors.reduce((values, constructor) => {
		getOwnStaticArrayValues(constructor, propertyName).forEach((name) => values.add(name));
		return values;
	}, /* @__PURE__ */ new Set()));
}
function readInheritableStaticObjectPairs(constructor, propertyName) {
	return getAncestorsForConstructor(constructor).reduce((pairs, constructor) => {
		pairs.push(...getOwnStaticObjectPairs(constructor, propertyName));
		return pairs;
	}, []);
}
function getAncestorsForConstructor(constructor) {
	const ancestors = [];
	while (constructor) {
		ancestors.push(constructor);
		constructor = Object.getPrototypeOf(constructor);
	}
	return ancestors.reverse();
}
function getOwnStaticArrayValues(constructor, propertyName) {
	const definition = constructor[propertyName];
	return Array.isArray(definition) ? definition : [];
}
function getOwnStaticObjectPairs(constructor, propertyName) {
	const definition = constructor[propertyName];
	return definition ? Object.keys(definition).map((key) => [key, definition[key]]) : [];
}
var OutletObserver = class {
	constructor(context, delegate) {
		this.started = false;
		this.context = context;
		this.delegate = delegate;
		this.outletsByName = new Multimap();
		this.outletElementsByName = new Multimap();
		this.selectorObserverMap = /* @__PURE__ */ new Map();
		this.attributeObserverMap = /* @__PURE__ */ new Map();
	}
	start() {
		if (!this.started) {
			this.outletDefinitions.forEach((outletName) => {
				this.setupSelectorObserverForOutlet(outletName);
				this.setupAttributeObserverForOutlet(outletName);
			});
			this.started = true;
			this.dependentContexts.forEach((context) => context.refresh());
		}
	}
	refresh() {
		this.selectorObserverMap.forEach((observer) => observer.refresh());
		this.attributeObserverMap.forEach((observer) => observer.refresh());
	}
	stop() {
		if (this.started) {
			this.started = false;
			this.disconnectAllOutlets();
			this.stopSelectorObservers();
			this.stopAttributeObservers();
		}
	}
	stopSelectorObservers() {
		if (this.selectorObserverMap.size > 0) {
			this.selectorObserverMap.forEach((observer) => observer.stop());
			this.selectorObserverMap.clear();
		}
	}
	stopAttributeObservers() {
		if (this.attributeObserverMap.size > 0) {
			this.attributeObserverMap.forEach((observer) => observer.stop());
			this.attributeObserverMap.clear();
		}
	}
	selectorMatched(element, _selector, { outletName }) {
		const outlet = this.getOutlet(element, outletName);
		if (outlet) this.connectOutlet(outlet, element, outletName);
	}
	selectorUnmatched(element, _selector, { outletName }) {
		const outlet = this.getOutletFromMap(element, outletName);
		if (outlet) this.disconnectOutlet(outlet, element, outletName);
	}
	selectorMatchElement(element, { outletName }) {
		const selector = this.selector(outletName);
		if (!selector || !this.hasOutlet(element, outletName) || !element.matches(selector)) return false;
		return tokenize(Element.prototype.getAttribute.call(element, this.schema.controllerAttribute) || "").includes(outletName);
	}
	elementMatchedAttribute(_element, attributeName) {
		const outletName = this.getOutletNameFromOutletAttributeName(attributeName);
		if (outletName) this.updateSelectorObserverForOutlet(outletName);
	}
	elementAttributeValueChanged(_element, attributeName) {
		const outletName = this.getOutletNameFromOutletAttributeName(attributeName);
		if (outletName) this.updateSelectorObserverForOutlet(outletName);
	}
	elementUnmatchedAttribute(_element, attributeName) {
		const outletName = this.getOutletNameFromOutletAttributeName(attributeName);
		if (outletName) this.updateSelectorObserverForOutlet(outletName);
	}
	connectOutlet(outlet, element, outletName) {
		if (!this.outletElementsByName.has(outletName, element)) {
			this.outletsByName.add(outletName, outlet);
			this.outletElementsByName.add(outletName, element);
			this.selectorObserverMap.get(outletName)?.pause(() => this.delegate.outletConnected(outlet, element, outletName));
		}
	}
	disconnectOutlet(outlet, element, outletName) {
		if (this.outletElementsByName.has(outletName, element)) {
			this.outletsByName.delete(outletName, outlet);
			this.outletElementsByName.delete(outletName, element);
			this.selectorObserverMap.get(outletName)?.pause(() => this.delegate.outletDisconnected(outlet, element, outletName));
		}
	}
	disconnectAllOutlets() {
		for (const outletName of this.outletElementsByName.keys) for (const element of this.outletElementsByName.getValuesForKey(outletName)) for (const outlet of this.outletsByName.getValuesForKey(outletName)) this.disconnectOutlet(outlet, element, outletName);
	}
	updateSelectorObserverForOutlet(outletName) {
		const observer = this.selectorObserverMap.get(outletName);
		if (observer) observer.selector = this.selector(outletName);
	}
	setupSelectorObserverForOutlet(outletName) {
		const selector = this.selector(outletName);
		const selectorObserver = new SelectorObserver(document.body, selector, this, { outletName });
		this.selectorObserverMap.set(outletName, selectorObserver);
		selectorObserver.start();
	}
	setupAttributeObserverForOutlet(outletName) {
		const attributeName = this.attributeNameForOutletName(outletName);
		const attributeObserver = new AttributeObserver(this.scope.element, attributeName, this);
		this.attributeObserverMap.set(outletName, attributeObserver);
		attributeObserver.start();
	}
	selector(outletName) {
		return this.scope.outlets.getSelectorForOutletName(outletName);
	}
	attributeNameForOutletName(outletName) {
		return this.scope.schema.outletAttributeForScope(this.identifier, outletName);
	}
	getOutletNameFromOutletAttributeName(attributeName) {
		return this.outletDefinitions.find((outletName) => this.attributeNameForOutletName(outletName) === attributeName);
	}
	get outletDependencies() {
		const dependencies = new Multimap();
		this.router.modules.forEach((module) => {
			const constructor = module.definition.controllerConstructor;
			readInheritableStaticArrayValues(constructor, "outlets").forEach((outlet) => dependencies.add(outlet, module.identifier));
		});
		return dependencies;
	}
	get outletDefinitions() {
		return this.outletDependencies.getKeysForValue(this.identifier);
	}
	get dependentControllerIdentifiers() {
		return this.outletDependencies.getValuesForKey(this.identifier);
	}
	get dependentContexts() {
		const identifiers = this.dependentControllerIdentifiers;
		return this.router.modules.filter((module) => identifiers.includes(module.identifier)).reduce((contexts, module) => contexts.concat(module.contexts), []);
	}
	hasOutlet(element, outletName) {
		return !!this.getOutlet(element, outletName) || this.outletElementsByName.has(outletName, element);
	}
	getOutlet(element, outletName) {
		return this.application.getControllerForElementAndIdentifier(element, outletName);
	}
	getOutletFromMap(element, outletName) {
		return this.outletsByName.getValuesForKey(outletName).find((outlet) => outlet.element === element);
	}
	get scope() {
		return this.context.scope;
	}
	get schema() {
		return this.context.schema;
	}
	get identifier() {
		return this.context.identifier;
	}
	get application() {
		return this.context.application;
	}
	get router() {
		return this.application.router;
	}
};
const observedConnections = /* @__PURE__ */ new WeakSet();
const connectingFromObservation = /* @__PURE__ */ new WeakSet();
function connectContextFromObservation(context) {
	observedConnections.add(context);
	try {
		context.connect();
	} finally {
		observedConnections.delete(context);
	}
}
function isConnectingFromObservation(context) {
	return connectingFromObservation.has(context);
}
var Context = class {
	constructor(module, scope) {
		this.logDebugActivity = (functionName, detail = {}) => {
			const { identifier, controller, element } = this;
			detail = Object.assign({
				identifier,
				controller,
				element
			}, detail);
			this.application.logDebugActivity(this.identifier, functionName, detail);
		};
		this.module = module;
		this.scope = scope;
		this.controller = new module.controllerConstructor(this);
		this.bindingObserver = new BindingObserver(this, this.dispatcher);
		this.valueObserver = new ValueObserver(this, this.controller);
		this.targetObserver = new TargetObserver(this, this);
		this.outletObserver = new OutletObserver(this, this);
		try {
			promiseForResult(this.controller.initialize())?.catch((error) => this.handleError(error, "initializing controller"));
			this.logDebugActivity("initialize");
		} catch (error) {
			this.handleError(error, "initializing controller");
		}
	}
	connect() {
		const observed = observedConnections.delete(this);
		this.bindingObserver.start();
		if (!this.changeObserver) {
			const changeObserver = new ChangeObserver(this);
			this.changeObserver = changeObserver;
			changeObserver.start();
			if (this.changeObserver !== changeObserver) return;
		}
		this.valueObserver.start();
		this.targetObserver.start();
		this.outletObserver.start();
		try {
			promiseForResult(this.invokeConnect(observed))?.catch((error) => this.handleError(error, "connecting controller"));
			this.logDebugActivity("connect");
		} catch (error) {
			this.handleError(error, "connecting controller");
		}
	}
	invokeConnect(observed) {
		const previous = connectingFromObservation.delete(this);
		if (observed) connectingFromObservation.add(this);
		try {
			return this.controller.connect();
		} finally {
			if (observed) connectingFromObservation.delete(this);
			if (previous) connectingFromObservation.add(this);
		}
	}
	refresh() {
		this.outletObserver.refresh();
	}
	disconnect() {
		this.changeObserver?.stop();
		this.changeObserver = void 0;
		try {
			promiseForResult(this.controller.disconnect())?.catch((error) => this.handleError(error, "disconnecting controller"));
			this.logDebugActivity("disconnect");
		} catch (error) {
			this.handleError(error, "disconnecting controller");
		}
		this.outletObserver.stop();
		this.targetObserver.stop();
		this.valueObserver.stop();
		this.bindingObserver.stop();
	}
	get application() {
		return this.module.application;
	}
	get identifier() {
		return this.module.identifier;
	}
	get schema() {
		return this.application.schema;
	}
	get dispatcher() {
		return this.application.dispatcher;
	}
	get element() {
		return this.scope.element;
	}
	get parentElement() {
		return this.element.parentElement;
	}
	handleError(error, message, detail = {}) {
		const { identifier, controller, element } = this;
		detail = Object.assign({
			identifier,
			controller,
			element
		}, detail);
		this.application.handleError(error, `Error ${message}`, detail);
	}
	targetConnected(element, name) {
		const { changeObserver } = this;
		changeObserver?.observeTarget(element, name);
		if (this.changeObserver === changeObserver) {
			this.invokeControllerMethod(`${name}TargetConnected`, element);
			changeObserver?.pauseTargetIfMissing(element, name);
		}
	}
	targetDisconnected(element, name) {
		this.changeObserver?.unobserveTargetIfMissing(element, name);
		this.invokeControllerMethod(`${name}TargetDisconnected`, element);
	}
	outletConnected(outlet, element, name) {
		this.invokeControllerMethod(`${namespaceCamelize(name)}OutletConnected`, outlet, element);
	}
	outletDisconnected(outlet, element, name) {
		this.invokeControllerMethod(`${namespaceCamelize(name)}OutletDisconnected`, outlet, element);
	}
	invokeControllerMethod(methodName, ...args) {
		const controller = this.controller;
		try {
			const method = controller[methodName];
			if (typeof method == "function") promiseForResult(Reflect.apply(method, controller, args))?.catch((error) => this.handleError(error, `invoking "${methodName}"`));
		} catch (error) {
			this.handleError(error, `invoking "${methodName}"`);
		}
	}
};
function bless(constructor) {
	return shadow(constructor, getBlessedProperties(constructor));
}
function shadow(constructor, properties) {
	const shadowConstructor = extend(constructor);
	const shadowProperties = getShadowProperties(constructor.prototype, properties);
	Object.defineProperties(shadowConstructor.prototype, shadowProperties);
	return shadowConstructor;
}
function getBlessedProperties(constructor) {
	return readInheritableStaticArrayValues(constructor, "blessings").reduce((blessedProperties, blessing) => {
		const properties = blessing(constructor);
		for (const key in properties) {
			const descriptor = blessedProperties[key] || {};
			blessedProperties[key] = Object.assign(descriptor, properties[key]);
		}
		return blessedProperties;
	}, {});
}
function getShadowProperties(prototype, properties) {
	return getOwnKeys(properties).reduce((shadowProperties, key) => {
		const descriptor = getShadowedDescriptor(prototype, properties, key);
		if (descriptor) Object.assign(shadowProperties, { [key]: descriptor });
		return shadowProperties;
	}, {});
}
function getShadowedDescriptor(prototype, properties, key) {
	const shadowingDescriptor = Object.getOwnPropertyDescriptor(prototype, key);
	if (!(shadowingDescriptor && "value" in shadowingDescriptor)) {
		const descriptor = Object.getOwnPropertyDescriptor(properties, key).value;
		if (shadowingDescriptor) {
			descriptor.get = shadowingDescriptor.get || descriptor.get;
			descriptor.set = shadowingDescriptor.set || descriptor.set;
		}
		return descriptor;
	}
}
const getOwnKeys = (() => {
	if (typeof Object.getOwnPropertySymbols == "function") return (object) => [...Object.getOwnPropertyNames(object), ...Object.getOwnPropertySymbols(object)];
	else return Object.getOwnPropertyNames;
})();
const extend = (() => {
	function extendWithReflect(constructor) {
		function extended() {
			return Reflect.construct(constructor, arguments, new.target);
		}
		extended.prototype = Object.create(constructor.prototype, { constructor: { value: extended } });
		Reflect.setPrototypeOf(extended, constructor);
		return extended;
	}
	function testReflectExtension() {
		const a = function() {
			this.a.call(this);
		};
		const b = extendWithReflect(a);
		b.prototype.a = function() {};
		return new b();
	}
	try {
		testReflectExtension();
		return extendWithReflect;
	} catch (error) {
		return (constructor) => class extended extends constructor {};
	}
})();
function blessDefinition(definition) {
	return {
		identifier: definition.identifier,
		controllerConstructor: bless(definition.controllerConstructor)
	};
}
var Module = class {
	constructor(application, definition) {
		this.application = application;
		this.definition = blessDefinition(definition);
		this.contextsByScope = /* @__PURE__ */ new WeakMap();
		this.connectedContextsByElement = /* @__PURE__ */ new Map();
	}
	get identifier() {
		return this.definition.identifier;
	}
	get controllerConstructor() {
		return this.definition.controllerConstructor;
	}
	get contexts() {
		return Array.from(this.connectedContextsByElement.values());
	}
	connectContextForScope(scope, observed = false) {
		ChangeObserver.refreshTargetsForScope(this, scope);
		const context = this.fetchContextForScope(scope);
		if (this.connectedContextsByElement.get(scope.element) !== context) {
			this.connectedContextsByElement.set(scope.element, context);
			if (observed) connectContextFromObservation(context);
			else context.connect();
		}
	}
	disconnectContextForScope(scope) {
		const context = this.contextsByScope.get(scope);
		if (context) {
			ChangeObserver.refreshTargetsForScope(this, scope);
			this.connectedContextsByElement.delete(scope.element);
			context.disconnect();
		}
	}
	getConnectedContextForElement(element) {
		return this.connectedContextsByElement.get(element);
	}
	fetchContextForScope(scope) {
		let context = this.contextsByScope.get(scope);
		if (!context) {
			context = new Context(this, scope);
			this.contextsByScope.set(scope, context);
		}
		return context;
	}
};
var ClassMap = class {
	constructor(scope) {
		this.scope = scope;
	}
	has(name) {
		return this.data.has(this.getDataKey(name));
	}
	get(name) {
		return this.getAll(name)[0];
	}
	getAll(name) {
		return tokenize(this.data.get(this.getDataKey(name)) || "");
	}
	getAttributeName(name) {
		return this.data.getAttributeNameForKey(this.getDataKey(name));
	}
	getDataKey(name) {
		return `${name}-class`;
	}
	get data() {
		return this.scope.data;
	}
};
var DataMap = class {
	constructor(scope) {
		this.scope = scope;
	}
	get element() {
		return this.scope.element;
	}
	get identifier() {
		return this.scope.identifier;
	}
	get(key) {
		const name = this.getAttributeNameForKey(key);
		return this.element.getAttribute(name);
	}
	set(key, value) {
		const name = this.getAttributeNameForKey(key);
		this.element.setAttribute(name, value);
		return this.get(key);
	}
	has(key) {
		const name = this.getAttributeNameForKey(key);
		return this.element.hasAttribute(name);
	}
	delete(key) {
		if (this.has(key)) {
			const name = this.getAttributeNameForKey(key);
			this.element.removeAttribute(name);
			return true;
		} else return false;
	}
	getAttributeNameForKey(key) {
		return `data-${this.identifier}-${dasherize(key)}`;
	}
};
var Guide = class {
	constructor(logger) {
		this.warnedKeysByObject = /* @__PURE__ */ new WeakMap();
		this.logger = logger;
	}
	warn(object, key, message) {
		let warnedKeys = this.warnedKeysByObject.get(object);
		if (!warnedKeys) {
			warnedKeys = /* @__PURE__ */ new Set();
			this.warnedKeysByObject.set(object, warnedKeys);
		}
		if (!warnedKeys.has(key)) {
			warnedKeys.add(key);
			this.logger.warn(message, object);
		}
	}
};
var TargetSet = class {
	constructor(scope) {
		this.scope = scope;
	}
	get element() {
		return this.scope.element;
	}
	get identifier() {
		return this.scope.identifier;
	}
	get schema() {
		return this.scope.schema;
	}
	has(targetName) {
		return this.find(targetName) != null;
	}
	find(...targetNames) {
		return targetNames.reduce((target, targetName) => target || this.findTarget(targetName) || this.findLegacyTarget(targetName), void 0);
	}
	findAll(...targetNames) {
		return targetNames.reduce((targets, targetName) => [
			...targets,
			...this.findAllTargets(targetName),
			...this.findAllLegacyTargets(targetName)
		], []);
	}
	findTarget(targetName) {
		const selector = this.getSelectorForTargetName(targetName);
		return this.scope.findElement(selector);
	}
	findAllTargets(targetName) {
		const selector = this.getSelectorForTargetName(targetName);
		return this.scope.findAllElements(selector);
	}
	getSelectorForTargetName(targetName) {
		return attributeValueContainsToken(this.schema.targetAttributeForScope(this.identifier), targetName);
	}
	findLegacyTarget(targetName) {
		const selector = this.getLegacySelectorForTargetName(targetName);
		return this.deprecate(this.scope.findElement(selector), targetName);
	}
	findAllLegacyTargets(targetName) {
		const selector = this.getLegacySelectorForTargetName(targetName);
		return this.scope.findAllElements(selector).map((element) => this.deprecate(element, targetName));
	}
	getLegacySelectorForTargetName(targetName) {
		const targetDescriptor = `${this.identifier}.${targetName}`;
		return attributeValueContainsToken(this.schema.targetAttribute, targetDescriptor);
	}
	deprecate(element, targetName) {
		if (element) {
			const { identifier } = this;
			const attributeName = this.schema.targetAttribute;
			const revisedAttributeName = this.schema.targetAttributeForScope(identifier);
			this.guide.warn(element, `target:${targetName}`, `Please replace ${attributeName}="${identifier}.${targetName}" with ${revisedAttributeName}="${targetName}". The ${attributeName} attribute is deprecated and will be removed in a future version of Synapse.`);
		}
		return element;
	}
	get guide() {
		return this.scope.guide;
	}
};
var OutletSet = class {
	constructor(scope, controllerElement) {
		this.scope = scope;
		this.controllerElement = controllerElement;
	}
	get element() {
		return this.scope.element;
	}
	get identifier() {
		return this.scope.identifier;
	}
	get schema() {
		return this.scope.schema;
	}
	has(outletName) {
		return this.find(outletName) != null;
	}
	find(...outletNames) {
		return outletNames.reduce((outlet, outletName) => outlet || this.findOutlet(outletName), void 0);
	}
	findAll(...outletNames) {
		return outletNames.reduce((outlets, outletName) => [...outlets, ...this.findAllOutlets(outletName)], []);
	}
	getSelectorForOutletName(outletName) {
		const attributeName = this.schema.outletAttributeForScope(this.identifier, outletName);
		return this.controllerElement.getAttribute(attributeName);
	}
	findOutlet(outletName) {
		const selector = this.getSelectorForOutletName(outletName);
		if (selector) return this.findElement(selector, outletName);
	}
	findAllOutlets(outletName) {
		const selector = this.getSelectorForOutletName(outletName);
		return selector ? this.findAllElements(selector, outletName) : [];
	}
	findElement(selector, outletName) {
		return this.scope.queryElements(selector).filter((element) => this.matchesElement(element, selector, outletName))[0];
	}
	findAllElements(selector, outletName) {
		return this.scope.queryElements(selector).filter((element) => this.matchesElement(element, selector, outletName));
	}
	matchesElement(element, selector, outletName) {
		const controllerAttribute = element.getAttribute(this.scope.schema.controllerAttribute) || "";
		return element.matches(selector) && tokenize(controllerAttribute).includes(outletName);
	}
};
var Scope = class Scope {
	constructor(schema, element, identifier, logger) {
		this.targets = new TargetSet(this);
		this.classes = new ClassMap(this);
		this.data = new DataMap(this);
		this.containsElement = (element) => {
			return Element.prototype.closest.call(element, this.controllerSelector) === this.element;
		};
		this.schema = schema;
		this.element = element;
		this.identifier = identifier;
		this.guide = new Guide(logger);
		this.outlets = new OutletSet(this.documentScope, element);
	}
	findElement(selector) {
		return this.element.matches(selector) ? this.element : this.queryElements(selector).find(this.containsElement);
	}
	findAllElements(selector) {
		return [...this.element.matches(selector) ? [this.element] : [], ...this.queryElements(selector).filter(this.containsElement)];
	}
	queryElements(selector) {
		return Array.from(this.element.querySelectorAll(selector));
	}
	get controllerSelector() {
		return attributeValueContainsToken(this.schema.controllerAttribute, this.identifier);
	}
	get isDocumentScope() {
		return this.element === document.documentElement;
	}
	get documentScope() {
		return this.isDocumentScope ? this : new Scope(this.schema, document.documentElement, this.identifier, this.guide.logger);
	}
};
var ScopeObserver = class {
	constructor(element, schema, delegate) {
		this.scopesPendingObservation = /* @__PURE__ */ new Set();
		this.starting = false;
		this.element = element;
		this.schema = schema;
		this.delegate = delegate;
		this.valueListObserver = new ValueListObserver(this.element, this.controllerAttribute, this);
		this.scopesByIdentifierByElement = /* @__PURE__ */ new WeakMap();
		this.scopeReferenceCounts = /* @__PURE__ */ new WeakMap();
	}
	start() {
		this.starting = true;
		try {
			this.valueListObserver.start();
		} finally {
			this.starting = false;
		}
	}
	stop() {
		this.valueListObserver.stop();
	}
	get controllerAttribute() {
		return this.schema.controllerAttribute;
	}
	parseValueForToken(token) {
		const { element, content: identifier } = token;
		return this.parseValueForElementAndIdentifier(element, identifier);
	}
	parseValueForElementAndIdentifier(element, identifier) {
		const scopesByIdentifier = this.fetchScopesByIdentifierForElement(element);
		let scope = scopesByIdentifier.get(identifier);
		if (!scope) {
			scope = this.delegate.createScopeForElementAndIdentifier(element, identifier);
			scopesByIdentifier.set(identifier, scope);
		}
		return scope;
	}
	connectScopeBeforeObservation(scope) {
		if (Node.prototype.contains.call(this.element, scope.element)) {
			if (!this.scopesPendingObservation.size) queueMicrotask(() => this.reconcileScopesPendingObservation());
			this.scopesPendingObservation.add(scope);
		}
		this.delegate.scopeConnected(scope);
	}
	elementMatchedValue(element, value) {
		this.scopesPendingObservation.delete(value);
		const referenceCount = (this.scopeReferenceCounts.get(value) || 0) + 1;
		this.scopeReferenceCounts.set(value, referenceCount);
		if (referenceCount == 1) this.delegate.scopeConnected(value, !this.starting);
	}
	elementUnmatchedValue(element, value) {
		const referenceCount = this.scopeReferenceCounts.get(value);
		if (referenceCount) {
			this.scopeReferenceCounts.set(value, referenceCount - 1);
			if (referenceCount == 1) this.delegate.scopeDisconnected(value);
		}
	}
	reconcileScopesPendingObservation() {
		const scopes = Array.from(this.scopesPendingObservation);
		this.scopesPendingObservation.clear();
		for (const scope of scopes) {
			const identifiers = tokenize(scope.element.getAttribute(this.controllerAttribute) || "");
			if (!Node.prototype.contains.call(this.element, scope.element) || !identifiers.includes(scope.identifier)) this.delegate.scopeDisconnected(scope);
		}
	}
	fetchScopesByIdentifierForElement(element) {
		let scopesByIdentifier = this.scopesByIdentifierByElement.get(element);
		if (!scopesByIdentifier) {
			scopesByIdentifier = /* @__PURE__ */ new Map();
			this.scopesByIdentifierByElement.set(element, scopesByIdentifier);
		}
		return scopesByIdentifier;
	}
};
var Router = class {
	constructor(application) {
		this.loggedUnregisteredIdentifiers = /* @__PURE__ */ new Set();
		this.application = application;
		this.scopeObserver = new ScopeObserver(this.element, this.schema, this);
		this.scopesByIdentifier = new Multimap();
		this.modulesByIdentifier = /* @__PURE__ */ new Map();
	}
	get element() {
		return this.application.element;
	}
	get schema() {
		return this.application.schema;
	}
	get logger() {
		return this.application.logger;
	}
	get controllerAttribute() {
		return this.schema.controllerAttribute;
	}
	get modules() {
		return Array.from(this.modulesByIdentifier.values());
	}
	get contexts() {
		return this.modules.reduce((contexts, module) => contexts.concat(module.contexts), []);
	}
	start() {
		this.scopeObserver.start();
	}
	stop() {
		this.scopeObserver.stop();
	}
	loadDefinition(definition) {
		this.unloadIdentifier(definition.identifier);
		const module = new Module(this.application, definition);
		this.connectModule(module);
		const afterLoad = definition.controllerConstructor.afterLoad;
		if (afterLoad) afterLoad.call(definition.controllerConstructor, definition.identifier, this.application);
	}
	unloadIdentifier(identifier) {
		const module = this.modulesByIdentifier.get(identifier);
		if (module) this.disconnectModule(module);
	}
	getContextForElementAndIdentifier(element, identifier) {
		const module = this.modulesByIdentifier.get(identifier);
		if (module) return module.getConnectedContextForElement(element);
	}
	proposeToConnectScopeForElementAndIdentifier(element, identifier) {
		const scope = this.scopeObserver.parseValueForElementAndIdentifier(element, identifier);
		if (scope) {
			if (!this.scopesByIdentifier.has(identifier, scope)) this.scopeObserver.connectScopeBeforeObservation(scope);
		} else console.error(`Couldn't find or create scope for identifier: "${identifier}" and element:`, element);
	}
	handleError(error, message, detail) {
		this.application.handleError(error, message, detail);
	}
	createScopeForElementAndIdentifier(element, identifier) {
		return new Scope(this.schema, element, identifier, this.logger);
	}
	scopeConnected(scope, observed = false) {
		const { identifier, element } = scope;
		this.scopesByIdentifier.add(identifier, scope);
		const module = this.modulesByIdentifier.get(identifier);
		if (module) module.connectContextForScope(scope, observed);
		else if (this.application.debug && !this.loggedUnregisteredIdentifiers.has(identifier)) {
			this.loggedUnregisteredIdentifiers.add(identifier);
			this.application.logDebugActivity(identifier, "controller not registered yet", { element });
		}
	}
	scopeDisconnected(scope) {
		this.scopesByIdentifier.delete(scope.identifier, scope);
		const module = this.modulesByIdentifier.get(scope.identifier);
		if (module) module.disconnectContextForScope(scope);
	}
	connectModule(module) {
		this.modulesByIdentifier.set(module.identifier, module);
		this.scopesByIdentifier.getValuesForKey(module.identifier).forEach((scope) => module.connectContextForScope(scope));
	}
	disconnectModule(module) {
		this.modulesByIdentifier.delete(module.identifier);
		this.scopesByIdentifier.getValuesForKey(module.identifier).forEach((scope) => module.disconnectContextForScope(scope));
	}
};
const defaultSchema = {
	controllerAttribute: "data-controller",
	actionAttribute: "data-action",
	targetAttribute: "data-target",
	targetAttributeForScope: (identifier) => `data-${identifier}-target`,
	outletAttributeForScope: (identifier, outlet) => `data-${identifier}-${outlet}-outlet`,
	keyMappings: {
		enter: "Enter",
		tab: "Tab",
		esc: "Escape",
		space: " ",
		up: "ArrowUp",
		down: "ArrowDown",
		left: "ArrowLeft",
		right: "ArrowRight",
		home: "Home",
		end: "End",
		page_up: "PageUp",
		page_down: "PageDown",
		...objectFromEntries("abcdefghijklmnopqrstuvwxyz".split("").map((c) => [c, c])),
		...objectFromEntries("0123456789".split("").map((n) => [n, n]))
	}
};
function objectFromEntries(array) {
	return array.reduce((memo, [k, v]) => ({
		...memo,
		[k]: v
	}), {});
}
var Application = class {
	static start(element, schema) {
		const application = new this(element, schema);
		application.start();
		return application;
	}
	constructor(element = document.documentElement, schema = defaultSchema) {
		this.logger = console;
		this.debug = false;
		this.logDebugActivity = (identifier, functionName, detail = {}) => {
			if (this.debug) this.logFormattedMessage(identifier, functionName, detail);
		};
		this.element = element;
		this.schema = schema;
		this.dispatcher = new Dispatcher(this);
		this.router = new Router(this);
		this.actionDescriptorFilters = { ...defaultActionDescriptorFilters };
	}
	async start() {
		await domReady();
		this.logDebugActivity("application", "starting");
		this.dispatcher.start();
		this.router.start();
		this.logDebugActivity("application", "start");
	}
	stop() {
		this.logDebugActivity("application", "stopping");
		this.dispatcher.stop();
		this.router.stop();
		this.logDebugActivity("application", "stop");
	}
	register(identifier, controllerConstructor) {
		this.load({
			identifier,
			controllerConstructor
		});
	}
	registerActionOption(name, filter) {
		this.actionDescriptorFilters[name] = filter;
	}
	load(head, ...rest) {
		(Array.isArray(head) ? head : [head, ...rest]).forEach((definition) => {
			if (definition.controllerConstructor.shouldLoad) {
				this.warnAboutOverriddenReservedProperties(definition);
				this.router.loadDefinition(definition);
			}
		});
	}
	unload(head, ...rest) {
		(Array.isArray(head) ? head : [head, ...rest]).forEach((identifier) => this.router.unloadIdentifier(identifier));
	}
	get controllers() {
		return this.router.contexts.map((context) => context.controller);
	}
	getControllerForElementAndIdentifier(element, identifier) {
		const context = this.router.getContextForElementAndIdentifier(element, identifier);
		return context ? context.controller : null;
	}
	handleError(error, message, detail) {
		this.logger.error(`%s\n\n%o\n\n%o`, message, error, detail);
		window.onerror?.(message, "", 0, 0, error);
	}
	warnAboutOverriddenReservedProperties({ identifier, controllerConstructor }) {
		overriddenReservedPropertyNames(controllerConstructor).forEach((name) => {
			this.logger.warn(`The "${identifier}" controller defines "${name}", which Synapse relies on. Overriding it can break the controller.`);
		});
	}
	logFormattedMessage(identifier, functionName, detail = {}) {
		detail = Object.assign({ application: this }, detail);
		this.logger.groupCollapsed(`${identifier} #${functionName}`);
		this.logger.log("details:", { ...detail });
		this.logger.groupEnd();
	}
};
const reservedPropertyNames = [
	"context",
	"application",
	"scope",
	"element",
	"identifier",
	"targets",
	"outlets",
	"classes",
	"data"
];
function overriddenReservedPropertyNames(controllerConstructor) {
	const prototypes = [];
	for (let prototype = controllerConstructor.prototype, parent = Object.getPrototypeOf(prototype); parent && Object.getPrototypeOf(parent); prototype = parent, parent = Object.getPrototypeOf(prototype)) prototypes.push(prototype);
	return reservedPropertyNames.filter((name) => prototypes.some((prototype) => Object.prototype.hasOwnProperty.call(prototype, name)));
}
function domReady() {
	return new Promise((resolve) => {
		if (document.readyState == "loading") document.addEventListener("DOMContentLoaded", () => resolve());
		else resolve();
	});
}
function ClassPropertiesBlessing(constructor) {
	return readInheritableStaticArrayValues(constructor, "classes").reduce((properties, classDefinition) => {
		return Object.assign(properties, propertiesForClassDefinition(classDefinition));
	}, {});
}
function propertiesForClassDefinition(key) {
	return {
		[`${key}Class`]: { get() {
			const { classes } = this;
			if (classes.has(key)) return classes.get(key);
			else {
				const attribute = classes.getAttributeName(key);
				throw new Error(`Missing attribute "${attribute}"`);
			}
		} },
		[`${key}Classes`]: { get() {
			return this.classes.getAll(key);
		} },
		[`has${capitalize(key)}Class`]: { get() {
			return this.classes.has(key);
		} }
	};
}
function OutletPropertiesBlessing(constructor) {
	return readInheritableStaticArrayValues(constructor, "outlets").reduce((properties, outletDefinition) => {
		return Object.assign(properties, propertiesForOutletDefinition(outletDefinition));
	}, {});
}
function getOutletController(controller, element, identifier) {
	return controller.application.getControllerForElementAndIdentifier(element, identifier);
}
function getControllerAndEnsureConnectedScope(controller, element, outletName) {
	let outletController = getOutletController(controller, element, outletName);
	if (outletController) return outletController;
	controller.application.router.proposeToConnectScopeForElementAndIdentifier(element, outletName);
	outletController = getOutletController(controller, element, outletName);
	if (outletController) return outletController;
}
function propertiesForOutletDefinition(name) {
	const camelizedName = namespaceCamelize(name);
	return {
		[`${camelizedName}Outlet`]: { get() {
			const outletElement = this.outlets.find(name);
			const selector = this.outlets.getSelectorForOutletName(name);
			if (outletElement) {
				const outletController = getControllerAndEnsureConnectedScope(this, outletElement, name);
				if (outletController) return outletController;
				throw new Error(`The provided outlet element is missing an outlet controller "${name}" instance for host controller "${this.identifier}"`);
			}
			throw new Error(`Missing outlet element "${name}" for host controller "${this.identifier}". Synapse couldn't find a matching outlet element using selector "${selector}".`);
		} },
		[`${camelizedName}Outlets`]: { get() {
			const outlets = this.outlets.findAll(name);
			if (outlets.length > 0) return outlets.map((outletElement) => {
				const outletController = getControllerAndEnsureConnectedScope(this, outletElement, name);
				if (outletController) return outletController;
				console.warn(`The provided outlet element is missing an outlet controller "${name}" instance for host controller "${this.identifier}"`, outletElement);
			}).filter((controller) => controller);
			return [];
		} },
		[`${camelizedName}OutletElement`]: { get() {
			const outletElement = this.outlets.find(name);
			const selector = this.outlets.getSelectorForOutletName(name);
			if (outletElement) return outletElement;
			else throw new Error(`Missing outlet element "${name}" for host controller "${this.identifier}". Synapse couldn't find a matching outlet element using selector "${selector}".`);
		} },
		[`${camelizedName}OutletElements`]: { get() {
			return this.outlets.findAll(name);
		} },
		[`has${capitalize(camelizedName)}Outlet`]: { get() {
			return this.outlets.has(name);
		} }
	};
}
function TargetPropertiesBlessing(constructor) {
	return readInheritableStaticArrayValues(constructor, "targets").reduce((properties, targetDefinition) => {
		return Object.assign(properties, propertiesForTargetDefinition(targetDefinition));
	}, {});
}
function propertiesForTargetDefinition(name) {
	return {
		[`${name}Target`]: { get() {
			const target = this.targets.find(name);
			if (target) return target;
			else throw new Error(`Missing target element "${name}" for "${this.identifier}" controller`);
		} },
		[`${name}Targets`]: { get() {
			return this.targets.findAll(name);
		} },
		[`has${capitalize(name)}Target`]: { get() {
			return this.targets.has(name);
		} }
	};
}
function ValuePropertiesBlessing(constructor) {
	const valueDefinitionPairs = readInheritableStaticObjectPairs(constructor, "values");
	return valueDefinitionPairs.reduce((properties, valueDefinitionPair) => {
		return Object.assign(properties, propertiesForValueDefinitionPair(valueDefinitionPair));
	}, { valueDescriptorMap: { get() {
		return valueDefinitionPairs.reduce((result, valueDefinitionPair) => {
			const valueDescriptor = parseValueDefinitionPair(valueDefinitionPair, this.identifier);
			const attributeName = this.data.getAttributeNameForKey(valueDescriptor.key);
			return Object.assign(result, { [attributeName]: valueDescriptor });
		}, {});
	} } });
}
function propertiesForValueDefinitionPair(valueDefinitionPair, controller) {
	const definition = parseValueDefinitionPair(valueDefinitionPair, controller);
	const { key, name, reader: read, writer: write } = definition;
	return {
		[name]: {
			get() {
				const value = this.data.get(key);
				if (value !== null) return read(value);
				else return definition.defaultValue;
			},
			set(value) {
				if (value === void 0) this.data.delete(key);
				else this.data.set(key, write(value));
			}
		},
		[`has${capitalize(name)}`]: { get() {
			return this.data.has(key) || definition.hasCustomDefaultValue;
		} }
	};
}
function parseValueDefinitionPair([token, typeDefinition], controller) {
	return valueDescriptorForTokenAndTypeDefinition({
		controller,
		token,
		typeDefinition
	});
}
function parseValueTypeConstant(constant) {
	switch (constant) {
		case Array: return "array";
		case Boolean: return "boolean";
		case Number: return "number";
		case Object: return "object";
		case String: return "string";
	}
}
function parseValueTypeDefault(defaultValue) {
	switch (typeof defaultValue) {
		case "boolean": return "boolean";
		case "number": return "number";
		case "string": return "string";
	}
	if (Array.isArray(defaultValue)) return "array";
	if (Object.prototype.toString.call(defaultValue) === "[object Object]") return "object";
}
function parseValueTypeObject(payload) {
	const { controller, token, typeObject } = payload;
	const hasType = isSomething(typeObject.type);
	const hasDefault = isSomething(typeObject.default);
	const fullObject = hasType && hasDefault;
	const onlyType = hasType && !hasDefault;
	const onlyDefault = !hasType && hasDefault;
	const typeFromObject = parseValueTypeConstant(typeObject.type);
	const typeFromDefaultValue = parseValueTypeDefault(payload.typeObject.default);
	if (onlyType) return typeFromObject;
	if (onlyDefault) return typeFromDefaultValue;
	if (typeFromObject !== typeFromDefaultValue) {
		const propertyPath = controller ? `${controller}.${token}` : token;
		throw new Error(`The specified default value for the Synapse Value "${propertyPath}" must match the defined type "${typeFromObject}". The provided default value of ${JSON.stringify(typeObject.default)} is of type "${typeFromDefaultValue}".`);
	}
	if (fullObject) return typeFromObject;
}
function parseValueTypeDefinition(payload) {
	const { controller, token, typeDefinition } = payload;
	const typeFromObject = parseValueTypeObject({
		controller,
		token,
		typeObject: typeDefinition
	});
	const typeFromDefaultValue = parseValueTypeDefault(typeDefinition);
	const typeFromConstant = parseValueTypeConstant(typeDefinition);
	const type = typeFromObject || typeFromDefaultValue || typeFromConstant;
	if (type) return type;
	const propertyPath = controller ? `${controller}.${token}` : token;
	throw new Error(`Unknown value type "${propertyPath}" for "${token}" value`);
}
function defaultValueForDefinition(typeDefinition) {
	const constant = parseValueTypeConstant(typeDefinition);
	if (constant) return defaultValuesByType[constant];
	const hasDefault = hasProperty(typeDefinition, "default");
	const hasType = hasProperty(typeDefinition, "type");
	const typeObject = typeDefinition;
	if (hasDefault) return typeObject.default;
	if (hasType) {
		const { type } = typeObject;
		const constantFromType = parseValueTypeConstant(type);
		if (constantFromType) return defaultValuesByType[constantFromType];
	}
	return typeDefinition;
}
function valueDescriptorForTokenAndTypeDefinition(payload) {
	const { token, typeDefinition } = payload;
	const key = `${dasherize(token)}-value`;
	const type = parseValueTypeDefinition(payload);
	return {
		type,
		key,
		name: camelize(key),
		get defaultValue() {
			return defaultValueForDefinition(typeDefinition);
		},
		get hasCustomDefaultValue() {
			const typeObject = typeDefinition;
			return !(hasProperty(typeObject, "type") && !hasProperty(typeObject, "default") && parseValueTypeConstant(typeObject.type) !== void 0) && parseValueTypeDefault(typeDefinition) !== void 0;
		},
		reader: readers[type],
		writer: writers[type] || writers.default
	};
}
const defaultValuesByType = {
	get array() {
		return [];
	},
	boolean: false,
	number: 0,
	get object() {
		return {};
	},
	string: ""
};
const readers = {
	array(value) {
		const array = JSON.parse(value);
		if (!Array.isArray(array)) throw new TypeError(`expected value of type "array" but instead got value "${value}" of type "${parseValueTypeDefault(array)}"`);
		return array;
	},
	boolean(value) {
		return !(value == "0" || String(value).toLowerCase() == "false");
	},
	number(value) {
		return Number(value.replace(/_/g, ""));
	},
	object(value) {
		const object = JSON.parse(value);
		if (object === null || typeof object != "object" || Array.isArray(object)) throw new TypeError(`expected value of type "object" but instead got value "${value}" of type "${parseValueTypeDefault(object)}"`);
		return object;
	},
	string(value) {
		return value;
	}
};
const writers = {
	default: writeString,
	array: writeJSON,
	object: writeJSON
};
function writeJSON(value) {
	return JSON.stringify(value);
}
function writeString(value) {
	return `${value}`;
}
var Controller = class {
	static {
		this.blessings = [
			ClassPropertiesBlessing,
			TargetPropertiesBlessing,
			ValuePropertiesBlessing,
			OutletPropertiesBlessing
		];
	}
	static {
		this.targets = [];
	}
	static {
		this.outlets = [];
	}
	static {
		this.values = {};
	}
	static get shouldLoad() {
		return true;
	}
	static afterLoad(_identifier, _application) {}
	constructor(context) {
		this.context = context;
	}
	get application() {
		return this.context.application;
	}
	get scope() {
		return this.context.scope;
	}
	get element() {
		return this.scope.element;
	}
	get identifier() {
		return this.scope.identifier;
	}
	get targets() {
		return this.scope.targets;
	}
	get outlets() {
		return this.scope.outlets;
	}
	get classes() {
		return this.scope.classes;
	}
	get data() {
		return this.scope.data;
	}
	initialize() {}
	connect() {}
	disconnect() {}
	dispatch(eventName, { target = this.element, detail = {}, prefix = this.identifier, bubbles = true, cancelable = true } = {}) {
		const type = prefix ? `${prefix}:${eventName}` : eventName;
		const event = new CustomEvent(type, {
			detail,
			bubbles,
			cancelable
		});
		if (isConnectingFromObservation(this.context) && target === this.context.element) Dispatcher.dispatchWithPendingActions(this.context.dispatcher, target, event);
		else target.dispatchEvent(event);
		return event;
	}
};
function typedValue(type, defaultValue) {
	return defaultValue === void 0 ? { type } : {
		type,
		default: defaultValue
	};
}
function TypedController(definition = {}) {
	return class extends Controller {
		static {
			this.targets = Object.keys(definition.targets ?? {});
		}
		static {
			this.values = definition.values ?? {};
		}
		static {
			this.classes = definition.classes ?? [];
		}
		static {
			this.outlets = Object.keys(definition.outlets ?? {});
		}
	};
}
function WatchedController(definition = {}) {
	class Watched extends TypedController(definition) {
		#hooks = null;
		#fields = /* @__PURE__ */ new Map();
		constructor(context) {
			super(context);
			const { connect, disconnect } = context;
			context.connect = () => {
				this.#hooks = /* @__PURE__ */ new Map();
				connect.call(context);
			};
			context.disconnect = () => {
				try {
					disconnect.call(context);
				} finally {
					this.#hooks?.forEach((_, hook) => {
						delete this[hook];
						const field = this.#fields.get(hook);
						if (field) this[hook] = field;
					});
					this.#fields.clear();
					this.#hooks = null;
				}
			};
		}
		watchValue(name, callback, { immediate = false } = {}) {
			const property = `${camelize(name)}Value`;
			this.#watch(`${property}Changed`, callback);
			if (immediate) this.#run(`${property}Changed`, callback, [this[property]]);
		}
		watchTarget(name, handlers, options) {
			this.#watchPair(`${name}Target`, handlers, options, () => this.targets.findAll(name).map((element) => [element]));
		}
		watchOutlet(name, handlers, options) {
			this.#watchPair(`${namespaceCamelize(name)}Outlet`, handlers, options, () => this.outlets.findAll(name).map((element) => [this.application.getControllerForElementAndIdentifier(element, name), element]).filter(([outlet]) => outlet));
		}
		#watchPair(hook, { connected, disconnected }, { immediate = true } = {}, existing) {
			this.#watch(`${hook}Connected`, connected);
			this.#watch(`${hook}Disconnected`, disconnected);
			if (immediate && connected) existing().forEach((args) => this.#run(`${hook}Connected`, connected, args));
		}
		#watch(hook, callback) {
			const hooks = this.#hooks;
			if (!hooks) throw new Error("Add watchers in connect() or later");
			let callbacks = hooks.get(hook);
			if (callback && !callbacks) {
				const own = this[hook];
				const all = callbacks = /* @__PURE__ */ new Set();
				hooks.set(hook, all);
				if (own && Object.hasOwn(this, hook)) this.#fields.set(hook, own);
				this[hook] = (...args) => {
					try {
						return own?.apply(this, args);
					} finally {
						all.forEach((watcher) => this.#run(hook, watcher, args));
					}
				};
			}
			if (callback) callbacks.add(callback);
		}
		#run(hook, watcher, args) {
			const report = (error) => this.context.handleError(error, `in the ${hook} watcher`);
			try {
				promiseForResult(watcher(...args))?.catch(report);
			} catch (error) {
				report(error);
			}
		}
	}
	return Watched;
}
export { Application, AttributeObserver, Context, Controller, ElementObserver, IndexedMultimap, Multimap, SelectorObserver, StringMapObserver, TokenListObserver, TypedController, ValueListObserver, WatchedController, add, defaultSchema, del, fetch, prune, typedValue };
