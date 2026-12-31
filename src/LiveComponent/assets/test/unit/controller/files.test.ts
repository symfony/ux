/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { waitFor } from '@testing-library/dom';
import { Response } from 'node-fetch';
import { afterEach, describe, expect, it, vi } from 'vitest';
import BackendRequest from '../../../src/Backend/BackendRequest';
import { createTest, initComponent, shutdownTests } from '../../tools';

const sleep = (ms: number) => new Promise((resolve) => setTimeout(resolve, ms));

const mockFileInput = (input: HTMLInputElement, initialFiles: File[]) => {
    let currentFiles = initialFiles;
    Object.defineProperty(input, 'files', {
        get: () => currentFiles,
        configurable: true,
    });
    Object.defineProperty(input, 'value', {
        get: () => (currentFiles.length > 0 ? `C:\\fakepath\\${currentFiles[0].name}` : ''),
        set: (value: string) => {
            if (value === '') {
                currentFiles = [];
            }
        },
        configurable: true,
    });

    return {
        setFiles: (nextFiles: File[]) => {
            currentFiles = nextFiles;
        },
    };
};

const recordDelayedRequests = (test: Awaited<ReturnType<typeof createTest>>, html: () => string, delayMs: number) => {
    const calls: Array<{ actions: string[]; files: Record<string, string[]> }> = [];
    vi.spyOn(test.mockedBackend, 'makeRequest').mockImplementation(
        (_props, actions, updated, _children, _updatedFromParent, files) => {
            calls.push({
                actions: actions.map((action) => action.name),
                files: Object.fromEntries(
                    Object.entries(files).map(([key, list]) => [key, Array.from(list).map((file) => file.name)])
                ),
            });

            return new BackendRequest(
                new Promise((resolve) =>
                    setTimeout(
                        () =>
                            resolve(
                                new Response(html(), {
                                    headers: { 'Content-Type': 'application/vnd.live-component+html' },
                                }) as unknown as globalThis.Response
                            ),
                        delayMs
                    )
                ),
                actions.map((action) => action.name),
                Object.keys(updated)
            );
        }
    );

    return calls;
};

describe('LiveController file uploads', () => {
    afterEach(() => {
        shutdownTests();
    });

    it('sends a file when no other request is in flight and clears the input afterwards', async () => {
        const template = (data: Record<string, unknown>) =>
            `<div ${initComponent(data)}><input type="file" name="doc"><button data-action="live#action" data-live-action-param="files|upload">Upload</button></div>`;
        const test = await createTest({ n: 0 }, template);
        const calls = recordDelayedRequests(test, () => template({ n: 0 }), 50);

        const input = test.element.querySelector('input[type="file"]') as HTMLInputElement;
        mockFileInput(input, [new File(['a'], 'a.txt')]);
        input.dispatchEvent(new Event('change', { bubbles: true }));

        (test.element.querySelector('button') as HTMLElement).click();

        await waitFor(() => expect(calls.length).toBe(1), { timeout: 1000 });
        expect(calls[0].files).toEqual({ doc: ['a.txt'] });
        await waitFor(() => expect(input.files?.length).toBe(0), { timeout: 1000 });
    });

    it('preserves pending files queued while another request is in flight', async () => {
        const template = (data: Record<string, unknown>) =>
            `<div ${initComponent(data)}><input type="text" data-model="on(change)|title"><input type="file" name="doc"><button data-action="live#action" data-live-action-param="files|upload">Upload</button></div>`;
        const test = await createTest({ title: 'initial' }, template);
        const calls = recordDelayedRequests(test, () => template({ title: 'updated' }), 80);

        const input = test.element.querySelector('input[type="file"]') as HTMLInputElement;
        mockFileInput(input, [new File(['a'], 'a.txt')]);
        input.dispatchEvent(new Event('change', { bubbles: true }));

        const titleInput = test.element.querySelector('input[type="text"]') as HTMLInputElement;
        titleInput.value = 'updated';
        titleInput.dispatchEvent(new Event('change', { bubbles: true }));

        await sleep(20);
        (test.element.querySelector('button') as HTMLElement).click();

        await waitFor(() => expect(calls.length).toBe(2), { timeout: 1500 });
        expect(calls[0].files).toEqual({});
        expect(calls[1].files).toEqual({ doc: ['a.txt'] });
    });

    it('does not clear a newly queued file on the same input when an earlier upload finishes', async () => {
        const template = (data: Record<string, unknown>) =>
            `<div ${initComponent(data)}><input type="file" name="doc"><button data-action="live#action" data-live-action-param="files|upload">Upload</button></div>`;
        const test = await createTest({ n: 0 }, template);
        const calls = recordDelayedRequests(test, () => template({ n: 0 }), 80);

        const input = test.element.querySelector('input[type="file"]') as HTMLInputElement;
        const fileControl = mockFileInput(input, [new File(['a'], 'first.txt')]);
        input.dispatchEvent(new Event('change', { bubbles: true }));

        const button = test.element.querySelector('button') as HTMLElement;
        button.click();

        await sleep(20);
        fileControl.setFiles([new File(['b'], 'second.txt')]);
        input.dispatchEvent(new Event('change', { bubbles: true }));
        button.click();

        await waitFor(() => expect(calls.length).toBe(2), { timeout: 1500 });
        expect(calls[0].files).toEqual({ doc: ['first.txt'] });
        expect(calls[1].files).toEqual({ doc: ['second.txt'] });
    });

    it('does not clear a newly selected file on the same input before the upload action is triggered', async () => {
        const template = (data: Record<string, unknown>) =>
            `<div ${initComponent(data)}><input type="file" name="doc"><button data-action="live#action" data-live-action-param="files|upload">Upload</button></div>`;
        const test = await createTest({ n: 0 }, template);
        const calls = recordDelayedRequests(test, () => template({ n: 0 }), 80);

        const input = test.element.querySelector('input[type="file"]') as HTMLInputElement;
        const fileControl = mockFileInput(input, [new File(['a'], 'first.txt')]);
        input.dispatchEvent(new Event('change', { bubbles: true }));

        const button = test.element.querySelector('button') as HTMLElement;
        button.click();

        await sleep(20);
        fileControl.setFiles([new File(['b'], 'second.txt')]);
        input.dispatchEvent(new Event('change', { bubbles: true }));

        await sleep(100);
        expect(calls.length).toBe(1);
        expect(calls[0].files).toEqual({ doc: ['first.txt'] });
        expect(Array.from(input.files ?? []).map((f) => f.name)).toEqual(['second.txt']);

        button.click();
        await waitFor(() => expect(calls.length).toBe(2), { timeout: 1500 });
        expect(calls[1].files).toEqual({ doc: ['second.txt'] });
    });
});
