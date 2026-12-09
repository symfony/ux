import { Controller } from '@hotwired/stimulus';
import { Popover } from 'flowbite';

export default class extends Controller {
    popover = null;
    static targets = ['trigger', 'content'];
    static values = {
        placement: String,
        triggerType: String,
        offset: Number,
    };

    connect() {
        this.popover = new Popover(
            this.contentTarget,
            this.triggerTarget,
            {
                placement: this.placementValue,
                triggerType: this.triggerTypeValue,
                offset: this.offsetValue,
            },
            { id: this.contentTarget.id, override: true }
        );
    }

    disconnect() {
        this.popover?.destroyAndRemoveInstance();
        this.popover = null;
    }
}
