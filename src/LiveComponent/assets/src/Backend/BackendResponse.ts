export default class {
    response: Response;
    private body: string;
    private liveUrl: string | null;

    constructor(response: Response) {
        this.response = response;
    }

    async getBody(): Promise<string> {
        if (!this.body) {
            this.body = await this.response.text();
        }

        return this.body;
    }

    getLiveUrl(): string | null {
        if (undefined === this.liveUrl) {
            this.liveUrl = this.response.headers.get('X-Live-Url');
        }

        return this.liveUrl;
    }

    /**
     * Whether a browser would display the body as an HTML page with the origin of the current page,
     * and not as text, as a download or with another origin.
     */
    isHtmlPage(): boolean {
        // a response built in JavaScript has no URL
        if (this.response.url && new URL(this.response.url).origin !== window.location.origin) {
            return false;
        }

        const contentType = this.response.headers.get('Content-Type') ?? '';
        const disposition = this.response.headers.get('Content-Disposition') ?? '';

        return /^text\/html\s*(;|$)/i.test(contentType.trim()) && !/^attachment/i.test(disposition.trim());
    }
}
