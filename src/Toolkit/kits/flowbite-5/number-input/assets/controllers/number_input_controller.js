import { Controller } from '@hotwired/stimulus';
import { InputCounter } from 'flowbite';

export default class extends Controller {
    counter = null;
    static targets = ['input', 'decrement', 'increment'];
    static values = {
        min: Number,
        max: Number,
    };

    connect() {
        const options = {};
        if (this.hasMinValue) {
            options.minValue = this.minValue;
        }
        if (this.hasMaxValue) {
            options.maxValue = this.maxValue;
        }

        this.counter = new InputCounter(
            this.inputTarget,
            this.hasIncrementTarget ? this.incrementTarget : null,
            this.hasDecrementTarget ? this.decrementTarget : null,
            options,
            { id: this.inputTarget.id, override: true }
        );
    }

    disconnect() {
        this.counter?.destroyAndRemoveInstance();
        this.counter = null;
    }
}
