import { Controller } from '@hotwired/stimulus';
import { Collapse } from 'flowbite';

export default class extends Controller {
    collapse = null;
    static targets = ['trigger', 'content'];

    connect() {
        this.collapse = new Collapse(
            this.contentTarget,
            this.triggerTarget,
            {},
            { id: this.contentTarget.id, override: true }
        );
    }

    disconnect() {
        this.collapse?.destroyAndRemoveInstance();
        this.collapse = null;
    }
}
