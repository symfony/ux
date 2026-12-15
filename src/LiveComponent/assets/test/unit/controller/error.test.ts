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
});
