import { describe, expect, it } from 'vitest';
import { morph, type MorphOptions } from '../../src/morphin';
import { element } from '../helpers';
import { items } from '../fixtures/lists';

it.each(['id', 'data-key', 'wire:key'])('moves an element between parents using %s', (key) => {
    const root = element(`<main><div><b ${key}="a">Old</b></div><aside></aside></main>`);
    const child = root.querySelector('b');
    morph(root, `<main><div></div><aside><b ${key}="a">New</b></aside></main>`, { key });
    expect(root.querySelector('aside b')).toBe(child);
    expect(child!.textContent).toBe('New');
});

it('accepts a computed key even when the previous parent is removed', () => {
    const root = element('<main><div><p title="0">Old</p></div></main>');
    const child = root.querySelector('p');
    morph(root, '<main><section><p title="0">New</p></section></main>', { key: (el) => el.getAttribute('title') });
    expect(root.querySelector('section p')).toBe(child);
});

it('replaces incompatible elements with the same key', () => {
    const root = element('<div><i id="a"></i></div>');
    const old = root.firstChild;
    morph(root, '<b id="a"></b>', { contentOnly: true });
    expect(root.firstChild).not.toBe(old);
    expect(root.firstElementChild!.localName).toBe('b');
});

it('warns about duplicate keys without losing unique siblings', () => {
    const root = element('<ul><li id="a">A</li><li id="a">B</li><li id="b">C</li></ul>');
    const [first, second, unique] = root.children;
    const warnings: unknown[] = [];
    morph(root, items('ba'), {
        contentOnly: true,
        onWarning: (warning) => {
            warnings.push(warning);
        },
    });
    expect(warnings).toMatchObject([{ code: 'duplicate-key', details: { keys: ['a'] } }]);
    expect(root.firstChild).toBe(unique);
    expect(root.lastChild).not.toBe(first);
    expect(root.lastChild).not.toBe(second);
});

it('rejects an empty key attribute name', () => {
    expect(() => morph(element('<p></p>'), '<p>New</p>', { key: '' })).toThrow(TypeError);
});

it('retains the original rows when a long keyed list rotates', () => {
    const rows = Array.from({ length: 80 }, (_, i) => `<li id="row-${i}">${i}</li>`);
    const list = element('<ul>' + rows.join('') + '</ul>');
    const original = Array.from(list.children);
    const observer = new MutationObserver(() => {});
    observer.observe(list, { childList: true });
    morph(list, rows.slice(1).join('') + rows[0], { contentOnly: true });
    const inserted = observer.takeRecords().flatMap((record) => Array.from(record.addedNodes));
    observer.disconnect();
    expect(inserted).toHaveLength(1);
    expect(inserted[0]).toBe(original[0]);
    expect(list.lastChild).toBe(original[0]);
    original.slice(1).forEach((row, i) => expect(list.children[i]).toBe(row));
});

it('reuses compatible siblings after several unmatched insertions', () => {
    const root = element('<div>' + '<p>A</p><b>B</b>'.repeat(8) + '</div>');
    const first = root.firstChild;
    const second = root.lastChild;
    const html = '<i>X</i>'.repeat(5) + root.innerHTML;
    morph(root, html, { contentOnly: true });
    expect(root.innerHTML).toBe(html);
    expect(root.querySelector('p')).toBe(first);
    expect(root.lastChild).toBe(second);
});

it('moves a reserved descendant into a new wrapper without duplicating it', () => {
    const root = element('<main><aside><b id="a">Old</b></aside></main>');
    const child = root.querySelector('b');
    const html = '<article><header>Title</header><div><section><b id="a">New</b></section></div></article>';
    morph(root, html, { contentOnly: true });
    expect(root.innerHTML).toBe(html);
    expect(root.querySelector('b')).toBe(child);
});

it('falls back to insertion when a native move fails across trees', () => {
    const root = element('<ul><li id="a">A</li><li id="b">B</li></ul>');
    const first = root.firstChild;
    const second = root.lastChild;
    let attempted = false;
    Object.defineProperty(root, 'moveBefore', {
        value: () => {
            attempted = true;
            throw new DOMException('Different trees', 'HierarchyRequestError');
        },
    });
    morph(root, items('ba'), { contentOnly: true });
    expect(attempted).toBe(true);
    expect(root.firstChild).toBe(second);
    expect(root.lastChild).toBe(first);
});

describe('a keyed element the response moves into a protected region', () => {
    const before = '<div id="w"></div><p id="x">X</p>';
    const after = '<div id="w"><p id="x">X</p></div>';

    function render(html: string) {
        const main = document.createElement('main');
        main.innerHTML = html;
        return main;
    }

    it.each<[string, string, MorphOptions]>([
        ['data-morphin="false"', '<div id="w" data-morphin="false"></div><p id="x">X</p>', {}],
        ['skip', '<div id="w" data-lock></div><p id="x">X</p>', { skip: '[data-lock]' }],
        ['skipContent', before, { skipContent: '#w' }],
        ['a beforeUpdate veto', before, { beforeUpdate: (node) => node.id !== 'w' }],
    ])('is removed from its old place with %s', (_, current, options) => {
        const main = render(current);
        morph(main, after, { ...options, contentOnly: true });
        expect(main.querySelector(':scope > #x')).toBeNull();
    });

    const locked = '<div id="w" data-lock></div><p id="x">X</p>';

    it('goes through beforeRemove', () => {
        const main = render(locked);
        const node = main.querySelector('#x');
        const removed: Node[] = [];
        morph(main, after, {
            contentOnly: true,
            skip: '[data-lock]',
            beforeRemove: (current) => {
                removed.push(current);
                return false;
            },
        });
        expect(removed).toEqual([node]);
        expect(node!.parentElement).toBe(main);
    });

    it('stays when keepMissing matches it', () => {
        const main = render(locked);
        const node = main.querySelector('#x');
        morph(main, after, { contentOnly: true, skip: '[data-lock]', keepMissing: '#x' });
        expect(node!.parentElement).toBe(main);
    });
});

describe('a keyed element whose new parent is refused by beforeAdd', () => {
    it.each([
        ['', '<div class="group"><input id="x"></div>'],
        ['<p></p>', '<p></p><div class="group"><span><input id="x"></span></div>'],
    ])('stays with its value (%j)', (extra, incoming) => {
        const main = document.createElement('main');
        main.innerHTML = '<input id="x">' + extra;
        const field = main.querySelector('input')!;
        field.value = 'draft';
        morph(main, incoming, {
            contentOnly: true,
            beforeAdd: (node) => (node as Element).className !== 'group',
        });
        expect(field.parentElement).toBe(main);
        expect(field.value).toBe('draft');
    });
});
