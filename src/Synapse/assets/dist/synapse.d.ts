interface ActionEvent extends Event {
  params: {
    [key: string]: any;
  };
}
declare class DataMap {
  readonly scope: Scope;
  constructor(scope: Scope);
  get element(): Element;
  get identifier(): string;
  get(key: string): string | null;
  set(key: string, value: string): string | null;
  has(key: string): boolean;
  delete(key: string): boolean;
  getAttributeNameForKey(key: string): string;
}
declare class ClassMap {
  readonly scope: Scope;
  constructor(scope: Scope);
  has(name: string): boolean;
  get(name: string): string | undefined;
  getAll(name: string): string[];
  getAttributeName(name: string): string;
  getDataKey(name: string): string;
  get data(): DataMap;
}
interface Logger {
  log(message: string, ...args: any[]): void;
  warn(message: string, ...args: any[]): void;
  error(message: string, ...args: any[]): void;
  groupCollapsed(groupTitle?: string, ...args: any[]): void;
  groupEnd(): void;
}
declare class Guide {
  readonly logger: Logger;
  readonly warnedKeysByObject: WeakMap<any, Set<string>>;
  constructor(logger: Logger);
  warn(object: any, key: string, message: string): void;
}
interface Schema {
  controllerAttribute: string;
  actionAttribute: string;
  targetAttribute: string;
  targetAttributeForScope(identifier: string): string;
  outletAttributeForScope(identifier: string, outlet: string): string;
  keyMappings: {
    [key: string]: string;
  };
}
export declare const defaultSchema: Schema;
declare class TargetSet {
  readonly scope: Scope;
  constructor(scope: Scope);
  get element(): Element;
  get identifier(): string;
  get schema(): Schema;
  has(targetName: string): boolean;
  find(...targetNames: string[]): Element | undefined;
  findAll(...targetNames: string[]): Element[];
  private findTarget;
  private findAllTargets;
  private getSelectorForTargetName;
  private findLegacyTarget;
  private findAllLegacyTargets;
  private getLegacySelectorForTargetName;
  private deprecate;
  private get guide();
}
declare class OutletSet {
  readonly scope: Scope;
  readonly controllerElement: Element;
  constructor(scope: Scope, controllerElement: Element);
  get element(): Element;
  get identifier(): string;
  get schema(): Schema;
  has(outletName: string): boolean;
  find(...outletNames: string[]): Element | undefined;
  findAll(...outletNames: string[]): Element[];
  getSelectorForOutletName(outletName: string): string | null;
  private findOutlet;
  private findAllOutlets;
  private findElement;
  private findAllElements;
  private matchesElement;
}
declare class Scope {
  readonly schema: Schema;
  readonly element: Element;
  readonly identifier: string;
  readonly guide: Guide;
  readonly outlets: OutletSet;
  readonly targets: TargetSet;
  readonly classes: ClassMap;
  readonly data: DataMap;
  constructor(schema: Schema, element: Element, identifier: string, logger: Logger);
  findElement(selector: string): Element | undefined;
  findAllElements(selector: string): Element[];
  containsElement: (element: Element) => boolean;
  queryElements(selector: string): Element[];
  private get controllerSelector();
  private get isDocumentScope();
  private get documentScope();
}
type Constructor<T> = new (...args: any[]) => T;
type ActionDescriptorFilters = Record<string, ActionDescriptorFilter>;
type ActionDescriptorFilter = (options: ActionDescriptorFilterOptions) => boolean;
type ActionDescriptorFilterOptions = {
  name: string;
  value: boolean;
  event: Event;
  element: Element;
  controller: Controller<Element>;
};
interface ActionDescriptor {
  eventTarget: EventTarget;
  eventOptions: AddEventListenerOptions;
  eventName: string;
  identifier: string;
  methodName: string;
  keyFilter: string;
}
/** @internal */
export interface ElementObserverDelegate {
  matchElement(element: Element): boolean;
  matchElementsInTree(tree: Element): Element[];
  elementMatched?(element: Element): void;
  elementUnmatched?(element: Element): void;
  elementAttributeChanged?(element: Element, attributeName: string): void;
}
/** @internal */
export declare class ElementObserver {
  element: Element;
  started: boolean;
  private delegate;
  private elements;
  private mutationObserver;
  private mutationObserverInit;
  constructor(element: Element, delegate: ElementObserverDelegate);
  start(): void;
  pause(callback: () => void): void;
  stop(): void;
  refresh(): void;
  private processMutations;
  private processMutation;
  private processAttributeChange;
  private processRemovedNodes;
  private processAddedNodes;
  private matchElement;
  private matchElementsInTree;
  private processTree;
  private elementIsActive;
  private addElement;
  private removeElement;
}
/** @internal */
export interface AttributeObserverDelegate {
  elementMatchedAttribute?(element: Element, attributeName: string): void;
  elementAttributeValueChanged?(element: Element, attributeName: string): void;
  elementUnmatchedAttribute?(element: Element, attributeName: string): void;
}
/** @internal */
export declare class AttributeObserver implements ElementObserverDelegate {
  attributeName: string;
  private delegate;
  private elementObserver;
  constructor(element: Element, attributeName: string, delegate: AttributeObserverDelegate);
  get element(): Element;
  get selector(): string;
  start(): void;
  pause(callback: () => void): void;
  stop(): void;
  refresh(): void;
  get started(): boolean;
  matchElement(element: Element): boolean;
  matchElementsInTree(tree: Element): Element[];
  elementMatched(element: Element): void;
  elementUnmatched(element: Element): void;
  elementAttributeChanged(element: Element, attributeName: string): void;
}
/** @internal */
export interface SelectorObserverDelegate {
  selectorMatched(element: Element, selector: string, details: object): void;
  selectorUnmatched(element: Element, selector: string, details: object): void;
  selectorMatchElement?(element: Element, details: object): boolean;
}
/** @internal */
export declare class SelectorObserver implements ElementObserverDelegate {
  private readonly elementObserver;
  private readonly delegate;
  private readonly matchesByElement;
  private readonly details;
  _selector: string | null;
  constructor(element: Element, selector: string, delegate: SelectorObserverDelegate, details: object);
  get started(): boolean;
  get selector(): string | null;
  set selector(selector: string | null);
  start(): void;
  pause(callback: () => void): void;
  stop(): void;
  refresh(): void;
  get element(): Element;
  matchElement(element: Element): boolean;
  matchElementsInTree(tree: Element): Element[];
  elementMatched(element: Element): void;
  elementUnmatched(element: Element): void;
  elementAttributeChanged(element: Element, _attributeName: string): void;
  private selectorMatched;
  private selectorUnmatched;
}
/** @internal */
export interface StringMapObserverDelegate {
  getStringMapKeyForAttribute(attributeName: string): string | undefined;
  stringMapKeyAdded?(key: string, attributeName: string): void;
  stringMapValueChanged?(value: string | null, key: string, oldValue: string | null): void;
  stringMapKeyRemoved?(key: string, attributeName: string, oldValue: string | null): void;
}
/** @internal */
export declare class StringMapObserver {
  readonly element: Element;
  readonly delegate: StringMapObserverDelegate;
  private started;
  private stringMap;
  private mutationObserver;
  constructor(element: Element, delegate: StringMapObserverDelegate);
  start(): void;
  stop(): void;
  refresh(): void;
  private processMutations;
  private processMutation;
  private refreshAttribute;
  private stringMapKeyAdded;
  private stringMapValueChanged;
  private stringMapKeyRemoved;
  private get knownAttributeNames();
  private get currentAttributeNames();
  private get recordedAttributeNames();
}
/** @internal */
export interface Token {
  element: Element;
  attributeName: string;
  index: number;
  content: string;
}
/** @internal */
export interface TokenListObserverDelegate {
  tokenMatched(token: Token): void;
  tokenUnmatched(token: Token): void;
}
/** @internal */
export declare class TokenListObserver implements AttributeObserverDelegate {
  private attributeObserver;
  private delegate;
  private tokensByElement;
  constructor(element: Element, attributeName: string, delegate: TokenListObserverDelegate);
  get started(): boolean;
  start(): void;
  pause(callback: () => void): void;
  stop(): void;
  refresh(): void;
  get element(): Element;
  get attributeName(): string;
  elementMatchedAttribute(element: Element): void;
  elementAttributeValueChanged(element: Element): void;
  elementUnmatchedAttribute(element: Element): void;
  private tokensMatched;
  private tokensUnmatched;
  private tokenMatched;
  private tokenUnmatched;
  private refreshTokensForElement;
  private readTokensForElement;
}
/** @internal */
export interface ValueListObserverDelegate<T> {
  parseValueForToken(token: Token): T | undefined;
  elementMatchedValue(element: Element, value: T): void;
  elementUnmatchedValue(element: Element, value: T): void;
}
/** @internal */
export declare class ValueListObserver<T> implements TokenListObserverDelegate {
  private tokenListObserver;
  private delegate;
  private parseResultsByToken;
  private valuesByTokenByElement;
  constructor(element: Element, attributeName: string, delegate: ValueListObserverDelegate<T>);
  get started(): boolean;
  start(): void;
  stop(): void;
  refresh(): void;
  get element(): Element;
  get attributeName(): string;
  tokenMatched(token: Token): void;
  tokenUnmatched(token: Token): void;
  private fetchParseResultForToken;
  private fetchValuesByTokenForElement;
  private parseToken;
}
declare class Action {
  readonly element: Element;
  readonly index: number;
  readonly eventTarget: EventTarget;
  readonly eventName: string;
  readonly eventOptions: AddEventListenerOptions;
  readonly identifier: string;
  readonly methodName: string;
  readonly keyFilter: string;
  readonly schema: Schema;
  static forToken(token: Token, schema: Schema): Action;
  constructor(element: Element, index: number, descriptor: Partial<ActionDescriptor>, schema: Schema);
  toString(): string;
  shouldIgnoreKeyboardEvent(event: Event): boolean;
  shouldIgnoreMouseEvent(event: MouseEvent): boolean;
  get params(): {
    [key: string]: any;
  };
  private get eventTargetName();
  private get keyMappings();
  private keyFilterDissatisfied;
}
declare class Binding {
  readonly context: Context;
  readonly action: Action;
  constructor(context: Context, action: Action);
  get index(): number;
  get eventTarget(): EventTarget;
  get eventOptions(): AddEventListenerOptions;
  get identifier(): string;
  handleEvent(event: Event): void;
  get eventName(): string;
  get method(): Function;
  private applyEventModifiers;
  private prepareActionEvent;
  private invokeWithEvent;
  private handleActionError;
  private willBeInvokedByEvent;
  private get controller();
  private get methodName();
  private get element();
  private get scope();
}
interface ErrorHandler {
  handleError(error: Error, message: string, detail: object): void;
}
interface BindingObserverDelegate extends ErrorHandler {
  bindingConnected(binding: Binding): void;
  bindingDisconnected(binding: Binding, clearEventListeners?: boolean): void;
}
declare class EventListener implements EventListenerObject {
  readonly eventTarget: EventTarget;
  readonly eventName: string;
  readonly eventOptions: AddEventListenerOptions;
  private unorderedBindings;
  constructor(eventTarget: EventTarget, eventName: string, eventOptions: AddEventListenerOptions);
  connect(): void;
  disconnect(): void;
  bindingConnected(binding: Binding): void;
  bindingDisconnected(binding: Binding): void;
  handleEvent(event: Event): void;
  hasBindings(): boolean;
  get bindings(): Binding[];
}
declare class Dispatcher implements BindingObserverDelegate {
  readonly application: Application;
  private eventListenerMaps;
  private started;
  constructor(application: Application);
  start(): void;
  stop(): void;
  get eventListeners(): EventListener[];
  bindingConnected(binding: Binding): void;
  bindingDisconnected(binding: Binding, clearEventListeners?: boolean): void;
  static dispatchWithPendingActions(dispatcher: Dispatcher, element: Element, event: Event): void;
  private ancestorContextForAction;
  private parseAction;
  handleError(error: Error, message: string, detail?: object): void;
  private clearEventListenersForBinding;
  private removeMappedEventListenerFor;
  private fetchEventListenerForBinding;
  private fetchEventListener;
  private createEventListener;
  private fetchEventListenerMapForEventTarget;
  private cacheKey;
}
/** @internal */
interface Definition {
  identifier: string;
  controllerConstructor: ControllerConstructor;
}
declare class Module {
  readonly application: Application;
  readonly definition: Definition;
  private contextsByScope;
  private connectedContextsByElement;
  constructor(application: Application, definition: Definition);
  get identifier(): string;
  get controllerConstructor(): ControllerConstructor;
  get contexts(): Context[];
  connectContextForScope(scope: Scope, observed?: boolean): void;
  disconnectContextForScope(scope: Scope): void;
  getConnectedContextForElement(element: Element): Context | undefined;
  private fetchContextForScope;
}
/** @internal */
export declare class Multimap<K, V> {
  private valuesByKey;
  constructor();
  get keys(): K[];
  get values(): V[];
  get size(): number;
  add(key: K, value: V): void;
  delete(key: K, value: V): void;
  has(key: K, value: V): boolean;
  hasKey(key: K): boolean;
  hasValue(value: V): boolean;
  getValuesForKey(key: K): V[];
  getKeysForValue(value: V): K[];
}
/** @internal */
export declare class IndexedMultimap<K, V> extends Multimap<K, V> {
  private keysByValue;
  constructor();
  get values(): V[];
  add(key: K, value: V): void;
  delete(key: K, value: V): void;
  hasValue(value: V): boolean;
  getKeysForValue(value: V): K[];
}
/** @internal */
export declare function add<K, V>(map: Map<K, Set<V>>, key: K, value: V): void;
/** @internal */
export declare function del<K, V>(map: Map<K, Set<V>>, key: K, value: V): void;
/** @internal */
export declare function fetch<K, V>(map: Map<K, Set<V>>, key: K): Set<V>;
/** @internal */
export declare function prune<K, V>(map: Map<K, Set<V>>, key: K): void;
interface TargetObserverDelegate {
  targetConnected(element: Element, name: string): void;
  targetDisconnected(element: Element, name: string): void;
}
interface OutletObserverDelegate {
  outletConnected(outlet: Controller, element: Element, outletName: string): void;
  outletDisconnected(outlet: Controller, element: Element, outletName: string): void;
}
export declare class Context implements ErrorHandler, TargetObserverDelegate, OutletObserverDelegate {
  readonly module: Module;
  readonly scope: Scope;
  readonly controller: Controller;
  private bindingObserver;
  private valueObserver;
  private targetObserver;
  private outletObserver;
  private changeObserver?;
  constructor(module: Module, scope: Scope);
  connect(): void;
  private invokeConnect;
  refresh(): void;
  disconnect(): void;
  get application(): Application;
  get identifier(): string;
  get schema(): Schema;
  get dispatcher(): Dispatcher;
  get element(): Element;
  get parentElement(): Element | null;
  handleError(error: Error, message: string, detail?: object): void;
  logDebugActivity: (functionName: string, detail?: object) => void;
  targetConnected(element: Element, name: string): void;
  targetDisconnected(element: Element, name: string): void;
  outletConnected(outlet: Controller, element: Element, name: string): void;
  outletDisconnected(outlet: Controller, element: Element, name: string): void;
  invokeControllerMethod(methodName: string, ...args: any[]): void;
}
declare function OutletPropertiesBlessing<T>(constructor: Constructor<T>): any;
type ValueDefinitionMap = {
  [token: string]: ValueTypeDefinition;
};
type ValueTypeConstant = typeof Array | typeof Boolean | typeof Number | typeof Object | typeof String;
type ValueTypeDefault = Array<any> | boolean | number | Object | string;
type ValueTypeObject = Partial<{
  type: ValueTypeConstant;
  default: ValueTypeDefault;
}>;
type ValueTypeDefinition = ValueTypeConstant | ValueTypeDefault | ValueTypeObject;
type ControllerConstructor = Constructor<Controller>;
type DispatchOptions = Partial<{
  target: Element | Window | Document;
  detail: Object;
  prefix: string;
  bubbles: boolean;
  cancelable: boolean;
}>;
export declare class Controller<ElementType extends Element = Element> {
  static blessings: (typeof OutletPropertiesBlessing)[];
  static targets: string[];
  static outlets: string[];
  static values: ValueDefinitionMap;
  static get shouldLoad(): boolean;
  static afterLoad(_identifier: string, _application: Application): void;
  readonly context: Context;
  constructor(context: Context);
  get application(): Application;
  get scope(): Scope;
  get element(): ElementType;
  get identifier(): string;
  get targets(): TargetSet;
  get outlets(): OutletSet;
  get classes(): ClassMap;
  get data(): DataMap;
  initialize(): void;
  connect(): void;
  disconnect(): void;
  dispatch(eventName: string, { target, detail, prefix, bubbles, cancelable }?: DispatchOptions): CustomEvent<Object>;
  actionHandlerMissing?(methodName: string, event: ActionEvent): unknown;
}
interface ScopeObserverDelegate extends ErrorHandler {
  createScopeForElementAndIdentifier(element: Element, identifier: string): Scope;
  scopeConnected(scope: Scope, observed?: boolean): void;
  scopeDisconnected(scope: Scope): void;
}
declare class Router implements ScopeObserverDelegate {
  readonly application: Application;
  private scopeObserver;
  private scopesByIdentifier;
  private modulesByIdentifier;
  private readonly loggedUnregisteredIdentifiers;
  constructor(application: Application);
  get element(): Element;
  get schema(): Schema;
  get logger(): Logger;
  get controllerAttribute(): string;
  get modules(): Module[];
  get contexts(): Context[];
  start(): void;
  stop(): void;
  loadDefinition(definition: Definition): void;
  unloadIdentifier(identifier: string): void;
  getContextForElementAndIdentifier(element: Element, identifier: string): Context | undefined;
  proposeToConnectScopeForElementAndIdentifier(element: Element, identifier: string): void;
  handleError(error: Error, message: string, detail: any): void;
  createScopeForElementAndIdentifier(element: Element, identifier: string): Scope;
  scopeConnected(scope: Scope, observed?: boolean): void;
  scopeDisconnected(scope: Scope): void;
  private connectModule;
  private disconnectModule;
}
export declare class Application implements ErrorHandler {
  readonly element: Element;
  readonly schema: Schema;
  readonly dispatcher: Dispatcher;
  readonly router: Router;
  readonly actionDescriptorFilters: ActionDescriptorFilters;
  logger: Logger;
  debug: boolean;
  static start(element?: Element, schema?: Schema): Application;
  constructor(element?: Element, schema?: Schema);
  start(): Promise<void>;
  stop(): void;
  register(identifier: string, controllerConstructor: ControllerConstructor): void;
  registerActionOption(name: string, filter: ActionDescriptorFilter): void;
  load(...definitions: Definition[]): void;
  load(definitions: Definition[]): void;
  unload(...identifiers: string[]): void;
  unload(identifiers: string[]): void;
  get controllers(): Controller[];
  getControllerForElementAndIdentifier(element: Element, identifier: string): Controller | null;
  handleError(error: Error, message: string, detail: object): void;
  private warnAboutOverriddenReservedProperties;
  logDebugActivity: (identifier: string, functionName: string, detail?: object) => void;
  private logFormattedMessage;
}
/** @internal */
type ElementConstructor = new () => Element;
/** @internal */
type TargetDefinitions = Record<string, ElementConstructor>;
/** @internal */
type OutletDefinitions = Record<string, new (context: Context) => Controller>;
type ValueConstructor = StringConstructor | NumberConstructor | BooleanConstructor | ArrayConstructor | ObjectConstructor;
declare const valueType: unique symbol;
/** @internal */
type TypedValueDefinition<T> = {
  type: ValueConstructor;
  default?: T;
} & {
  readonly [valueType]: T;
};
type ValueDefinition = ValueConstructor | string | number | boolean | readonly unknown[] | {
  type?: ValueConstructor;
  default?: unknown;
};
/** @internal */
type ValueDefinitions = Record<string, ValueDefinition>;
type ListOf<E> = [E] extends [never] ? unknown[] : Widen<E>[];
type RecordOf<T> = [keyof T] extends [never] ? Record<string, unknown> : { -readonly [K in keyof T]: Widen<T[K]>; };
type Widen<T> = T extends string ? string : T extends number ? number : T extends boolean ? boolean : T extends readonly (infer E)[] ? ListOf<E> : T extends object ? RecordOf<T> : T;
/** @internal */
type ValueOf<D> = D extends {
  readonly [valueType]: infer T;
} ? T : D extends StringConstructor ? string : D extends NumberConstructor ? number : D extends BooleanConstructor ? boolean : D extends ArrayConstructor ? unknown[] : D extends ObjectConstructor ? Record<string, unknown> : D extends {
  type: infer T;
  default: infer A;
} ? T extends ArrayConstructor ? A extends readonly (infer E)[] ? ListOf<E> : unknown[] : T extends ObjectConstructor ? RecordOf<A> : ValueOf<T> : D extends {
  type: infer T;
} ? ValueOf<T> : D extends {
  default: infer A;
} ? Widen<A> : Widen<D>;
type CamelCase<S extends string> = S extends `${infer A}-${infer B}` ? CamelCase<`${A}${Capitalize<B>}`> : S extends `${infer A}_${infer B}` ? CamelCase<`${A}${Capitalize<B>}`> : S;
/** @internal */
type GeneratedMembers<T extends TargetDefinitions, V extends ValueDefinitions, C extends string, O extends OutletDefinitions> = { readonly [K in keyof T & string as `${K}Target`]: InstanceType<T[K]>; } & { readonly [K in keyof T & string as `${K}Targets`]: InstanceType<T[K]>[]; } & { readonly [K in keyof T & string as `has${Capitalize<K>}Target`]: boolean; } & { [K in keyof V & string as `${CamelCase<K>}Value`]: ValueOf<V[K]>; } & { readonly [K in keyof V & string as `has${Capitalize<CamelCase<K>>}Value`]: boolean; } & { readonly [K in C as `${K}Class`]: string; } & { readonly [K in C as `${K}Classes`]: string[]; } & { readonly [K in C as `has${Capitalize<K>}Class`]: boolean; } & { readonly [K in keyof O & string as `${CamelCase<K>}Outlet`]: InstanceType<O[K]>; } & { readonly [K in keyof O & string as `${CamelCase<K>}Outlets`]: InstanceType<O[K]>[]; } & { readonly [K in keyof O & string as `${CamelCase<K>}OutletElement`]: Element; } & { readonly [K in keyof O & string as `${CamelCase<K>}OutletElements`]: Element[]; } & { readonly [K in keyof O & string as `has${Capitalize<CamelCase<K>>}Outlet`]: boolean; };
/** @internal */
type TypedControllerClass<Members, El extends Element> = Omit<typeof Controller, 'prototype'> & {
  new (context: Context): Controller<El> & Members;
  readonly prototype: Controller<El> & Members;
};
/**
 * Declares a value with a type that its constructor and its default cannot give, like `typedValue<'sm' | 'md'>(String, 'md')`.
 */
export declare function typedValue<T>(type: ValueConstructor, defaultValue?: T): TypedValueDefinition<T>;
/**
 * Builds a controller class from a definition object, and types the members Synapse generates from it.
 *
 * The class only sets the static `targets`, `values`, `classes` and `outlets`, so the members behave as in `Controller`.
 */
export declare function TypedController<const T extends TargetDefinitions = {}, const V extends ValueDefinitions = {}, const C extends string = never, const O extends OutletDefinitions = {}, const E extends ElementConstructor = ElementConstructor>(definition?: {
  element?: E;
  targets?: T;
  values?: V;
  classes?: readonly C[];
  outlets?: O;
}): TypedControllerClass<GeneratedMembers<T, V, C, O>, InstanceType<E>>;
type WatchOptions = {
  immediate?: boolean;
};
/** @internal */
interface Watchers<T extends TargetDefinitions, V extends ValueDefinitions, O extends OutletDefinitions> {
  watchValue<K extends keyof V & string>(name: K, callback: (value: ValueOf<V[K]>, previous: ValueOf<V[K]>) => void, options?: {
    immediate?: false;
  }): void;
  watchValue<K extends keyof V & string>(name: K, callback: (value: ValueOf<V[K]>, previous: ValueOf<V[K]> | undefined) => void, options: WatchOptions): void;
  watchTarget<K extends keyof T & string>(name: K, handlers: {
    connected?: (element: InstanceType<T[K]>) => void;
    disconnected?: (element: InstanceType<T[K]>) => void;
  }, options?: WatchOptions): void;
  watchOutlet<K extends keyof O & string>(name: K, handlers: {
    connected?: (outlet: InstanceType<O[K]>, element: Element) => void;
    disconnected?: (outlet: InstanceType<O[K]>, element: Element) => void;
  }, options?: WatchOptions): void;
}
/**
 * Builds a controller class as `TypedController()` does, with `watchValue()`, `watchTarget()` and `watchOutlet()`.
 *
 * These methods replace the Synapse callbacks found by name, and TypeScript checks their names and parameters.
 * Watchers are added in `connect()` or later, and dropped at disconnect.
 */
export declare function WatchedController<const T extends TargetDefinitions = {}, const V extends ValueDefinitions = {}, const C extends string = never, const O extends OutletDefinitions = {}, const E extends ElementConstructor = ElementConstructor>(definition?: {
  element?: E;
  targets?: T;
  values?: V;
  classes?: readonly C[];
  outlets?: O;
}): TypedControllerClass<GeneratedMembers<T, V, C, O> & Watchers<T, V, O>, InstanceType<E>>;
export type { ActionEvent, ControllerConstructor, Definition, ElementConstructor, GeneratedMembers, OutletDefinitions, Schema, TargetDefinitions, TypedControllerClass, TypedValueDefinition, ValueDefinitions, ValueOf, Watchers };
