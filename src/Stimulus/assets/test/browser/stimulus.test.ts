import { expect, test } from '@playwright/test';
import { openStimulusPage, stimulusModuleUrl } from './stimulus_page';

test.describe('Actions', () => {
    test('bubbling events in a form with a control named contains', async ({ page }) => {
        await openStimulusPage(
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
        }, stimulusModuleUrl);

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
                <script src="/stimulus.classic.js"></script>
                <script>
                    window.messages = [];

                    function startApplication() {
                        const startState = document.readyState;
                        const application = Stimulus.Application.start();
                        application.register('a', class extends Stimulus.Controller {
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
            await openStimulusPage(page, html);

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
        await openStimulusPage(
            page,
            `
            <script src="/stimulus.classic.js"></script>
            <div data-controller="es6">
                <button data-action="es6#log">Log</button>
            </div>
            <script>
                window.logged = [];
                const application = Stimulus.Application.start();
                application.register('es6', class extends Stimulus.Controller {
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
        await openStimulusPage(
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
        }, stimulusModuleUrl);

        expect(result.shadowed).toBe(true);
        expect(result.matched).toEqual(['initial', 'added']);
        expect(result.unmatched).toEqual(['added']);
    });
});

test.describe('SelectorObserver', () => {
    test('should unmatch when element gets removed', async ({ page }) => {
        await openStimulusPage(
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
        }, stimulusModuleUrl);

        expect(calls).toEqual([
            ['selectorUnmatched', 'container'],
            ['selectorUnmatched', 'div2'],
        ]);
    });
});
