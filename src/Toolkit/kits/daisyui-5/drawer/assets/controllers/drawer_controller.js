import { Controller } from '@hotwired/stimulus';

const FOCUSABLE =
    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

// The daisyUI CSS reads the state from the `drawer-toggle` checkbox: this controller keeps it as the single source of truth.
export default class extends Controller {
    static targets = ['toggle', 'trigger', 'side'];

    #opener = null;

    connect() {
        // The browser may restore the checkbox state on a back navigation.
        this.#render();
    }

    toggle(event) {
        this.#opener = event.currentTarget;
        this.toggleTarget.checked = !this.toggleTarget.checked;
        this.sync();
    }

    close(event) {
        // Escape belongs to what is open above the drawer, or to the code that already handled it.
        if (event.defaultPrevented || event.target.closest?.('dialog[open], [popover]')) {
            return;
        }
        if (!this.toggleTarget.checked || !this.#isOverlay()) {
            return;
        }
        event.preventDefault();
        this.toggleTarget.checked = false;
        this.sync();
    }

    // Runs on the `change` event of the checkbox, which a click on the `drawer-overlay` label fires.
    sync() {
        this.#render();

        if (!this.#isOverlay()) {
            return;
        }
        if (this.toggleTarget.checked) {
            this.#focusSide();
        } else {
            this.#restoreFocus();
        }
    }

    // Keeps the focus in the sidebar while it covers the page.
    trap(event) {
        if (!this.toggleTarget.checked || !this.#isOverlay()) {
            return;
        }
        const focusable = [...this.sideTarget.querySelectorAll(FOCUSABLE)].filter((element) =>
            element.checkVisibility()
        );
        const first = focusable[0];
        const last = focusable.at(-1);
        if (!first) {
            return;
        }
        const active = document.activeElement;
        if (!this.sideTarget.contains(active) || active === (event.shiftKey ? first : last)) {
            event.preventDefault();
            (event.shiftKey ? last : first).focus();
        }
    }

    #render() {
        const open = this.toggleTarget.checked;
        this.element.dataset.state = open ? 'open' : 'closed';
        for (const trigger of this.triggerTargets) {
            trigger.setAttribute('aria-expanded', String(open));
        }
    }

    // With `drawer-open`, the sidebar stays next to the content (`position: sticky`) instead of covering the page.
    #isOverlay() {
        return this.hasSideTarget && 'fixed' === getComputedStyle(this.sideTarget).position;
    }

    async #focusSide() {
        const side = this.sideTarget;
        // The sidebar turns visible after a CSS transition delay: an element cannot take the focus before.
        await Promise.allSettled(side.getAnimations().map((animation) => animation.finished));
        if (!this.toggleTarget.checked) {
            return;
        }
        const panel = side.querySelector(':scope > :not(.drawer-overlay)');
        const target = panel?.matches(FOCUSABLE) ? panel : panel?.querySelector(FOCUSABLE);
        target?.focus();
    }

    #restoreFocus() {
        const opener = this.#opener ?? this.triggerTargets[0];
        this.#opener = null;
        const focused = document.activeElement;
        if (
            opener &&
            (!focused ||
                focused === document.body ||
                focused === this.toggleTarget ||
                this.sideTarget.contains(focused))
        ) {
            opener.focus();
        }
    }
}
