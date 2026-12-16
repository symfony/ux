import { expect, test } from '@playwright/test';
import { openSynapsePage, synapseModuleUrl } from './synapse_page';

test.describe('Actions', () => {
    test('bubbling events in a form with a control named contains', async ({ page }) => {
        await openSynapsePage(
            page,
            `
            <form data-controller="c" data-action="click->c#log">
                <input>
                <button type="button">Log</button>
            </form>
            `
        );
        const shadowed = await page.evaluate(async (moduleUrl) => {
            const { Application, Controller } = await import(moduleUrl);
            const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));
            (window as any).logged = [];
            const application = Application.start();
            application.register(
                'c',
                class extends Controller {
                    log(event: Event) {
                        (window as any).logged.push([event.type, (event.currentTarget as Element).tagName]);
                    }
                }
            );
            await nextFrame();
            const form = document.querySelector('form') as HTMLFormElement;
            const input = document.querySelector('input') as HTMLInputElement;
            input.setAttribute('name', 'contains');
            await nextFrame();

            return (form.contains as unknown) === input;
        }, synapseModuleUrl);

        await page.click('button');
        const logged = await page.evaluate(() => (window as any).logged);

        expect(shadowed).toBe(true);
        expect(logged).toEqual([['click', 'FORM']]);
    });
});

test.describe('Application start', () => {
    const html = `
        <!doctype html>
        <html>
            <head>
                <meta charset="utf-8">
                <script src="/synapse.classic.js"></script>
                <script>
                    window.messages = [];

                    function startApplication() {
                        const startState = document.readyState;
                        const application = Synapse.Application.start();
                        application.register('a', class extends Synapse.Controller {
                            static targets = ['item'];

                            connect() {
                                window.messages.push({
                                    startState,
                                    connectState: document.readyState,
                                    targetCount: this.itemTargets.length,
                                });
                            }
                        });
                    }

                    startApplication();
                    addEventListener('DOMContentLoaded', startApplication);
                    addEventListener('load', startApplication);
                </script>
            </head>
            <body>
                <div data-controller="a">
                    <span data-a-target="item"></span>
                    <span data-a-target="item"></span>
                    <script>
                        // An application started while the document is loading must not connect
                        // before the third target is parsed.
                        1 + 1;
                    </script>
                    <span data-a-target="item"></span>
                </div>
            </body>
        </html>
    `;
    const cases = [
        { startState: 'loading', connectStates: ['interactive', 'complete'] },
        { startState: 'interactive', connectStates: ['interactive', 'complete'] },
        { startState: 'complete', connectStates: ['complete'] },
    ];

    for (const { startState, connectStates } of cases) {
        test(`starting an application when the document is ${startState}`, async ({ page }) => {
            await openSynapsePage(page, html);

            await page.waitForFunction(() => (window as any).messages.length === 3);
            const messages = await page.evaluate(() => (window as any).messages);
            const message = messages.find((candidate: any) => candidate.startState === startState);

            expect(connectStates).toContain(message.connectState);
            expect(message.targetCount).toBe(3);
        });
    }
});

test.describe('Native classes', () => {
    test('a controller class registered from a classic script', async ({ page }) => {
        await openSynapsePage(
            page,
            `
            <script src="/synapse.classic.js"></script>
            <div data-controller="es6">
                <button data-action="es6#log">Log</button>
            </div>
            <script>
                window.logged = [];
                const application = Synapse.Application.start();
                application.register('es6', class extends Synapse.Controller {
                    log(event) {
                        window.logged.push([event.type, event.currentTarget.tagName]);
                    }
                });
            </script>
            `
        );

        await page.click('button');
        const logged = await page.evaluate(() => (window as any).logged);

        expect(logged).toEqual([['click', 'BUTTON']]);
    });
});

test.describe('AttributeObserver', () => {
    test('observes descendants of a form with a control named contains', async ({ page }) => {
        await openSynapsePage(
            page,
            `
            <form>
                <input name="contains">
                <div id="initial" data-test></div>
            </form>
            `
        );

        const result = await page.evaluate(async (moduleUrl) => {
            const { AttributeObserver } = await import(moduleUrl);
            const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));
            const form = document.querySelector('form') as HTMLFormElement;
            const matched: string[] = [];
            const unmatched: string[] = [];
            const observer = new AttributeObserver(form, 'data-test', {
                elementMatchedAttribute: (element: Element) => matched.push(element.id),
                elementUnmatchedAttribute: (element: Element) => unmatched.push(element.id),
            });
            observer.start();
            const added = document.createElement('div');
            added.id = 'added';
            added.setAttribute('data-test', '');
            form.appendChild(added);
            await nextFrame();
            added.remove();
            await nextFrame();
            observer.stop();

            return { shadowed: (form.contains as unknown) === form.querySelector('input'), matched, unmatched };
        }, synapseModuleUrl);

        expect(result.shadowed).toBe(true);
        expect(result.matched).toEqual(['initial', 'added']);
        expect(result.unmatched).toEqual(['added']);
    });
});

test.describe('SelectorObserver', () => {
    test('should unmatch when element gets removed', async ({ page }) => {
        await openSynapsePage(
            page,
            `
            <div id="container" data-test="one two">
                <div id="div1" data-test="one"></div>
                <div id="div2" data-test="two"></div>
                <span id="span1" data-test="one"></span>
                <span id="span2" data-test="two"></span>
            </div>
            `
        );

        const calls = await page.evaluate(async (moduleUrl) => {
            const { SelectorObserver } = await import(moduleUrl);
            const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));
            const calls: string[][] = [];
            const delegate = {
                selectorMatched: (element: Element) => calls.push(['selectorMatched', element.id]),
                selectorUnmatched: (element: Element) => calls.push(['selectorUnmatched', element.id]),
            };
            const observer = new SelectorObserver(document.body, 'div[data-test~=two]', delegate, {});
            observer.start();
            await nextFrame();
            const callCountAfterStart = calls.length;
            const container = document.querySelector('#container') as Element;
            const div1 = document.querySelector('#div1') as Element;
            const div2 = document.querySelector('#div2') as Element;
            container.remove();
            div1.remove();
            div2.remove();
            await nextFrame();
            observer.stop();

            return calls.slice(callCountAfterStart);
        }, synapseModuleUrl);

        expect(calls).toEqual([
            ['selectorUnmatched', 'container'],
            ['selectorUnmatched', 'div2'],
        ]);
    });
});

test.describe('Actions on a form with a control named nodeType', () => {
    const html = `
        <div data-controller="c" id="root">
            <div id="outer" data-action="click->c#log">
                <div id="inner" data-controller="c" data-action="click->c#log"></div>
            </div>
        </div>
    `;

    for (const fromAnotherWindow of [false, true]) {
        const name = fromAnotherWindow
            ? 'nested actions on a form from another window with a control named nodeType'
            : 'nested actions on a form with a control named nodeType';

        test(name, async ({ page }) => {
            await openSynapsePage(page, html);

            const result = await page.evaluate(
                async ({ moduleUrl, fromAnotherWindow }) => {
                    const { Application, Controller } = await import(moduleUrl);
                    const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));
                    const logged: string[] = [];
                    const application = Application.start();
                    application.register(
                        'c',
                        class extends Controller {
                            log() {
                                logged.push(this.element.id);
                            }
                        }
                    );
                    await nextFrame();

                    const iframe = document.createElement('iframe');
                    document.body.appendChild(iframe);
                    const ownerDocument = fromAnotherWindow ? iframe.contentDocument! : document;
                    const form = ownerDocument.createElement('form');
                    form.innerHTML = '<input name="nodeType">';
                    document.querySelector('#inner')!.appendChild(form);
                    await nextFrame();

                    form.dispatchEvent(new Event('click', { bubbles: true }));

                    return {
                        foreign: !(form instanceof Element),
                        shadowed: (form.nodeType as unknown) === form.firstElementChild,
                        logged,
                    };
                },
                { moduleUrl: synapseModuleUrl, fromAnotherWindow }
            );

            expect(result.foreign).toBe(fromAnotherWindow);
            expect(result.shadowed).toBe(true);
            expect(result.logged).toEqual(['inner']);
        });
    }
});

test.describe('AttributeObserver with a control named nodeType', () => {
    test('observes a form with a named nodeType control being added and removed', async ({ page }) => {
        await openSynapsePage(page, '<div id="fixture"></div>');

        const result = await page.evaluate(async (moduleUrl) => {
            const { AttributeObserver } = await import(moduleUrl);
            const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));
            const fixture = document.querySelector('#fixture') as Element;
            const calls: string[] = [];
            const observer = new AttributeObserver(fixture, 'data-test', {
                elementMatchedAttribute: (element: Element) => calls.push(`matched ${element.tagName}`),
                elementUnmatchedAttribute: (element: Element) => calls.push(`unmatched ${element.tagName}`),
            });
            observer.start();

            const form = document.createElement('form');
            form.innerHTML = '<input name="nodeType">';
            form.setAttribute('data-test', '');
            fixture.appendChild(form);
            await nextFrame();
            form.remove();
            await nextFrame();
            observer.stop();

            return { shadowed: (form.nodeType as unknown) === form.firstElementChild, calls };
        }, synapseModuleUrl);

        expect(result.shadowed).toBe(true);
        expect(result.calls).toEqual(['matched FORM', 'unmatched FORM']);
    });
});

test.describe('Change callbacks', () => {
    const html = `
        <div data-controller="c" id="root">
            <div data-c-target="item" id="item1"></div>
            <div data-c-target="item" id="item2"></div>
        </div>
    `;

    test('removed descendants keep mutations recorded before native delivery', async ({ page }) => {
        await openSynapsePage(page, html);

        const batches = await page.evaluate(async (moduleUrl) => {
            const { Application, Controller } = await import(moduleUrl);
            const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));
            const elementMutations: MutationRecord[][] = [];
            const itemMutations: MutationRecord[][] = [];
            const application = Application.start();
            application.register(
                'c',
                class extends Controller {
                    static targets = ['item'];

                    elementChanged(records: MutationRecord[]) {
                        elementMutations.push(records);
                    }

                    itemTargetChanged(records: MutationRecord[]) {
                        itemMutations.push(records);
                    }
                }
            );
            await nextFrame();

            const descendant = document.createElement('span');
            document.querySelector('#item1')!.appendChild(descendant);
            await nextFrame();
            elementMutations.length = 0;
            itemMutations.length = 0;

            descendant.remove();
            descendant.setAttribute('title', 'changed before delivery');
            const beforeDelivery = elementMutations.length + itemMutations.length;
            await nextFrame();

            const describe = (records: MutationRecord[]) =>
                records.map((record) => ({
                    type: record.type,
                    attributeName: record.attributeName,
                    removedDescendant: record.removedNodes[0] === descendant,
                    onDescendant: record.target === descendant,
                }));

            return {
                beforeDelivery,
                elementMutations: elementMutations.map(describe),
                itemMutations: itemMutations.map(describe),
            };
        }, synapseModuleUrl);

        const expected = [
            [
                { type: 'childList', attributeName: null, removedDescendant: true, onDescendant: false },
                { type: 'attributes', attributeName: 'title', removedDescendant: false, onDescendant: true },
            ],
        ];
        expect(batches.beforeDelivery).toBe(0);
        expect(batches.elementMutations).toEqual(expected);
        expect(batches.itemMutations).toEqual(expected);
    });

    test('a form stops reporting target changes when a control shadows getAttribute', async ({ page }) => {
        await openSynapsePage(page, html);

        const result = await page.evaluate(async (moduleUrl) => {
            const { Application, Controller } = await import(moduleUrl);
            const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));
            const errors: unknown[] = [];
            const itemMutations: MutationRecord[][] = [];
            const application = Application.start();
            application.handleError = (error: unknown) => errors.push(error);
            application.register(
                'c',
                class extends Controller {
                    static targets = ['item'];

                    itemTargetChanged(records: MutationRecord[]) {
                        itemMutations.push(records);
                    }
                }
            );
            await nextFrame();

            const form = document.createElement('form');
            form.setAttribute('data-c-target', 'item');
            document.querySelector('#root')!.appendChild(form);
            await nextFrame();
            const input = document.createElement('input');
            input.name = 'getAttribute';
            form.appendChild(input);
            await nextFrame();
            const shadowed = (form.getAttribute as unknown) === input;
            const reportedInput = itemMutations.at(-1)?.[0].addedNodes[0] === input;

            form.setAttribute('data-c-target', 'other');
            await nextFrame();
            itemMutations.length = 0;
            form.setAttribute('title', 'changed after target removal');
            await nextFrame();

            return { shadowed, reportedInput, itemMutations: itemMutations.length, errors: errors.length };
        }, synapseModuleUrl);

        expect(result.shadowed).toBe(true);
        expect(result.reportedInput).toBe(true);
        expect(result.itemMutations).toBe(0);
        expect(result.errors).toBe(0);
    });
});
