import { afterEach, describe, expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { element } from '../helpers';

for (const keepValue of [false, true]) {
    it.each(['<input value="server">', '<textarea>server</textarea>'])(
        'synchronizes %s with keepValue=' + keepValue,
        (html) => {
            const field = element(html) as HTMLInputElement | HTMLTextAreaElement;
            field.value = 'draft';
            morph(field, html, { keepValue });
            expect(field.value).toBe(keepValue ? 'draft' : 'server');
            expect(field.defaultValue).toBe('server');
        }
    );

    it.each(['radio', 'checkbox'])('synchronizes a dirty %s with keepValue=' + keepValue, (type) => {
        const field = element(`<input type="${type}">`) as HTMLInputElement;
        field.checked = true;
        morph(field, `<input type="${type}">`, { keepValue });
        expect(field.checked).toBe(keepValue);
    });

    it('preserves selected values across option reordering with keepValue=' + keepValue, () => {
        const select = element(
            '<select multiple><option>A</option><option>B</option><option>C</option></select>'
        ) as HTMLSelectElement;
        select.options[0].selected = true;
        select.options[2].selected = true;
        morph(select, '<select multiple><option>C</option><option selected>B</option><option>A</option></select>', {
            keepValue,
        });
        expect(Array.from(select.selectedOptions, (option) => option.value)).toEqual(keepValue ? ['C', 'A'] : ['B']);
    });
}

it('keeps only the selected field while updating its default value', () => {
    const form = element('<form><input><input></form>');
    const [first, second] = form.querySelectorAll('input');
    first.value = second.value = 'draft';
    morph(form, '<form><input value="new"><input value="new"></form>', { keepValue: (field) => field === first });
    expect(first.value).toBe('draft');
    expect(first.defaultValue).toBe('new');
    expect(second.value).toBe('new');
});

it('reads the incoming value property independently of the value attribute', () => {
    const field = document.createElement('input');
    const input = document.createElement('input');
    input.value = 'new';
    morph(field, input);
    expect(field.value).toBe('new');
    expect(field.hasAttribute('value')).toBe(false);
});

it('copies a changed selection even when the form markup is identical', () => {
    const root = element('<form><select><option>A</option><option>B</option></select></form>');
    const incoming = root.cloneNode(true) as Element;
    const select = root.querySelector('select')!;
    incoming.querySelector('select')!.selectedIndex = 1;
    morph(root, incoming);
    expect(root.querySelector('select')).toBe(select);
    expect(select.value).toBe('B');
});

it('applies the selected index after inserting new options', () => {
    const select = element('<select><option>A</option></select>') as HTMLSelectElement;
    const incoming = element('<select><option>A</option><option>B</option></select>') as HTMLSelectElement;
    incoming.selectedIndex = 1;
    morph(select, incoming);
    expect(select.value).toBe('B');
});

it.each([false, true])('copies selections from a caller-owned subtree with multiple=%s', (multiple) => {
    const root = element('<main></main>');
    const incoming = element('<section><select><option>A</option><option>B</option></select></section>');
    const select = incoming.querySelector('select')!;
    select.multiple = multiple;
    select.options[1].selected = true;
    morph(root, incoming, { contentOnly: true });
    const copy = root.querySelector('select')!;
    expect(copy).not.toBe(select);
    const expected = multiple ? ['A', 'B'] : ['B'];
    expect(Array.from(select.selectedOptions, (option) => option.value)).toEqual(expected);
    expect(Array.from(copy.selectedOptions, (option) => option.value)).toEqual(expected);
});

it('updates a dirty field even when an update hook sees identical markup', () => {
    const root = element('<form><input value="server"></form>');
    const field = root.querySelector('input')!;
    field.value = 'draft';
    const calls: Element[] = [];
    morph(root, root.outerHTML, {
        beforeUpdate: (el) => {
            calls.push(el);
        },
    });
    expect(calls).toContain(field);
    expect(field.value).toBe('server');
});

it('protects the value attribute independently from the typed value', () => {
    const field = element('<input value="initial">') as HTMLInputElement;
    field.value = 'draft';
    morph(field, '<input value="updated">', { keepAttributes: ['value'] });
    expect(field.defaultValue).toBe('initial');
    expect(field.value).toBe('updated');
});

it('preserves a draft when a matched control is updated inside a skipped island', () => {
    const root = element('<form data-morphin="false"><input id="field" value="old"></form>');
    const field = root.querySelector('input')!;
    field.value = 'draft';
    morph(root, '<input id="field" value="new">', { contentOnly: true, islands: 'input', keepValue: true });
    expect(root.firstChild).toBe(field);
    expect(field.defaultValue).toBe('new');
    expect(field.value).toBe('draft');
});

it('preserves pristine field values when the server changes their defaults', () => {
    const root = element('<form><input value="old"><input type="checkbox" checked></form>');
    const [text, checkbox] = root.querySelectorAll('input');
    morph(root, '<form><input value="new"><input type="checkbox"></form>', { keepValue: true, skipContent: 'input' });
    expect(text.defaultValue).toBe('new');
    expect(text.value).toBe('old');
    expect(checkbox.defaultChecked).toBe(false);
    expect(checkbox.checked).toBe(true);
});

describe('radio groups with keepValue', () => {
    const group = (checked?: 'a' | 'b') =>
        ['a', 'b'].map((id) => `<input type="radio" name="r" id="${id}"${checked === id ? ' checked' : ''}>`).join('');

    function render(html: string) {
        const form = element('<form>' + html + '</form>');
        document.body.append(form);
        return form;
    }

    afterEach(() => {
        document.body.innerHTML = '';
    });

    it.each([
        ['a', 'b'],
        ['b', 'a'],
    ] as const)('keeps the choice of %s when the response checks %s', (picked, server) => {
        const form = render(group());
        const field = form.querySelector<HTMLInputElement>('#' + picked)!;
        field.checked = true;
        morph(form, '<form>' + group(server) + '</form>', { keepValue: true });
        expect(field.checked).toBe(true);
    });

    it('keeps the choice when the response inserts a checked radio of the group', () => {
        const form = render(group());
        const field = form.querySelector<HTMLInputElement>('#a')!;
        field.checked = true;
        morph(form, '<form>' + group() + '<input type="radio" name="r" checked></form>', { keepValue: true });
        expect(field.checked).toBe(true);
    });

    it('lets the response choose when the predicate keeps no radio', () => {
        const form = render(group('a'));
        morph(form, '<form>' + group('b') + '</form>', { keepValue: () => false });
        expect(form.querySelector<HTMLInputElement>('#b')!.checked).toBe(true);
    });
});
