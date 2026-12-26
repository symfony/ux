import { expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { element } from '../helpers';

it('preserves the wrapper and its attributes in content-only mode', () => {
    const root = element('<section hidden>Old</section>');
    expect(morph(root, '<p>New</p>text', { contentOnly: true })).toBe(root);
    expect(root.outerHTML).toBe('<section hidden=""><p>New</p>text</section>');
});

it('clears only unprotected children with null', () => {
    const root = element('<div>text<b>Keep</b><i>Remove</i></div>');
    const kept = root.querySelector('b');
    morph(root, null, { contentOnly: true, keepMissing: 'b' });
    expect(root.childNodes).toHaveLength(1);
    expect(root.firstChild).toBe(kept);
});

it('honors the default skip boundary', () => {
    const root = element('<main><p data-morphin="false">Old</p><b>Old</b></main>');
    morph(root, '<p>New</p><b>New</b>', { contentOnly: true });
    expect(root.innerHTML).toBe('<p data-morphin="false">Old</p><b>New</b>');
});

it('replaces the default skip rule with a custom predicate', () => {
    const root = element('<main><p data-morphin="false">Old</p><b>Old</b></main>');
    morph(root, '<p>New</p><b>New</b>', { contentOnly: true, skip: (el) => el.localName === 'b' });
    expect(root.innerHTML).toBe('<p>New</p><b>Old</b>');
});

it('updates attributes but gives skipContent priority over replacement', () => {
    const root = element('<pre><code>Old</code></pre>');
    const child = root.firstChild;
    morph(root, '<pre hidden><code>New</code></pre>', { skipContent: 'pre', replaceContent: 'pre' });
    expect(root.hasAttribute('hidden')).toBe(true);
    expect(root.firstChild).toBe(child);
    expect(root.textContent).toBe('Old');
});

it('rebuilds changed code blocks while updating paragraphs in place', () => {
    const root = element('<main><pre><code>A</code></pre><p>A</p></main>');
    const [pre, p] = root.children;
    const code = pre.firstChild;
    morph(root, '<pre><code>B</code></pre><p>B</p>', { contentOnly: true, replaceContent: 'pre' });
    expect(root.firstChild).toBe(pre);
    expect(pre.firstChild).not.toBe(code);
    expect(root.lastChild).toBe(p);
    expect(root.textContent).toBe('BB');
});

it('keeps an unchanged subtree even with replaceContent', () => {
    const root = element('<pre><code>A</code></pre>');
    const child = root.firstChild;
    morph(root, root.outerHTML, { replaceContent: 'pre' });
    expect(root.firstChild).toBe(child);
});

it('never borrows a keyed node from a skipped subtree', () => {
    const root = element('<main><aside><p id="a">Local</p></aside></main>');
    const local = root.querySelector('p');
    morph(root, '<aside></aside><p id="a">New</p>', { contentOnly: true, skip: 'aside' });
    expect(root.querySelector('aside p')).toBe(local);
    expect(root.lastChild).not.toBe(local);
    expect(root.lastChild!.textContent).toBe('New');
});

it('does not reuse an unkeyed kept widget for an unrelated widget', () => {
    const root = element('<main><aside data-local>Local</aside></main>');
    const local = root.firstChild;
    morph(root, '<aside>Incoming</aside>', { contentOnly: true, keepMissing: '[data-local]' });
    expect(root.children).toHaveLength(2);
    expect(root.querySelector('[data-local]')).toBe(local);
    expect(local!.textContent).toBe('Local');
    expect(root.querySelector('aside:not([data-local])')!.textContent).toBe('Incoming');
});
