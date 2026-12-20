import { fuzzSeeds } from '../fixtures/seeds';
import { expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { trees } from '../fixtures/trees';

const seeds = fuzzSeeds(64);

it.each(seeds)('reconciles generated trees (seed %i)', (seed) => {
    const { before, target } = trees(seed);
    const original = before.outerHTML;
    const retained = Array.from(before.querySelectorAll('[id]')).filter((node) => target.querySelector('#' + node.id));
    for (const input of before.querySelectorAll('input')) input.value = 'draft';
    const contentOnly = seed % 2 === 0;
    // Keep the expected tree independent of any mutations to the input.
    const incoming = target.cloneNode(true) as Element;
    const input = seed % 3 === 0 ? incoming : incoming.outerHTML;
    const children = seed % 3 === 0 ? incoming.childNodes : incoming.innerHTML;
    try {
        morph(before, contentOnly ? children : input, { contentOnly });
        expect(before.isEqualNode(target)).toBe(true);
        expect(incoming.isEqualNode(target)).toBe(true);
        for (const item of retained) expect(before.querySelector('#' + item.id)).toBe(item);
        expect(Array.from(before.querySelectorAll('input'), (field) => field.value)).toEqual(
            Array.from(target.querySelectorAll('input'), (field) => field.value)
        );
    } catch (error) {
        throw new Error(`Seed ${seed}\nBefore: ${original}\nTarget: ${target.outerHTML}\nActual: ${before.outerHTML}`, {
            cause: error,
        });
    }
});

it.each(seeds)('keeps drafts with their original rows across edits (seed %i)', (seed) => {
    const { before, target } = trees(seed);
    const original = before.outerHTML;
    const drafts = new Map<string, string>();
    for (const row of before.querySelectorAll('[id]')) {
        const value = 'draft-' + row.id;
        row.querySelector('input')!.value = value;
        drafts.set(row.id, value);
    }
    try {
        morph(before, target.outerHTML, { keepValue: true });
        expect(before.isEqualNode(target)).toBe(true);
        for (const row of target.querySelectorAll('[id]')) {
            const expected = drafts.get(row.id) ?? row.querySelector('input')!.value;
            expect(before.querySelector<HTMLInputElement>('#' + row.id + ' input')!.value).toBe(expected);
        }
    } catch (error) {
        throw new Error(
            `Seed ${seed} with keepValue
Before: ${original}
Target: ${target.outerHTML}
Actual: ${before.outerHTML}`,
            { cause: error }
        );
    }
});
