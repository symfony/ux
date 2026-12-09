import { Controller } from '@hotwired/stimulus';
import { Carousel } from 'flowbite';

export default class extends Controller {
    carousel = null;
    static targets = ['item', 'indicator', 'previous', 'next'];
    static values = {
        mode: { type: String, default: 'static' },
        interval: { type: Number, default: 3000 },
    };

    connect() {
        const items = this.itemTargets.map((el, position) => ({ position, el }));
        const indicators = this.indicatorTargets.map((el, position) => ({ position, el }));
        const defaultPosition = Math.max(
            0,
            this.itemTargets.findIndex((el) => el.dataset.active === 'true')
        );

        this.carousel = new Carousel(
            this.element,
            items,
            { defaultPosition, indicators: { items: indicators }, interval: this.intervalValue },
            { id: this.element.id, override: true }
        );

        if (this.modeValue === 'slide') {
            this.carousel.cycle();
        }
    }

    disconnect() {
        this.carousel?.pause();
        this.carousel?.destroyAndRemoveInstance();
        this.carousel = null;
    }

    previous() {
        this.carousel?.prev();
    }

    next() {
        this.carousel?.next();
    }
}
