import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['trigger', 'modal'];

    static values = {
        open: Boolean,
    };

    #wasOpen = null;
    #pressedOutside = false;

    #onClose = () => {
        // Reopened before this queued event ran.
        if (!this.modalTarget.open) {
            this.#setExpanded(false);
        }
    };
    #onPointerDown = (event) => {
        this.#pressedOutside = this.#isOutside(event);
    };

    modalTargetConnected(modal) {
        modal.addEventListener('close', this.#onClose);
        modal.addEventListener('pointerdown', this.#onPointerDown);
    }

    modalTargetDisconnected(modal) {
        modal.removeEventListener('close', this.#onClose);
        modal.removeEventListener('pointerdown', this.#onPointerDown);
    }

    connect() {
        if (this.#wasOpen ?? this.openValue) {
            this.open();
        }
    }

    disconnect() {
        // A <dialog> taken out of the DOM comes back open but no longer modal, so reopen it on reconnect.
        this.#wasOpen = this.modalTarget.open;
        if (this.#wasOpen) {
            this.modalTarget.close();
        }
    }

    open() {
        if (!this.modalTarget.open) {
            this.modalTarget.showModal();
        }
        this.#setExpanded(true);
    }

    closeOnClickOutside(event) {
        // A text selection that starts in the modal and ends on the backdrop is a click on the modal too.
        if (this.#pressedOutside && this.#isOutside(event)) {
            this.close();
        }
    }

    close() {
        this.modalTarget.close();
    }

    #setExpanded(expanded) {
        for (const trigger of this.triggerTargets) {
            trigger.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        }
    }

    #isOutside({ target, clientX, clientY }) {
        if (target !== this.modalTarget) {
            return false;
        }

        // The modal is the target of the clicks on its backdrop, but also in its padding.
        const box = this.modalTarget.getBoundingClientRect();

        return clientX < box.left || clientX > box.right || clientY < box.top || clientY > box.bottom;
    }
}
