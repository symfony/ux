import { Controller } from '@hotwired/stimulus';

/**
 * @target input  The number input updated with the value of the range slider.
 * @target range  The range slider whose value is copied to the number input.
 * @action sync   Copies the value of the range slider to the number input.
 */
export default class extends Controller {
    static targets = ['input', 'range'];

    sync() {
        this.inputTarget.value = this.rangeTarget.value;
    }
}
