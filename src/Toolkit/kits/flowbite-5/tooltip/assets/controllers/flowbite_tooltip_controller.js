import { Controller } from '@hotwired/stimulus';
import { Tooltip } from 'flowbite';

export default class extends Controller {
    tooltip = null;
    static targets = ['trigger', 'content'];
    static values = {
        placement: { type: String, default: 'top' },
        triggerType: { type: String, default: 'hover' },
    };

    connect() {
        this.tooltip = new Tooltip(
            this.contentTarget,
            this.triggerTarget,
            { placement: this.placementValue, triggerType: this.triggerTypeValue },
            { id: this.contentTarget.id, override: true }
        );
    }

    disconnect() {
        this.tooltip?.destroyAndRemoveInstance();
        this.tooltip = null;
    }
}
