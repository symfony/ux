import { Response } from 'node-fetch';
import { describe, expect, it } from 'vitest';
import BackendResponse from '../../../src/Backend/BackendResponse';

describe('BackendResponse', () => {
    describe('isHtmlPage()', () => {
        const makePage = (url: string): BackendResponse =>
            // @ts-expect-error Response doesn't quite match the underlying interface
            new BackendResponse(new Response('<h1>Error</h1>', { headers: { 'Content-Type': 'text/html' }, url }));

        it('is true for an HTML page that comes from the origin of the page', () => {
            expect(makePage(`${window.location.origin}/_components/foo`).isHtmlPage()).toBe(true);
        });

        it.each([['data:text/html,<h1>Error</h1>'], ['https://other.example/_components/foo']])(
            'is false for an HTML page that comes from another origin (%s)',
            (url) => {
                expect(makePage(url).isHtmlPage()).toBe(false);
            }
        );
    });
});
