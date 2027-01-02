import { dom, type View } from './dom';

export const html = 'http://www.w3.org/1999/xhtml';
// The default key: a non-empty id.
export const key = (node: Node | null | undefined): string | null => {
    const view = dom(node);
    return (view?.nodeType === 1 && view.id) || null;
};
export const compatibleNodes = (rawA: Node, rawB: Node, a: View = dom(rawA), b: View = dom(rawB)) =>
    a.nodeType === b.nodeType && a.localName === b.localName && a.namespaceURI === b.namespaceURI;
// A template's children live in its content fragment. Pass the node's view when it is at hand.
export const content = (node: Node, view: View = dom(node)): Node =>
    view.localName === 'template' && view.namespaceURI === html ? view.content : node;
