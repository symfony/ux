// A seed determines both trees, including the order of every edit.
export function trees(seed: number) {
    let state = seed;
    function pick(limit: number) {
        state = (Math.imul(state, 1664525) + 1013904223) >>> 0;
        return Math.floor((state / 2 ** 32) * limit);
    }

    const before = document.createElement('main');
    before.innerHTML = '<section></section><section></section>';
    function insert(root: Element, id: number) {
        const parent = root.children[pick(2)];
        const tag = ['div', 'p', 'label'][pick(3)];
        const item = document.createElement(tag);
        item.id = 'item-' + id;
        item.innerHTML = `Text ${id}<input value="${id}">`;
        parent.insertBefore(item, parent.children.item(pick(parent.children.length + 1)));
    }
    for (let id = 0; id < 6; id++) insert(before, id);

    const target = before.cloneNode(true) as Element;
    for (const item of target.querySelectorAll('[id]')) {
        switch (pick(5)) {
            case 0:
                item.remove();
                break;
            case 1:
                target.children[pick(2)].prepend(item);
                break;
            case 2:
                item.setAttribute('title', 'updated');
                item.firstChild!.textContent = 'Updated';
                break;
            case 3:
                item.querySelector('input')!.setAttribute('value', 'updated');
                break;
        }
    }
    insert(target, 6);
    return { before, target };
}
