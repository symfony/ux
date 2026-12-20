import { expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { element } from '../helpers';

it('updates template content while retaining keyed descendants', () => {
    const root = element('<template><b id="a">old</b></template>') as HTMLTemplateElement;
    const child = root.content.firstChild;
    morph(root, '<template><i></i><b id="a">new</b></template>');
    expect(root.content.lastChild).toBe(child);
    expect(child!.textContent).toBe('new');
    expect(root.childNodes).toHaveLength(0);
});

it('reaches controls inside nested template contents', () => {
    const root = element('<template><template><input value="old"></template></template>') as HTMLTemplateElement;
    const nested = root.content.querySelector('template')!;
    const field = nested.content.querySelector('input')!;
    field.value = 'draft';
    morph(root, '<template><template><input value="new"></template></template>', { keepValue: true });
    expect(root.content.firstChild).toBe(nested);
    expect(nested.content.firstChild).toBe(field);
    expect(field.value).toBe('draft');
    expect(field.defaultValue).toBe('new');
});

it('copies a template with a dirty selection without consuming its content', () => {
    const template = element(
        '<template><select><option>A</option><option>B</option></select></template>'
    ) as HTMLTemplateElement;
    const select = template.content.querySelector('select')!;
    select.selectedIndex = 1;
    const root = element('<div></div>');
    morph(root, template, { contentOnly: true });
    const copy = root.querySelector('template')!.content.querySelector('select')!;
    expect(copy).not.toBe(select);
    expect(copy.value).toBe('B');
    expect(template.content.firstChild).toBe(select);
});
