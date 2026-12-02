import { Controller } from '@hotwired/stimulus';

const STORAGE_KEY = 'softcorec_cookie_consent';
const COOKIE_MAX_AGE_SECONDS = 60 * 60 * 24 * 180; // 180 días

export default class extends Controller {
    static targets = ['dialog'];

    connect() {
        this.openTimer = null;
        this.hideTimer = null;
        this.boundOnKeydown = this.onKeydown.bind(this);
        this.boundOnReopen = this.open.bind(this);

        window.addEventListener('softcorec:open-cookie-consent', this.boundOnReopen);

        if (!this.hasStoredConsent()) {
            this.openTimer = window.setTimeout(() => {
                this.show();
            }, 400);
        }
    }

    disconnect() {
        if (this.openTimer) {
            window.clearTimeout(this.openTimer);
            this.openTimer = null;
        }
        if (this.hideTimer) {
            window.clearTimeout(this.hideTimer);
            this.hideTimer = null;
        }
        document.removeEventListener('keydown', this.boundOnKeydown);
        window.removeEventListener('softcorec:open-cookie-consent', this.boundOnReopen);
    }

    accept() {
        this.saveConsent('accepted');
        this.hide();
    }

    reject() {
        this.saveConsent('essential');
        this.hide();
    }

    open(event) {
        if (event) {
            event.preventDefault();
        }
        this.show();
    }

    show() {
        if (this.hideTimer) {
            window.clearTimeout(this.hideTimer);
            this.hideTimer = null;
        }

        this.element.hidden = false;
        this.element.setAttribute('aria-hidden', 'false');

        window.requestAnimationFrame(() => {
            this.element.classList.add('is-visible');
        });

        document.addEventListener('keydown', this.boundOnKeydown);
    }

    hide() {
        this.element.classList.remove('is-visible');
        this.element.setAttribute('aria-hidden', 'true');
        document.removeEventListener('keydown', this.boundOnKeydown);

        this.hideTimer = window.setTimeout(() => {
            if (!this.element.classList.contains('is-visible')) {
                this.element.hidden = true;
            }
        }, 260);
    }

    onKeydown(event) {
        if (event.key === 'Escape' && this.element.classList.contains('is-visible')) {
            this.hide();
        }
    }

    hasStoredConsent() {
        try {
            if (window.localStorage.getItem(STORAGE_KEY)) {
                return true;
            }
        } catch {
            // Continuar con fallback de cookies si localStorage no está disponible
        }

        return document.cookie
            .split('; ')
            .some((cookie) => cookie.startsWith(`${STORAGE_KEY}=`));
    }

    saveConsent(status) {
        try {
            window.localStorage.setItem(
                STORAGE_KEY,
                JSON.stringify({
                    status,
                    updatedAt: new Date().toISOString(),
                })
            );
        } catch {
            // Ignorar errores de almacenamiento privado
        }

        const secureFlag = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = `${STORAGE_KEY}=${encodeURIComponent(status)}; path=/; max-age=${COOKIE_MAX_AGE_SECONDS}; SameSite=Lax${secureFlag}`;

        window.dispatchEvent(
            new CustomEvent('cookie-consent:changed', {
                detail: { status },
            })
        );
    }
}
