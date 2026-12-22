import { Controller } from "@hotwired/stimulus";
interface Download {
  filename: string;
  blob: Blob;
}
declare class export_default$2 {
  response: Response;
  private body;
  private liveUrl;
  private download;
  private data;
  private parsePromise;
  constructor(response: Response);
  getBody(): Promise<string>;
  getDownload(): Download | null;
  getData(): Response | null;
  getLiveUrl(): string | null;
  getDownloadUrl(): string | null;
  isRemoved(): boolean;
  isRenderSkipped(): boolean;
  isHtmlPage(): boolean;
  private parse;
}
declare class export_default$1 {
  promise: Promise<Response>;
  actions: string[];
  updatedModels: string[];
  isResolved: boolean;
  constructor(promise: Promise<Response>, actions: string[], updateModels: string[]);
  containsOneOfActions(targetedActions: string[]): boolean;
  areAnyModelsUpdated(targetedModels: string[]): boolean;
}
interface ChildrenFingerprints {
  [key: string]: {
    fingerprint: string;
    tag: string;
  };
}
interface BackendInterface {
  makeRequest(props: any, actions: BackendAction[], updated: {
    [key: string]: any;
  }, children: ChildrenFingerprints, updatedPropsFromParent: {
    [key: string]: any;
  }, files: {
    [key: string]: FileList;
  }): export_default$1;
}
interface BackendAction {
  name: string;
  args: Record<string, string>;
}
interface ElementDriver {
  getModelName(element: HTMLElement): string | null;
  getComponentProps(): any;
  getEventsToEmit(): Array<{
    event: string;
    data: any;
    target: string | null;
    componentName: string | null;
  }>;
  getBrowserEventsToDispatch(): Array<{
    event: string;
    payload: any;
  }>;
}
interface PluginInterface {
  attachToComponent(component: Component): void;
}
declare class export_default {
  private props;
  private dirtyProps;
  private pendingProps;
  private updatedPropsFromParent;
  constructor(props: any);
  get(name: string): any;
  has(name: string): boolean;
  set(name: string, value: any): boolean;
  getOriginalProps(): any;
  getDirtyProps(): any;
  getUpdatedPropsFromParent(): any;
  flushDirtyPropsToPending(): void;
  reinitializeAllProps(props: any): void;
  pushPendingPropsBackToDirty(): void;
  storeNewPropsFromParent(props: any): boolean;
}
type MaybePromise<T = void> = T | Promise<T>;
type ComponentHooks = {
  connect: (component: Component) => MaybePromise;
  disconnect: (component: Component) => MaybePromise;
  'request:started': (requestConfig: any) => MaybePromise;
  'render:started': (html: string, backendResponse: export_default$2, controls: {
    shouldRender: boolean;
  }) => MaybePromise;
  'render:finished': (component: Component) => MaybePromise;
  'response:error': (backendResponse: export_default$2, controls: {
    displayError: boolean;
  }) => MaybePromise;
  'loading.state:started': (element: HTMLElement, request: export_default$1) => MaybePromise;
  'loading.state:finished': (element: HTMLElement) => MaybePromise;
  'model:set': (model: string, value: any, component: Component) => MaybePromise;
};
type ComponentHookName = keyof ComponentHooks;
type ComponentHookCallback<T extends string = ComponentHookName> = T extends ComponentHookName ? ComponentHooks[T] : (...args: any[]) => MaybePromise;
declare class Component {
  readonly element: HTMLElement;
  readonly name: string;
  readonly listeners: Map<string, string[]>;
  private backend;
  readonly elementDriver: ElementDriver;
  id: string | null;
  fingerprint: string;
  readonly valueStore: export_default;
  private readonly unsyncedInputsTracker;
  private hooks;
  defaultDebounce: number;
  private backendRequest;
  private pendingActions;
  private pendingFiles;
  private isRequestPending;
  private isRenderRequested;
  private isRemoved;
  private requestDebounceTimeout;
  private nextRequestPromise;
  private nextRequestPromiseResolve;
  private externalMutationTracker;
  constructor(element: HTMLElement, name: string, props: any, listeners: Array<{
    event: string;
    action: string;
  }>, id: string | null, backend: BackendInterface, elementDriver: ElementDriver);
  getOriginalId(): string | null;
  addPlugin(plugin: PluginInterface): void;
  connect(): void;
  disconnect(): void;
  on<T extends string | ComponentHookName = ComponentHookName>(hookName: T, callback: ComponentHookCallback<T>): void;
  off<T extends string | ComponentHookName = ComponentHookName>(hookName: T, callback: ComponentHookCallback<T>): void;
  set(model: string, value: any, reRender?: boolean, debounce?: number | boolean): Promise<export_default$2>;
  getData(model: string): any;
  action(name: string, args?: any, debounce?: number | boolean): Promise<export_default$2>;
  files(key: string, input: HTMLInputElement): void;
  render(): Promise<export_default$2>;
  getUnsyncedModels(): string[];
  emit(name: string, data: any, onlyMatchingComponentsNamed?: string | null): void;
  emitUp(name: string, data: any, onlyMatchingComponentsNamed?: string | null): void;
  emitSelf(name: string, data: any): void;
  private performEmit;
  private doEmit;
  private isTurboEnabled;
  private removeFromPage;
  private tryStartingRequest;
  private performRequest;
  private processRerender;
  private applyValuesOfSkippedRender;
  private calculateDebounce;
  private clearRequestDebounceTimeout;
  private debouncedStartRequest;
  private renderError;
  private resetPromise;
  _updateFromParentProps(props: any): void;
  private getCurrentHistoryEntryKey;
  private isOnSamePage;
}
export declare const getComponent: (element: HTMLElement) => Promise<Component>;
export interface LiveEvent extends CustomEvent {
  detail: {
    controller: LiveController;
    component: Component;
  };
}
export interface LiveController {
  element: HTMLElement;
  component: Component;
}
export default class LiveControllerDefault extends Controller<HTMLElement> implements LiveController {
  static values: {
    name: StringConstructor;
    url: StringConstructor;
    props: {
      type: ObjectConstructor;
      default: {};
    };
    propsUpdatedFromParent: {
      type: ObjectConstructor;
      default: {};
    };
    listeners: {
      type: ArrayConstructor;
      default: never[];
    };
    eventsToEmit: {
      type: ArrayConstructor;
      default: never[];
    };
    eventsToDispatch: {
      type: ArrayConstructor;
      default: never[];
    };
    debounce: {
      type: NumberConstructor;
      default: number;
    };
    fingerprint: {
      type: StringConstructor;
      default: string;
    };
    requestMethod: {
      type: StringConstructor;
      default: string;
    };
    fetchCredentials: {
      type: StringConstructor;
      default: string;
    };
  };
  readonly nameValue: string;
  readonly urlValue: string;
  readonly propsValue: any;
  propsUpdatedFromParentValue: any;
  readonly listenersValue: Array<{
    event: string;
    action: string;
  }>;
  readonly eventsToEmitValue: Array<{
    event: string;
    data: any;
    target: string | null;
    componentName: string | null;
  }>;
  readonly eventsToDispatchValue: Array<{
    event: string;
    payload: any;
  }>;
  readonly hasDebounceValue: boolean;
  readonly debounceValue: number;
  readonly fingerprintValue: string;
  readonly requestMethodValue: 'get' | 'post';
  readonly fetchCredentialsValue: RequestCredentials;
  private proxiedComponent;
  private mutationObserver;
  component: Component;
  pendingActionTriggerModelElement: HTMLElement | null;
  private elementEventListeners;
  private pendingFiles;
  private isComponentFresh;
  static backendFactory: (controller: LiveControllerDefault) => BackendInterface;
  initialize(): void;
  connect(): void;
  disconnect(): void;
  update(event: any): void;
  action(event: any): void;
  $render(): Promise<export_default$2>;
  emit(event: any): void;
  emitUp(event: any): void;
  emitSelf(event: any): void;
  $updateModel(model: string, value: any, shouldRender?: boolean, debounce?: number | boolean): Promise<export_default$2>;
  propsUpdatedFromParentValueChanged(): void;
  fingerprintValueChanged(): void;
  private getEmitDirectives;
  private createComponent;
  private connectComponent;
  private disconnectComponent;
  private handleInputEvent;
  private handleChangeEvent;
  private updateModelFromElementEvent;
  private dispatchEvent;
  private onMutations;
}
export { Component, type ComponentHooks };
