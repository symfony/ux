import { connectStreamSource, disconnectStreamSource } from '@hotwired/turbo';

class TurboMercureStreamSourceElement extends HTMLElement {
    static observedAttributes = ['src', 'private', 'connected'];

    private es: EventSource | undefined;
    private closeTimeout: ReturnType<typeof setTimeout> | undefined;
    private reopenTimeout: ReturnType<typeof setTimeout> | undefined;
    private failures = 0;
    private lastEventId = '';

    connectedCallback() {
        clearTimeout(this.closeTimeout);
        this.closeTimeout = undefined;

        if (this.es) {
            connectStreamSource(this.es);
        } else {
            this.open();
        }
    }

    disconnectedCallback() {
        if (this.es) {
            disconnectStreamSource(this.es);
        }

        this.closeTimeout = setTimeout(() => {
            this.closeTimeout = undefined;
            this.close();
        });
    }

    attributeChangedCallback(name: string) {
        if (!this.es) {
            return;
        }

        if ('connected' !== name) {
            this.close();
            if (this.isConnected) {
                this.open();
            }
        } else if (EventSource.OPEN === this.es.readyState && !this.hasAttribute('connected')) {
            // morphing the page removes the attribute, as the HTML rendered by the server doesn't have it
            this.setAttribute('connected', '');
        }
    }

    private open() {
        const src = this.getAttribute('src');
        if (null === src) {
            throw new Error('The "src" attribute is required on <turbo-mercure-stream-source>.');
        }

        this.es = new EventSource(this.lastEventId ? this.addLastEventId(src) : src, {
            withCredentials: this.hasAttribute('private'),
        });
        connectStreamSource(this.es);
        this.es.addEventListener('open', () => {
            this.failures = 0;
            this.setAttribute('connected', '');
        });
        this.es.addEventListener('message', ({ lastEventId }) => {
            this.lastEventId = lastEventId;
        });
        this.es.addEventListener('error', () => {
            this.removeAttribute('connected');
            // the browser reconnects by itself after a network error, but it gives up after an HTTP error
            if (EventSource.CLOSED === this.es?.readyState) {
                this.reopenLater();
            }
        });
    }

    private addLastEventId(src: string) {
        const url = new URL(src, document.baseURI);
        // the Mercure protocol 1.0 renamed this parameter, and replaced "topic" with "match"
        url.searchParams.set(url.searchParams.has('topic') ? 'lastEventID' : 'last_event_id', this.lastEventId);

        return url.href;
    }

    private reopenLater() {
        const delay = Math.min(1000 * 2 ** this.failures++, 30000);
        this.reopenTimeout = setTimeout(
            () => {
                disconnectStreamSource(this.es);
                this.open();
            },
            // random, so that the hub doesn't receive the requests of all the pages at once when it restarts
            (delay * (1 + Math.random())) / 2
        );
    }

    private close() {
        if (this.es) {
            disconnectStreamSource(this.es);
            this.es.close();
            this.es = undefined;
        }
        clearTimeout(this.reopenTimeout);
        this.lastEventId = '';
        this.removeAttribute('connected');
    }
}

if (!customElements.get('turbo-mercure-stream-source')) {
    customElements.define('turbo-mercure-stream-source', TurboMercureStreamSourceElement);
}
