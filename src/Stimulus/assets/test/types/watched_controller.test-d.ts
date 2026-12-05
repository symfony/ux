import { expectTypeOf, test } from 'vitest';
import { Controller, typedValue, WatchedController } from '../../src/stimulus';

class Panel extends Controller {
    open(): void {}
}
class Status extends Controller {}

const Watching = WatchedController({
    element: HTMLFormElement,
    targets: { input: HTMLTextAreaElement, save: HTMLButtonElement },
    values: { max: Number, ids: typedValue<number[]>(Array), label: 'x' },
    classes: ['over'],
    outlets: { panel: Panel, 'user-status': Status },
});
declare const watching: InstanceType<typeof Watching>;

test('keeps every member of TypedController()', () => {
    expectTypeOf(watching.element).toEqualTypeOf<HTMLFormElement>();
    expectTypeOf(watching.inputTarget).toEqualTypeOf<HTMLTextAreaElement>();
    expectTypeOf(watching.maxValue).toEqualTypeOf<number>();
    expectTypeOf(watching.overClass).toEqualTypeOf<string>();
    expectTypeOf(watching.panelOutlet).toEqualTypeOf<Panel>();
    expectTypeOf<InstanceType<typeof Watching>>().toExtend<Controller<HTMLFormElement>>();
});

test('types the value and the previous value of watchValue()', () => {
    watching.watchValue('max', (value, previous) => {
        expectTypeOf(value).toEqualTypeOf<number>();
        expectTypeOf(previous).toEqualTypeOf<number>();
    });
    watching.watchValue(
        'max',
        (value, previous) => {
            expectTypeOf(value).toEqualTypeOf<number>();
            expectTypeOf(previous).toEqualTypeOf<number | undefined>();
        },
        { immediate: true }
    );
    watching.watchValue(
        'max',
        (_, previous) => {
            expectTypeOf(previous).toEqualTypeOf<number>();
        },
        { immediate: false }
    );
    watching.watchValue('ids', (value) => {
        expectTypeOf(value).toEqualTypeOf<number[]>();
    });
    watching.watchValue('label', (value) => {
        expectTypeOf(value).toEqualTypeOf<string>();
    });
    watching.watchValue('max', () => undefined);
});

test('types the elements of watchTarget() and the controllers of watchOutlet()', () => {
    watching.watchTarget('save', {
        connected: (button) => expectTypeOf(button).toEqualTypeOf<HTMLButtonElement>(),
        disconnected: (button) => expectTypeOf(button).toEqualTypeOf<HTMLButtonElement>(),
    });
    watching.watchTarget('input', {}, { immediate: false });

    watching.watchOutlet('panel', {
        connected: (outlet, element) => {
            expectTypeOf(outlet).toEqualTypeOf<Panel>();
            expectTypeOf(element).toEqualTypeOf<Element>();
            outlet.open();
        },
        disconnected: (outlet) => expectTypeOf(outlet).toEqualTypeOf<Panel>(),
    });
    watching.watchOutlet('user-status', {
        connected: (outlet) => expectTypeOf(outlet).toEqualTypeOf<Status>(),
    });
});

test('rejects unknown names, wrong parameters and unknown options', () => {
    // @ts-expect-error unknown value
    watching.watchValue('mx', () => undefined);
    // @ts-expect-error unknown target
    watching.watchTarget('inptu', {});
    // @ts-expect-error unknown outlet
    watching.watchOutlet('pannel', {});
    // @ts-expect-error outlets are watched by identifier, not by member name
    watching.watchOutlet('userStatus', {});
    // @ts-expect-error the value is a number
    watching.watchValue('max', (value) => value.toUpperCase());
    // @ts-expect-error the value is a number[]
    watching.watchValue('ids', (value: string[]) => value);
    // @ts-expect-error the target is a button
    watching.watchTarget('save', { connected: (button) => button.selectionStart });
    // @ts-expect-error the outlet is a Panel
    watching.watchOutlet('panel', { connected: (outlet) => outlet.close() });
    // @ts-expect-error unknown handler
    watching.watchTarget('save', { added: () => undefined });
    // @ts-expect-error unknown option
    watching.watchValue('max', () => undefined, { once: true });
});
