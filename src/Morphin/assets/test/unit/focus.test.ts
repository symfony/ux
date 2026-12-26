import { afterEach, expect, it } from 'vitest';
import { morph } from '../../src/morphin';

afterEach(() => document.body.replaceChildren());

it.each([true, false])('handles focus on a replacement with keepFocus=%s', (keepFocus) => {
    const field = document.createElement('input');
    field.id = 'draft';
    field.value = 'abcdef';
    document.body.append(field);
    field.focus();
    field.setSelectionRange(1, 4, 'backward');
    const result = morph(field, '<textarea id="draft">abcdef</textarea>', { keepFocus }) as HTMLTextAreaElement;
    expect(result.localName).toBe('textarea');
    expect(document.activeElement).toBe(keepFocus ? result : document.body);
    if (keepFocus) {
        expect(result.selectionStart).toBe(1);
        expect(result.selectionEnd).toBe(4);
        expect(result.selectionDirection).toBe('backward');
    }
});

it('does not take focus back from a field focused by an update hook', () => {
    document.body.innerHTML = '<main><input id="original"></main><input id="other">';
    const other = document.querySelector<HTMLInputElement>('#other')!;
    document.querySelector('input')!.focus();
    morph(document.querySelector('main')!, '<main><input id="original" value="new"></main>', {
        beforeUpdate: () => other.focus(),
    });
    expect(document.activeElement).toBe(other);
});

it('leaves focus on the document when the focused field disappears', () => {
    document.body.innerHTML = '<main><input></main>';
    document.querySelector('input')!.focus();
    morph(document.querySelector('main')!, null, { contentOnly: true });
    expect(document.activeElement).toBe(document.body);
});
