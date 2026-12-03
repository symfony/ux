import { type ActionEvent, Application, Controller, TypedController, typedValue } from '../../../src/stimulus';
import { afterEach, describe, expect, it } from 'vitest';

const tick = () => new Promise((resolve) => setTimeout(resolve, 0));

let application: Application;

const boot = async (html: string, controllers: Record<string, typeof Controller>): Promise<void> => {
    document.body.innerHTML = html;
    application = Application.start();
    for (const [identifier, controller] of Object.entries(controllers)) {
        application.register(identifier, controller);
    }
    await tick();
};

const controllerAt = <T>(selector: string, identifier: string): T =>
    application.getControllerForElementAndIdentifier(document.querySelector(selector)!, identifier) as T;

afterEach(() => {
    application?.stop();
    document.body.innerHTML = '';
});

describe('the class built by TypedController()', () => {
    class Panel extends Controller {}

    it('is a Stimulus controller with the static properties Stimulus reads', () => {
        const values = { max: Number, label: 'x' };
        const Built = TypedController({
            targets: { input: HTMLInputElement, count: HTMLOutputElement },
            values,
            classes: ['over', 'under'],
            outlets: { panel: Panel, 'user-status': Panel },
        });

        expect(Built.prototype).toBeInstanceOf(Controller);
        expect(Built.targets).toEqual(['input', 'count']);
        expect(Built.values).toBe(values);
        expect(Built.classes).toEqual(['over', 'under']);
        expect(Built.outlets).toEqual(['panel', 'user-status']);
    });

    it('has empty static properties for an empty or missing definition', () => {
        for (const Built of [TypedController(), TypedController({})]) {
            expect(Built.targets).toEqual([]);
            expect(Built.values).toEqual({});
            expect(Built.classes).toEqual([]);
            expect(Built.outlets).toEqual([]);
        }
    });

    it('returns a new class at each call', () => {
        expect(TypedController({})).not.toBe(TypedController({}));
    });
});

describe('the character counter', () => {
    class Counter extends TypedController({
        targets: { input: HTMLTextAreaElement, count: HTMLOutputElement },
        values: { max: Number },
        classes: ['over'],
    }) {
        overEvents: number[] = [];

        maxValueChanged(): void {
            this.update();
        }

        update(): void {
            const length = this.inputTarget.value.length;
            this.countTarget.textContent = `${length} / ${this.maxValue}`;
            this.element.classList.toggle(this.overClass, length > this.maxValue);
            if (length > this.maxValue) {
                this.overEvents.push(length);
                this.dispatch('over', { detail: { length } });
            }
        }
    }

    const markup = `
        <div data-controller="counter" data-counter-max-value="5" data-counter-over-class="text-red-600">
            <textarea data-counter-target="input" data-action="input->counter#update"></textarea>
            <output data-counter-target="count"></output>
        </div>`;

    it('renders the initial count through the Stimulus maxValueChanged() callback', async () => {
        await boot(markup, { counter: Counter });

        expect(document.querySelector('output')!.textContent).toBe('0 / 5');
    });

    it('runs actions, classes and events past the limit', async () => {
        await boot(markup, { counter: Counter });
        const over: number[] = [];
        document.addEventListener('counter:over', (event) => over.push((event as CustomEvent).detail.length));

        const textarea = document.querySelector('textarea')!;
        textarea.value = 'abcdefg';
        textarea.dispatchEvent(new Event('input'));

        expect(document.querySelector('output')!.textContent).toBe('7 / 5');
        expect(document.querySelector('[data-controller]')!.classList.contains('text-red-600')).toBe(true);
        expect(over).toEqual([7]);
    });

    it('calls maxValueChanged() again when the attribute changes', async () => {
        await boot(markup, { counter: Counter });

        document.querySelector('[data-controller]')!.setAttribute('data-counter-max-value', '9');
        await tick();

        expect(document.querySelector('output')!.textContent).toBe('0 / 9');
    });

    it('exposes the generated members with Stimulus semantics', async () => {
        await boot(markup, { counter: Counter });
        const counter = controllerAt<Counter>('[data-controller]', 'counter');

        expect(counter.hasMaxValue).toBe(true);
        expect(counter.hasInputTarget).toBe(true);
        expect(counter.inputTargets).toHaveLength(1);
        expect(counter.hasOverClass).toBe(true);
        expect(counter.overClass).toBe('text-red-600');
        expect(counter.overClasses).toEqual(['text-red-600']);

        counter.maxValue = 12;
        await tick();
        expect(document.querySelector('[data-controller]')!.getAttribute('data-counter-max-value')).toBe('12');
    });

    it('throws on a missing target or class, as Stimulus does', async () => {
        class Empty extends TypedController({ targets: { input: HTMLTextAreaElement }, classes: ['over'] }) {}

        await boot(`<div data-controller="counter"></div>`, { counter: Empty });
        const counter = controllerAt<Empty>('[data-controller]', 'counter');

        expect(counter.hasInputTarget).toBe(false);
        expect(counter.inputTargets).toEqual([]);
        expect(() => counter.inputTarget).toThrow('Missing target element "input"');
        expect(counter.hasOverClass).toBe(false);
        expect(() => counter.overClass).toThrow('Missing attribute "data-counter-over-class"');
    });

    it('runs next to a hand-written Stimulus controller', async () => {
        class Legacy extends Controller {
            static values = { max: Number };
            seen: number[] = [];

            maxValueChanged(value: number): void {
                this.seen.push(value);
            }
        }

        await boot(`${markup}<div id="legacy" data-controller="legacy" data-legacy-max-value="3"></div>`, {
            counter: Counter,
            legacy: Legacy,
        });

        expect(controllerAt<Legacy>('#legacy', 'legacy').seen).toEqual([3]);
        expect(document.querySelector('output')!.textContent).toBe('0 / 5');
    });
});

describe('values', () => {
    class Forms extends TypedController({
        values: {
            count: 280,
            title: 'hello',
            enabled: false,
            tags: ['a', 'b'],
            step: { type: Number, default: 10 },
            label: { default: 'x' },
            list: { type: Array, default: ['a'] },
            config: { type: Object, default: { id: 1 } },
            ids: typedValue<number[]>(Array),
            point: typedValue<{ x: number; y: number }>(Object),
            limit: typedValue<1 | 2 | 3>(Number, 2),
            raw: String,
        },
    }) {}

    it('returns the declared defaults when the attributes are absent', async () => {
        await boot(`<div data-controller="forms"></div>`, { forms: Forms });
        const forms = controllerAt<Forms>('[data-controller]', 'forms');

        expect(forms.countValue).toBe(280);
        expect(forms.hasCountValue).toBe(true);
        expect(forms.titleValue).toBe('hello');
        expect(forms.enabledValue).toBe(false);
        expect(forms.tagsValue).toEqual(['a', 'b']);
        expect(forms.stepValue).toBe(10);
        expect(forms.labelValue).toBe('x');
        expect(forms.listValue).toEqual(['a']);
        expect(forms.configValue).toEqual({ id: 1 });
        expect(forms.idsValue).toEqual([]);
        expect(forms.pointValue).toEqual({});
        expect(forms.limitValue).toBe(2);
        expect(forms.rawValue).toBe('');
        expect(forms.hasRawValue).toBe(false);
    });

    it('parses attributes by declared type', async () => {
        await boot(
            `<div data-controller="forms" data-forms-count-value="3" data-forms-enabled-value="true"
                  data-forms-ids-value="[1,2]" data-forms-point-value='{"x":1,"y":2}' data-forms-limit-value="3"></div>`,
            { forms: Forms }
        );
        const forms = controllerAt<Forms>('[data-controller]', 'forms');

        expect(forms.countValue).toBe(3);
        expect(forms.enabledValue).toBe(true);
        expect(forms.idsValue).toEqual([1, 2]);
        expect(forms.pointValue).toEqual({ x: 1, y: 2 });
        expect(forms.limitValue).toBe(3);
    });

    it('writes array values back as JSON', async () => {
        await boot(`<div data-controller="forms"></div>`, { forms: Forms });
        const forms = controllerAt<Forms>('[data-controller]', 'forms');

        forms.idsValue = [3, 4];

        expect(document.querySelector('[data-controller]')!.getAttribute('data-forms-ids-value')).toBe('[3,4]');
    });

    it('builds typedValue() definitions with and without a default', () => {
        expect(typedValue(Array)).toEqual({ type: Array });
        expect(typedValue(Number, 2)).toEqual({ type: Number, default: 2 });
    });

    it('connects with invalid JSON in an unread value, as plain Stimulus does', async () => {
        let connected = false;

        class Lazy extends TypedController({ values: { list: Array } }) {
            connect(): void {
                connected = true;
            }
        }

        await boot(`<div data-controller="lazy" data-lazy-list-value="{oops"></div>`, { lazy: Lazy });

        expect(connected).toBe(true);
    });
});

describe('outlets', () => {
    class Panel extends Controller {
        opened = false;

        open(): void {
            this.opened = true;
        }
    }

    class Status extends Controller {}

    class Tabs extends TypedController({
        outlets: { panel: Panel, 'user-status': Status },
    }) {}

    const html = `
        <div data-controller="tabs" data-tabs-panel-outlet=".panel" data-tabs-user-status-outlet="#status"></div>
        <div class="panel" data-controller="panel"></div>
        <div class="panel" data-controller="panel"></div>
        <div id="status" data-controller="user-status"></div>`;

    const controllers = { panel: Panel, 'user-status': Status, tabs: Tabs };

    it('exposes camelized outlet members', async () => {
        await boot(html, controllers);
        const tabs = controllerAt<Tabs>('[data-controller="tabs"]', 'tabs');

        expect(tabs.hasPanelOutlet).toBe(true);
        expect(tabs.panelOutlet).toBeInstanceOf(Panel);
        expect(tabs.panelOutlets).toHaveLength(2);
        expect(tabs.panelOutletElement).toBeInstanceOf(HTMLElement);
        expect(tabs.panelOutletElements).toHaveLength(2);
        expect(tabs.userStatusOutlet).toBeInstanceOf(Status);
        expect(tabs.hasUserStatusOutlet).toBe(true);

        tabs.panelOutlet.open();
        expect(tabs.panelOutlet.opened).toBe(true);
    });

    it('throws on a missing outlet, as Stimulus does', async () => {
        await boot(`<div data-controller="tabs"></div>`, controllers);
        const tabs = controllerAt<Tabs>('[data-controller]', 'tabs');

        expect(tabs.hasPanelOutlet).toBe(false);
        expect(() => tabs.panelOutlet).toThrow('Missing outlet element "panel"');
        expect(tabs.panelOutlets).toEqual([]);
    });

    it('calls the Stimulus panelOutletConnected() callback', async () => {
        const log: string[] = [];

        class Watching extends TypedController({ outlets: { panel: Panel } }) {
            panelOutletConnected(outlet: Panel, element: Element): void {
                log.push(`${outlet instanceof Panel}:${element.className}`);
            }
        }

        await boot(
            `<div data-controller="watching" data-watching-panel-outlet=".panel"></div>
             <div class="panel" data-controller="panel"></div>`,
            { panel: Panel, watching: Watching }
        );

        expect(log).toEqual(['true:panel']);
    });
});

describe('action params', () => {
    type Params = { step: number; label: string; flag: boolean };

    class WithParams extends TypedController({}) {
        received: Params[] = [];

        add(event: ActionEvent & { params: Params }): void {
            this.received.push(event.params);
        }
    }

    it('delivers camelized, type-cast params', async () => {
        await boot(
            `<div data-controller="params">
                <button data-action="click->params#add" data-params-step-param="5"
                        data-params-label-param="x" data-params-flag-param="true"></button>
            </div>`,
            { params: WithParams }
        );

        document.querySelector('button')!.click();

        expect(controllerAt<WithParams>('[data-controller]', 'params').received).toEqual([
            { step: 5, label: 'x', flag: true },
        ]);
    });
});

describe('root element type', () => {
    class Form extends TypedController({ element: HTMLFormElement }) {
        fieldCount(): number {
            return this.element.elements.length;
        }
    }

    it('keeps the element as the declared type at runtime', async () => {
        await boot(`<form data-controller="form"><input name="a"><input name="b"></form>`, { form: Form });
        const form = controllerAt<Form>('form', 'form');

        expect(form.element).toBeInstanceOf(HTMLFormElement);
        expect(form.fieldCount()).toBe(2);
    });
});

describe('inheritance', () => {
    class Base extends TypedController({ targets: { input: HTMLInputElement }, values: { max: Number } }) {
        doubled(): number {
            return this.maxValue * 2;
        }
    }

    it('keeps the members per instance in a subclass', async () => {
        class Child extends Base {}

        await boot(
            `<div id="one" data-controller="child" data-child-max-value="1"></div>
             <div id="two" data-controller="child" data-child-max-value="2"></div>`,
            { child: Child }
        );

        expect(controllerAt<Child>('#one', 'child').doubled()).toBe(2);
        expect(controllerAt<Child>('#two', 'child').doubled()).toBe(4);
    });

    it('merges static targets added by a subclass, as Stimulus does', async () => {
        class Child extends Base {
            static targets = ['extra'];
            declare readonly extraTarget: HTMLElement;
        }

        await boot(
            `<div data-controller="child"><input data-child-target="input"><span data-child-target="extra"></span></div>`,
            { child: Child }
        );
        const child = controllerAt<Child>('[data-controller]', 'child');

        expect(child.inputTarget.tagName).toBe('INPUT');
        expect(child.extraTarget.tagName).toBe('SPAN');
    });
});
