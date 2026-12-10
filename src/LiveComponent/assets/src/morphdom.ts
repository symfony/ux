// @ts-expect-error
import { Idiomorph } from 'idiomorph/dist/idiomorph.esm.js';
import { cloneHTMLElement, getModelDirectiveFromElement, setValueOnElement } from './dom_utils';
import { areNodesEqualAfterNormalization } from './normalize_attributes_for_comparison';
import type ExternalMutationTracker from './Rendering/ExternalMutationTracker';

const syncAttributes = (fromEl: Element, toEl: Element): void => {
    for (let i = 0; i < fromEl.attributes.length; i++) {
        const attr = fromEl.attributes[i];
        toEl.setAttribute(attr.name, attr.value);
    }
};

const setId = (element: Element, id: string | null): void => {
    if (id === null) {
        element.removeAttribute('id');
    } else {
        element.setAttribute('id', id);
    }
};

export function executeMorphdom(
    rootFromElement: HTMLElement,
    rootToElement: HTMLElement,
    modifiedFieldElements: Array<HTMLElement>,
    getElementValue: (element: HTMLElement) => any,
    externalMutationTracker: ExternalMutationTracker,
    childComponents: Iterable<{ element: HTMLElement; id: string | null }> = []
) {
    const externallyChangedIds = new Map<Element, string | null>();

    try {
        // Match using server IDs. Restore client IDs only after all matching and
        // focus restoration have finished, so Idiomorph's ID maps remain valid.
        for (const [element, originalId] of externalMutationTracker.getOriginalIds()) {
            externallyChangedIds.set(element, element.getAttribute('id'));
            setId(element, originalId);
        }

        // A parent tracker excludes child components. Use their stable server IDs
        // for preservation and keyed matching, then restore their client IDs too.
        for (const { element, id } of childComponents) {
            if (id && element.getAttribute('id') !== id) {
                externallyChangedIds.set(element, element.getAttribute('id'));
                setId(element, id);
            }
        }

        /*
         * Handle "data-live-preserve" elements.
         *
         * These are elements that are empty and have requested that their
         * content be preserved from the matching element of the existing HTML.
         *
         * To handle them, we:
         *  1) Create an array of the "current" HTMLElements that match each
         *     "data-live-preserve" element.
         *  2) If we detect that a "current" preserved element is about to be morphed
         *     (updated or removed), replace the "current" element with a clone so
         *     the original isn't modified during the morphing process. Mark that
         *     this element needs to be replaced after the morphing is complete.
         *  3) After the morphing is complete, loop over the elements that were
         *     replaced and swap the original element back into the new position.
         *
         * This allows Idiomorph to potentially morph the position of the preserved
         * elements... but still allowing us to make sure that the element in the
         * new position is exactly the original HTMLElement.
         */
        const originalElementIdsToSwapAfter: Array<string> = [];
        const originalElementsToPreserve = new Map<string, HTMLElement>();

        /**
         * Called when a preserved element is about to be morphed.
         *
         * Instead of allowing the original to be morphed, a fake clone
         * is created and morphed instead. The original is then marked
         * to be replaced after the morph with wherever the final
         * matching id element ends up.
         */
        const markElementAsNeedingPostMorphSwap = (id: string, replaceWithClone: boolean): HTMLElement | null => {
            const oldElement = originalElementsToPreserve.get(id);
            if (!(oldElement instanceof HTMLElement)) {
                throw new Error(`Original element with id ${id} not found`);
            }

            originalElementIdsToSwapAfter.push(id);
            if (!replaceWithClone) {
                return null;
            }

            const clonedOldElement = cloneHTMLElement(oldElement);
            oldElement.replaceWith(clonedOldElement);

            return clonedOldElement;
        };

        rootToElement.querySelectorAll('[data-live-preserve]').forEach((newElement) => {
            const id = newElement.getAttribute('id');

            if (!id) {
                throw new Error('The data-live-preserve attribute requires an id attribute to be set on the element');
            }

            const oldElement = rootFromElement.querySelector(`#${CSS.escape(id)}`);
            if (!(oldElement instanceof HTMLElement)) {
                throw new Error(`The element with id "${id}" was not found in the original HTML`);
            }

            newElement.removeAttribute('data-live-preserve');
            originalElementsToPreserve.set(id, oldElement);
            syncAttributes(newElement, oldElement);
        });

        Idiomorph.morph(rootFromElement, rootToElement, {
            callbacks: {
                beforeNodeMorphed: (fromEl: Element, toEl: Element) => {
                    // Idiomorph loop also over Text node
                    if (!(fromEl instanceof Element) || !(toEl instanceof Element)) {
                        return true;
                    }

                    if (fromEl === rootFromElement) {
                        return true;
                    }

                    const fromId = fromEl.getAttribute('id');
                    if (fromId && originalElementsToPreserve.has(fromId)) {
                        if (fromId === toEl.getAttribute('id')) {
                            // the preserved elements match, prevent morph and
                            // keep the original element
                            return false;
                        }

                        // a preserved element is being morphed into something else
                        // this means that preserved element is being moved
                        // to avoid the original element being morphed, we swap
                        // it for a clone, manually morph the clone, and then
                        // skip trying to morph the original element (we want it untouched)
                        const clonedFromEl = markElementAsNeedingPostMorphSwap(fromId, true);
                        if (!clonedFromEl) {
                            throw new Error('missing clone');
                        }
                        Idiomorph.morph(clonedFromEl, toEl);

                        return false;
                    }

                    // skip special checking if this is, for example, an SVG
                    if (fromEl instanceof HTMLElement && toEl instanceof HTMLElement) {
                        // We assume fromEl is an Alpine component if it has `__x` property.
                        // If it's the case, then we should morph `fromEl` to `ToEl` (thanks to https://alpinejs.dev/plugins/morph)
                        // in order to keep the component state and UI in sync.
                        // @ts-expect-error
                        if (typeof fromEl.__x !== 'undefined') {
                            // @ts-expect-error
                            if (!window.Alpine) {
                                throw new Error(
                                    'Unable to access Alpine.js though the global window.Alpine variable. Please make sure Alpine.js is loaded before Symfony UX LiveComponent.'
                                );
                            }

                            // @ts-expect-error
                            if (typeof window.Alpine.morph !== 'function') {
                                throw new Error(
                                    'Unable to access Alpine.js morph function. Please make sure the Alpine.js Morph plugin is installed and loaded, see https://alpinejs.dev/plugins/morph for more information.'
                                );
                            }

                            // @ts-expect-error
                            window.Alpine.morph(fromEl.__x, toEl);
                        }

                        if (externalMutationTracker.wasElementAdded(fromEl)) {
                            // A matching ID already represents this external element in the response.
                            // Retrying it would repeatedly match the same persistent node.
                            const id = fromEl.getAttribute('id');
                            if (id && id === toEl.getAttribute('id')) {
                                return false;
                            }

                            // Consume the externally-added old node without consuming the incoming node.
                            // Idiomorph iterates a live childNodes list, so the inserted marker makes
                            // it visit toEl again with the next old sibling.
                            toEl.before(document.createComment(''));
                            return false;
                        }

                        // if this field's value has been modified since this HTML was
                        // requested, set the toEl's value to match the fromEl
                        if (modifiedFieldElements.includes(fromEl)) {
                            setValueOnElement(toEl, getElementValue(fromEl));
                        }

                        // Special handling for the active element of a model field.
                        // Make the "to" element match the "from" element's value
                        // to avoid any value change during the morphing. After morphing,
                        // the SetValuesOntoModelFieldsPlugin handles setting the value
                        // to whatever is in the data store.
                        // Avoiding changing the value during morphing is important
                        // to maintain the cursor position.
                        // We skip this for non-model elements and allow this to either
                        // maintain the value if changed (see code above) or for the
                        // morphing process to update it to the value from the server.
                        if (
                            fromEl === document.activeElement &&
                            fromEl !== document.body &&
                            null !== getModelDirectiveFromElement(fromEl, false)
                        ) {
                            setValueOnElement(toEl, getElementValue(fromEl));
                        }

                        // handle any external changes to this element
                        const elementChanges = externalMutationTracker.getChangedElement(fromEl);
                        if (elementChanges) {
                            // apply the changes to the "to" element so it looks like the
                            // external changes were already part of it
                            const serverId = toEl.getAttribute('id');
                            elementChanges.applyToElement(toEl);
                            if (externallyChangedIds.has(fromEl)) {
                                setId(toEl, serverId);
                            }
                        }

                        // https://github.com/patrick-steele-idem/morphdom#can-i-make-morphdom-blaze-through-the-dom-tree-even-faster-yes
                        if (fromEl.nodeName.toUpperCase() !== 'OPTION' && fromEl.isEqualNode(toEl)) {
                            // the nodes are equal, but the "value" on some might differ
                            // lets try to quickly compare a bit more deeply
                            if (areNodesEqualAfterNormalization(fromEl, toEl)) {
                                // don't bother updating
                                return false;
                            }
                        }
                    }

                    // data-skip-morph implies you want this element's innerHTML to be
                    // replaced, not morphed. We add the same behavior to elements where
                    // the id has changed. So, even if a <div id="foo"> appears on the
                    // same place as a <div id="bar">, we replace the content to get
                    // totally fresh internals.
                    if (fromEl.hasAttribute('data-skip-morph') || (fromId && fromId !== toEl.getAttribute('id'))) {
                        fromEl.innerHTML = toEl.innerHTML;

                        return true;
                    }
                    // if parent's innerHTML was replaced, skip morphing on child
                    if (fromEl.parentElement?.hasAttribute('data-skip-morph')) {
                        return false;
                    }

                    // look for data-live-ignore, and don't update
                    return !fromEl.hasAttribute('data-live-ignore');
                },

                beforeAttributeUpdated(attributeName: string, element: Element, mutationType: 'update' | 'remove') {
                    if (attributeName !== 'value' || mutationType !== 'remove') {
                        return true;
                    }
                    if (['checkbox', 'radio'].includes((element as HTMLInputElement).type)) {
                        return true;
                    }

                    // Idiomorph empties an <input> when the new one has no "value" attribute,
                    // which would discard the value kept for a field modified since the request
                    // or for the active element of a model field (see beforeNodeMorphed)
                    const keepsItsValue =
                        modifiedFieldElements.includes(element as HTMLElement) ||
                        (element === document.activeElement &&
                            null !== getModelDirectiveFromElement(element as HTMLElement, false));

                    return !keepsItsValue;
                },

                beforeNodeRemoved(node: Node) {
                    if (!(node instanceof HTMLElement)) {
                        // text element
                        return true;
                    }

                    const id = node.getAttribute('id');
                    if (id && originalElementsToPreserve.has(id)) {
                        // a preserved element is being removed
                        // to avoid the original element being destroyed (but still
                        // allowing this spot on the dom to be removed),
                        // clone the original element and place it into the
                        // new position after morphing
                        markElementAsNeedingPostMorphSwap(id, false);

                        // allow this to be morphed to the new element
                        return true;
                    }

                    if (externalMutationTracker.wasElementAdded(node)) {
                        // this element was added by an external mutation, so we don't want to discard it
                        return false;
                    }

                    return !node.hasAttribute('data-live-ignore');
                },
            },
        });

        originalElementIdsToSwapAfter.forEach((id: string) => {
            const newElement = rootFromElement.querySelector(`#${CSS.escape(id)}`);
            const originalElement = originalElementsToPreserve.get(id);
            if (!(newElement instanceof HTMLElement) || !(originalElement instanceof HTMLElement)) {
                // should not happen
                throw new Error('Missing elements.');
            }
            newElement.replaceWith(originalElement);
        });
    } finally {
        for (const [element, id] of externallyChangedIds) {
            setId(element, id);
        }
    }
}
