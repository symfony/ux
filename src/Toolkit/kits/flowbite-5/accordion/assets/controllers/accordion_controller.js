import { Controller } from '@hotwired/stimulus';
import { Accordion } from 'flowbite';

export default class extends Controller {
    accordion = null;
    static targets = ['trigger', 'icon'];
    static values = {
        alwaysOpen: Boolean,
        activeClasses: String,
        inactiveClasses: String,
    };

    connect() {
        const items = this.triggerTargets.map((trigger) => {
            const id = trigger.getAttribute('aria-controls');

            return {
                id,
                triggerEl: trigger,
                targetEl: document.getElementById(id),
                iconEl: this.iconTargets.find((icon) => trigger.contains(icon)) ?? null,
                active: trigger.getAttribute('aria-expanded') === 'true',
            };
        });

        const options = { alwaysOpen: this.alwaysOpenValue };
        if (this.activeClassesValue) {
            options.activeClasses = this.activeClassesValue;
        }
        if (this.inactiveClassesValue) {
            options.inactiveClasses = this.inactiveClassesValue;
        }

        this.accordion = new Accordion(this.element, items, options, { id: this.element.id, override: true });
    }

    disconnect() {
        this.accordion?.destroyAndRemoveInstance();
        this.accordion = null;
    }
}
