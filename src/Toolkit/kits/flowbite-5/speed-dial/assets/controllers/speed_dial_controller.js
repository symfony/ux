import { Controller } from '@hotwired/stimulus';
import { Dial } from 'flowbite';

export default class extends Controller {
    dial = null;
    static targets = ['trigger', 'content'];
    static values = {
        triggerType: { type: String, default: 'hover' },
    };

    connect() {
        this.dial = new Dial(
            this.element,
            this.triggerTarget,
            this.contentTarget,
            { triggerType: this.triggerTypeValue },
            { id: this.contentTarget.id, override: true }
        );
    }

    disconnect() {
        this.dial?.destroyAndRemoveInstance();
        this.dial = null;
    }
}
