import { expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { element } from '../helpers';

it('updates a compatible root in place', () => {
    const root = element('<p>Old</p>');
    expect(morph(root, '<p class="updated">New</p>')).toBe(root);
    expect(root.outerHTML).toBe('<p class="updated">New</p>');
});

it('installs and returns a replacement without consuming the input', () => {
    const parent = element('<main><p></p></main>');
    const input = element('<section>New</section>');
    const result = morph(parent.firstChild!, input);
    expect(parent.firstChild).toBe(result);
    expect(result).not.toBe(input);
    expect(result.isEqualNode(input)).toBe(true);
});

it.each([null, '', '<p></p><p></p>'])('rejects invalid root input %j before changing the DOM', (input) => {
    const root = element('<p>Old</p>');
    expect(() => morph(root, input)).toThrow(TypeError);
    expect(root.textContent).toBe('Old');
});

it('reads an entire live collection before moving its nodes', () => {
    const source = element('<section><b>A</b><i>B</i></section>');
    const nodes = Array.from(source.childNodes);
    const root = element('<main></main>');
    morph(root, source.childNodes, { contentOnly: true, consumeInput: true });
    expect(source.childNodes).toHaveLength(0);
    expect(root.firstChild).toBe(nodes[0]);
    expect(root.lastChild).toBe(nodes[1]);
});

it('clones fragment children by default', () => {
    const fragment = document.createDocumentFragment();
    fragment.append('a', element('<b>b</b>'));
    const root = element('<main></main>');
    morph(root, fragment, { contentOnly: true });
    expect(root.innerHTML).toBe('a<b>b</b>');
    expect(fragment.childNodes).toHaveLength(2);
    expect(root.lastChild).not.toBe(fragment.lastChild);
});

it('reads a generator once', () => {
    function* children() {
        yield document.createTextNode('a');
        yield document.createComment('b');
    }
    const root = element('<main></main>');
    morph(root, children(), { contentOnly: true });
    expect(root.innerHTML).toBe('a<!--b-->');
});

it('leaves an identical tree untouched', () => {
    const root = element('<main><p id="a">A</p></main>');
    const observer = new MutationObserver(() => {});
    observer.observe(root, { subtree: true, attributes: true, childList: true, characterData: true });
    morph(root, root.outerHTML);
    expect(observer.takeRecords()).toEqual([]);
    observer.disconnect();
});

it('updates the document element when given two documents', () => {
    const current = document.implementation.createHTMLDocument('Old');
    const incoming = document.implementation.createHTMLDocument('New');
    incoming.body.innerHTML = '<p>Updated</p>';
    const html = current.documentElement;
    expect(morph(current, incoming)).toBe(html);
    expect(current.title).toBe('New');
    expect(current.body.innerHTML).toBe('<p>Updated</p>');
});

it('ignores whitespace around a single root without changing the fragment', () => {
    const template = document.createElement('template');
    template.innerHTML = '  <p>New</p>  ';
    const root = element('<p>Old</p>');
    morph(root, template.content);
    expect(root.textContent).toBe('New');
    expect(template.innerHTML).toBe('  <p>New</p>  ');
});

it('reads every child of a fragment without consuming its live collection', () => {
    const template = document.createElement('template');
    template.innerHTML = '<p>A</p><!--B-->';
    const root = element('<main></main>');
    morph(root, template.content.childNodes, { contentOnly: true });
    expect(root.innerHTML).toBe('<p>A</p><!--B-->');
    expect(template.content.childNodes).toHaveLength(2);
});

it('keeps a detached root detached when beforeAdd vetoes its replacement', () => {
    const root = document.createElement('p');
    expect(morph(root, '<section></section>', { beforeAdd: () => false })).toBe(root);
    expect(root.parentNode).toBeNull();
});

it('replaces incompatible siblings while preserving the incoming tree', () => {
    const root = element('<div>' + '<b>old</b>'.repeat(6) + '</div>');
    const incoming = element('<div><p>A</p><p>B</p><p>C</p></div>');
    const original = incoming.outerHTML;
    morph(root, incoming);
    expect(root.outerHTML).toBe(original);
    expect(incoming.outerHTML).toBe(original);
    expect(root.firstChild).not.toBe(incoming.firstChild);
});
