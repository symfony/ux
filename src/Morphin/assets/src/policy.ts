import { dom } from './dom';
import { record, type State } from './registry';

// A rule: a selector or a predicate, on elements.
export const rule = (
    r: string | ((element: Element) => boolean) | null | undefined
): ((node: Node) => boolean) | null =>
    typeof r === 'string' ? (n) => !!dom(n).matches?.(r) : r ? (n) => dom(n).nodeType === 1 && r(n as Element) : null;

// A removal veto leaves the unmatched node in place without excluding it from matching.
export function discard(node: Node, state: State): void {
    if (!state._beforeRemove || state._beforeRemove(node) !== false) {
        dom(node).remove();
    }
}

// keepMissing applies to elements, like the update hook.
export function keepsNode(node: Node, state: State): boolean {
    if (!state._keepMissing || dom(node).nodeType !== 1) {
        return false;
    }
    const entry = state._nodes.get(node);
    if (entry?._keep !== undefined) {
        return entry._keep;
    }
    const keep = !!state._keepMissing(node);
    // Most nodes are not kept and are consulted once: record only what is asked again.
    if (keep || entry) {
        (entry || record(node, state))._keep = keep;
    }
    return keep;
}
