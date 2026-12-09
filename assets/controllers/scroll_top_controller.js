import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        threshold: { type: Number, default: 320 },
    };

    connect() {
        this.onScroll = this.updateVisibility.bind(this);
        window.addEventListener('scroll', this.onScroll, { passive: true });
        this.updateVisibility();
    }

    disconnect() {
        window.removeEventListener('scroll', this.onScroll);
    }

    updateVisibility() {
        const visible = window.scrollY > this.thresholdValue;
        this.element.classList.toggle('is-visible', visible);
        this.element.setAttribute('aria-hidden', visible ? 'false' : 'true');
        this.element.tabIndex = visible ? 0 : -1;
    }

    scrollToTop() {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({
            top: 0,
            behavior: reduceMotion ? 'auto' : 'smooth',
        });
    }
}
