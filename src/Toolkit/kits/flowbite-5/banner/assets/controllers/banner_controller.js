import { Controller } from '@hotwired/stimulus';
import { Dismiss } from 'flowbite';

export default class extends Controller {
    instance = null;

    connect() {
        this.instance = new Dismiss(
            this.element,
            null,
            {},
            { id: this.element.id || `banner-${Math.random().toString(36).slice(2)}`, override: true }
        );
    }

    disconnect() {
        this.instance?.destroyAndRemoveInstance();
        this.instance = null;
    }

    close() {
        this.instance.hide();
    }
}
