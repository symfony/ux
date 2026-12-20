import { expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { element } from '../helpers';
import { widget } from '../fixtures/islands';

it('updates a marked island without replacing its neighbors', () => {
    const root = element('<main>' + widget.before + '</main>');
    const input = root.querySelector('input')!;
    input.value = 'draft';
    const output = root.querySelector('output');
    morph(root, widget.incoming, widget.options);
    expect(root.querySelector('input')).toBe(input);
    expect(input.value).toBe('draft');
    expect(root.querySelector('output')).toBe(output);
    expect(output!.textContent).toBe('13');
});

it.each([{}, { islands: null }])('does not inspect descendants when disabled (%j)', (options) => {
    const root = element(widget.before);
    const before = root.outerHTML;
    const child = root.querySelector('output');
    morph(root, '<output id="total" data-live>13</output>', {
        ...options,
        contentOnly: true,
        key: (el) => {
            expect(el).not.toBe(child);
            return el.id;
        },
    });
    expect(root.outerHTML).toBe(before);
});

it.each([
    ['unmarked incoming element', '<b id="a">new</b>'],
    ['missing key', '<b data-live>new</b>'],
    ['different key', '<b data-live id="b">new</b>'],
    ['different tag', '<i data-live id="a">new</i>'],
    ['missing island', ''],
])('ignores a %s', (_, html) => {
    const root = element('<div data-morphin="false"><b data-live id="a">old</b></div>');
    const child = root.firstChild;
    morph(root, html, widget.options);
    expect(root.firstChild).toBe(child);
    expect(root.textContent).toBe('old');
});

it('does not move, insert or remove island roots', () => {
    const root = element('<main data-morphin="false"><b data-live id="a">A</b><b data-live id="b">B</b></main>');
    const [a, b] = root.children;
    morph(root, '<b data-live id="b">2</b><b data-live id="c">3</b><b data-live id="a">1</b>', widget.options);
    expect(root.firstChild).toBe(a);
    expect(root.lastChild).toBe(b);
    expect(root.textContent).toBe('12');
});

it('ignores ambiguous keys on either side while updating unique neighbors', () => {
    const root = element(
        '<main data-morphin="false"><b id="a">A</b><b id="a">A</b><b id="b">B</b><b id="c">C</b></main>'
    );
    const warnings: unknown[] = [];
    morph(root, '<b id="a">1</b><b id="b">2</b><b id="b">3</b><b id="c">4</b>', {
        contentOnly: true,
        islands: 'b',
        onWarning: (w) => {
            warnings.push(w.details.keys);
        },
    });
    expect(warnings).toEqual([['a', 'b']]);
    expect(root.textContent).toBe('AAB4');
});

it('visits nested matches once using a custom key', () => {
    const root = element('<main data-morphin="false"><div data-live><b data-live>old</b></div></main>');
    const calls: string[] = [];
    morph(root, '<div data-live><b data-live>new</b></div>', {
        ...widget.options,
        key: (el) => el.localName,
        beforeUpdate: (el) => {
            calls.push(el.localName);
        },
    });
    expect(calls).toEqual(['div', 'b']);
    expect(root.textContent).toBe('new');
});

it('does not open islands inside skipContent', () => {
    const root = element('<section><b id="a" data-live>old</b></section>');
    morph(root, '<section hidden><b id="a" data-live>new</b></section>', {
        islands: '[data-live]',
        skipContent: 'section',
    });
    expect(root.hasAttribute('hidden')).toBe(true);
    expect(root.textContent).toBe('old');
});

it('updates unmarked descendants normally outside skipped regions', () => {
    const root = element('<div><b>old</b></div>');
    morph(root, '<b>new</b>', widget.options);
    expect(root.textContent).toBe('new');
});

it('updates an island inside a template while keeping a local draft', () => {
    const root = element(
        '<main data-morphin="false"><template><div id="editor" data-live><input value="old"></div></template></main>'
    );
    const editor = root.querySelector('template')!.content.firstElementChild!;
    const field = editor.querySelector('input')!;
    field.value = 'draft';
    morph(root, '<div id="editor" data-live><input value="new"><i>extra</i></div>', {
        ...widget.options,
        keepValue: true,
    });
    expect(root.querySelector('template')!.content.firstElementChild).toBe(editor);
    expect(editor.firstChild).toBe(field);
    expect(field.value).toBe('draft');
    expect(field.defaultValue).toBe('new');
    expect(editor.lastChild!.textContent).toBe('extra');
});

it('keeps an omitted widget intact with keepMissing and updates it when it returns', () => {
    const root = element('<main>' + widget.before + '</main>');
    const div = root.firstElementChild!;
    div.id = 'widget';
    const options = { ...widget.options, keepMissing: '[data-morphin="false"]' };
    morph(root, null, options);
    expect(root.firstChild).toBe(div);
    expect(root.textContent).toBe('12');
    const incoming = element(widget.incoming);
    incoming.id = 'widget';
    morph(root, incoming, options);
    expect(root.firstChild).toBe(div);
    expect(root.textContent).toBe('13');
});
