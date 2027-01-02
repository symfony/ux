import { expect, test } from '@playwright/test';
import { fuzzSeeds } from '../fixtures/seeds';
import { trees } from '../fixtures/trees';
import { forEachBuild } from './builds';

forEachBuild(() => {
    test('preserves row identities and synchronizes field values across generated edits', async ({ page }) => {
        for (const seed of fuzzSeeds(16)) {
            await test.step(`seed ${seed}`, async () => {
                const pair = await page.evaluateHandle(trees, seed);
                try {
                    const result = await pair.evaluate(
                        ({ before, target }, keepValue) => {
                            const original = before.outerHTML;
                            const rows = new Map(Array.from(before.querySelectorAll('[id]'), (row) => [row.id, row]));
                            for (const [id, row] of rows) row.querySelector('input')!.value = 'draft-' + id;
                            document.body.replaceChildren(before);
                            window.morph(before, target.outerHTML, { keepValue });
                            const errors: string[] = [];
                            if (!before.isEqualNode(target)) errors.push('markup');
                            for (const row of target.querySelectorAll('[id]')) {
                                const actual = before.querySelector('#' + row.id);
                                const previous = rows.get(row.id);
                                if (previous && actual !== previous) errors.push('identity of ' + row.id);
                                const expected =
                                    keepValue && previous ? 'draft-' + row.id : row.querySelector('input')!.value;
                                if (actual?.querySelector('input')?.value !== expected)
                                    errors.push('value of ' + row.id);
                            }
                            return errors.length
                                ? { errors, original, expected: target.outerHTML, actual: before.outerHTML }
                                : null;
                        },
                        seed % 2 === 0
                    );
                    expect(result).toBeNull();
                } finally {
                    await pair.dispose();
                }
            });
        }
    });
});
