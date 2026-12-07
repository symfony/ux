import { Controller } from '@hotwired/stimulus';
import { CopyClipboard } from 'flowbite';

export default class extends Controller {
    clipboard = null;
    resetTimeout = null;
    static targets = ['trigger', 'source', 'default', 'success'];
    static values = {
        contentType: { type: String, default: 'input' },
        htmlEntities: Boolean,
        resetDelay: { type: Number, default: 2000 },
    };

    connect() {
        this.clipboard = new CopyClipboard(
            this.triggerTarget,
            this.sourceTarget,
            {
                contentType: this.contentTypeValue,
                htmlEntities: this.htmlEntitiesValue,
                onCopy: () => this.showSuccess(),
            },
            { id: this.sourceTarget.id, override: true }
        );
    }

    disconnect() {
        clearTimeout(this.resetTimeout);
        this.clipboard?.destroyAndRemoveInstance();
        this.clipboard = null;
    }

    showSuccess() {
        this.toggleSuccess(true);
        this.triggerTarget.focus();
        clearTimeout(this.resetTimeout);
        this.resetTimeout = setTimeout(() => this.toggleSuccess(false), this.resetDelayValue);
    }

    toggleSuccess(copied) {
        this.defaultTargets.forEach((element) => element.classList.toggle('hidden', copied));
        this.successTargets.forEach((element) => element.classList.toggle('hidden', !copied));
    }
}
