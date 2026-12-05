import type { Context } from '../core/context';
import { Controller } from '../core/controller';
import { namespaceCamelize } from '../core/string_helpers';
import {
    type ElementConstructor,
    type GeneratedMembers,
    type OutletDefinitions,
    type TargetDefinitions,
    type TypedControllerClass,
    type ValueDefinitions,
    type ValueOf,
    TypedController,
} from './typed_controller';

type WatchOptions = { immediate?: boolean };

/** @internal */
export interface Watchers<T extends TargetDefinitions, V extends ValueDefinitions, O extends OutletDefinitions> {
    watchValue<K extends keyof V & string>(
        name: K,
        callback: (value: ValueOf<V[K]>, previous: ValueOf<V[K]>) => void,
        options?: { immediate?: false }
    ): void;
    watchValue<K extends keyof V & string>(
        name: K,
        callback: (value: ValueOf<V[K]>, previous: ValueOf<V[K]> | undefined) => void,
        options: WatchOptions
    ): void;
    watchTarget<K extends keyof T & string>(
        name: K,
        handlers: {
            connected?: (element: InstanceType<T[K]>) => void;
            disconnected?: (element: InstanceType<T[K]>) => void;
        },
        options?: WatchOptions
    ): void;
    watchOutlet<K extends keyof O & string>(
        name: K,
        handlers: {
            connected?: (outlet: InstanceType<O[K]>, element: Element) => void;
            disconnected?: (outlet: InstanceType<O[K]>, element: Element) => void;
        },
        options?: WatchOptions
    ): void;
}

type Callback = (...args: any[]) => void;
type Handlers = { connected?: Callback; disconnected?: Callback };

/**
 * Builds a controller class as `TypedController()` does, with `watchValue()`, `watchTarget()` and `watchOutlet()`.
 *
 * These methods replace the Stimulus callbacks found by name, and TypeScript checks their names and parameters.
 * Watchers are added in `connect()` or later, and dropped at disconnect.
 */
export function WatchedController<
    const T extends TargetDefinitions = {},
    const V extends ValueDefinitions = {},
    const C extends string = never,
    const O extends OutletDefinitions = {},
    const E extends ElementConstructor = ElementConstructor,
>(
    definition: {
        element?: E;
        targets?: T;
        values?: V;
        classes?: readonly C[];
        outlets?: O;
    } = {}
): TypedControllerClass<GeneratedMembers<T, V, C, O> & Watchers<T, V, O>, InstanceType<E>> {
    class Watched extends (TypedController(definition) as unknown as typeof Controller) {
        // Null while the controller is disconnected.
        #hooks: Map<string, Set<Callback>> | null = null;

        constructor(context: Context) {
            super(context);
            // The context is wrapped rather than the controller, because a subclass cannot override it.
            // Its disconnect() calls the controller's disconnect() before stopping the observers, so the watchers still see the targets and outlets that leave with the controller.
            const { connect, disconnect } = context;
            context.connect = () => {
                this.#hooks = new Map();
                connect.call(context);
            };
            context.disconnect = () => {
                try {
                    disconnect.call(context);
                } finally {
                    this.#hooks?.forEach((_, hook) => delete (this as any)[hook]);
                    this.#hooks = null;
                }
            };
        }

        watchValue(name: string, callback: Callback, { immediate = false }: WatchOptions = {}): void {
            this.#watch(`${name}ValueChanged`, callback);
            if (immediate) {
                callback((this as any)[`${name}Value`]);
            }
        }

        watchTarget(name: string, handlers: Handlers, options?: WatchOptions): void {
            this.#watchPair(`${name}Target`, handlers, options, () =>
                this.targets.findAll(name).map((element) => [element])
            );
        }

        watchOutlet(name: string, handlers: Handlers, options?: WatchOptions): void {
            this.#watchPair(`${namespaceCamelize(name)}Outlet`, handlers, options, () =>
                this.outlets
                    .findAll(name)
                    .map((element) => [this.application.getControllerForElementAndIdentifier(element, name), element])
                    .filter(([outlet]) => outlet)
            );
        }

        #watchPair(
            hook: string,
            { connected, disconnected }: Handlers,
            { immediate = true }: WatchOptions = {},
            existing: () => unknown[][]
        ): void {
            this.#watch(`${hook}Connected`, connected);
            this.#watch(`${hook}Disconnected`, disconnected);
            if (immediate && connected) {
                existing().forEach((args) => connected(...args));
            }
        }

        // The callback goes on the instance at the first watcher, so that Stimulus does not parse a value nothing watches.
        // A callback written in the class still runs, before the watchers.
        #watch(hook: string, callback?: Callback): void {
            const hooks = this.#hooks;
            if (!hooks) {
                throw new Error('Add watchers in connect() or later');
            }
            let callbacks = hooks.get(hook);
            if (callback && !callbacks) {
                const own: Callback | undefined = (this as any)[hook];
                const all = (callbacks = new Set());
                hooks.set(hook, all);
                (this as any)[hook] = (...args: unknown[]) => {
                    try {
                        own?.apply(this, args);
                    } finally {
                        all.forEach((watcher) => {
                            try {
                                watcher(...args);
                            } catch (error) {
                                this.context.handleError(error as Error, `in the ${hook} watcher`);
                            }
                        });
                    }
                };
            }
            if (callback) {
                callbacks!.add(callback);
            }
        }
    }

    return Watched as unknown as TypedControllerClass<
        GeneratedMembers<T, V, C, O> & Watchers<T, V, O>,
        InstanceType<E>
    >;
}
