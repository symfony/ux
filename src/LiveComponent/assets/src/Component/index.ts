import type { BackendAction, BackendInterface } from '../Backend/Backend';
import type BackendRequest from '../Backend/BackendRequest';
import BackendResponse from '../Backend/BackendResponse';
import type { Download } from '../Backend/BackendResponse';
import { findChildren, findComponents, registerComponent, unregisterComponent } from '../ComponentRegistry';
import { elementBelongsToThisComponent, getValueFromElement, htmlToElement } from '../dom_utils';
import HookManager from '../HookManager';
import { executeMorphdom } from '../morphdom';
import ExternalMutationTracker from '../Rendering/ExternalMutationTracker';
import { normalizeModelName } from '../string_utils';
import isHttpUrl from '../Util/isHttpUrl';
import type { ElementDriver } from './ElementDriver';
import type { PluginInterface } from './plugins/PluginInterface';
import UnsyncedInputsTracker from './UnsyncedInputsTracker';
import ValueStore from './ValueStore';

declare const Turbo: any;

// Must match BatchActionController::MAX_ACTIONS_PER_BATCH on the PHP side.
export const MAX_ACTIONS_PER_BATCH = 50;

type MaybePromise<T = void> = T | Promise<T>;

export type ComponentHooks = {
    connect: (component: Component) => MaybePromise;
    disconnect: (component: Component) => MaybePromise;
    'request:started': (requestConfig: any) => MaybePromise;
    'render:started': (
        html: string,
        backendResponse: BackendResponse,
        controls: { shouldRender: boolean }
    ) => MaybePromise;
    'render:finished': (component: Component) => MaybePromise;
    'response:error': (backendResponse: BackendResponse, controls: { displayError: boolean }) => MaybePromise;
    'loading.state:started': (element: HTMLElement, request: BackendRequest) => MaybePromise;
    'loading.state:finished': (element: HTMLElement) => MaybePromise;
    'model:set': (model: string, value: any, component: Component) => MaybePromise;
};

export type ComponentHookName = keyof ComponentHooks;

export type ComponentHookCallback<T extends string = ComponentHookName> = T extends ComponentHookName
    ? ComponentHooks[T]
    : (...args: any[]) => MaybePromise;

export default class Component {
    readonly element: HTMLElement;
    readonly name: string;
    // key is the string event name and value is an array of action names
    readonly listeners: Map<string, string[]>;
    private backend: BackendInterface;
    readonly elementDriver: ElementDriver;
    id: string | null;

    /**
     * A fingerprint that identifies the props/input that was used on
     * the server to create this component, especially if it was a
     * child component. This is sent back to the server and can be used
     * to determine if any "input" to the child component changed and thus,
     * if the child component needs to be re-rendered.
     */
    fingerprint = '';

    readonly valueStore: ValueStore;
    private readonly unsyncedInputsTracker: UnsyncedInputsTracker;
    private hooks: HookManager;

    defaultDebounce = 150;

    private backendRequest: BackendRequest | null = null;
    /** Actions that are waiting to be executed */
    private pendingActions: BackendAction[] = [];
    /** Files that are waiting to be sent */
    private pendingFiles: { [key: string]: HTMLInputElement } = {};
    /** Is a request waiting to be made? */
    private isRequestPending = false;
    /** Was a re-render asked for since the last request started? It is still owed when an action skips the render. */
    private isRenderRequested = false;
    /** Once removed, the component is done: it must never talk to the server again. */
    private isRemoved = false;
    /** Current "timeout" before the pending request should be sent. */
    private requestDebounceTimeout: number | null = null;
    private nextRequestPromise: Promise<BackendResponse>;
    private nextRequestPromiseResolve: (response: BackendResponse) => any;

    private externalMutationTracker: ExternalMutationTracker;

    /**
     * @param element The root element
     * @param name    The name of the component
     * @param props   Readonly component props
     * @param listeners Array of event -> action listeners
     * @param id      Some unique id to identify this component. Needed to be a child component
     * @param backend Backend instance for updating
     * @param elementDriver Class to get "model" name from any element.
     */
    constructor(
        element: HTMLElement,
        name: string,
        props: any,
        listeners: Array<{ event: string; action: string }>,
        id: string | null,
        backend: BackendInterface,
        elementDriver: ElementDriver
    ) {
        this.element = element;
        this.name = name;
        this.backend = backend;
        this.elementDriver = elementDriver;
        this.id = id;

        this.listeners = new Map();
        listeners.forEach((listener) => {
            if (!this.listeners.has(listener.event)) {
                this.listeners.set(listener.event, []);
            }
            this.listeners.get(listener.event)?.push(listener.action);
        });

        this.valueStore = new ValueStore(props);
        this.unsyncedInputsTracker = new UnsyncedInputsTracker(this, elementDriver);
        this.hooks = new HookManager();
        this.resetPromise();

        this.externalMutationTracker = new ExternalMutationTracker(this.element, (element: Element) =>
            elementBelongsToThisComponent(element, this)
        );
        // start early to catch any mutations that happen before the component is connected
        // for example, the LoadingPlugin, which sets initial non-loading state
        this.externalMutationTracker.start();
    }

    /** The server ID before any pending external mutation of the root element. */
    getOriginalId(): string | null {
        this.externalMutationTracker.handlePendingChanges();
        const originalIds = this.externalMutationTracker.getOriginalIds();

        return originalIds.has(this.element) ? originalIds.get(this.element)! : this.element.getAttribute('id');
    }

    addPlugin(plugin: PluginInterface) {
        plugin.attachToComponent(this);
    }

    connect(): void {
        registerComponent(this);
        this.hooks.triggerHook('connect', this);
        this.unsyncedInputsTracker.activate();
        this.externalMutationTracker.start();
    }

    disconnect(): void {
        unregisterComponent(this);
        this.hooks.triggerHook('disconnect', this);
        this.clearRequestDebounceTimeout();
        this.unsyncedInputsTracker.deactivate();
        this.externalMutationTracker.stop();
    }

    on<T extends string | ComponentHookName = ComponentHookName>(
        hookName: T,
        callback: ComponentHookCallback<T>
    ): void {
        this.hooks.register(hookName, callback);
    }

    off<T extends string | ComponentHookName = ComponentHookName>(
        hookName: T,
        callback: ComponentHookCallback<T>
    ): void {
        this.hooks.unregister(hookName, callback);
    }

    set(model: string, value: any, reRender = false, debounce: number | boolean = false): Promise<BackendResponse> {
        const promise = this.nextRequestPromise;
        const modelName = normalizeModelName(model);

        if (!this.valueStore.has(modelName)) {
            throw new Error(`Invalid model name "${model}".`);
        }
        const isChanged = this.valueStore.set(modelName, value);

        this.hooks.triggerHook('model:set', model, value, this);

        // the model's data is no longer unsynced
        this.unsyncedInputsTracker.markModelAsSynced(modelName);

        // don't bother re-rendering if the value didn't change
        if (reRender && isChanged) {
            this.isRenderRequested = true;
            this.debouncedStartRequest(debounce);
        }

        return promise;
    }

    getData(model: string): any {
        const modelName = normalizeModelName(model);
        if (!this.valueStore.has(modelName)) {
            throw new Error(`Invalid model "${model}".`);
        }

        return this.valueStore.get(modelName);
    }

    action(name: string, args: any = {}, debounce: number | boolean = false): Promise<BackendResponse> {
        const promise = this.nextRequestPromise;
        this.pendingActions.push({
            name,
            args,
        });

        this.debouncedStartRequest(debounce);

        return promise;
    }

    files(key: string, input: HTMLInputElement): void {
        this.pendingFiles[key] = input;
    }

    render(): Promise<BackendResponse> {
        const promise = this.nextRequestPromise;
        this.isRenderRequested = true;
        this.tryStartingRequest();

        return promise;
    }

    /**
     * Returns an array of models the user has modified, but whose model has not
     * yet been updated.
     */
    getUnsyncedModels(): string[] {
        return this.unsyncedInputsTracker.getUnsyncedModels();
    }

    emit(name: string, data: any, onlyMatchingComponentsNamed: string | null = null): void {
        this.performEmit(name, data, false, onlyMatchingComponentsNamed);
    }

    emitUp(name: string, data: any, onlyMatchingComponentsNamed: string | null = null): void {
        this.performEmit(name, data, true, onlyMatchingComponentsNamed);
    }

    emitSelf(name: string, data: any): void {
        this.doEmit(name, data);
    }

    private performEmit(name: string, data: any, emitUp: boolean, matchingName: string | null): void {
        const components: Component[] = findComponents(this, emitUp, matchingName);
        components.forEach((component) => {
            component.doEmit(name, data);
        });
    }

    private doEmit(name: string, data: any): void {
        if (!this.listeners.has(name)) {
            return;
        }

        // set actions but tell TypeScript it is an array of strings
        const actions = this.listeners.get(name) || [];
        actions.forEach((action) => {
            // debounce slightly to allow for multiple actions to queue
            this.action(action, data, 1);
        });
    }

    private isTurboEnabled(): boolean {
        return typeof Turbo !== 'undefined' && !this.element.closest('[data-turbo="false"]');
    }

    /**
     * Ends the component on the page.
     *
     * Once the final render and its events have been processed, polling stops and the
     * component leaves the registry. The element is then marked with `data-live-removing`
     * and left in place, so the page can animate it out without a live component still
     * answering for it.
     *
     * With no animation on `[data-live-removing]`, there is nothing to wait for and the
     * element goes on the next frame.
     */
    private removeFromPage(): void {
        this.isRemoved = true;
        this.disconnect();

        const element = this.element;

        // the props are what makes this element a live component: dropping them keeps
        // anything from re-hydrating it, here or on a later render
        for (const name of element.getAttributeNames()) {
            if (name.startsWith('data-live-') && name.endsWith('-value')) {
                element.removeAttribute(name);
            }
        }

        element.setAttribute('data-live-removing', '');

        // a transition only exists once the attribute has been applied, so give the browser
        // a frame to create it before asking what is running
        requestAnimationFrame(() => {
            const animations = (element.getAnimations?.({ subtree: true }) ?? [])
                // an endless animation would keep the element on the page forever
                .filter((animation) => animation.effect?.getComputedTiming().endTime !== Number.POSITIVE_INFINITY);

            Promise.allSettled(animations.map((animation) => animation.finished)).then(() => {
                element.remove();
            });
        });
    }

    private tryStartingRequest(): void {
        if (this.isRemoved) {
            // the element may still be on the page while it animates out, and it keeps its
            // listeners until then: a click must not reach a component that is already gone
            return;
        }

        if (!this.backendRequest) {
            this.performRequest();

            return;
        }

        // mark that a request is wanted
        this.isRequestPending = true;
    }

    private performRequest(): void {
        // grab the resolve() function for the current promise
        const thisPromiseResolve = this.nextRequestPromiseResolve;
        // then create a fresh Promise, so any future .then() apply to it
        this.resetPromise();

        // any fields that were modified will now be sent on this request:
        // they are now "in sync" (with some exceptions noted inside)
        this.unsyncedInputsTracker.resetUnsyncedFields();

        const pendingFiles = this.pendingFiles;
        this.pendingFiles = {};
        const sentFiles: Array<{ key: string; input: HTMLInputElement; files: File[] }> = [];
        const filesToSend: { [key: string]: FileList } = {};
        for (const [key, value] of Object.entries(pendingFiles)) {
            if (value.files) {
                filesToSend[key] = value.files;
            }
            sentFiles.push({ key, input: value, files: value.files ? Array.from(value.files) : [] });
        }

        // Cap each batch at MAX_ACTIONS_PER_BATCH; the overflow stays queued and
        // ships in a follow-up request via the isRequestPending mechanism below.
        const actionsToSend = this.pendingActions.slice(0, MAX_ACTIONS_PER_BATCH);
        const remainingActions = this.pendingActions.slice(MAX_ACTIONS_PER_BATCH);

        const requestConfig = {
            props: this.valueStore.getOriginalProps(),
            actions: actionsToSend,
            updated: this.valueStore.getDirtyProps(),
            children: {},
            updatedPropsFromParent: this.valueStore.getUpdatedPropsFromParent(),
            files: filesToSend,
        };
        this.hooks.triggerHook('request:started', requestConfig);
        this.backendRequest = this.backend.makeRequest(
            requestConfig.props,
            requestConfig.actions,
            requestConfig.updated,
            requestConfig.children,
            requestConfig.updatedPropsFromParent,
            requestConfig.files
        );
        this.hooks.triggerHook('loading.state:started', this.element, this.backendRequest);
        const historyEntryKey = this.getCurrentHistoryEntryKey();
        const requestUrl = window.location.pathname + window.location.search;

        this.pendingActions = remainingActions;
        this.valueStore.flushDirtyPropsToPending();
        this.isRequestPending = remainingActions.length > 0;
        const isRenderRequested = this.isRenderRequested;
        this.isRenderRequested = false;

        this.backendRequest.promise.then(async (response) => {
            const backendResponse = new BackendResponse(response);
            const headers = backendResponse.response.headers;

            // clear sent files inputs
            for (const { key, input, files } of sentFiles) {
                if (this.pendingFiles[key] === input) {
                    continue;
                }
                const currentFiles = input.files ? Array.from(input.files) : [];
                if (
                    currentFiles.length === files.length &&
                    currentFiles.every((file, index) => file === files[index])
                ) {
                    input.value = '';
                }
            }

            const html = await backendResponse.getBody();

            // if the response does not contain a component, render as an error
            if (
                !headers.get('Content-Type')?.includes('application/vnd.live-component+html') &&
                !headers.get('X-Live-Redirect') &&
                !headers.has('X-Live-Remove')
            ) {
                const controls = { displayError: true };
                this.valueStore.pushPendingPropsBackToDirty();
                // the props wait for the next request, and so does their re-render
                this.isRenderRequested ||= isRenderRequested;
                this.hooks.triggerHook('loading.state:finished', this.element);
                this.hooks.triggerHook('response:error', backendResponse, controls);

                if (controls.displayError) {
                    this.renderError(html, backendResponse.isHtmlPage());
                }

                this.backendRequest = null;
                thisPromiseResolve(backendResponse);

                if (this.isRequestPending) {
                    this.isRequestPending = false;
                    this.performRequest();
                }

                return response;
            }

            // The render carries the usual LiveComponent instructions. Make this component
            // terminal before processing them, so a synchronous event handler cannot start
            // another request on the component that is about to leave.
            if (backendResponse.isRemoved()) {
                this.isRemoved = true;
                this.processRerender(html, backendResponse);

                this.backendRequest = null;
                thisPromiseResolve(backendResponse);

                this.removeFromPage();

                return response;
            }

            // Skip the URL update if the user navigated away while the request was pending
            const liveUrl = backendResponse.getLiveUrl();
            if (liveUrl && this.element.isConnected && this.isOnSamePage(historyEntryKey, requestUrl)) {
                history.replaceState(
                    history.state,
                    '',
                    new URL(liveUrl + window.location.hash, window.location.origin)
                );
            }

            this.processRerender(html, backendResponse);

            // an action skipped the render, but something sent with it still needs one
            if (isRenderRequested && backendResponse.isRenderSkipped()) {
                this.isRenderRequested = true;
                this.isRequestPending = true;
            }

            // finally resolve this promise
            this.backendRequest = null;
            thisPromiseResolve(backendResponse);

            // do we already have another request pending?
            if (this.isRequestPending) {
                this.isRequestPending = false;
                this.performRequest();
            }

            return response;
        });
    }

    private processRerender(html: string, backendResponse: BackendResponse) {
        const controls = { shouldRender: true };
        this.hooks.triggerHook('render:started', html, backendResponse, controls);
        // used to notify that the component doesn't live on the page anymore
        if (!controls.shouldRender) {
            return;
        }

        const redirectUrl = backendResponse.response.headers.get('Location');
        if (redirectUrl) {
            // action returned a redirect
            // a browser refuses these schemes in the Location of a real redirect
            if (!isHttpUrl(redirectUrl)) {
                throw new Error(`Redirecting to "${redirectUrl}" is not allowed: only HTTP and HTTPS URLs are.`);
            }

            if (this.isTurboEnabled()) {
                Turbo.visit(redirectUrl);
            } else {
                window.location.href = redirectUrl;
            }

            return;
        }

        // remove the loading behavior now so that when we morphdom
        // "diffs" the elements, any loading differences will not cause
        // elements to appear different unnecessarily
        this.hooks.triggerHook('loading.state:finished', this.element);

        /**
         * For any models modified since the last request started, grab
         * their value now: we will re-set them after the new data from
         * the server has been processed.
         */
        const modifiedModelValues: any = {};
        Object.keys(this.valueStore.getDirtyProps()).forEach((modelName) => {
            modifiedModelValues[modelName] = this.valueStore.get(modelName);
        });

        let newElement: HTMLElement;
        try {
            newElement = htmlToElement(html);

            if (!newElement.matches('[data-controller~=live]')) {
                throw new Error('A live component template must contain a single root controller element.');
            }
        } catch (error) {
            console.error(`There was a problem with the '${this.name}' component HTML returned:`, {
                id: this.id,
            });
            throw error;
        }

        // make sure we've processed all external changes before morphing
        this.externalMutationTracker.handlePendingChanges();
        this.externalMutationTracker.stop();
        if (backendResponse.isRenderSkipped()) {
            this.applyValuesOfSkippedRender(newElement);
        } else {
            executeMorphdom(
                this.element,
                newElement,
                this.unsyncedInputsTracker.getUnsyncedInputs(),
                (element: HTMLElement) => getValueFromElement(element, this.valueStore),
                this.externalMutationTracker,
                findChildren(this)
            );
        }
        this.externalMutationTracker.start();

        const newProps = this.elementDriver.getComponentProps();
        this.valueStore.reinitializeAllProps(newProps);

        const eventsToEmit = this.elementDriver.getEventsToEmit();
        const browserEventsToDispatch = this.elementDriver.getBrowserEventsToDispatch();

        // reset the modified values back to their client-side version
        Object.keys(modifiedModelValues).forEach((modelName) => {
            this.valueStore.set(modelName, modifiedModelValues[modelName]);
        });

        eventsToEmit.forEach(({ event, data, target, componentName }) => {
            if (target === 'up') {
                this.emitUp(event, data, componentName);

                return;
            }

            if (target === 'self') {
                this.emitSelf(event, data);

                return;
            }

            this.emit(event, data, componentName);
        });

        browserEventsToDispatch.forEach(({ event, payload }) => {
            this.element.dispatchEvent(
                new CustomEvent(event, {
                    detail: payload,
                    bubbles: true,
                })
            );
        });

        // the render is done and the props are applied, so a download failing here must not
        // take the whole request down with it
        try {
            const downloadUrl = backendResponse.getDownloadUrl();
            const download = backendResponse.getDownload();

            if (downloadUrl) {
                triggerDownload({ url: downloadUrl });
            } else if (download) {
                triggerDownload(download);
            }
        } catch (error) {
            console.error('Could not start the download:', error);
        }

        this.hooks.triggerHook('render:finished', this);
    }

    /**
     * Takes the new props and events from the root element, and leaves the content alone.
     *
     * A value missing from the response is removed, or the events of the previous render would run again.
     */
    private applyValuesOfSkippedRender(newElement: HTMLElement): void {
        for (const name of [
            'data-live-props-value',
            'data-live-events-to-emit-value',
            'data-live-events-to-dispatch-value',
        ]) {
            const value = newElement.getAttribute(name);

            if (null === value) {
                this.element.removeAttribute(name);
            } else {
                this.element.setAttribute(name, value);
            }
        }
    }

    private calculateDebounce(debounce: number | boolean): number {
        if (debounce === true) {
            return this.defaultDebounce;
        }

        if (debounce === false) {
            return 0;
        }

        return debounce;
    }

    private clearRequestDebounceTimeout() {
        if (this.requestDebounceTimeout) {
            clearTimeout(this.requestDebounceTimeout);
            this.requestDebounceTimeout = null;
        }
    }

    private debouncedStartRequest(debounce: number | boolean) {
        this.clearRequestDebounceTimeout();
        // not render(): an action alone does not ask for a re-render
        this.requestDebounceTimeout = window.setTimeout(() => {
            this.tryStartingRequest();
        }, this.calculateDebounce(debounce));
    }

    // inspired by Livewire!
    private renderError(html: string, isHtmlPage: boolean): void {
        // closing it gives the focus back to the page, where the new dialog returns it in turn
        const previousDialog = document.querySelector<HTMLDialogElement>('dialog#live-component-error');
        previousDialog?.close();
        previousDialog?.remove();

        const dialog = document.createElement('dialog');
        dialog.id = 'live-component-error';
        Object.assign(dialog.style, {
            width: '100%',
            maxWidth: 'none',
            height: '100%',
            maxHeight: 'none',
            margin: '0',
            border: '0',
            padding: '0',
            backgroundColor: 'rgba(0, 0, 0, .5)',
            overscrollBehavior: 'contain',
        });

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.setAttribute('aria-label', 'Close');
        closeButton.textContent = '×';
        Object.assign(closeButton.style, {
            position: 'absolute',
            top: '10px',
            right: '50px',
            width: '30px',
            height: '30px',
            border: '0',
            borderRadius: '5px',
            padding: '0',
            backgroundColor: '#fff',
            color: '#000',
            font: '20px/30px sans-serif',
            cursor: 'pointer',
        });

        const iframe = document.createElement('iframe');
        Object.assign(iframe.style, {
            boxSizing: 'border-box',
            position: 'absolute',
            top: '50px',
            left: '50px',
            width: 'calc(100% - 100px)',
            height: 'calc(100% - 100px)',
            borderRadius: '5px',
            // an iframe is transparent: the text of a page without a background would overlap the page behind
            backgroundColor: 'Canvas',
        });

        dialog.append(closeButton, iframe);
        document.body.prepend(dialog);
        if (iframe.contentWindow) {
            const errorDocument = iframe.contentWindow.document;
            errorDocument.open();
            // the iframe has the origin of the page: like a browser, only parse an HTML page as HTML
            errorDocument.write(isHtmlPage ? html : '<pre></pre>');
            errorDocument.close();

            const pre = isHtmlPage ? null : errorDocument.querySelector('pre');
            if (pre) {
                pre.textContent = html;
            }

            const title = errorDocument.title || 'Error';
            dialog.setAttribute('aria-label', title);
            iframe.title = title;

            // the browser closes the dialog on Escape, except when the focus is in the iframe
            iframe.contentWindow.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    dialog.close();
                }
            });
        }

        dialog.addEventListener('close', () => dialog.remove());
        // the dialog covers the page: this is a click around the iframe, or on the close button
        dialog.addEventListener('click', () => dialog.close());
        dialog.showModal();
    }

    private resetPromise(): void {
        this.nextRequestPromise = new Promise((resolve) => {
            this.nextRequestPromiseResolve = resolve;
        });
    }

    /**
     * Called on a child component after the parent component render has requested
     * that the child component update its props & re-render if necessary.
     */
    _updateFromParentProps(props: any) {
        // push props directly down onto the value store
        const isChanged = this.valueStore.storeNewPropsFromParent(props);

        if (isChanged) {
            this.render();
        }
    }

    /**
     * Returns the key of the current history entry, or null when the browser does not support the Navigation API.
     */
    private getCurrentHistoryEntryKey(): string | null {
        return (window as any).navigation?.currentEntry?.key ?? null;
    }

    private isOnSamePage(historyEntryKey: string | null, requestUrl: string): boolean {
        if (this.getCurrentHistoryEntryKey() === historyEntryKey) {
            return true;
        }

        // A jump to an anchor creates a new history entry without leaving the page
        return window.location.pathname + window.location.search === requestUrl;
    }
}

/**
 * Makes the Component feel more like a JS-version of the PHP component:
 *
 *      // set model like properties
 *      component.firstName = 'Ryan';
 *
 *      // call a live action called "saveStatus" with a "status" arg
 *      component.saveStatus({ status: 'published' });
 */
export function proxifyComponent(component: Component): Component {
    return new Proxy(component, {
        get(component: Component, prop: string | symbol): any {
            // string check is to handle symbols
            if (prop in component || typeof prop !== 'string') {
                if (typeof component[prop as keyof typeof component] === 'function') {
                    const callable = component[prop as keyof typeof component] as (...args: any) => any;
                    return (...args: any) => {
                        return callable.apply(component, args);
                    };
                }

                // forward to public properties
                return Reflect.get(component, prop);
            }

            // return model
            if (component.valueStore.has(prop)) {
                return component.getData(prop);
            }

            // protocol probes performed implicitly by JSON.stringify() ("toJSON") and
            // by promise assimilation ("then", e.g. `await component`) must not be
            // mistaken for actions: returning a callable would let those protocols
            // invoke it, queueing a real server action of that name
            if ('toJSON' === prop || 'then' === prop) {
                return undefined;
            }

            // try to call an action
            return (args: string[]) => {
                return component.action.apply(component, [prop, args]);
            };
        },

        set(target: Component, property: string, value: any): boolean {
            if (property in target) {
                // @ts-expect-error Ignoring potentially setting private properties
                target[property as keyof typeof target] = value;

                return true;
            }

            target.set(property, value);

            return true;
        },
    });
}

/**
 * Hands a file to the browser without leaving the page, either from a URL it fetches
 * itself or from a blob carried in the response.
 *
 * The object URL is revoked on a delay: revoking it in the same tick can cancel the
 * download in some browsers.
 */
function triggerDownload(download: Download | { url: string }): void {
    const fromUrl = 'url' in download;
    const href = fromUrl ? download.url : URL.createObjectURL(download.blob);
    const link = Object.assign(document.createElement('a'), {
        href,
        // an empty download attribute keeps the name the server sends. Note it is ignored
        // cross-origin, where the remote Content-Disposition decides instead
        download: fromUrl ? '' : download.filename,
        style: 'display: none',
    });

    if (link.protocol === 'javascript:') {
        throw new Error('JavaScript download URLs are not allowed.');
    }

    document.body.appendChild(link);
    link.click();

    setTimeout(() => {
        document.body.removeChild(link);
        if (!fromUrl) {
            URL.revokeObjectURL(href);
        }
    }, 75);
}
