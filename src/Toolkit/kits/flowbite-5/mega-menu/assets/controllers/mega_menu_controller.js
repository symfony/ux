import { Controller } from '@hotwired/stimulus';
import { Collapse } from 'flowbite';

export default class extends Controller {
    collapse = null;
    static targets = ['trigger', 'panel'];

    connect() {
        this.collapse = new Collapse(
            this.panelTarget,
            this.triggerTarget,
            {},
            { id: this.panelTarget.id, override: true }
        );
    }

    disconnect() {
        this.collapse?.destroyAndRemoveInstance();
        this.collapse = null;
    }
}
