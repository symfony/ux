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
   * Preserve all attributes on matching elements while reconciling their children.
   * This takes precedence over {@link MorphOptions.keepAttributes}. Use {@link MorphOptions.keepValue}
   * to preserve user input.
   *
   * @defaultValue `undefined`
   */
  skipAttributes?: MorphRule;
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
export declare function morph(current: Node, input: MorphInput | null, options?: MorphOptions): Node;
export {};
