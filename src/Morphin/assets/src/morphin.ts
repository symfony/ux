/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

import { dom, type View } from './dom';
import { html, key, content, compatibleNodes as compatible } from './nodes';
import { record, claim, emptyRegistry, type Entry, type State } from './registry';
import { discard, keepsNode, rule } from './policy';

/**
 * HTML, a DOM node (including a document fragment), or an iterable of nodes.
 * Morphin reads the complete iterable before updating the DOM.
 */
export type MorphInput = Node | string | Iterable<Node>;

/**
 * A CSS selector or a predicate evaluated on current elements.
 * The `skip` rule also applies to incoming elements during key indexing.
 */
type MorphRule = string | ((element: Element) => boolean);

/** A diagnostic reported by {@link MorphOptions.onWarning}. */
interface MorphWarning {
    /** Identifies a key that occurs more than once in the same matching scope. */
    code: 'duplicate-key';
    /** Human-readable description of the conflict. */
    message: string;
    /** The `keys` property lists the duplicated strings. */
    details: Record<string, unknown>;
}

/**
 * Controls how {@link morph} matches elements, preserves state and applies changes.
 * All hooks run synchronously. An exception stops the update without rolling it back.
 */
export interface MorphOptions {
    /**
     * Allow Morphin to move incoming nodes into the current tree instead of cloning them.
     * Enable this only when the caller can discard the incoming DOM after the update.
     * HTML strings are parsed into a new tree either way.
     *
     * @defaultValue `false`
     */
    consumeInput?: boolean;

    /**
     * Update the children of the current node while keeping the node and its attributes.
     * The input can contain any number of children. Pass `null` to remove all unprotected children.
     *
     * @defaultValue `false`
     *
     * @example
     * ```ts
     * morph(list, '<li>First</li><li>Second</li>', { contentOnly: true });
     * ```
     */
    contentOnly?: boolean;

    /**
     * Identify elements across updates with an attribute name or a function.
     * Only non-empty strings identify elements. Return `null`, `undefined` or `''` for an unkeyed element.
     * Duplicate keys disable identity matching for those keys and trigger {@link MorphOptions.onWarning}.
     *
     * @defaultValue `'id'`
     *
     * @example
     * ```ts
     * morph(list, html, { key: (element) => element.getAttribute('data-row-id') });
     * ```
     */
    key?: string | ((element: Element) => string | null | undefined);

    /**
     * Preserve matching elements, their attributes and their descendants.
     * A custom selector or predicate replaces the default rule. Descendant keys stay local
     * to the skipped region. Use {@link MorphOptions.islands} to update selected descendants
     * or {@link MorphOptions.keepMissing} to retain a widget omitted from the response.
     *
     * @defaultValue `'[data-morphin="false"]'`
     */
    skip?: MorphRule;

    /**
     * Preserve selected attributes, including their absence. Supply a list of qualified
     * names such as `xlink:href`, or a predicate receiving the current element and attribute name.
     * The predicate may run for unchanged attributes.
     *
     * @defaultValue `undefined`
     *
     * @example
     * ```ts
     * morph(panel, html, {
     *     keepAttributes: (element, name) => element.matches('details') && name === 'open',
     * });
     * ```
     */
    keepAttributes?: readonly string[] | ((element: Element, name: string) => boolean);

    /**
     * Update selected keyed descendants inside a region protected by {@link MorphOptions.skip}.
     * Both elements must match the selector and share a unique key, tag and namespace within
     * that region. Each outermost match owns its subtree. Missing or ambiguous matches stay
     * untouched. Island discovery never inserts, moves or removes an island root.
     *
     * @defaultValue `null`
     *
     * @example
     * ```ts
     * // Only matching keyed outputs can update inside the skipped widget.
     * morph(widget, html, { islands: 'output[data-live]' });
     * ```
     */
    islands?: string | null;

    /**
     * Update matching elements' attributes while preserving their children.
     * Descendants cannot match nodes outside the protected subtree. This rule takes
     * precedence over {@link MorphOptions.replaceContent} and does not enable islands.
     *
     * @defaultValue `undefined`
     */
    skipContent?: MorphRule;

    /**
     * Rebuild the children of matching elements when their content changes.
     * The wrapper retains its identity. Equal subtrees stay in place. Explicit child
     * removals bypass {@link MorphOptions.beforeRemove}.
     *
     * @defaultValue `undefined`
     */
    replaceContent?: MorphRule;

    /**
     * Preserve the live value, checked state or selected option values of form controls.
     * Pass `true` for all controls or a predicate for individual controls. Other attributes
     * can still change. Capture the active element before morphing if the rule depends on focus.
     *
     * @defaultValue `undefined`
     *
     * @example
     * ```ts
     * const active = form.ownerDocument.activeElement;
     * morph(form, html, { keepValue: (field) => field === active });
     * ```
     */
    keepValue?: boolean | ((element: Element) => boolean);

    /**
     * Keep matching current elements when the response omits them. This also prevents
     * unkeyed elements from being reused for unrelated incoming content.
     *
     * @defaultValue `undefined`
     */
    keepMissing?: MorphRule;

    /**
     * Try to restore focus and text selection after the update. If the focused element
     * was replaced, Morphin can restore focus to a replacement with the same ID.
     * Use {@link MorphOptions.keepValue} separately to preserve a draft.
     *
     * @defaultValue `true`
     */
    keepFocus?: boolean;

    /**
     * Run before updating a matched element, parents first. Return `false` to leave the
     * element and its contents unchanged. A keyed descendant may still move elsewhere.
     * Use {@link MorphOptions.skip} when the entire subtree must stay isolated.
     *
     * The hook can edit incoming attributes and values. Key matches are already reserved,
     * so prepare structural changes and new keys before calling {@link morph}.
     * Unchanged subtrees may bypass this hook.
     *
     * @defaultValue `undefined`
     */
    beforeUpdate?: (current: Element, incoming: Element) => boolean | void;

    /**
     * Run before inserting a new node into its destination parent, including text and
     * comment nodes. Return `false` to cancel that insertion. Moving an existing node
     * does not call this hook. An intact subtree triggers one call for its root.
     *
     * @defaultValue `undefined`
     */
    beforeAdd?: (incoming: Node, parent: Node) => boolean | void;

    /**
     * Run before directly removing an unmatched node. Return `false` to keep it in place.
     * Descendants removed with an ancestor and removals requested by
     * {@link MorphOptions.replaceContent} bypass this hook. To prevent an unkeyed node
     * from being matched in the first place, use {@link MorphOptions.keepMissing}.
     *
     * @defaultValue `undefined`
     */
    beforeRemove?: (current: Node) => boolean | void;

    /**
     * Handle duplicate keys reported during identity matching. The warning includes
     * the conflicting keys in `warning.details.keys`. Throw from the callback to stop
     * the update. Changes already made are not rolled back.
     *
     * @defaultValue A warning is logged with `console.warn`.
     */
    onWarning?: (warning: MorphWarning) => void;
}

const d = dom;
// Shared stand-in for absent options: allocated once, never written.
const NONE: MorphOptions = Object.freeze({});
const ONE_ROOT = 'morph() must produce one root node';
const PROBE = 'template,[data-morphin="false"]';
const OPTIONS: (keyof MorphOptions)[] = [
    'key',
    'skip',
    'keepAttributes',
    'skipContent',
    'replaceContent',
    'keepValue',
    'keepMissing',
    'beforeUpdate',
    'beforeAdd',
    'beforeRemove',
    'onWarning',
];
const warning = (w: MorphWarning) => console.warn('Morphin: ' + w.message, w.details);
const controlSelector = 'template,input,textarea,select,option';
const controlName = /^(?:template|input|textarea|select|option)$/i;
const children = (n: Node) => d(content(n)).childNodes;
const isControlElement = (v: View) => v.nodeType === 1 && controlName.test(v.localName);
const hasControls = (n: Node) => {
    const view = d(n);
    return isControlElement(view) || (view.firstElementChild && view.querySelector(controlSelector));
};
// Live state of a kept field: value and checkedness, or the selected option values.
type LiveState = [string, boolean] | string[];
type Selection = [select: Node, index: number, values: boolean[] | null];
const live = (v: View, tag: string): LiveState | null =>
    tag === 'select'
        ? Array.from(v.selectedOptions, (n) => n.value)
        : (tag === 'input' && v.type !== 'file') || tag === 'textarea'
          ? [v.value, v.checked]
          : null;
function restore(v: View, state: LiveState) {
    if (v.localName === 'select') {
        for (const n of v.options) {
            n.selected = (state as string[]).includes(n.value);
        }
        return;
    }
    if (v.value !== state[0]) {
        v.value = state[0] as string;
    }
    if (v.checked !== state[1]) {
        v.checked = state[1] as boolean;
    }
}

// Incoming positions of a longest increasing subsequence of seq (patience sorting).
function increasing(seq: number[], positions: number[]): number[] {
    const tails: number[] = [];
    const previous: number[] = [];
    for (let i = 0; i < seq.length; i++) {
        let low = 0;
        let high = tails.length;
        while (low < high) {
            const mid = (low + high) >> 1;
            if (seq[tails[mid]] < seq[i]) {
                low = mid + 1;
            } else {
                high = mid;
            }
        }
        previous[i] = low ? tails[low - 1] : -1;
        tails[low] = i;
    }
    const result: number[] = [];
    for (let i = tails.length ? tails[tails.length - 1] : -1; i >= 0; i = previous[i]) {
        result.push(positions[i]);
    }
    return result;
}

// A string starting with one of the tags that <template> drops, after any doctype or comment.
const OUTER_TAG = /^(?:\s|<!--(?:(?!-->)[\s\S])*-->|<!doctype[^>]*>)*<(html|head|body)(?=[\s/>])/i;
// SVG and MathML elements whose children are HTML.
const HOLDS_HTML = /^(?:foreignObject|desc|title|mi|mo|mn|ms|mtext)$/;
// What may follow the closing tag of a single root.
const ROOT_TAIL = /^(?:\s|<!--(?:(?!-->)[\s\S])*-->|<\/html\s*>)*$/i;
const foreign: Record<string, string> = {
    'http://www.w3.org/2000/svg': 'svg',
    'http://www.w3.org/1998/Math/MathML': 'math',
};

// Parses markup the way it would be parsed at the place of current.
function parseHTML(
    current: View,
    mode: 0 | 1,
    doc: Document,
    markup: string,
    template = doc.createElement('template')
): DocumentFragment {
    const local = current.localName;
    const space = current.namespaceURI;
    const outer = space === html && OUTER_TAG.exec(markup)?.[1].toLowerCase();
    if (outer && (mode ? outer === local : local === 'html')) {
        const parser = new (doc.defaultView ?? window).DOMParser();
        const parsed = parser.parseFromString(markup, 'text/html');
        // With scripting disabled, DOMParser builds elements where the page holds text.
        for (const noscript of parsed.querySelectorAll('noscript')) {
            noscript.textContent = noscript.innerHTML;
        }
        // The nodes stay in the inert document until they are inserted, so nothing loads before that.
        const fragment = parsed.createDocumentFragment();
        const root = parsed.documentElement;
        if (!mode) {
            fragment.append(...root.childNodes);
        } else {
            // The parser would move what follows the root into it.
            const tail = markup
                .split(new RegExp('</' + outer, 'i'))
                .slice(1)
                .pop();
            if (tail !== undefined && !ROOT_TAIL.test(tail.slice(tail.indexOf('>') + 1))) {
                throw TypeError(ONE_ROOT);
            }
            fragment.append(outer === 'html' ? root : root.querySelector(':scope > ' + outer)!);
        }
        return fragment;
    }
    const wrapper = space && foreign[space];
    // The <svg> and <math> strings bring their own context.
    const holdsHTML =
        !mode &&
        (HOLDS_HTML.test(local) ||
            (local === 'annotation-xml' && /html/i.test(current.getAttribute('encoding') ?? '')));
    if (wrapper && !holdsHTML && !(mode && local === wrapper)) {
        template.innerHTML = `<${wrapper}>${markup}</${wrapper}>`;
        const content = template.content;
        // More than the wrapper means that an HTML tag broke out of it.
        if (content.childNodes.length === 1) {
            content.replaceChildren(...content.firstChild!.childNodes);
            return content;
        }
    }
    template.innerHTML = markup;
    return template.content;
}

// A plain call has no incoming-node hooks. Its private, bounded-size parser slot can
// be reused after reconciliation; reentrant calls keep a separate template.
const parsers = new WeakMap<Document, { template: HTMLTemplateElement; busy: boolean }>();

// One morph. Its fields are the morph state, also read by policy.ts and registry.ts
// (`_`-prefixed fields are mangled in the build). Methods live on the prototype, so a call allocates
// state, not closures.
class Morph implements State {
    // Declared, not initialized: the constructor assigns every field, and the build emits no field
    // definitions.
    declare _owned: boolean;
    declare _nodes: Map<Node, Entry>;
    declare _matchCount: boolean;
    declare _keySelector: string | null;
    declare _key: (node: Node) => string | null;
    declare _beforeUpdate: MorphOptions['beforeUpdate'];
    declare _beforeAdd: MorphOptions['beforeAdd'];
    declare _beforeRemove: MorphOptions['beforeRemove'];
    declare _keepMissing: ((node: Node) => boolean) | null;
    declare _skip: ((node: Node) => boolean) | null;
    // Installed only for opt-in calls, invoked only at a skipped boundary.
    declare _patchIslands?: (current: Node, incoming: Node) => void;
    declare _skipContent: ((node: Node) => boolean) | null;
    declare _replace: ((node: Node) => boolean) | null;
    declare _keep: ((node: Node) => boolean) | null;
    declare _probe: string | null;
    declare _pending: Node[] | null;
    declare _selections: Selection[] | null;
    declare _radios: HTMLInputElement[] | null;
    declare _forced: Set<Node> | null;
    declare _simple: boolean;
    declare _current: Node;
    declare _special: boolean | null;
    declare _unkeyed: boolean;
    declare _duplicates: Set<string> | null;
    declare _round: number;

    constructor(current: Node, options: MorphOptions | null, o: MorphOptions, owned: boolean, special: boolean | null) {
        const k = o.key;
        if (k === '') {
            throw TypeError('morph() key must be a non-empty attribute name or a function');
        }
        const attr = k == null ? 'id' : typeof k === 'string' ? k : null;
        const skip = o.skip;
        const inner = o.skipContent;
        this._owned = owned;
        // State shared with the policy helpers.
        this._nodes = emptyRegistry;
        this._matchCount = false;
        // Use the tree walk for literal names that need CSS escaping, such as wire:key.
        this._keySelector =
            attr === 'id' ? '[id]' : attr && /^[a-z_][a-z0-9_-]*$/i.test(attr) ? '[' + attr + ']' : null;
        this._key =
            attr === 'id'
                ? key
                : attr
                  ? (n: Node) => {
                        const v = d(n);
                        return (v?.nodeType === 1 && v.getAttribute(attr)) || null;
                    }
                  : (n: Node) => {
                        if (d(n)?.nodeType !== 1) return null;
                        const value = (k as (element: Element) => string | null | undefined)(n as Element);
                        return typeof value === 'string' && value !== '' ? value : null;
                    };
        this._beforeUpdate = o.beforeUpdate;
        this._beforeAdd = o.beforeAdd;
        this._beforeRemove = o.beforeRemove;
        this._keepMissing = options ? rule(o.keepMissing) : null;
        // Skipped regions always stay out of the outer key index.
        this._skip = skip == null ? null : rule(skip);
        const names = o.keepAttributes;
        if (typeof names === 'function')
            this._attributes = (a, av, bv) => Morph.prototype._attributes.call(this, a, av, bv, names);
        else if (names?.length) {
            const kept = new Set(names);
            const keep = (_: Element, name: string) => kept.has(name);
            this._attributes = (a, av, bv) => Morph.prototype._attributes.call(this, a, av, bv, keep);
        }
        this._skipContent = options ? rule(inner) : null;
        this._replace = options ? rule(o.replaceContent) : null;
        this._keep = options ? (o.keepValue === true ? () => true : rule(o.keepValue || null)) : null;
        // With selector rules and an attribute key, one native probe tells whether the fast key index applies.
        this._probe =
            !this._keySelector || typeof skip === 'function' || typeof inner === 'function'
                ? null
                : (skip == null ? PROBE : 'template,' + skip) + (inner ? ',' + inner : '');
        // Collections that most morphs never fill are created on first use.
        this._pending = null;
        this._selections = null;
        this._radios = null;
        this._forced = null;
        this._simple = !options;
        // Whether the current tree holds form controls or templates. Without options, the unchanged-tree
        // shortcut needs it now; otherwise it is computed when first needed.
        this._current = current;
        this._special = special;
        this._unkeyed = false;
        this._duplicates = null;
        this._round = 0;
    }

    // Checking a radio unchecks its group, so kept choices are read before the first write.
    _keepRadios(root: View) {
        const radios = root.querySelectorAll?.<HTMLInputElement>('input[type="radio"]');
        if (radios) this._radios = Array.from(radios).filter((n) => n.checked && this._keep!(n));
    }

    _keyed(n: Node) {
        return this._key(n) != null;
    }

    // Rules apply to elements only.
    _skipped(n: Node, view: View = d(n)): boolean {
        return view?.nodeType === 1 && (this._skip ? this._skip(n) : view.getAttribute('data-morphin') === 'false');
    }

    // One element walk discovers control state and collects default keys. The explicit stack
    // stores continuation siblings only when descending into a subtree.
    _defaultIndex(root: Node, source: boolean): Map<string, Node | null> | null {
        let keys: Map<string, Node | null> | null = null;
        const rootView = d(root);
        // Keep control discovery lazy when rules may run during the update.
        const discoverControls = source && this._simple && !this._special;
        if (discoverControls) this._special = isControlElement(rootView);
        if (this._skipped(root, rootView)) {
            if (discoverControls && !this._special) this._special = !!rootView.querySelector?.(controlSelector);
            return null;
        }
        let node = d(content(root, rootView)).firstElementChild;
        const stack: Element[] = [];
        while (node) {
            const view = d(node);
            const tag = view.localName;
            if (discoverControls && !this._special && controlName.test(tag)) this._special = true;
            const id = view.id;
            if (id) {
                keys ??= new Map();
                if (keys.has(id)) {
                    (this._duplicates ??= new Set()).add(id);
                    keys.set(id, null);
                } else {
                    keys.set(id, node);
                }
            }
            const next = view.nextElementSibling;
            const child = (tag === 'template' && view.namespaceURI === html ? d(view.content) : view).firstElementChild;
            if (child) {
                if (view.getAttribute('data-morphin') !== 'false') {
                    if (next) stack.push(next);
                    node = child;
                    continue;
                }
                if (discoverControls && !this._special) {
                    this._special = !!view.querySelector(controlSelector);
                }
            }
            node = next ?? stack.pop() ?? null;
        }
        return keys;
    }

    // Keys of a tree, ambiguous ones mapped to null. Ignored regions and skipped subtrees are left out.
    _index(root: Node, source: boolean): Map<string, Node | null> {
        const map = new Map<string, Node | null>();
        const get = this._key;
        const put = (n: Node, k: string | null) => {
            if (k != null) {
                const seen = map.get(k);
                if (seen !== undefined) {
                    (this._duplicates ??= new Set()).add(k);
                    map.set(k, null);
                } else {
                    map.set(k, n);
                }
            }
        };
        // Templates and skipped regions require a tree walk to respect their boundaries.
        // A current root whose content is kept goes through the walk, which leaves that content out.
        if (this._probe && content(root) === root && !this._skipped(root) && !(source && this._skipContent?.(root))) {
            const view = d(root);
            if (!view.querySelector(this._probe)) {
                // A flat list is walked (fewer calls than a native query); a nested tree is queried once.
                let e = view.firstElementChild;
                let v: View;
                for (; e; e = v.nextElementSibling) {
                    v = d(e);
                    if (v.firstElementChild) {
                        break;
                    }
                    put(e, get(e));
                }
                if (e) {
                    map.clear();
                    for (const n of view.querySelectorAll(this._keySelector!)) {
                        put(n, get(n));
                    }
                }
                return map;
            }
        }
        const walk = (n: Node, child?: boolean) => {
            if (child) put(n, get(n));
            const skipped = this._skipped(n);
            // Kept content stays out of identity matching, so no keyed node is taken out of it.
            if (source && this._skipContent && d(n).nodeType === 1 && this._skipContent(n)) {
                return;
            }
            if (skipped) {
                return;
            }
            // Identity and protection rules concern elements; template contents still use content(n).
            for (let c = d(content(n)).firstElementChild; c; c = d(c).nextElementSibling) {
                walk(c, true);
            }
        };
        walk(root);
        return map;
    }

    _attributes(a: Node, av: View, bv: View, keep?: (el: Element, name: string) => boolean): string | null | undefined {
        if (keep && av.localName === 'input') return this._applyAttributes(a, av, bv, keep);
        const old = av.attributes;
        const incoming = bv.attributes;
        const count = old.length;
        if (count === 1 && incoming.length === 1) {
            // A single reflected identity accounts for all attributes on ordinary list rows.
            const id = av.getAttributeNS(null, 'id');
            if (id !== null) {
                if (bv.getAttributeNS(null, 'id') === id) return undefined;
            } else {
                const classes = av.getAttributeNS(null, 'class');
                if (classes !== null) {
                    if (bv.getAttributeNS(null, 'class') === classes) return undefined;
                } else {
                    const name = bv.getAttributeNames()[0];
                    const value = bv.getAttributeNS(null, name);
                    if (value !== null && av.getAttributeNS(null, name) === value) return undefined;
                }
            }
        } else if (count > 0 && count === incoming.length) {
            // Common HTML attributes are unnamespaced. Checking unique names and their values
            // proves equality without materializing either element's Attr wrappers.
            const names = bv.getAttributeNames();
            let changes: string[] | undefined;
            let i = 0;
            for (; i < count; i++) {
                const name = names[i];
                const value = bv.getAttributeNS(null, name);
                const previous = av.getAttributeNS(null, name);
                if (value === null || previous === null || names.indexOf(name) !== i) break;
                if (value !== previous) {
                    if (count <= 4 || !/^[a-z_][a-z0-9._-]*$/i.test(name)) break;
                    (changes ??= []).push(name, value);
                }
            }
            if (i === count) {
                if (!changes) return undefined;
                // A custom element can synchronously change later attributes in this pass.
                // Leave those elements on the live Attr iteration below.
                const proto = Object.getPrototypeOf(a);
                const window = av.ownerDocument.defaultView;
                const tag = (a as Node & { [Symbol.toStringTag]: string })[Symbol.toStringTag];
                const local = av.localName;
                if (
                    window &&
                    proto === (window as unknown as Record<string, { prototype?: object }>)[tag]?.prototype &&
                    !isControlElement(av) &&
                    local !== 'form'
                ) {
                    if (keep) {
                        for (let j = 0; j < changes.length; j += 2) {
                            if (!keep(a as Element, changes[j]))
                                av.getAttributeNodeNS(null, changes[j])!.value = changes[j + 1];
                        }
                        return undefined;
                    }
                    for (let j = 0; j < changes.length; j += 2) {
                        av.getAttributeNodeNS(null, changes[j])!.value = changes[j + 1];
                    }
                    return undefined;
                }
            }
        }
        if (keep) return this._applyAttributes(a, av, bv, keep);
        for (let i = old.length - 1; i >= 0; i--) {
            const x = old[i];
            if (!bv.hasAttributeNS(x.namespaceURI, x.localName)) {
                av.removeAttributeNS(x.namespaceURI, x.localName);
            }
        }
        for (const x of incoming) {
            this._writeAttribute(av, x, av.getAttributeNodeNS(x.namespaceURI, x.localName));
        }
        return undefined;
    }

    _applyAttributes(a: Node, av: View, bv: View, keep: (el: Element, name: string) => boolean) {
        const old = av.attributes;
        const incoming = bv.attributes;
        const protectedValue =
            av.localName === 'input' && keep(a as Element, 'value') ? av.getAttribute('value') : undefined;
        // Qualified names and values alone cannot prove equality: namespaces and prefixes matter,
        // including programmatic attributes without a prefix and case-sensitive HTML attributes.
        for (let i = old.length - 1; i >= 0; i--) {
            const x = old[i];
            if (!bv.hasAttributeNS(x.namespaceURI, x.localName) && !keep(a as Element, x.name)) {
                av.removeAttributeNS(x.namespaceURI, x.localName);
            }
        }
        for (const x of incoming) {
            const space = x.namespaceURI;
            const name = x.name;
            const o = av.getAttributeNodeNS(space, x.localName);
            if (o?.name === name && o.value === x.value) continue;
            if (keep(a as Element, name) || (o && o.name !== name && keep(a as Element, o.name))) continue;
            this._writeAttribute(av, x, o);
        }
        return protectedValue;
    }

    _writeAttribute(av: View, x: Attr, o: Attr | null) {
        if (o?.name === x.name) {
            if (o.value !== x.value) o.value = x.value;
        } else if (x.namespaceURI === null && /^[a-z_][a-z0-9._-]*$/i.test(x.name)) {
            av.setAttributeNS(null, x.name, x.value);
        } else {
            av.setAttributeNodeNS(av.ownerDocument.importNode(x));
        }
    }

    // Copies live form state. Select selections are applied in finish(), after their options exist.
    _sync(a: Node, b: Node, instant = false, protectedValue?: string | null) {
        const av = d(a);
        const bv = d(b);
        const tag = av.localName;
        if (av.namespaceURI !== html || bv.namespaceURI !== html || tag !== bv.localName) {
            return;
        }
        if (tag === 'input' || tag === 'textarea') {
            if ((tag === 'textarea' || av.type !== 'file') && av.value !== bv.value) {
                av.value = bv.value;
                if (tag === 'input') {
                    const v = protectedValue === undefined ? bv.getAttribute('value') : protectedValue;
                    if (av.getAttribute('value') !== v) {
                        if (v == null) {
                            av.removeAttribute('value');
                        } else {
                            av.setAttribute('value', v);
                        }
                    }
                }
            }
            if (tag === 'input' && av.checked !== bv.checked) {
                av.checked = bv.checked;
            }
        } else if (tag === 'option') {
            if (av.selected !== bv.selected) {
                av.selected = bv.selected;
            }
        } else if (tag === 'select') {
            if (instant && !av.multiple) {
                if (av.selectedIndex !== bv.selectedIndex) {
                    av.selectedIndex = bv.selectedIndex;
                }
                return;
            }
            (this._selections ??= []).push([
                a,
                bv.selectedIndex,
                av.multiple || !this._simple ? Array.from(bv.options, (n) => n.selected) : null,
            ]);
        }
    }

    // Pairs controls of two equal-markup subtrees. Copy into a discovered list, or check live equality
    // before deciding whether an update hook applies. Templates hide content from isEqualNode().
    _controls(a: Node, b: Node, copy?: NodeListOf<Element>) {
        const av = d(a);
        const self = !copy && isControlElement(av) && av.matches?.(controlSelector);
        const old = copy ?? (self ? [a] : av.firstElementChild && av.querySelectorAll(controlSelector));
        if (!old?.length) {
            return true;
        }
        const next: ArrayLike<Node> = self ? [b] : d(b).querySelectorAll(controlSelector);
        for (let i = 0; i < old.length; i++) {
            if (copy) {
                this._sync(old[i], next[i], true);
                continue;
            }
            const x = d(old[i]);
            const y = d(next[i]);
            const tag = x.localName;
            if (tag === 'template' || x.namespaceURI !== html) {
                return false;
            }
            if (
                tag === 'option'
                    ? x.selected !== y.selected
                    : tag === 'select'
                      ? x.selectedIndex !== y.selectedIndex || x.multiple
                      : x.value !== y.value || x.checked !== y.checked
            ) {
                return false;
            }
        }
        return true;
    }

    // Morphs a into b. root: a's update hook and attribute copy do not apply (a is the contentOnly
    // container, or a shallow clone of b). fresh: a is a new node built from b.
    _patch(
        a: Node,
        b: Node,
        root = false,
        fresh = false,
        av: View = d(a),
        bv: View = d(b),
        equal?: boolean,
        local = av.localName,
        space = av.namespaceURI
    ): void {
        const element = local != null;
        // Text and comments are updated directly: hooks and boundaries apply to elements.
        if (!element && (av.nodeType === 3 || av.nodeType === 8)) {
            const value = bv.data;
            if (av.data !== value) av.data = value;
            return;
        }
        const inner = local === 'template' && space === html ? av.content : a;
        if (inner === a && !(root && bv.nodeType === 11) && (equal ?? av.isEqualNode(b))) {
            const knownControls = this._special;
            const hasChildren = knownControls !== false && !!av.firstElementChild;
            const special =
                knownControls !== false &&
                (hasChildren || isControlElement(av)) &&
                (knownControls ?? (this._special = !!hasControls(this._current)));
            if (this._beforeUpdate) {
                if (!root && (!special || this._controls(a, b)) && !this._replace?.(a)) {
                    return;
                }
            } else if (!special) {
                return;
            } else if (this._simple && !this._duplicates) {
                const self = isControlElement(av) && av.matches?.(controlSelector);
                if (!self && hasChildren) {
                    const field = av.firstElementChild!;
                    const view = d(field);
                    const tag = view.localName;
                    if (
                        view.namespaceURI === html &&
                        (tag === 'input' || tag === 'textarea' || tag === 'option') &&
                        !view.nextElementSibling &&
                        !view.firstElementChild &&
                        !this._skipped(a, av) &&
                        !this._skipped(field, view)
                    ) {
                        this._sync(field, bv.firstElementChild!, true);
                        return;
                    }
                }
                const controls = !self && hasChildren ? av.querySelectorAll(controlSelector) : null;
                if (!self && !controls?.length) {
                    return;
                }
                if (
                    !av.matches?.('template') &&
                    !this._skipped(a, av) &&
                    (!hasChildren || !av.querySelector?.(PROBE))
                ) {
                    if (self) {
                        this._sync(a, b, true);
                    } else {
                        this._controls(a, b, controls!);
                    }
                    return;
                }
            } else if (!(hasChildren ? hasControls(a) : av.matches?.(controlSelector))) {
                return;
            }
        }
        // An element without attributes cannot carry data-morphin: only a custom skip rule can apply.
        const attrs = element && av.hasAttributes();
        const skipped = this._skip ? element && this._skip(a) : attrs && av.getAttribute('data-morphin') === 'false';
        const plain = this._simple && !root && !fresh;
        if (skipped) {
            this._patchIslands?.(a, b);
            return;
        }
        if (!plain && !root && this._beforeUpdate && this._beforeUpdate(a as Element, b as Element) === false) {
            return;
        }
        // Kept fields: their live state is saved here and restored once the element is updated.
        const tag = space === html ? local : '';
        const saved = !plain && !root && this._keep?.(a) && live(av, tag);
        // Some input types reflect live value writes back into the attribute.
        const protectedValue =
            !root && element && (attrs || bv.hasAttributes()) ? this._attributes(a, av, bv) : undefined;
        if (!plain && this._skipContent?.(a)) {
            if (saved) {
                restore(av, saved);
            }
            return;
        }
        if (!saved && (tag === 'input' || tag === 'textarea' || tag === 'select')) {
            this._sync(a, b, false, protectedValue);
        }
        const next = root ? content(b, bv) : local === 'template' && space === html ? bv.content : b;
        const cursor = (inner === a ? av : d(inner)).firstChild;
        const replace = fresh || !!this._replace?.(a);
        const first = (next === b ? bv : d(next)).firstChild;
        if (cursor || first) this._reconcile(inner, next, cursor, null, replace, first);
        if (tag === 'option') {
            this._sync(a, b);
        }
        if (saved) {
            restore(av, saved);
        }
    }

    // Reconciles parent's children from cursor to end with target's children: pairwise while aligned,
    // then the divergent remainder.
    _reconcile(
        parent: Node,
        target: Node,
        cursor: Node | null,
        end: Node | null,
        replace: boolean,
        first: Node | null = d(target).firstChild
    ) {
        let t = first;
        const nodes = this._nodes;
        if (!replace) {
            while (cursor && cursor !== end && t) {
                const av = d(cursor);
                const bv = d(t);
                const type = av.nodeType;
                const match = type === 1 && this._matchCount && nodes.get(t)?._match;
                // Reserved matches have already been checked for type, tag and namespace.
                if (match ? match !== cursor : type !== bv.nodeType) break;
                if (type === 3 || type === 8) {
                    const value = bv.data;
                    if (av.data !== value) av.data = value;
                } else {
                    const local = av.localName;
                    if (!match && local !== bv.localName) break;
                    const space = av.namespaceURI;
                    if (!match && space !== bv.namespaceURI) break;
                    if (type === 1) {
                        if (
                            !match &&
                            !this._unkeyed &&
                            (this._key === key ? bv.id || av.id : this._keyed(t) || this._keyed(cursor))
                        )
                            break;
                        if (this._keepMissing && keepsNode(cursor, this)) break;
                    }
                    this._patch(cursor, t, false, false, av, bv, undefined, local, space);
                }
                cursor = av.nextSibling;
                t = bv.nextSibling;
            }
            // A single incompatible node cannot be reused when no identities were reserved.
            if (
                this._simple &&
                !this._matchCount &&
                cursor &&
                cursor !== end &&
                t &&
                d(cursor).nextSibling === end &&
                !d(t).nextSibling &&
                !compatible(cursor, t)
            ) {
                this._place(parent, t, null, cursor, false, 0);
                if (d(cursor).parentNode === parent) d(cursor).remove();
                return;
            }
        }
        if ((cursor && cursor !== end) || t) {
            this._divergent(parent, t, cursor, end, replace);
        }
    }

    // Small incoming branches do not need a selector to detect a reserved descendant.
    _hasIncomingClaim(view: View): boolean | null {
        let node = view.firstElementChild;
        let remaining = 12;
        let stack: Element[] | undefined;
        while (node) {
            if (--remaining < 0) return null;
            const child = d(node);
            if (
                child.localName === 'template' ||
                (this._nodes.get(node)?._match && (child.hasAttribute('id') || child.matches('[id]')))
            ) {
                return true;
            }
            const next = child.nextElementSibling;
            const first = child.firstElementChild;
            if (first) {
                if (next) (stack ??= []).push(next);
                node = first;
            } else {
                node = next ?? stack?.pop() ?? null;
            }
        }
        return false;
    }

    // A refused insertion leaves the elements it would have received where they are.
    _spare(t: Node, token: number) {
        for (let c = d(content(t)).firstElementChild; c; c = d(c).nextElementSibling) {
            const match = this._nodes.get(c)?._match;
            if (match) record(match, this)._used = token;
            this._spare(c, token);
        }
    }

    // Inserts the node for t at cursor: its match, or a new node. Returns the next cursor, or false
    // when nothing was inserted.
    _place(
        parent: Node,
        t: Node,
        match: Node | null | undefined,
        cursor: Node | null,
        replace: boolean,
        token: number
    ): Node | null {
        if (!match && !this._matchCount && !this._beforeAdd) {
            const node = this._owned ? t : cloneInput(t);
            if (node !== cursor) d(parent).insertBefore(node, cursor);
            return d(node).nextSibling;
        }
        const bv = d(t);
        const nodes = this._nodes;
        let node = match;
        let complete = false;
        if (!node) {
            // Leaves cannot contain a matched descendant. Only containers need a key search.
            complete = !this._matchCount || bv.nodeType !== 1 || (!bv.firstElementChild && bv.localName !== 'template');
            if (!complete && this._keySelector) {
                const view = d(content(t, bv));
                const found = this._key === key ? this._hasIncomingClaim(view) : null;
                complete = found !== true;
                if (found === null) {
                    for (const n of view.querySelectorAll(this._keySelector + ',template')) {
                        if (nodes.get(n)?._match || d(n).localName === 'template') {
                            complete = false;
                            break;
                        }
                    }
                }
            }
            node = complete ? (this._owned ? t : cloneInput(t)) : bv.cloneNode(false);
            if (this._beforeAdd?.(node, parent) === false) {
                if (!complete) this._spare(t, token);
                // A vetoed root replacement must still produce exactly one root.
                if (d(this._current).parentNode === parent) record(this._current, this)._used = token;
                return cursor;
            }
        }
        if (match) {
            record(node, this)._used = token;
        }
        if (node !== cursor) {
            // moveBefore() keeps focus, iframes and animations; it throws across roots, where insertBefore() is used.
            if (match && d(parent).moveBefore && d(node).parentNode) {
                try {
                    d(parent).moveBefore!(node, cursor);
                } catch {
                    d(parent).insertBefore(node, cursor);
                }
            } else {
                d(parent).insertBefore(node, cursor);
            }
        }
        if (!complete && node !== t) {
            this._patch(node, t, !match, replace && !match);
        }
        return d(node).nextSibling;
    }

    // Homogeneous outgoing tails can be replaced without running an unsuccessful
    // positional search for each differently shaped incoming sibling.
    _replaceDisjoint(parent: Node, old: Node[], next: Node[], cursor: Node | null): boolean {
        const first = old[0];
        const shape = d(first);
        for (let i = 1; i < old.length; i++) {
            if (!compatible(first, old[i], shape)) return false;
        }
        for (const node of next) {
            if (compatible(first, node, shape)) return false;
        }
        const view = d(parent);
        for (const target of next) {
            const node = this._owned ? target : cloneInput(target);
            if (node !== cursor) view.insertBefore(node, cursor);
            cursor = d(node).nextSibling;
        }
        for (const node of old) {
            const view = d(node);
            if (view.parentNode === parent) view.remove();
        }
        return true;
    }

    // Matches the remaining incoming siblings by key, then by order among compatible unkeyed nodes;
    // removes or defers the removal of unused current siblings.
    _divergent(parent: Node, start: Node | null, cursor: Node | null, end: Node | null, replace: boolean) {
        const old: Node[] = [];
        const list: Node[] = [];
        const token = ++this._round;
        const nodes = this._nodes === emptyRegistry ? (this._nodes = new Map()) : this._nodes;
        for (let n = cursor; n && n !== end; n = d(n).nextSibling) {
            old.push(n);
        }
        for (let n = start; n; n = d(n).nextSibling) {
            list.push(n);
        }
        if (
            this._simple &&
            !this._matchCount &&
            !replace &&
            old.length >= 4 &&
            list.length >= 3 &&
            this._replaceDisjoint(parent, old, list, cursor)
        ) {
            return;
        }
        if (replace) {
            cursor = null;
        }
        // kept[i]: old[i] is kept by keepMissing; created for the first kept node only.
        let kept: boolean[] | null = null;
        if (this._keepMissing) {
            for (let i = 0; i < old.length; i++) {
                if (!nodes.get(old[i])?._claims && keepsNode(old[i], this)) {
                    (kept ??= [])[i] = true;
                }
            }
        }
        // Keyed matches already in this parent keep their place when they form the longest increasing
        // run of current positions; only the others move. This makes moves minimal: removing the first
        // item moves nothing, moving one item moves one node, a reversal moves n-1.
        // matches[j] is list[j]'s claimed match, stay[j] whether it keeps its place.
        let matches: (Node | undefined)[] | null = null;
        let stay: boolean[] | null = null;
        if (!replace && this._matchCount) {
            let position: Map<Node, number> | null = null;
            const seq: number[] = [];
            const at: number[] = [];
            let sorted = true;
            matches = [];
            for (let j = 0; j < list.length; j++) {
                const m = (matches[j] = nodes.get(list[j])?._match);
                if (!m || d(m).parentNode !== parent) {
                    continue;
                }
                // indexOf beats building a map on short sibling lists.
                const i =
                    old.length < 48 ? old.indexOf(m) : ((position ??= new Map(old.map((n, i) => [n, i]))).get(m) ?? -1);
                if (i >= 0) {
                    sorted &&= !seq.length || seq[seq.length - 1] < i;
                    seq.push(i);
                    at.push(j);
                }
            }
            if (seq.length) {
                stay = [];
                for (const j of sorted ? at : increasing(seq, at)) {
                    stay[j] = true;
                }
            }
        }
        let scan = 0;
        let lastByName: Map<string | number, number> | null = null;
        for (let j = 0; j < list.length; j++) {
            const t = list[j];
            let match: Node | null | undefined = matches
                ? matches[j]
                : this._matchCount
                  ? nodes.get(t)?._match
                  : undefined;
            while (this._keepMissing && cursor && cursor !== end && nodes.get(cursor)?._keep) {
                cursor = d(cursor).nextSibling;
            }
            if (replace) {
                if (match) {
                    (this._forced ??= new Set()).add(match);
                }
                match = null;
            }
            if (!match && !replace && !this._keyed(t)) {
                const view = d(t);
                const plain = this._simple;
                if (!lastByName || (lastByName.get(view.localName ?? view.nodeType) ?? -1) >= scan) {
                    for (let i = scan; i < old.length; i++) {
                        const n = old[i];
                        if (plain && !compatible(n, t, d(n), view)) continue;
                        const e = nodes.get(n);
                        if (!e?._claims && !e?._keep && !this._keyed(n) && (plain || compatible(n, t, d(n), view))) {
                            match = n;
                            scan = i + 1;
                            break;
                        }
                    }
                    // A failed search leaves scan unchanged. Index immutable names on long tails so a
                    // later sibling cannot rescan them for a name that is absent. Still check identity
                    // claims and namespace compatibility for any candidates we might reuse.
                    if (!match && !lastByName && plain && old.length - scan >= 8 && list.length - j >= 4) {
                        lastByName = new Map();
                        for (let i = scan; i < old.length; i++) {
                            const v = d(old[i]);
                            lastByName.set(v.localName ?? v.nodeType, i);
                        }
                    }
                }
            }
            // A staying match is morphed where it is; the cursor jumps past it.
            cursor = this._place(
                parent,
                t,
                match,
                match && stay?.[j] && match === matches![j] ? match : cursor,
                replace,
                token
            );
        }
        for (let i = 0; i < old.length; i++) {
            const n = old[i];
            const e = nodes.get(n);
            if (e?._used === token || d(n).parentNode !== parent) {
                continue;
            }
            // A claimed node is moved by its claimant; it is removed at the end if that never happens.
            if (e?._claims) {
                (this._pending ??= []).push(n);
            } else if (replace) {
                (this._forced ??= new Set()).add(n);
            } else if (!kept?.[i]) {
                if (this._matchCount) {
                    (this._pending ??= []).push(n);
                } else {
                    discard(n, this);
                }
            }
        }
    }

    // Deferred removals, then select selections and radio choices.
    _finish(): void {
        const nodes = this._nodes;
        if (this._forced) {
            for (const n of this._forced) {
                if (d(n).parentNode) {
                    d(n).remove();
                }
            }
        }
        if (this._pending) {
            for (const n of this._pending) {
                const e = nodes.get(n);
                // The claimant can sit in a protected region, and then never moves the node.
                if (d(n).parentNode && !(e?._claims && (e._used || keepsNode(n, this)))) {
                    discard(n, this);
                }
            }
        }
        for (const n of this._radios ?? []) {
            n.checked = true;
        }
        for (const [n, index, values] of this._selections ?? []) {
            const v = d(n);
            if (v.multiple) {
                for (let i = 0; i < values!.length; i++) {
                    if (v.options[i]) {
                        v.options[i].selected = values![i];
                    }
                }
            } else if (v.selectedIndex !== index) {
                v.selectedIndex = index;
            }
        }
    }
}

// Index only the outermost keyed islands. Once matched, an island owns its whole
// subtree. No key may escape the boundary or fall back to a positional match.
function patchIslands(
    state: Morph,
    current: Node,
    incoming: Node,
    selector: string,
    options: MorphOptions,
    doc: Document
) {
    let duplicates: Set<string> | undefined;
    function index(root: Node, source: boolean) {
        const keys = new Map<string, Node | null>();
        function visit(parent: Node) {
            for (let n = d(content(parent)).firstElementChild; n; n = d(n).nextElementSibling) {
                const k = d(n).matches(selector) ? state._key(n) : null;
                if (k != null) {
                    if (keys.has(k)) {
                        (duplicates ??= new Set()).add(k);
                        keys.set(k, null);
                    } else {
                        keys.set(k, n);
                    }
                } else if (!source || !state._skipContent?.(n)) {
                    visit(n);
                }
            }
        }
        visit(root);
        return keys;
    }
    const old = index(current, true);
    if (!old.size) return;
    const next = index(incoming, false);
    if (duplicates) {
        (options.onWarning || warning)({
            code: 'duplicate-key',
            message: 'duplicate island keys are ignored for identity matching',
            details: { keys: [...duplicates] },
        });
    }
    for (const [k, target] of next) {
        const node = old.get(k);
        if (node && target && compatible(node, target)) {
            // Reuse the full root algorithm with an isolated key registry. The outer
            // call already owns focus restoration, even for contentOnly updates.
            run(node, target, options, 1, doc, state._owned, d(node));
        }
    }
}

function run(
    current: Node,
    input: MorphInput | null,
    options: MorphOptions | null,
    mode: 0 | 1,
    doc: Document,
    consumeInput: boolean,
    currentView: View,
    template?: HTMLTemplateElement
): Node {
    const o = options || NONE;
    const inside = !mode;
    const isHTML = typeof input === 'string';
    const view = isHTML ? null : d(input as Node | null);
    const type = view?.nodeType;
    let targets: Node[] | undefined;
    let directTarget: Node | undefined;
    let compatibleRoot = false;
    let carrier: Node | null | undefined;
    let owned = !!consumeInput;
    if (isHTML) {
        carrier = parseHTML(currentView, mode, doc, input, template);
        owned = true;
    } else if (type === 11) {
        carrier = input as DocumentFragment;
    }
    if (carrier) {
        const view = d(carrier);
        const first = mode === 1 ? view.firstChild : null;
        if (first?.nodeType === 1 && !d(first).nextSibling) {
            directTarget = first;
        } else {
            targets = [...view.childNodes];
            // Ignore surrounding whitespace without mutating caller-owned input, even on invalid roots.
            if (mode) {
                let first = 0;
                let last = targets.length;
                const blank = (n: Node) => n.nodeType === 3 && !(n as Text).data.trim();
                while (first < last && blank(targets[first])) first++;
                while (last > first && blank(targets[last - 1])) last--;
                if (first || last !== targets.length) {
                    targets = targets.slice(first, last);
                    carrier = null;
                }
            }
        }
    } else if (type === 9) {
        const root = (view as unknown as Document).documentElement;
        targets = root ? [root] : [];
    } else if (mode === 1 && type && view && compatible(current, input as Node, currentView, view)) {
        directTarget = input as Node;
        compatibleRoot = true;
    } else {
        targets = type
            ? [input as Node]
            : Array.isArray(input)
              ? input
              : Array.from((input as Iterable<Node> | null) || []);
    }
    if (mode === 1 && !directTarget && targets!.length !== 1) {
        throw TypeError('morph() expects one root node; pass contentOnly: true to morph children');
    }
    if (!carrier && !directTarget) {
        const parent = d(targets![0])?.parentNode;
        const siblings = parent?.nodeType === 11 ? parent.childNodes : null;
        let i = siblings?.length === targets!.length ? targets!.length : -1;
        while (i > 0 && siblings![i - 1] === targets![i - 1]) i--;
        if (i === 0) {
            carrier = parent;
        } else {
            const transfer = owned;
            const fragment = doc.createDocumentFragment();
            owned = true;
            for (const n of targets!) {
                fragment.append(transfer ? n : cloneInput(n));
            }
            carrier = fragment;
            targets = [...fragment.childNodes];
        }
    }
    // With contentOnly, carrier is always set; otherwise there is exactly one target.
    const target = (directTarget ?? (inside ? carrier : targets![0])) as Node;
    const targetView = directTarget === input && view ? view : d(target);
    let equal: boolean | undefined;
    let special: boolean | null = null;
    // Unchanged trees without special state need no reconciliation context.
    if (!options) {
        if (inside) {
            const old = children(current);
            if (old.length === targets!.length) {
                let i = 0;
                while (i < old.length && d(old[i]).isEqualNode(targets![i])) i++;
                if (i === old.length) special = !!hasControls(current);
            }
        } else {
            equal = currentView.isEqualNode(target);
            if (equal) special = !!hasControls(current);
        }
        if (special === false) return current;
    }
    const m = new Morph(current, options, o, owned, special);
    const selector = o.islands;
    if (selector != null) {
        m._patchIslands = (a, b) => patchIslands(m, a, b, selector, o, doc);
    }
    if (m._keep) m._keepRadios(currentView);
    const warn = o.onWarning || warning;
    const incoming = (inside ? target : target || carrier) as Node;
    // Without any key in the current tree (one native query) there is nothing to index. Template
    // contents are invisible to selectors, so a template sends the tree through the index.
    const ids = !!m._probe;
    const defaultIndex = m._key === key && !m._skip && !m._skipContent;
    const bare =
        !defaultIndex &&
        ids &&
        content(current, currentView) === current &&
        !currentView.querySelector?.(m._keySelector + ',template');
    const oldKeys = defaultIndex ? m._defaultIndex(current, true) : bare ? null : m._index(current, true);
    // Root identities are paired separately; indexes describe descendants.
    // Both are elements (they carry ids): compare their tags.
    if (oldKeys?.size) {
        (defaultIndex ? m._defaultIndex(incoming, false) : m._index(incoming, false))?.forEach((t, k) => {
            const n = oldKeys.get(k);
            const a = n && d(n);
            const b = t && d(t);
            if (a && b && compatible(n, t, a, b) && !m._nodes.get(t)?._match) {
                claim(t, n, m);
            }
        });
    }
    if (m._duplicates) {
        warn({
            code: 'duplicate-key',
            message: 'duplicate keys are ignored for identity matching',
            details: { keys: [...m._duplicates] },
        });
    }
    // With the default key and no id anywhere, nothing is keyed: skip per-node key reads.
    m._unkeyed =
        ids &&
        !oldKeys?.size &&
        !m._keyed(current) &&
        (!d(content(incoming)).firstElementChild || !d(incoming).querySelector?.(m._keySelector!));
    if (inside || compatibleRoot || compatible(current, target, currentView, targetView)) {
        m._patch(current, target, !!inside, false, currentView, targetView, equal);
        m._finish();
        return current;
    }
    // The root is replaced or removed: reconcile it among its siblings.
    const originalParent = d(current).parentNode;
    const parent = originalParent || doc.createDocumentFragment();
    if (!originalParent) {
        d(parent).append(current);
    }
    const before = d(current).previousSibling;
    const end = d(current).nextSibling;
    m._reconcile(parent, carrier!, current, end, false);
    m._finish();
    const result = before ? d(before).nextSibling : d(parent).firstChild;
    if (result === end || d(result!).nextSibling !== end) {
        throw TypeError(ONE_ROOT);
    }
    if (!originalParent && result === current) d(current).remove();
    return result!;
}

// Clones caller-owned input. cloneNode() copies values, checkedness and indeterminate state, but not
// select selections, here or inside templates: copy those.
function cloneInput(node: Node, clone: Node = d(node).cloneNode(true)): Node {
    const a = d(node);
    const b = d(clone);
    if (a.namespaceURI === html && a.localName === 'template') {
        cloneInput(a.content, b.content);
    } else if (a.namespaceURI === html && a.localName === 'select') {
        if (a.multiple) {
            for (let i = 0; i < a.options.length; i++) {
                b.options[i].selected = a.options[i].selected;
            }
        } else {
            b.selectedIndex = a.selectedIndex;
        }
    }
    for (
        let s = a.firstElementChild, t = b.firstElementChild;
        s;
        s = d(s).nextElementSibling, t = d(t!).nextElementSibling
    ) {
        cloneInput(s, t!);
    }
    return clone;
}

// Returns what refocuses the focused element, with its text selection, if the morph detached it (moved
// without moveBefore()) or replaced it (found again by id); null when nothing inside current has focus.
function captureFocus(doc: Document, current: View): (() => void) | null {
    // A document is never a form: no view needed.
    const document = doc;
    const active = document.activeElement;
    if (!active || !current.contains?.(active) || active === document.body) {
        return null;
    }
    const currentView = d(active);
    const id = currentView.id;
    let selection: [number, number, 'forward' | 'backward' | 'none' | undefined] | undefined;
    try {
        const start = currentView.selectionStart;
        if (start != null) {
            selection = [start, currentView.selectionEnd, currentView.selectionDirection] as typeof selection;
        }
    } catch {}
    return () => {
        const now = document.activeElement;
        const field =
            !(now && now !== document.body) && (document.contains(active) ? active : id && document.getElementById(id));
        if (!field) {
            return;
        }
        const view = d(field);
        view.focus?.({ preventScroll: true });
        if (selection && view.setSelectionRange && view.selectionStart === view.selectionEnd) {
            try {
                view.setSelectionRange(...selection);
            } catch {}
        }
    };
}

/**
 * Update a DOM tree in place, preserving compatible keyed elements across moves.
 *
 * @param current - The node to update. A document targets its document element.
 * @param input - Trusted HTML or DOM nodes describing the desired result. The input
 * must yield one root unless {@link MorphOptions.contentOnly} is enabled.
 * @param options - Matching rules, state preservation and lifecycle hooks.
 * @returns The resulting root. Keep the return value because an incompatible root
 * can be replaced. With `contentOnly`, the current root stays in place.
 * @throws TypeError if a root update cannot produce exactly one node.
 *
 * @example
 * ```ts
 * import { morph } from '@symfony/ux-morphin';
 *
 * let root: Node = document.createElement('main');
 * root = morph(root, '<main><p>Updated</p></main>');
 * ```
 *
 * @author Simon André <smn.andre@gmail.com>
 */
export function morph(current: Node, input: MorphInput | null, options?: MorphOptions): Node {
    let view = d(current);
    const documentElement = view.nodeType === 9 && (current as Document).documentElement;
    if (documentElement) {
        current = documentElement;
        view = d(current);
    }
    // A document has no ownerDocument: it is its own.
    const doc = (view.ownerDocument || current) as Document;
    const o = options || NONE;
    const mode = o.contentOnly ? 0 : 1;
    // contentOnly, keepFocus and consumeInput alone keep the unchanged-tree shortcut and plain paths.
    // Options are read by name, so non-enumerable ones count too.
    let only = o.islands == null;
    if (options) {
        for (const name of OPTIONS) {
            if (o[name] !== undefined) {
                only = false;
                break;
            }
        }
    }
    const refocus = o.keepFocus === false ? null : captureFocus(doc, view);
    let parser;
    if (only && typeof input === 'string' && input.length <= 2048) {
        parser = parsers.get(doc);
        if (!parser) {
            parser = { template: doc.createElement('template'), busy: false };
            parsers.set(doc, parser);
        }
        if (parser.busy) parser = undefined;
    }
    if (parser) parser.busy = true;
    try {
        const result = run(current, input, only ? null : o, mode, doc, o.consumeInput === true, view, parser?.template);
        refocus?.();
        return result;
    } finally {
        if (parser) parser.busy = false;
    }
}
