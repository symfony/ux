import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    focusInput(event) {
        if (event.target.closest('button')) {
            return;
        }

        // Popups render in place, so a click inside one opened from this addon bubbles here. Leave it to the popup.
        const popup = event.target.closest('[popover]');
        if (popup && event.currentTarget.contains(popup)) {
            return;
        }

        event.currentTarget.parentElement?.querySelector('input')?.focus();
    }
}
