import { afterEach, describe, expect, it, vi } from 'vitest';
import { toSameOriginUrl } from '../../src/worker_url';

describe('toSameOriginUrl', () => {
    afterEach(() => {
        vi.unstubAllGlobals();
    });

    it('keeps a URL of the same origin', () => {
        const url = 'https://example.com/assets/worker.mjs';

        const workerUrl = toSameOriginUrl(url, 'https://example.com/map');

        expect(workerUrl).toBe(url);
    });

    it('wraps a URL of another origin in a blob', async () => {
        const createObjectURL = vi.fn((_blob: Blob) => 'blob:https://example.com/1');
        vi.stubGlobal('URL', Object.assign(class extends URL {}, { createObjectURL }));

        const workerUrl = toSameOriginUrl('https://cdn.example.com/worker.mjs', 'https://example.com/map');

        expect(workerUrl).toBe('blob:https://example.com/1');
        const [blob] = createObjectURL.mock.lastCall as [Blob];
        expect(blob.type).toBe('text/javascript');
        expect(await blob.text()).toBe('import "https://cdn.example.com/worker.mjs";');
    });
});
