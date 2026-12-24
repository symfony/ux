/**
 * Does the URL point to an anchor of the page the browser is on?
 *
 * The browser scrolls to it, without loading the page again.
 */
export default function isAnchorOfCurrentPage(url: string): boolean {
    const [page, anchor] = new URL(url, document.baseURI).href.split('#');

    return anchor !== undefined && page === window.location.href.split('#')[0];
}
