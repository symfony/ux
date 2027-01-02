import { connectStreamSource, disconnectStreamSource } from "@hotwired/turbo";
var TurboMercureStreamSourceElement = class extends HTMLElement {
	static observedAttributes = [
		"src",
		"private",
		"connected"
	];
	es;
	closeTimeout;
	reopenTimeout;
	failures = 0;
	lastEventId = "";
	connectedCallback() {
		clearTimeout(this.closeTimeout);
		this.closeTimeout = void 0;
		if (this.es) connectStreamSource(this.es);
		else this.open();
	}
	disconnectedCallback() {
		if (this.es) disconnectStreamSource(this.es);
		this.closeTimeout = setTimeout(() => {
			this.closeTimeout = void 0;
			this.close();
		});
	}
	attributeChangedCallback(name) {
		if (!this.es) return;
		if ("connected" !== name) {
			this.close();
			if (this.isConnected) this.open();
		} else if (EventSource.OPEN === this.es.readyState && !this.hasAttribute("connected")) this.setAttribute("connected", "");
	}
	open() {
		const src = this.getAttribute("src");
		if (null === src) throw new Error("The \"src\" attribute is required on <turbo-mercure-stream-source>.");
		this.es = new EventSource(this.lastEventId ? this.addLastEventId(src) : src, { withCredentials: this.hasAttribute("private") });
		connectStreamSource(this.es);
		this.es.addEventListener("open", () => {
			this.failures = 0;
			this.setAttribute("connected", "");
		});
		this.es.addEventListener("message", ({ lastEventId }) => {
			this.lastEventId = lastEventId;
		});
		this.es.addEventListener("error", () => {
			this.removeAttribute("connected");
			if (EventSource.CLOSED === this.es?.readyState) this.reopenLater();
		});
	}
	addLastEventId(src) {
		const url = new URL(src, document.baseURI);
		url.searchParams.set(url.searchParams.has("topic") ? "lastEventID" : "last_event_id", this.lastEventId);
		return url.href;
	}
	reopenLater() {
		const delay = Math.min(1e3 * 2 ** this.failures++, 3e4);
		this.reopenTimeout = setTimeout(() => {
			disconnectStreamSource(this.es);
			this.open();
		}, delay * (1 + Math.random()) / 2);
	}
	close() {
		if (this.es) {
			disconnectStreamSource(this.es);
			this.es.close();
			this.es = void 0;
		}
		clearTimeout(this.reopenTimeout);
		this.lastEventId = "";
		this.removeAttribute("connected");
	}
};
if (!customElements.get("turbo-mercure-stream-source")) customElements.define("turbo-mercure-stream-source", TurboMercureStreamSourceElement);
