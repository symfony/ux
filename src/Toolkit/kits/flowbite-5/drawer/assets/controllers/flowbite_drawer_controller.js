import { Controller } from '@hotwired/stimulus';
import { Drawer } from 'flowbite';

export default class extends Controller {
    static targets = ['panel'];

    static values = {
        placement: { type: String, default: 'left' },
        backdrop: { type: Boolean, default: true },
        bodyScrolling: Boolean,
        edge: Boolean,
        edgeOffset: String,
        open: Boolean,
    };

    drawer = null;

    #wasOpen = null;

    connect() {
        const panel = this.panelTarget;
        let opener = null;

        // The CSS hides a closed panel, except a sidebar on the large screens that always show it.
        // The `aria-hidden` that Flowbite sets would hide that sidebar from assistive technologies.
        const setState = (state) => {
            panel.dataset.state = state;
            panel.removeAttribute('aria-hidden');
        };

        const options = {
            placement: this.placementValue,
            backdrop: this.backdropValue,
            bodyScrolling: this.bodyScrollingValue,
            edge: this.edgeValue,
            onShow: () => {
                opener = document.activeElement;
                setState('open');
            },
            onHide: () => {
                if (panel.contains(document.activeElement)) {
                    opener?.focus();
                }
                setState('closed');
            },
        };

        if (this.edgeOffsetValue) {
            options.edgeOffset = this.edgeOffsetValue;
        }

        this.drawer = new Drawer(panel, options, { id: panel.id, override: true });
        setState('closed');

        if (this.#wasOpen ?? this.openValue) {
            this.drawer.show();
        }
    }

    disconnect() {
        this.#wasOpen = this.drawer.isVisible();
        if (this.#wasOpen) {
            this.drawer.hide();
        }
        this.drawer.destroyAndRemoveInstance();
        this.drawer = null;
    }

    show() {
        this.drawer.show();
    }

    hide() {
        this.drawer.hide();
    }

    toggle() {
        this.drawer.toggle();
    }
}
