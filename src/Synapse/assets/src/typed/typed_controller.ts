import type { Context } from '../core/context';
import { Controller } from '../core/controller';

/** @internal */
export type ElementConstructor = new () => Element;
/** @internal */
export type TargetDefinitions = Record<string, ElementConstructor>;
/** @internal */
export type OutletDefinitions = Record<string, new (context: Context) => Controller>;

type ValueConstructor =
    | StringConstructor
    | NumberConstructor
    | BooleanConstructor
    | ArrayConstructor
    | ObjectConstructor;

declare const valueType: unique symbol;

/** @internal */
export type TypedValueDefinition<T> = { type: ValueConstructor; default?: T } & { readonly [valueType]: T };

type ValueDefinition =
    | ValueConstructor
    | string
    | number
    | boolean
    | readonly unknown[]
    | { type?: ValueConstructor; default?: unknown };
/** @internal */
export type ValueDefinitions = Record<string, ValueDefinition>;

type ListOf<E> = [E] extends [never] ? unknown[] : Widen<E>[];
type RecordOf<T> = [keyof T] extends [never] ? Record<string, unknown> : { -readonly [K in keyof T]: Widen<T[K]> };
type Widen<T> = T extends string
    ? string
    : T extends number
      ? number
      : T extends boolean
        ? boolean
        : T extends readonly (infer E)[]
          ? ListOf<E>
          : T extends object
            ? RecordOf<T>
            : T;

/** @internal */
export type ValueOf<D> = D extends { readonly [valueType]: infer T }
    ? T
    : D extends StringConstructor
      ? string
      : D extends NumberConstructor
        ? number
        : D extends BooleanConstructor
          ? boolean
          : D extends ArrayConstructor
            ? unknown[]
            : D extends ObjectConstructor
              ? Record<string, unknown>
              : D extends { type: infer T; default: infer A }
                ? T extends ArrayConstructor
                    ? A extends readonly (infer E)[]
                        ? ListOf<E>
                        : unknown[]
                    : T extends ObjectConstructor
                      ? RecordOf<A>
                      : ValueOf<T>
                : D extends { type: infer T }
                  ? ValueOf<T>
                  : D extends { default: infer A }
                    ? Widen<A>
                    : Widen<D>;

type CamelCase<S extends string> = S extends `${infer A}-${infer B}`
    ? CamelCase<`${A}${Capitalize<B>}`>
    : S extends `${infer A}_${infer B}`
      ? CamelCase<`${A}${Capitalize<B>}`>
      : S;

/** @internal */
export type GeneratedMembers<
    T extends TargetDefinitions,
    V extends ValueDefinitions,
    C extends string,
    O extends OutletDefinitions,
> = {
    readonly [K in keyof T & string as `${K}Target`]: InstanceType<T[K]>;
} & {
    readonly [K in keyof T & string as `${K}Targets`]: InstanceType<T[K]>[];
} & {
    readonly [K in keyof T & string as `has${Capitalize<K>}Target`]: boolean;
} & {
    [K in keyof V & string as `${CamelCase<K>}Value`]: ValueOf<V[K]>;
} & {
    readonly [K in keyof V & string as `has${Capitalize<CamelCase<K>>}Value`]: boolean;
} & {
    readonly [K in C as `${K}Class`]: string;
} & {
    readonly [K in C as `${K}Classes`]: string[];
} & {
    readonly [K in C as `has${Capitalize<K>}Class`]: boolean;
} & {
    readonly [K in keyof O & string as `${CamelCase<K>}Outlet`]: InstanceType<O[K]>;
} & {
    readonly [K in keyof O & string as `${CamelCase<K>}Outlets`]: InstanceType<O[K]>[];
} & {
    readonly [K in keyof O & string as `${CamelCase<K>}OutletElement`]: Element;
} & {
    readonly [K in keyof O & string as `${CamelCase<K>}OutletElements`]: Element[];
} & {
    readonly [K in keyof O & string as `has${Capitalize<CamelCase<K>>}Outlet`]: boolean;
};

/** @internal */
export type TypedControllerClass<Members, El extends Element> = Omit<typeof Controller, 'prototype'> & {
    new (context: Context): Controller<El> & Members;
    readonly prototype: Controller<El> & Members;
};

/**
 * Declares a value with a type that its constructor and its default cannot give, like `typedValue<'sm' | 'md'>(String, 'md')`.
 */
export function typedValue<T>(type: ValueConstructor, defaultValue?: T): TypedValueDefinition<T> {
    return (defaultValue === undefined ? { type } : { type, default: defaultValue }) as TypedValueDefinition<T>;
}

/**
 * Builds a controller class from a definition object, and types the members Synapse generates from it.
 *
 * The class only sets the static `targets`, `values`, `classes` and `outlets`, so the members behave as in `Controller`.
 */
export function TypedController<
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
): TypedControllerClass<GeneratedMembers<T, V, C, O>, InstanceType<E>> {
    // Synapse never changes these static properties, so they can share the objects of the definition.
    return class extends Controller {
        static targets = Object.keys(definition.targets ?? {});
        static values = (definition.values ?? {}) as typeof Controller.values;
        static classes = (definition.classes ?? []) as unknown as string[];
        static outlets = Object.keys(definition.outlets ?? {});
    } as unknown as TypedControllerClass<GeneratedMembers<T, V, C, O>, InstanceType<E>>;
}
