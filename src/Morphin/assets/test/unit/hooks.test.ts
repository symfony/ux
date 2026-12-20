import { expect, it } from 'vitest';
import { morph } from '../../src/morphin';
import { element } from '../helpers';
import { vi } from 'vitest';

it('allows an insertion veto while preserving selected attributes', () => {
    const panel = element('<details open></details>');
    morph(panel, '<details class="updated"><p>Visible</p><aside>Hidden</aside></details>', {
        keepAttributes: ['open'],
        beforeAdd: (node) => node.nodeName !== 'ASIDE',
    });
    expect(panel.hasAttribute('open')).toBe(true);
    expect(panel.className).toBe('updated');
    expect(panel.textContent).toBe('Visible');
});

it('reports intact subtree roots, text and comments with their destination', () => {
    const root = element('<main></main>');
    const calls: string[] = [];
    morph(root, '<div><p>nested</p></div>text<!--comment-->', {
        contentOnly: true,
        beforeAdd: (node, parent) => {
            expect(parent).toBe(root);
            calls.push(node.nodeName);
        },
    });
    expect(calls).toEqual(['DIV', '#text', '#comment']);
});

it('moves keyed nodes without calling insertion or removal hooks', () => {
    const root = element('<div><b id="a"></b><b id="b"></b></div>');
    const hook = vi.fn();
    morph(root, '<b id="b"></b><b id="a"></b>', { contentOnly: true, beforeAdd: hook, beforeRemove: hook });
    expect(root.firstElementChild!.id).toBe('b');
    expect(hook).not.toHaveBeenCalled();
});

it('visits parents first and lets the hook edit incoming attributes', () => {
    const root = element('<main><p>Old</p></main>');
    const calls: string[] = [];
    morph(root, '<main><p>New</p></main>', {
        beforeUpdate: (current, incoming) => {
            calls.push(current.localName);
            incoming.setAttribute('title', 'updated');
        },
    });
    expect(calls).toEqual(['main', 'p']);
    expect(root.querySelector('p')!.title).toBe('updated');
});

it('stops at a vetoed ancestor', () => {
    const root = element('<main><p>Old</p></main>');
    const beforeUpdate = vi.fn(() => false);
    morph(root, '<main><p>New</p></main>', { beforeUpdate });
    expect(beforeUpdate).toHaveBeenCalledTimes(1);
    expect(root.textContent).toBe('Old');
});

it('reports a removed ancestor once and respects a removal veto', () => {
    const root = element('<main><aside><b></b></aside><p>keep</p></main>');
    const calls: string[] = [];
    morph(root, null, {
        contentOnly: true,
        beforeRemove: (node) => {
            calls.push(node.nodeName);
            return node.nodeName !== 'P';
        },
    });
    expect(calls.sort()).toEqual(['ASIDE', 'P']);
    expect(root.innerHTML).toBe('<p>keep</p>');
});

it('bypasses removal hooks for explicit content replacement', () => {
    const root = element('<pre><b>Old</b></pre>');
    const beforeRemove = vi.fn(() => false);
    morph(root, '<pre>New</pre>', { replaceContent: 'pre', beforeRemove });
    expect(beforeRemove).not.toHaveBeenCalled();
    expect(root.innerHTML).toBe('New');
});

it('propagates hook exceptions before detaching the node', () => {
    const root = element('<main><b>old</b></main>');
    const error = new Error('stop');
    expect(() =>
        morph(root, null, {
            contentOnly: true,
            beforeRemove: () => {
                throw error;
            },
        })
    ).toThrow(error);
    expect(root.textContent).toBe('old');
});

it('warns once by default for a duplicate custom key', () => {
    const warn = vi.spyOn(console, 'warn').mockImplementation(() => {});
    try {
        const root = element('<main><p data-key="a"></p><p data-key="a"></p></main>');
        morph(root, '<p data-key="a">New</p>', { contentOnly: true, key: (el) => el.getAttribute('data-key') });
        expect(warn).toHaveBeenCalledTimes(1);
        expect(warn).toHaveBeenCalledWith(expect.stringContaining('duplicate'), { keys: ['a'] });
    } finally {
        warn.mockRestore();
    }
});
