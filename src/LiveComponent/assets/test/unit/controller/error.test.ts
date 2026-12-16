/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { getByText, waitFor } from '@testing-library/dom';
import { afterEach, describe, expect, it } from 'vitest';
import type BackendResponse from '../../../src/Backend/BackendResponse';
import { createTest, initComponent, shutdownTests } from '../../tools';

const getErrorElement = (): Element | null => {
    return document.getElementById('live-component-error');
};

describe('LiveController Error Handling', () => {
    afterEach(() => {
        shutdownTests();
    });

    it('displays an error modal on 500 errors', async () => {
        const test = await createTest(
            { counter: 4 },
            (data: any) => `
            <div ${initComponent(data)}>
                Current count: ${data.counter}
                <button data-action="live#action" data-live-action-param="save">Save</button>
                <button data-action="live#$render">Render</button>
            </div>
        `
        );

        test.expectsAjaxCall()
            .serverWillReturnCustomResponse(
                500,
                `
                <html><head><title>Error!</title></head><body><h1>An error occurred</h1></body></html>
            `
            )
            .expectActionCalled('save');

        getByText(test.element, 'Save').click();

        await waitFor(() => expect(document.getElementById('live-component-error')).not.toBeNull());
        // the component did not change or re-render
        expect(test.element).toHaveTextContent('Current count: 4');
        const errorContainer = getErrorElement();
        if (!errorContainer) {
            throw new Error('containing missing');
        }
        expect(errorContainer.querySelector('iframe')).not.toBeNull();

        // make sure future requests can still be sent
        test.expectsAjaxCall().serverWillChangeProps((data: any) => {
            data.counter = 10;
        });

        getByText(test.element, 'Render').click();
        await waitFor(() => expect(test.element).toHaveTextContent('Current count: 10'));
    });

    it('sends a request queued while the previous one fails', async () => {
        const test = await createTest(
            { name: 'Bob', counter: 4 },
            (data: any) => `
            <div ${initComponent(data)}>
                Name: ${data.name}, count: ${data.counter}
                <button data-action="live#action" data-live-action-param="save">Save</button>
            </div>
        `
        );

        test.expectsAjaxCall()
            .expectUpdatedData({ name: 'Ryan' })
            .expectActionCalled('save')
            .serverWillReturnCustomResponse(500, '<html><body><h1>An error occurred</h1></body></html>')
            .delayResponse(50);

        test.component.set('name', 'Ryan');
        getByText(test.element, 'Save').click();
        await waitFor(() => expect(test.element).toHaveAttribute('aria-busy', 'true'));

        test.expectsAjaxCall()
            .expectUpdatedData({ name: 'Ryan' })
            .expectActionCalled('increment')
            .serverWillChangeProps((data: any) => {
                data.counter = 5;
            });

        const queuedRequest = test.component.action('increment');

        await waitFor(() => expect(getErrorElement()).not.toBeNull());
        await waitFor(() => expect(test.element).toHaveTextContent('Name: Ryan, count: 5'));
        await queuedRequest;
    });

    it('displays a modal on any non-component response', async () => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                Original component text
                <button data-action="live#action" data-live-action-param="save">Save</button>
            </div>
        `
        );

        test.expectsAjaxCall()
            .serverWillReturnCustomResponse(
                200,
                `
                <html><head><title>Hi!</title></head><body><h1>I'm a whole page, not a component!</h1></body></html>
            `
            )
            .expectActionCalled('save');

        getByText(test.element, 'Save').click();

        await waitFor(() => expect(document.getElementById('live-component-error')).not.toBeNull());
        // the component did not change or re-render
        expect(test.element).toHaveTextContent('Original component text');
    });

    it('parses an HTML page in the error modal', async () => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                <button data-action="live#action" data-live-action-param="save">Save</button>
            </div>
        `
        );

        test.expectsAjaxCall()
            .serverWillReturnCustomResponse(500, '<html><body><h1>An error occurred</h1></body></html>', {
                'Content-Type': 'text/html; charset=UTF-8',
            })
            .expectActionCalled('save');

        getByText(test.element, 'Save').click();

        await waitFor(() => expect(getErrorElement()).not.toBeNull());
        const errorDocument = getErrorElement()?.querySelector('iframe')?.contentDocument;
        expect(errorDocument?.querySelector('h1')).toHaveTextContent('An error occurred');
    });

    it.each([
        [{ 'Content-Type': 'text/plain; charset=UTF-8' }],
        [{ 'Content-Type': 'application/json' }],
        [{ 'Content-Type': 'text/html', 'Content-Disposition': 'attachment; filename="error.html"' }],
    ])('displays a response that is not an HTML page as text in the error modal (%o)', async (headers) => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                <button data-action="live#action" data-live-action-param="save">Save</button>
            </div>
        `
        );

        const body = 'Seat 12 is booked by <b>Mallory</b><img src="x" onerror="parent.document.title = 1">';
        test.expectsAjaxCall().serverWillReturnCustomResponse(409, body, headers).expectActionCalled('save');

        getByText(test.element, 'Save').click();

        await waitFor(() => expect(getErrorElement()).not.toBeNull());
        const errorDocument = getErrorElement()?.querySelector('iframe')?.contentDocument;
        expect(errorDocument?.querySelector('b')).toBeNull();
        expect(errorDocument?.querySelector('img')).toBeNull();
        expect(errorDocument?.body).toHaveTextContent(body);
    });

    it('closing the error modal twice does not throw', async () => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                <button data-action="live#action" data-live-action-param="save">Save</button>
            </div>
        `
        );

        test.expectsAjaxCall()
            .serverWillReturnCustomResponse(500, '<html><body><h1>Boom</h1></body></html>')
            .expectActionCalled('save');

        getByText(test.element, 'Save').click();

        await waitFor(() => expect(getErrorElement()).not.toBeNull());

        const modal = getErrorElement() as HTMLElement;
        modal.click();

        // browsers throw when `outerHTML` is set on a detached element, jsdom does not
        let outerHtmlAssigned = false;
        Object.defineProperty(modal, 'outerHTML', {
            configurable: true,
            get: () => '',
            set: () => {
                outerHtmlAssigned = true;
            },
        });

        modal.click();

        expect(outerHtmlAssigned).toBe(false);

        expect(getErrorElement()).toBeNull();
    });

    it('triggers response:error hook', async () => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                component text
            </div>
        `
        );

        test.expectsAjaxCall()
            .serverWillReturnCustomResponse(
                200,
                `
                <html><head><title>Hi!</title></head><body><h1>I'm a whole page, not a component!</h1></body></html>
            `
            )
            .expectActionCalled('save');

        let isHookCalled = false;
        test.component.on('response:error', (_backendResponse: BackendResponse, controls) => {
            isHookCalled = true;
            controls.displayError = false;
        });

        await test.component.action('save');

        await waitFor(() => expect(isHookCalled).toBe(true));
        const errorContainer = getErrorElement();
        expect(errorContainer).toBeNull();
    });

    it('dispatches live:props-expired when the props expired', async () => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                component text
            </div>
        `
        );

        const dispatchedEvents: CustomEvent[] = [];
        test.element.addEventListener('live:props-expired', (event) => dispatchedEvents.push(event as CustomEvent));

        test.expectsAjaxCall().serverWillReturnCustomResponse(500, 'Error!').expectActionCalled('save');
        await test.component.action('save');
        await waitFor(() => expect(getErrorElement()).not.toBeNull());
        expect(dispatchedEvents).toHaveLength(0);
        getErrorElement()?.remove();

        test.expectsAjaxCall()
            .serverWillReturnCustomResponse(400, 'Expired!', { 'X-Live-Props-Expired': '1' })
            .expectActionCalled('save');
        await test.component.action('save');
        await waitFor(() => expect(getErrorElement()).not.toBeNull());
        expect(dispatchedEvents).toHaveLength(1);
        expect(dispatchedEvents[0].target).toBe(test.element);
        expect(dispatchedEvents[0].detail.response.response.status).toBe(400);
    });

    it('does not display the error modal when live:props-expired is canceled', async () => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                component text
            </div>
        `
        );

        const listener = (event: Event) => event.preventDefault();
        document.addEventListener('live:props-expired', listener);

        try {
            test.expectsAjaxCall()
                .serverWillReturnCustomResponse(400, 'Expired!', { 'X-Live-Props-Expired': '1' })
                .expectActionCalled('save');
            await test.component.action('save');

            expect(getErrorElement()).toBeNull();
        } finally {
            document.removeEventListener('live:props-expired', listener);
        }
    });

    it('finishes the loading state when an error modal is displayed', async () => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                <button data-action="live#action" data-live-action-param="save" data-loading="addAttribute(disabled)">Save</button>
            </div>
        `
        );

        test.expectsAjaxCall()
            .serverWillReturnCustomResponse(500, 'Error!')
            .expectActionCalled('save')
            .delayResponse(50);

        const button = getByText(test.element, 'Save');
        button.click();
        await waitFor(() => expect(test.element).toHaveAttribute('aria-busy', 'true'));
        expect(button).toBeDisabled();

        await waitFor(() => expect(getErrorElement()).not.toBeNull());
        expect(button).not.toBeDisabled();
        expect(test.element).not.toHaveAttribute('aria-busy');
    });

    it('finishes the loading state when the error modal is disabled', async () => {
        const test = await createTest(
            {},
            (data: any) => `
            <div ${initComponent(data)}>
                <button data-action="live#action" data-live-action-param="save" data-loading="addAttribute(disabled)">Save</button>
            </div>
        `
        );

        test.expectsAjaxCall()
            .serverWillReturnCustomResponse(500, 'Error!')
            .expectActionCalled('save')
            .delayResponse(50);

        test.component.on('response:error', (_backendResponse: BackendResponse, controls) => {
            controls.displayError = false;
        });

        const button = getByText(test.element, 'Save');
        button.click();
        await waitFor(() => expect(test.element).toHaveAttribute('aria-busy', 'true'));
        expect(button).toBeDisabled();

        await waitFor(() => expect(button).not.toBeDisabled());
        expect(test.element).not.toHaveAttribute('aria-busy');
        expect(getErrorElement()).toBeNull();
    });
});
