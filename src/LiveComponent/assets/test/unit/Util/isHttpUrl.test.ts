import { describe, expect, it } from 'vitest';
import isHttpUrl from '../../../src/Util/isHttpUrl';

describe('isHttpUrl', () => {
    it.each([
        ['/dashboard', true],
        ['dashboard?page=2#top', true],
        ['https://example.com/dashboard', true],
        ['http://example.com/dashboard', true],
        ['//example.com/dashboard', true],
        ['javascript:alert(1)', false],
        [' JaVaScRiPt:alert(1)', false],
        ['java\tscript:alert(1)', false],
        ['data:text/html,<script>alert(1)</script>', false],
        ['vbscript:msgbox(1)', false],
        ['http://[invalid', false],
    ])('%s', (url, expected) => {
        const result = isHttpUrl(url);

        expect(result).toBe(expected);
    });
});
