import { Controller } from '@hotwired/stimulus';
import { Datepicker } from 'flowbite';

export default class extends Controller {
    datepicker = null;
    static targets = ['input'];
    static values = {
        range: Boolean,
        autohide: Boolean,
        format: { type: String, default: 'mm/dd/yyyy' },
        minDate: String,
        maxDate: String,
        orientation: { type: String, default: 'bottom' },
        buttons: Boolean,
        autoSelectToday: Boolean,
        title: String,
    };

    connect() {
        const element = !this.rangeValue && this.hasInputTarget ? this.inputTarget : this.element;

        const options = {
            rangePicker: this.rangeValue,
            autohide: this.autohideValue,
            format: this.formatValue,
            orientation: this.orientationValue,
            buttons: this.buttonsValue,
            autoSelectToday: this.autoSelectTodayValue ? 1 : 0,
        };
        if (this.minDateValue) {
            options.minDate = this.minDateValue;
        }
        if (this.maxDateValue) {
            options.maxDate = this.maxDateValue;
        }
        if (this.titleValue) {
            options.title = this.titleValue;
        }

        this.datepicker = new Datepicker(element, options, { id: this.element.id, override: true });
    }

    disconnect() {
        this.datepicker?.destroyAndRemoveInstance();
        this.datepicker = null;
    }
}
