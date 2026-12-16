import { Application, Controller, WatchedController } from '../../../src/synapse';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

const tick = () => new Promise((resolve) => setTimeout(resolve, 0));

let application: Application;
let errors: [unknown, string][];

beforeEach(() => {
    errors = [];
    application = Application.start();
    application.handleError = (error, message) => {
        errors.push([error, message]);
    };
});

afterEach(() => {
    application.stop();
    document.body.innerHTML = '';
});

const render = async (html: string): Promise<HTMLElement> => {
    document.body.innerHTML = html;
    await tick();
    return document.querySelector<HTMLElement>('[data-controller]')!;
};

const controllerAt = <T>(selector: string, identifier: string): T =>
    application.getControllerForElementAndIdentifier(document.querySelector(selector)!, identifier) as T;

describe('watchValue()', () => {
    it('with immediate, calls the watcher now with the current value, then on each change', async () => {
        const calls: [number, number | undefined][] = [];
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                connect(): void {
                    this.watchValue('max', (value, previous) => calls.push([value, previous]), { immediate: true });
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-max-value="5"></div>');

        element.setAttribute('data-x-max-value', '9');
        await tick();

        expect(calls).toEqual([
            [5, undefined],
            [9, 5],
        ]);
    });

    it('with immediate, replays the declared default when the attribute is absent', async () => {
        const seen: number[] = [];
        application.register(
            'x',
            class extends WatchedController({ values: { count: 280 } }) {
                connect(): void {
                    this.watchValue('count', (value) => seen.push(value), { immediate: true });
                }
            }
        );
        await render('<div data-controller="x"></div>');

        expect(seen).toEqual([280]);
    });

    it('without immediate, waits for the next change', async () => {
        const calls: [number, number][] = [];
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                connect(): void {
                    this.watchValue('max', (value, previous) => calls.push([value, previous]));
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-max-value="5"></div>');
        expect(calls).toEqual([]);

        element.setAttribute('data-x-max-value', '8');
        await tick();

        expect(calls).toEqual([[8, 5]]);
    });

    it('makes one call for several changes in the same task, as Synapse does', async () => {
        const calls: [number, number][] = [];
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                connect(): void {
                    this.watchValue('max', (value, previous) => calls.push([value, previous]));
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-max-value="0"></div>');

        element.setAttribute('data-x-max-value', '1');
        element.setAttribute('data-x-max-value', '2');
        await tick();

        expect(calls).toEqual([[2, 0]]);
    });

    it('runs every watcher of a value, and a callback added twice once', async () => {
        const log: string[] = [];
        const twice = () => log.push('twice');
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                connect(): void {
                    this.watchValue('max', () => log.push('first'));
                    this.watchValue('max', twice);
                    this.watchValue('max', twice);
                }
            }
        );
        const element = await render('<div data-controller="x"></div>');

        element.setAttribute('data-x-max-value', '1');
        await tick();

        expect(log).toEqual(['first', 'twice']);
    });

    it('camelizes the name of a value, as Synapse does', async () => {
        const calls: number[] = [];
        application.register(
            'x',
            class extends WatchedController({ values: { 'user-id': Number } }) {
                connect(): void {
                    this.watchValue('user-id', (value) => calls.push(value), { immediate: true });
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-user-id-value="1"></div>');

        element.setAttribute('data-x-user-id-value', '2');
        await tick();

        expect(calls).toEqual([1, 2]);
    });

    it('does not parse a value that has no watcher', async () => {
        application.register('x', class extends WatchedController({ values: { view: Object } }) {});
        const element = await render(`<div data-controller="x" data-x-view-value='{"a":1}'></div>`);
        const parse = vi.spyOn(JSON, 'parse');

        element.setAttribute('data-x-view-value', '{"a":2}');
        await tick();
        const parses = parse.mock.calls.length;
        parse.mockRestore();

        expect(parses).toBe(0);
    });

    it('connects with invalid JSON in a value that has no watcher', async () => {
        const connect = vi.fn();
        application.register(
            'x',
            class extends WatchedController({ values: { list: Array } }) {
                connect(): void {
                    connect();
                }
            }
        );
        await render('<div data-controller="x" data-x-list-value="{oops"></div>');

        expect(connect).toHaveBeenCalledTimes(1);
    });
});

describe('watchTarget()', () => {
    it('reports the existing targets, then the added and removed ones', async () => {
        const log: string[] = [];
        application.register(
            'x',
            class extends WatchedController({ targets: { item: HTMLLIElement } }) {
                connect(): void {
                    this.watchTarget('item', {
                        connected: (item) => log.push(`+${item.id}`),
                        disconnected: (item) => log.push(`-${item.id}`),
                    });
                }
            }
        );
        const element = await render('<ul data-controller="x"><li id="a" data-x-target="item"></li></ul>');
        expect(log).toEqual(['+a']);

        element.insertAdjacentHTML('beforeend', '<li id="b" data-x-target="item"></li>');
        await tick();
        expect(log).toEqual(['+a', '+b']);

        element.querySelector('#b')!.remove();
        await tick();
        expect(log).toEqual(['+a', '+b', '-b']);
    });

    it('with immediate: false, skips the existing targets', async () => {
        const log: string[] = [];
        application.register(
            'x',
            class extends WatchedController({ targets: { item: HTMLElement } }) {
                connect(): void {
                    this.watchTarget('item', { connected: (item) => log.push(item.id) }, { immediate: false });
                }
            }
        );
        const element = await render('<div data-controller="x"><b id="a" data-x-target="item"></b></div>');

        element.insertAdjacentHTML('beforeend', '<b id="b" data-x-target="item"></b>');
        await tick();

        expect(log).toEqual(['b']);
    });

    it('accepts a disconnected handler alone', async () => {
        const log: string[] = [];
        application.register(
            'x',
            class extends WatchedController({ targets: { item: HTMLElement } }) {
                connect(): void {
                    this.watchTarget('item', { disconnected: (item) => log.push(item.id) });
                }
            }
        );
        const element = await render('<div data-controller="x"><b id="a" data-x-target="item"></b></div>');

        element.querySelector('#a')!.remove();
        await tick();

        expect(log).toEqual(['a']);
        expect(errors).toEqual([]);
    });

    it('reports the targets that leave with the controller', async () => {
        const log: string[] = [];
        application.register(
            'x',
            class extends WatchedController({ targets: { item: HTMLElement } }) {
                connect(): void {
                    this.watchTarget('item', {
                        connected: (item) => log.push(`+${item.id}`),
                        disconnected: (item) => log.push(`-${item.id}`),
                    });
                }
            }
        );
        await render('<div data-controller="x"><b id="a" data-x-target="item"></b></div>');

        document.body.innerHTML = '';
        await tick();

        expect(log).toEqual(['+a', '-a']);
    });
});

describe('watchOutlet()', () => {
    class Panel extends Controller {}

    it('reports the existing outlets, then the added and removed ones', async () => {
        const log: string[] = [];
        application.register('panel', Panel);
        application.register(
            'x',
            class extends WatchedController({ outlets: { panel: Panel } }) {
                connect(): void {
                    this.watchOutlet('panel', {
                        connected: (outlet, element) => log.push(`+${outlet instanceof Panel}:${element.id}`),
                        disconnected: (outlet, element) => log.push(`-${outlet instanceof Panel}:${element.id}`),
                    });
                }
            }
        );
        await render(
            `<div data-controller="x" data-x-panel-outlet=".panel"></div>
             <div id="a" class="panel" data-controller="panel"></div>`
        );
        expect(log).toEqual(['+true:a']);

        document.body.insertAdjacentHTML('beforeend', '<div id="b" class="panel" data-controller="panel"></div>');
        await tick();
        expect(log).toEqual(['+true:a', '+true:b']);

        document.querySelector('#b')!.remove();
        await tick();
        expect(log).toEqual(['+true:a', '+true:b', '-true:b']);
    });

    it('camelizes a namespaced identifier, as Synapse does', async () => {
        const log: string[] = [];
        application.register('admin--user_card', Panel);
        application.register(
            'x',
            class extends WatchedController({ outlets: { 'admin--user_card': Panel } }) {
                connect(): void {
                    this.watchOutlet('admin--user_card', { connected: (outlet) => log.push(outlet.identifier) });
                }
            }
        );
        await render(
            `<div data-controller="x" data-x-admin--user_card-outlet=".card"></div>
             <div class="card" data-controller="admin--user_card"></div>`
        );

        document.body.insertAdjacentHTML('beforeend', '<div class="card" data-controller="admin--user_card"></div>');
        await tick();

        expect(log).toEqual(['admin--user_card', 'admin--user_card']);
    });

    it('skips a matching element whose controller is not connected yet, and reports it once it is', async () => {
        const log: string[] = [];
        application.register(
            'x',
            class extends WatchedController({ outlets: { panel: Panel } }) {
                connect(): void {
                    this.watchOutlet('panel', { connected: (_, element) => log.push(element.id) });
                }
            }
        );
        await render(
            `<div data-controller="x" data-x-panel-outlet=".panel"></div>
             <div id="a" class="panel" data-controller="panel"></div>`
        );
        expect(log).toEqual([]);

        application.register('panel', Panel);
        await tick();

        expect(log).toEqual(['a']);
    });
});

describe('hand-written Synapse callbacks next to watchers', () => {
    it('runs maxValueChanged() first, then the watchers', async () => {
        const log: string[] = [];
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                connect(): void {
                    this.watchValue('max', (value) => log.push(`watcher:${value}`));
                }
                maxValueChanged(value: number): void {
                    log.push(`hook:${value}`);
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-max-value="1"></div>');

        element.setAttribute('data-x-max-value', '2');
        await tick();

        expect(log).toEqual(['hook:1', 'hook:2', 'watcher:2']);
    });

    it('runs itemTargetConnected() first, then the watchers', async () => {
        const log: string[] = [];
        application.register(
            'x',
            class extends WatchedController({ targets: { item: HTMLElement } }) {
                connect(): void {
                    this.watchTarget('item', { connected: (item) => log.push(`watcher:${item.id}`) });
                }
                itemTargetConnected(item: HTMLElement): void {
                    log.push(`hook:${item.id}`);
                }
            }
        );
        const element = await render('<div data-controller="x"><b id="a" data-x-target="item"></b></div>');

        element.insertAdjacentHTML('beforeend', '<b id="b" data-x-target="item"></b>');
        await tick();

        expect(log).toEqual(['hook:a', 'watcher:a', 'hook:b', 'watcher:b']);
    });

    it('runs panelOutletConnected() first, then the watchers', async () => {
        const log: string[] = [];
        class Panel extends Controller {}
        application.register('panel', Panel);
        application.register(
            'x',
            class extends WatchedController({ outlets: { panel: Panel } }) {
                connect(): void {
                    this.watchOutlet('panel', { connected: () => log.push('watcher') });
                }
                panelOutletConnected(): void {
                    log.push('hook');
                }
            }
        );
        await render('<div data-controller="x" data-x-panel-outlet=".panel"></div>');

        document.body.insertAdjacentHTML('beforeend', '<div class="panel" data-controller="panel"></div>');
        await tick();

        expect(log).toEqual(['hook', 'watcher']);
    });

    it('still runs the watchers when the hand-written callback throws', async () => {
        const watcher = vi.fn();
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                connect(): void {
                    this.watchValue('max', watcher);
                }
                maxValueChanged(value: number): void {
                    if (value > 1) {
                        throw new Error('boom');
                    }
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-max-value="1"></div>');

        element.setAttribute('data-x-max-value', '2');
        await tick();

        expect(watcher).toHaveBeenCalledTimes(1);
        expect(errors.map(([error, message]) => [(error as Error).message, message])).toEqual([
            ['boom', 'Error invoking "maxValueChanged"'],
        ]);
    });

    it('reports a rejected async hand-written callback through handleError', async () => {
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                connect(): void {
                    this.watchValue('max', () => {});
                }
                async maxValueChanged(value: number): Promise<void> {
                    if (value > 1) {
                        throw new Error('boom');
                    }
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-max-value="1"></div>');

        element.setAttribute('data-x-max-value', '2');
        await tick();

        expect(errors.map(([error, message]) => [(error as Error).message, message])).toEqual([
            ['boom', 'Error invoking "maxValueChanged"'],
        ]);
    });

    it('keeps a callback written as a class field after a reconnect', async () => {
        const seen: number[] = [];
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                maxValueChanged = (value: number): void => {
                    seen.push(value);
                };
                connect(): void {
                    this.watchValue('max', () => {});
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-max-value="1"></div>');
        element.remove();
        await tick();
        document.body.append(element);
        await tick();
        seen.length = 0;

        element.setAttribute('data-x-max-value', '5');
        await tick();

        expect(seen).toEqual([5]);
    });
});

describe('lifecycle and errors', () => {
    it('reports a rejected async watcher through handleError', async () => {
        application.register(
            'x',
            class extends WatchedController({ values: { max: Number } }) {
                connect(): void {
                    this.watchValue('max', async () => {
                        throw new Error('boom');
                    });
                }
            }
        );
        const element = await render('<div data-controller="x" data-x-max-value="1"></div>');

        element.setAttribute('data-x-max-value', '2');
        await tick();

        expect(errors.map(([error, message]) => [(error as Error).message, message])).toEqual([
            ['boom', 'Error in the maxValueChanged watcher'],
        ]);
    });

    it('reports a throwing watcher through handleError and still runs the others', async () => {
        const second = vi.fn();
        const other = vi.fn();
        application.register(
            'x',
            class extends WatchedController({ values: { a: Number, b: Number } }) {
                connect(): void {
                    this.watchValue('a', () => {
                        throw new Error('boom');
                    });
                    this.watchValue('a', second);
                    this.watchValue('b', other);
                }
            }
        );
        const element = await render('<div data-controller="x"></div>');

        element.setAttribute('data-x-a-value', '1');
        element.setAttribute('data-x-b-value', '1');
        await tick();

        expect(second).toHaveBeenCalledTimes(1);
        expect(other).toHaveBeenCalledTimes(1);
        expect(errors.map(([, message]) => message)).toEqual(['Error in the aValueChanged watcher']);
    });

    it('reports a throwing immediate watcher through handleError and still adds the next ones', async () => {
        const values: number[] = [];
        const items: Element[] = [];
        application.register(
            'x',
            class extends WatchedController({ targets: { item: HTMLElement }, values: { max: Number } }) {
                connect(): void {
                    this.watchValue(
                        'max',
                        () => {
                            throw new Error('value');
                        },
                        { immediate: true }
                    );
                    this.watchTarget('item', {
                        connected: () => {
                            throw new Error('target');
                        },
                    });
                    this.watchValue('max', (value) => values.push(value), { immediate: true });
                    this.watchTarget('item', { connected: (item) => items.push(item) });
                }
            }
        );

        await render('<div data-controller="x" data-x-max-value="1"><b data-x-target="item"></b></div>');

        expect(errors.map(([error, message]) => [(error as Error).message, message])).toEqual([
            ['value', 'Error in the maxValueChanged watcher'],
            ['target', 'Error in the itemTargetConnected watcher'],
        ]);
        expect(values).toEqual([1]);
        expect(items).toHaveLength(1);
    });

    it('rejects watchers added before connect()', async () => {
        application.register(
            'x',
            class extends WatchedController({ values: { n: Number } }) {
                initialize(): void {
                    this.watchValue('n', () => {});
                }
            }
        );
        await render('<div data-controller="x"></div>');

        expect(errors.map(([error, message]) => `${message}: ${(error as Error).message}`)).toEqual([
            'Error initializing controller: Add watchers in connect() or later',
        ]);
    });

    it('drops the watchers at disconnect and accepts them again at the next connect', async () => {
        const calls: number[] = [];
        application.register(
            'x',
            class extends WatchedController({ values: { n: Number } }) {
                connect(): void {
                    this.watchValue('n', (value) => calls.push(value));
                }
            }
        );
        const element = await render('<div data-controller="x"></div>');

        element.remove();
        await tick();
        element.setAttribute('data-x-n-value', '1');
        document.body.append(element);
        await tick();
        element.setAttribute('data-x-n-value', '2');
        await tick();

        expect(calls).toEqual([2]);
    });

    it('rejects watchers added after disconnect', async () => {
        class X extends WatchedController({ values: { n: Number } }) {}
        application.register('x', X);
        const element = await render('<div data-controller="x"></div>');
        const controller = controllerAt<X>('[data-controller]', 'x');

        element.remove();
        await tick();

        expect(() => controller.watchValue('n', () => {})).toThrow('Add watchers in connect() or later');
    });

    it('cleans up after a throwing disconnect(), so watchers do not double on reconnect', async () => {
        const calls = vi.fn();
        application.register(
            'x',
            class extends WatchedController({ values: { n: Number } }) {
                connect(): void {
                    this.watchValue('n', calls);
                }
                disconnect(): void {
                    throw new Error('boom');
                }
            }
        );
        const element = await render('<div data-controller="x"></div>');

        element.remove();
        await tick();
        document.body.append(element);
        await tick();
        element.setAttribute('data-x-n-value', '1');
        await tick();

        expect(calls).toHaveBeenCalledTimes(1);
        expect(errors.map(([, message]) => message)).toEqual(['Error disconnecting controller']);
    });

    it('cleans up when a hand-written targetDisconnected() callback throws during disconnect', async () => {
        const calls = vi.fn();
        application.register(
            'x',
            class extends WatchedController({ targets: { item: HTMLElement }, values: { n: Number } }) {
                connect(): void {
                    this.watchValue('n', calls);
                    this.watchTarget('item', {});
                }
                itemTargetDisconnected(): void {
                    throw new Error('boom');
                }
            }
        );
        const element = await render('<div data-controller="x"><b data-x-target="item"></b></div>');

        element.remove();
        await tick();
        document.body.append(element);
        await tick();
        element.setAttribute('data-x-n-value', '1');
        await tick();

        expect(errors.map(([error, message]) => [(error as Error).message, message])).toEqual([
            ['boom', 'Error invoking "itemTargetDisconnected"'],
        ]);
        expect(calls).toHaveBeenCalledTimes(1);
    });

    it('keeps the watchers per instance, in a subclass too', async () => {
        class Base extends WatchedController({ values: { max: Number } }) {
            seen: number[] = [];

            connect(): void {
                this.watchValue('max', (value) => this.seen.push(value), { immediate: true });
            }
        }

        class Child extends Base {}

        application.register('child', Child);
        await render(
            `<div id="one" data-controller="child" data-child-max-value="1"></div>
             <div id="two" data-controller="child" data-child-max-value="2"></div>`
        );

        document.querySelector('#one')!.setAttribute('data-child-max-value', '7');
        await tick();

        expect(controllerAt<Child>('#one', 'child').seen).toEqual([1, 7]);
        expect(controllerAt<Child>('#two', 'child').seen).toEqual([2]);
    });
});
