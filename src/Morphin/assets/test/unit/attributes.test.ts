import { expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { element } from '../helpers';

it.each([
    ['title="old"', 'title="new"', 'new'],
    ['', 'title="new"', 'new'],
    ['title="old"', '', null],
    ['', 'title=""', ''],
])('updates %s to %s', (before, after, value) => {
    const root = element(`<div ${before}></div>`);
    morph(root, `<div ${after}></div>`);
    expect(root.getAttribute('title')).toBe(value);
});

it('protects additions, changes and removals by name', () => {
    const root = element('<details open title="old"></details>');
    morph(root, '<details class="new" title="new" hidden></details>', { keepAttributes: ['hidden', 'open', 'title'] });
    expect(root.hasAttribute('open')).toBe(true);
    expect(root.hasAttribute('hidden')).toBe(false);
    expect(root.getAttribute('title')).toBe('old');
    expect(root.className).toBe('new');
});

it('filters by current element and attribute name', () => {
    const root = element('<div><details open></details><details open></details></div>');
    const first = root.firstChild;
    morph(root, '<details></details><details></details>', {
        contentOnly: true,
        keepAttributes: (el, name) => el === first && name === 'open',
    });
    expect(root.querySelectorAll('[open]')).toHaveLength(1);
    expect(root.querySelector('[open]')).toBe(first);
});

it('protects every attribute of matching elements and still updates their children', () => {
    const root = element('<section class="old"><b>Old</b></section>');
    morph(root, '<section hidden><b>New</b></section>', { keepAttributes: (el) => el.matches('section') });
    expect(root.outerHTML).toBe('<section class="old"><b>New</b></section>');
});

it.each([false, true])('updates a row with several attributes, preserving title when requested (%s)', (protect) => {
    const row = element('<div id="a" class="old" title="old" lang="en" data-index="1"></div>');
    const attribute = row.getAttributeNode('data-index');
    morph(
        row,
        '<div id="a" class="new" title="new" lang="fr" data-index="2"></div>',
        protect ? { keepAttributes: ['title'] } : {}
    );
    expect(row.getAttributeNode('data-index')).toBe(attribute);
    expect(attribute!.value).toBe('2');
    expect(row.getAttribute('title')).toBe(protect ? 'old' : 'new');
    expect(row.getAttribute('lang')).toBe('fr');
    expect(row.className).toBe('new');
});

it('protects only matching wrappers and updates attributes below them', () => {
    const root = element('<main hidden><p title="old">Old</p></main>');
    morph(root, '<main><p title="new">New</p></main>', { keepAttributes: (el) => el.matches('main') });
    expect(root.outerHTML).toBe('<main hidden=""><p title="new">New</p></main>');
});

it('protects the value attribute of an input along with the others', () => {
    const field = element('<input class="old" value="old">') as HTMLInputElement;
    morph(field, '<input class="new" value="new">', { keepAttributes: () => true });
    expect(field.outerHTML).toBe('<input class="old" value="old">');
    expect(field.value).toBe('new');
});
