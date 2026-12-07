import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['digit'];

    next(event) {
        if (event.target.value.length > 0) {
            this.digitTargets[this.digitTargets.indexOf(event.target) + 1]?.focus();
        }
    }

    previous(event) {
        if (event.key === 'Backspace' && event.target.value.length === 0) {
            this.digitTargets[this.digitTargets.indexOf(event.target) - 1]?.focus();
        }
    }

    paste(event) {
        event.preventDefault();
        const digits = event.clipboardData.getData('text').replace(/\D/g, '');

        this.digitTargets.forEach((digit, index) => {
            if (digits[index]) {
                digit.value = digits[index];
            }
        });
        this.digitTargets[Math.min(digits.length, this.digitTargets.length) - 1]?.focus();
    }
}
