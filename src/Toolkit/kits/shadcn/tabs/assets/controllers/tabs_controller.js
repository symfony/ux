import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['trigger', 'tab'];
    static values = { activeTab: String };

    open(e) {
        this.activeTabValue = e.currentTarget.dataset.tabId;
    }

    navigate(event) {
        const triggers = this.#enabledTriggers();
        const index = triggers.indexOf(event.target);
        if (-1 === index || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }

        const [previous, next] = this.#arrowKeys();
        let trigger;
        switch (event.key) {
            case previous:
                trigger = triggers.at(index - 1);
                break;
            case next:
                trigger = triggers[(index + 1) % triggers.length];
                break;
            case 'Home':
                trigger = triggers[0];
                break;
            case 'End':
                trigger = triggers.at(-1);
                break;
            default:
                return;
        }

        event.preventDefault();
        trigger.focus();
        this.activeTabValue = trigger.dataset.tabId;
    }

    activeTabValueChanged() {
        const enabled = this.#enabledTriggers();
        // Without a selected tab, the first one stays reachable with the Tab key.
        const tabStop = enabled.find((trigger) => trigger.dataset.tabId === this.activeTabValue) ?? enabled[0];

        this.triggerTargets.forEach((trigger) => {
            const isActive = trigger.dataset.tabId === this.activeTabValue;
            trigger.toggleAttribute('data-active', isActive);
            trigger.ariaSelected = isActive;
            trigger.tabIndex = trigger === tabStop ? 0 : -1;
        });

        this.tabTargets.forEach((tab) => {
            const isActive = tab.dataset.tabId === this.activeTabValue;
            tab.toggleAttribute('data-active', isActive);
            tab.dataset.state = isActive ? 'active' : 'inactive';
        });
    }

    #enabledTriggers() {
        return this.triggerTargets.filter((trigger) => !trigger.disabled);
    }

    #arrowKeys() {
        if ('vertical' === this.element.dataset.orientation) {
            return ['ArrowUp', 'ArrowDown'];
        }

        return 'rtl' === getComputedStyle(this.element).direction
            ? ['ArrowRight', 'ArrowLeft']
            : ['ArrowLeft', 'ArrowRight'];
    }
}
