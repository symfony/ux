import { expectTypeOf, test } from 'vitest';
import { Controller, TypedController, typedValue } from '../../src/synapse';

class Panel extends Controller {
    open(): void {}
}
class Status extends Controller {}

const Members = TypedController({
    targets: { input: HTMLTextAreaElement, save: HTMLButtonElement },
    values: { max: Number },
    classes: ['over'],
});
declare const members: InstanceType<typeof Members>;

test('types every member generated from targets, values and classes', () => {
    expectTypeOf(members.inputTarget).toEqualTypeOf<HTMLTextAreaElement>();
    expectTypeOf(members.inputTargets).toEqualTypeOf<HTMLTextAreaElement[]>();
    expectTypeOf(members.hasInputTarget).toEqualTypeOf<boolean>();
    expectTypeOf(members.saveTarget).toEqualTypeOf<HTMLButtonElement>();
    expectTypeOf(members.maxValue).toEqualTypeOf<number>();
    expectTypeOf(members.hasMaxValue).toEqualTypeOf<boolean>();
    expectTypeOf(members.overClass).toEqualTypeOf<string>();
    expectTypeOf(members.overClasses).toEqualTypeOf<string[]>();
    expectTypeOf(members.hasOverClass).toEqualTypeOf<boolean>();
    expectTypeOf(members.element).toEqualTypeOf<Element>();

    members.maxValue = 3;
    members.dispatch('changed', { detail: { max: members.maxValue } });
});

test('rejects unknown members, wrong types and writes to read-only members', () => {
    // @ts-expect-error unknown target
    expectTypeOf(members.nopeTarget);
    // @ts-expect-error unknown value
    expectTypeOf(members.nopeValue);
    // @ts-expect-error unknown class
    expectTypeOf(members.nopeClass);
    // @ts-expect-error a number value
    members.maxValue = 'three';
    // @ts-expect-error targets are read-only
    members.inputTarget = document.createElement('textarea');
    // @ts-expect-error has* members are read-only
    members.hasMaxValue = true;
    // @ts-expect-error classes are read-only
    members.overClass = 'x';
    // @ts-expect-error the target is a textarea, not a select
    expectTypeOf(members.inputTarget.selectedIndex);
    // @ts-expect-error no watchers without WatchedController()
    members.watchValue('max', () => undefined);
});

test('types the members in a subclass', () => {
    class Counter extends Members {
        update(): void {
            expectTypeOf(this.inputTarget).toEqualTypeOf<HTMLTextAreaElement>();
            expectTypeOf(this.maxValue).toEqualTypeOf<number>();
        }
    }

    expectTypeOf<Counter>().toExtend<Controller>();
});

const Values = TypedController({
    values: {
        count: 280,
        title: 'hello',
        enabled: false,
        tags: ['a', 'b'],
        empty: [],
        number: Number,
        string: String,
        boolean: Boolean,
        array: Array,
        object: Object,
        step: { type: Number, default: 10 },
        label: { default: 'x' },
        typeOnly: { type: Boolean },
        list: { type: Array, default: ['a'] },
        emptyList: { type: Array, default: [] },
        config: { type: Object, default: { id: 1, name: 'a' } },
        emptyConfig: { type: Object, default: {} },
        ids: typedValue<number[]>(Array),
        point: typedValue<{ x: number; y: number }>(Object),
        limit: typedValue<1 | 2 | 3>(Number, 2),
    },
});
declare const values: InstanceType<typeof Values>;

test('types every value definition form', () => {
    expectTypeOf(values.countValue).toEqualTypeOf<number>();
    expectTypeOf(values.titleValue).toEqualTypeOf<string>();
    expectTypeOf(values.enabledValue).toEqualTypeOf<boolean>();
    expectTypeOf(values.tagsValue).toEqualTypeOf<string[]>();
    expectTypeOf(values.emptyValue).toEqualTypeOf<unknown[]>();
    expectTypeOf(values.numberValue).toEqualTypeOf<number>();
    expectTypeOf(values.stringValue).toEqualTypeOf<string>();
    expectTypeOf(values.booleanValue).toEqualTypeOf<boolean>();
    expectTypeOf(values.arrayValue).toEqualTypeOf<unknown[]>();
    expectTypeOf(values.objectValue).toEqualTypeOf<Record<string, unknown>>();
    expectTypeOf(values.stepValue).toEqualTypeOf<number>();
    expectTypeOf(values.labelValue).toEqualTypeOf<string>();
    expectTypeOf(values.typeOnlyValue).toEqualTypeOf<boolean>();
    expectTypeOf(values.listValue).toEqualTypeOf<string[]>();
    expectTypeOf(values.emptyListValue).toEqualTypeOf<unknown[]>();
    expectTypeOf(values.configValue).toEqualTypeOf<{ id: number; name: string }>();
    expectTypeOf(values.emptyConfigValue).toEqualTypeOf<Record<string, unknown>>();
    expectTypeOf(values.idsValue).toEqualTypeOf<number[]>();
    expectTypeOf(values.pointValue).toEqualTypeOf<{ x: number; y: number }>();
    expectTypeOf(values.limitValue).toEqualTypeOf<1 | 2 | 3>();
});

test('camelizes the name of a value, as Synapse does', () => {
    const Named = TypedController({ values: { 'user-id': Number, page_size: 10 } });
    const named = {} as InstanceType<typeof Named>;

    expectTypeOf(named.userIdValue).toEqualTypeOf<number>();
    expectTypeOf(named.hasUserIdValue).toEqualTypeOf<boolean>();
    expectTypeOf(named.pageSizeValue).toEqualTypeOf<number>();
});

test('widens literal defaults and rejects values of another type', () => {
    values.countValue = 3;
    values.titleValue = 'other';
    values.configValue = { id: 2, name: 'b' };

    // @ts-expect-error a number default rejects a string
    values.countValue = 'many';
    // @ts-expect-error the element type comes from typedValue
    values.idsValue = ['a'];
    // @ts-expect-error the union comes from typedValue
    values.limitValue = 4;
    // @ts-expect-error the shape comes from the default
    values.configValue = { id: 'x', name: 'b' };
});

test('checks the default of typedValue() against its type argument', () => {
    // @ts-expect-error the default must match the type argument
    typedValue<number[]>(Array, ['a']);
    // @ts-expect-error the type must be a Synapse value constructor
    typedValue<Date>(Date);
});

const Outlets = TypedController({
    outlets: { panel: Panel, 'user-status': Status, 'admin--user_card': Status },
});
declare const outlets: InstanceType<typeof Outlets>;

test('types every outlet member, with camelized identifiers', () => {
    expectTypeOf(outlets.panelOutlet).toEqualTypeOf<Panel>();
    expectTypeOf(outlets.panelOutlets).toEqualTypeOf<Panel[]>();
    expectTypeOf(outlets.panelOutletElement).toEqualTypeOf<Element>();
    expectTypeOf(outlets.panelOutletElements).toEqualTypeOf<Element[]>();
    expectTypeOf(outlets.hasPanelOutlet).toEqualTypeOf<boolean>();
    expectTypeOf(outlets.userStatusOutlet).toEqualTypeOf<Status>();
    expectTypeOf(outlets.hasUserStatusOutlet).toEqualTypeOf<boolean>();
    expectTypeOf(outlets.adminUserCardOutlet).toEqualTypeOf<Status>();
    expectTypeOf(outlets.hasAdminUserCardOutlet).toEqualTypeOf<boolean>();

    outlets.panelOutlet.open();

    // @ts-expect-error the dashed identifier is camelized in member names
    expectTypeOf(outlets['user-statusOutlet']);
    // @ts-expect-error unknown outlet
    expectTypeOf(outlets.nopeOutlet);
    // @ts-expect-error Panel has no such method
    outlets.panelOutlet.close();
});

test('types the root element', () => {
    const Form = TypedController({ element: HTMLFormElement });
    const Canvas = TypedController({ element: HTMLCanvasElement });

    expectTypeOf<InstanceType<typeof Form>['element']>().toEqualTypeOf<HTMLFormElement>();
    expectTypeOf<InstanceType<typeof Canvas>['element']>().toEqualTypeOf<HTMLCanvasElement>();
    expectTypeOf<InstanceType<typeof Form>>().toExtend<Controller<HTMLFormElement>>();

    // @ts-expect-error a canvas has no form elements
    expectTypeOf<InstanceType<typeof Canvas>['element']['elements']>();
});

test('checks the definition object', () => {
    // @ts-expect-error targets map names to element constructors, not a list of names
    TypedController({ targets: ['input'] });
    // @ts-expect-error a target must be an element constructor
    TypedController({ targets: { input: Date } });
    // @ts-expect-error an outlet must be a controller class
    TypedController({ outlets: { panel: HTMLElement } });
    // @ts-expect-error classes are a list of names
    TypedController({ classes: { over: true } });
    // @ts-expect-error the element must be an element constructor
    TypedController({ element: Date });
    // @ts-expect-error unknown key
    TypedController({ target: { input: HTMLInputElement } });
});

test('builds a Synapse controller class', () => {
    expectTypeOf<InstanceType<typeof Members>>().toExtend<Controller>();
    expectTypeOf(TypedController()).toExtend<{ targets: string[] }>();
});
