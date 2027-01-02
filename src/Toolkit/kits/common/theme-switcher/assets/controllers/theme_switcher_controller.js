import { Controller } from '@hotwired/stimulus';

// The key that `ThemeSwitcher:Script` reads. It only exists for a choice other than the theme of the system.
const STORAGE_KEY = 'theme';

/**
 * @target  input   Radio buttons, or a `<select>`, with the values `light`, `dark` and `system`. They show the current choice, and change it.
 * @action  toggle  Switches between the light and the dark theme. Going back to the theme of the system forgets the choice, so the page follows the system again.
 */
export default class extends Controller {
    static targets = ['input'];

    connect() {
        // The theme was chosen in another tab, or with another switcher of the page.
        window.addEventListener('storage', this.#refresh);
        // Safari doesn't send a `storage` event to the pages of its back/forward cache.
        window.addEventListener('pageshow', this.#refresh);
    }

    disconnect() {
        window.removeEventListener('storage', this.#refresh);
        window.removeEventListener('pageshow', this.#refresh);
    }

    inputTargetConnected(input) {
        input.addEventListener('change', this.#choose);
        this.#refresh();
    }

    inputTargetDisconnected(input) {
        input.removeEventListener('change', this.#choose);
    }

    toggle() {
        const system = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        const current = 'system' === this.#choice ? system : this.#choice;
        const theme = 'dark' === current ? 'light' : 'dark';

        this.#save(theme === system ? 'system' : theme);
    }

    get #choice() {
        const choice = localStorage.getItem(STORAGE_KEY);

        return ['light', 'dark'].includes(choice) ? choice : 'system';
    }

    #choose = (event) => this.#save(event.target.value);

    #refresh = () => {
        this.inputTargets.forEach((input) => {
            if ('radio' === input.type) {
                input.checked = input.value === this.#choice;
            } else {
                input.value = this.#choice;
            }
        });
    };

    #save(theme) {
        if ('system' === theme) {
            localStorage.removeItem(STORAGE_KEY);
        } else {
            localStorage.setItem(STORAGE_KEY, theme);
        }

        // The browser only sends this event to the other tabs, and this page listens to it too.
        window.dispatchEvent(new StorageEvent('storage', { key: STORAGE_KEY }));
    }
}
