import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { nextTheme, readTheme, saveTheme } from '../../../src/ui/theme';

describe('theme', () => {
    beforeEach(() => localStorage.clear());
    afterEach(() => vi.restoreAllMocks());

    it.each([
        ['auto', 'light'],
        ['light', 'dark'],
        ['dark', 'auto'],
    ])('goes from %s to %s', (current, expected) => {
        const next = nextTheme(current);

        expect(next).toBe(expected);
    });

    it('defaults to auto when nothing is saved', () => {
        const theme = readTheme();

        expect(theme).toBe('auto');
    });

    it('reads back the saved theme', () => {
        saveTheme('dark');

        const theme = readTheme();

        expect(theme).toBe('dark');
    });

    it('forgets the saved theme when going back to auto', () => {
        saveTheme('dark');

        saveTheme('auto');

        expect(localStorage.getItem('ux-inspector-theme')).toBeNull();
    });

    it('falls back to auto when the saved value is unknown', () => {
        localStorage.setItem('ux-inspector-theme', 'sepia');

        const theme = readTheme();

        expect(theme).toBe('auto');
    });

    it('works without persistence when storage is blocked', () => {
        vi.spyOn(window, 'localStorage', 'get').mockImplementation(() => {
            throw new DOMException('Blocked', 'SecurityError');
        });

        saveTheme('dark');
        const theme = readTheme();

        expect(theme).toBe('auto');
    });
});
