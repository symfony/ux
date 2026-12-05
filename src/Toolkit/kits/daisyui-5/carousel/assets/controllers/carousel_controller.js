import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    // A link to an item scrolls the carousel only: the URL and the page keep their position.
    scrollToItem(event) {
        if (
            event.defaultPrevented ||
            0 !== event.button ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const link = event.target.closest?.('a[href^="#"]');
        let item = null;
        try {
            item = link ? document.getElementById(decodeURIComponent(link.hash.slice(1))) : null;
        } catch {
            // A hash that cannot be decoded matches no item.
        }
        if (!item || item === this.element || !this.element.contains(item)) {
            return;
        }

        event.preventDefault();
        const box = this.element.getBoundingClientRect();
        const target = item.getBoundingClientRect();
        const align = getComputedStyle(item).scrollSnapAlign.split(' ').pop();
        // The distance between the snap point of the item and the one of the carousel, on one axis.
        const offset = (from, to, boxFrom, boxTo, reversed) => {
            if ('center' === align) {
                return (from + to - boxFrom - boxTo) / 2;
            }

            return ('end' === align) !== reversed ? to - boxTo : from - boxFrom;
        };
        // In a right-to-left carousel, the start of an item is its right edge.
        const rtl = 'rtl' === getComputedStyle(this.element).direction;

        this.element.scrollTo({
            left: this.element.scrollLeft + offset(target.left, target.right, box.left, box.right, rtl),
            top: this.element.scrollTop + offset(target.top, target.bottom, box.top, box.bottom, false),
        });
    }
}
