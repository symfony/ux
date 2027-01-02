import type { morph, MorphOptions } from '../../src/morphin';
import { widget } from './islands';
import { items, listCases } from './lists';

interface Scenario {
    name: string;
    before: string;
    incoming: string;
    expected?: string;
    options?: MorphOptions;
    preserve: string[];
}

export const scenarios: Scenario[] = [
    ...listCases.map(({ name, before, after }) => ({
        name,
        before: items(before),
        incoming: items(after),
        preserve: Array.from(before)
            .filter((id) => after.includes(id))
            .map((id) => '#' + id),
    })),
    {
        name: 'updates only the selected island',
        ...widget,
        expected: '<div data-morphin="false"><input><output id="total" data-live>13</output></div>',
        preserve: ['div', 'input', '#total'],
    },
    {
        name: 'moves a keyed child across parents',
        before: '<aside><p data-key="0">Old</p></aside><section></section>',
        incoming: '<aside></aside><section><p data-key="0">New</p></section>',
        options: { key: 'data-key' },
        preserve: ['p'],
    },
    {
        name: 'keeps local attributes while updating children',
        before: '<details open><summary>A</summary></details>',
        incoming: '<details class="new"><summary>B</summary></details>',
        expected: '<details class="new" open><summary>B</summary></details>',
        options: { keepAttributes: ['open'] },
        preserve: ['details', 'summary'],
    },
    {
        name: 'preserves the contents of a managed widget',
        before: '<div><input value="local"></div>',
        incoming: '<div hidden></div>',
        expected: '<div hidden><input value="local"></div>',
        options: { skipContent: 'div' },
        preserve: ['div', 'input'],
    },
    {
        name: 'updates an SVG subtree and its HTML descendants',
        before: '<svg><foreignObject><p>A</p></foreignObject></svg>',
        incoming: '<svg viewBox="0 0 10 10"><foreignObject><p>B</p></foreignObject></svg>',
        preserve: ['svg', 'p'],
    },
];

// Playwright evaluates this function in the page, so it must be self-contained.
export function runScenario(scenario: Scenario, update: typeof morph = window.morph) {
    const root = document.createElement('main');
    root.innerHTML = scenario.before;
    const nodes = scenario.preserve.map((selector) => root.querySelector(selector));
    const expected = document.createElement('main');
    expected.innerHTML = scenario.expected ?? scenario.incoming;
    document.body.append(root);
    try {
        update(root, scenario.incoming, { contentOnly: true, ...scenario.options });
        if (!root.isEqualNode(expected)) throw new Error(`Expected ${expected.innerHTML}, received ${root.innerHTML}`);
        for (const [index, selector] of scenario.preserve.entries()) {
            if (!nodes[index] || root.querySelector(selector) !== nodes[index])
                throw new Error(`Lost identity of ${selector}`);
        }
    } finally {
        root.remove();
    }
}
