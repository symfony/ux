import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        // The submenu may be rendered open while its toggle is not, or the other way around.
        this.#render(this.#isOpen() || !!this.#dropdown()?.classList.contains('menu-dropdown-show'));
    }

    toggle() {
        this.#render(!this.#isOpen());
    }

    #isOpen() {
        return 'true' === this.element.getAttribute('aria-expanded');
    }

    #render(open) {
        this.element.classList.toggle('menu-dropdown-show', open);
        this.element.setAttribute('aria-expanded', String(open));
        this.#dropdown()?.classList.toggle('menu-dropdown-show', open);
    }

    // The submenu is the `.menu-dropdown` next to the toggle, in the same `<li>`.
    #dropdown() {
        return this.element.parentElement?.querySelector(':scope > .menu-dropdown');
    }
}
