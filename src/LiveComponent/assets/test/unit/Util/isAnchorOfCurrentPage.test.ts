import { afterEach, beforeEach, describe, expect, it } from 'vitest';
import isAnchorOfCurrentPage from '../../../src/Util/isAnchorOfCurrentPage';

describe('isAnchorOfCurrentPage', () => {
    const originalUrl = window.location.href;

    beforeEach(() => {
        window.history.replaceState(null, '', '/posts/5?page=2#top');
    });

    afterEach(() => {
        window.history.replaceState(null, '', originalUrl);
    });

    it.each([
        ['/posts/5?page=2#comments', true],
        ['/posts/5?page=2#top', true],
        ['/posts/5?page=2#', true],
        ['#comments', true],
        [`${window.location.origin}/posts/5?page=2#comments`, true],
        ['/posts/5?page=2', false],
        ['/posts/5?page=3#comments', false],
        ['/posts/5#comments', false],
        ['/posts/6?page=2#comments', false],
        ['https://example.com/posts/5?page=2#comments', false],
    ])('%s', (url, expected) => {
        expect(isAnchorOfCurrentPage(url)).toBe(expected);
    });
});
