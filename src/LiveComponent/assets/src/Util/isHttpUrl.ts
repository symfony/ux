export default function isHttpUrl(url: string): boolean {
    try {
        const { protocol } = new URL(url, window.location.href);

        return protocol === 'http:' || protocol === 'https:';
    } catch {
        return false;
    }
}
