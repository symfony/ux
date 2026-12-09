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
        const options = {
            placement: this.placementValue,
            backdrop: this.backdropValue,
            bodyScrolling: this.bodyScrollingValue,
            edge: this.edgeValue,
        };

        if (this.edgeOffsetValue) {
            options.edgeOffset = this.edgeOffsetValue;
        }

        this.drawer = new Drawer(this.panelTarget, options, { id: this.panelTarget.id, override: true });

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
