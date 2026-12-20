import { expectTypeOf, test } from 'vitest';
import { morph, type MorphInput, type MorphOptions } from '@symfony/ux-morphin';

test('accepts string keys and returns the resulting node', () => {
    const input: MorphInput = '<main></main>';
    const options: MorphOptions = { key: (element) => element.getAttribute('data-key') };

    expectTypeOf(morph(document.body, input, options)).toEqualTypeOf<Node>();
    // @ts-expect-error A numeric key must be converted to a string.
    morph(document.body, input, { key: () => 42 });
});

test('accepts HTML, DOM nodes and iterables as input', () => {
    expectTypeOf<string>().toExtend<MorphInput>();
    expectTypeOf<DocumentFragment>().toExtend<MorphInput>();
    expectTypeOf<NodeListOf<ChildNode>>().toExtend<MorphInput>();
    expectTypeOf<Iterable<Node>>().toExtend<MorphInput>();
});

test('accepts a selector or null for islands', () => {
    expectTypeOf<MorphOptions['islands']>().toEqualTypeOf<string | null | undefined>();
});

test('passes nodes to insertion and removal hooks, including text and comments', () => {
    expectTypeOf<NonNullable<MorphOptions['beforeAdd']>>().parameters.toEqualTypeOf<[Node, Node]>();
    expectTypeOf<NonNullable<MorphOptions['beforeRemove']>>().parameters.toEqualTypeOf<[Node]>();
});

test('passes elements to update hooks', () => {
    expectTypeOf<NonNullable<MorphOptions['beforeUpdate']>>().parameters.toEqualTypeOf<[Element, Element]>();
});

test('allows readonly attribute names', () => {
    const names = ['open', 'aria-expanded'] as const;
    expectTypeOf({ keepAttributes: names }).toExtend<MorphOptions>();
});
