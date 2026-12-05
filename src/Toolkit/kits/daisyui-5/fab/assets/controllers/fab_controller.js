import { Controller } from '@hotwired/stimulus';

// daisyUI opens the FAB with `:focus-within`, so the focus is the state: this controller only reflects it on the trigger and closes the FAB on Escape.
export default class extends Controller {
    static targets = ['trigger'];

    connect() {
        this.#setExpanded(this.element.contains(document.activeElement));
    }

    sync(event) {
        this.#setExpanded('focusin' === event.type || this.element.contains(event.relatedTarget));
    }

    // The focus cannot go back to the trigger, since a focused trigger opens the FAB again.
    close(event) {
        const active = document.activeElement;
        if (!this.element.contains(active)) {
            return;
        }
        event.preventDefault();
        active.blur();
    }

    #setExpanded(expanded) {
        if (this.hasTriggerTarget) {
            this.triggerTarget.setAttribute('aria-expanded', String(expanded));
        }
    }
}
