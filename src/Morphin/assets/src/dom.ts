// The DOM members the engine reads through dom(). A node is only read through members of its own type:
// callers check nodeType, localName or namespaceURI first.
export type View = Element &
    CharacterData &
    HTMLInputElement &
    Omit<HTMLSelectElement, 'type'> &
    HTMLOptionElement &
    HTMLTemplateElement & {
        moveBefore?: (node: Node, child: Node | null) => void;
    };

// A form's named controls shadow its DOM members: form.id can be <input name="id">, form.childNodes
// can be <input name="childNodes">. dom(node) returns a view of a form whose members come from its
// prototype chain, called with the form as receiver, so clobbering cannot leak in. Other nodes are
// returned as they are. The view is kept on the form under a symbol, which named controls cannot
// shadow. Its target holds the form and the methods bound to it.
const VIEW = Symbol();
const NODE = Symbol();

interface FormView {
    [NODE]: HTMLFormElement;
}

function read(view: FormView, key: PropertyKey) {
    const form = view[NODE];
    return Reflect.get(Object.getPrototypeOf(form), key, form);
}

function write(view: FormView, key: PropertyKey, value: unknown): boolean {
    const form = view[NODE];
    return Reflect.set(Object.getPrototypeOf(form), key, value, form);
}

const fallback = new Proxy(Object.create(null), {
    get(_target, key, view: FormView) {
        const member = read(view, key);
        if (typeof member !== 'function') return member;
        const method = member.bind(view[NODE]);
        Object.defineProperty(view, key, { value: method });
        return method;
    },
    set(_target, key, value, view: FormView) {
        return write(view, key, value);
    },
});

// Native-style getters for common reads avoid a Proxy trap on the entire view.
// Other members use the prototype fallback, and bound methods become own properties.
const formView = Object.create(fallback);
for (const key of [
    'nodeType',
    'namespaceURI',
    'localName',
    'ownerDocument',
    'id',
    'attributes',
    'parentNode',
    'parentElement',
    'firstChild',
    'lastChild',
    'previousSibling',
    'nextSibling',
    'firstElementChild',
    'nextElementSibling',
    'childNodes',
]) {
    Object.defineProperty(formView, key, {
        get(this: FormView) {
            return read(this, key);
        },
        set:
            key === 'id'
                ? function (this: FormView, value: string) {
                      if (!write(this, key, value)) throw TypeError('Cannot write the form ID');
                  }
                : undefined,
    });
}

export function dom(node: Node): View;
export function dom(node: Node | null | undefined): View | null | undefined;
export function dom(node: Node | null | undefined): View | null | undefined {
    const form = node as (Node & { [Symbol.toStringTag]?: string; [VIEW]?: View }) | null | undefined;
    if (form?.[Symbol.toStringTag] !== 'HTMLFormElement') {
        return node as View | null | undefined;
    }
    return (
        form[VIEW] ||
        (Object.defineProperty(form, VIEW, {
            value: Object.defineProperty(Object.create(formView), NODE, {
                value: form,
            }),
        })[VIEW] as View)
    );
}
