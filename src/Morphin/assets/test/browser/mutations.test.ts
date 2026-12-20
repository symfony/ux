import { expect, test } from '@playwright/test';
import { items } from '../fixtures/lists';
import { forEachBuild } from './builds';

forEachBuild(() => {
    test('does not mutate an unchanged tree', async ({ page }) => {
        const count = await page.evaluate(() => {
            const root = document.querySelector('main')!;
            root.innerHTML = '<section id="a"><p class="note">Hello</p></section>';
            const observer = new MutationObserver(() => {});
            observer.observe(root, { childList: true, subtree: true, attributes: true, characterData: true });
            window.morph(root, root.outerHTML);
            return observer.takeRecords().length;
        });
        expect(count).toBe(0);
    });

    for (const { name, after, added, removed } of [
        { name: 'rotates a list with one move', after: 'bcda', added: ['a'], removed: ['a'] },
        { name: 'inserts an item without moving its neighbors', after: 'abxcd', added: ['x'], removed: [] },
    ]) {
        test(name, async ({ page }) => {
            const changes = await page.evaluate(
                ({ before, target }) => {
                    const list = document.createElement('ul');
                    list.innerHTML = before;
                    document.body.append(list);
                    const original = Array.from(list.children);
                    const observer = new MutationObserver(() => {});
                    observer.observe(list, { childList: true });
                    window.morph(list, target, { contentOnly: true });
                    const records = observer.takeRecords();
                    return {
                        added: records.flatMap((r) => Array.from(r.addedNodes, (n) => (n as Element).id)),
                        removed: records.flatMap((r) => Array.from(r.removedNodes, (n) => (n as Element).id)),
                        retained: original.every((item) => list.querySelector('#' + item.id) === item),
                        html: list.innerHTML,
                    };
                },
                { before: items('abcd'), target: items(after) }
            );
            expect(changes).toEqual({ added, removed, retained: true, html: items(after) });
        });
    }

    test('leaves a skipped region untouched while updating its sibling', async ({ page }) => {
        const result = await page.evaluate(() => {
            const root = document.querySelector('main')!;
            root.innerHTML = '<aside data-morphin="false"><p>Local</p></aside><b>Old</b>';
            const aside = root.firstElementChild!;
            const observer = new MutationObserver(() => {});
            observer.observe(aside, { childList: true, subtree: true, attributes: true, characterData: true });
            window.morph(root, '<aside hidden><i>Remote</i></aside><b>New</b>', { contentOnly: true });
            return {
                count: observer.takeRecords().length,
                retained: root.firstChild === aside,
                text: root.textContent,
            };
        });
        expect(result).toEqual({ count: 0, retained: true, text: 'LocalNew' });
    });
});
