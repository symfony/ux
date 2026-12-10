export type Theme = 'auto' | 'light' | 'dark';

const THEMES: Theme[] = ['auto', 'light', 'dark'];
const STORAGE_KEY = 'ux-inspector-theme';

export function nextTheme(theme: Theme): Theme {
    return THEMES[(THEMES.indexOf(theme) + 1) % THEMES.length];
}

export function readTheme(): Theme {
    try {
        const saved = localStorage.getItem(STORAGE_KEY);
        return THEMES.find((theme) => theme === saved) ?? 'auto';
    } catch {
        return 'auto';
    }
}

export function saveTheme(theme: Theme): void {
    try {
        if (theme === 'auto') localStorage.removeItem(STORAGE_KEY);
        else localStorage.setItem(STORAGE_KEY, theme);
    } catch {
        // Storage can be blocked or full: the theme then lasts until the next reload.
    }
}
