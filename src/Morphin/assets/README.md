# Morphin

Morphin updates an existing DOM tree from HTML or DOM nodes. It reuses matching
elements, even when they move, and lets you preserve state such as a form draft.

Morphin is a standalone ES module with TypeScript declarations and no runtime
dependencies. You can use it in any browser application.

## Installation

### npm

```sh
npm install @symfony/ux-morphin
```

```js
import { morph } from '@symfony/ux-morphin';
```

### Browser ES module (jsDelivr)

Import Morphin directly in the browser without a bundler. Replace `VERSION`
with an exact published version and place your code in the same module.
Use `dist/morphin.js` for the unminified module.

```html
<script type="module">
    import { morph } from 'https://cdn.jsdelivr.net/npm/@symfony/ux-morphin@VERSION/dist/morphin.min.js';
</script>
```

### Browser import map

To use the same import as with npm, declare the import map before the first
module that imports Morphin. Replace `VERSION` with an exact published version.

```html
<script type="importmap">
    {
        "imports": {
            "@symfony/ux-morphin": "https://cdn.jsdelivr.net/npm/@symfony/ux-morphin@VERSION/dist/morphin.min.js"
        }
    }
</script>
<script type="module">
    import { morph } from '@symfony/ux-morphin';
</script>
```

## Usage

Only pass trusted or sanitized HTML.

### Morph an element

Pass the HTML for the entire element, including its outer tag.

```js
const message = document.querySelector('#status');

morph(message, '<p id="status">Saved</p>');
```

### Morph a list

Keep the list and its attributes. Morphin moves existing items by ID to match
the new order and updates their text.

```js
const list = document.querySelector('#tasks');

morph(list, '<li id="b">Done</li><li id="a">Draft</li>', { contentOnly: true });
```

### Morph a form

Apply the server's updated form HTML while keeping the value the user is typing.

```js
const form = document.querySelector('#profile');
const active = document.activeElement;

morph(form, formHTML, { keepValue: (field) => field === active });
```

## API

### `morph(current, input, options?)`

Returns the resulting DOM node. Keep the return value if the root can change.

- `current` is the DOM node to update. For a document, Morphin updates its
  document element.
- `input` accepts HTML, a DOM node, a document fragment or an iterable of nodes.
  By default, the input must produce exactly one root node. Morphin throws
  a `TypeError` if it receives zero or multiple roots in this mode.
- `options` controls how Morphin matches elements and applies changes.

TypeScript users can import `MorphInput` and `MorphOptions` with `import type`.

## Options

A `MorphRule` is a CSS selector or a predicate of type
`(element: Element) => boolean`. Rules apply to current elements. Morphin also
evaluates `skip` on incoming elements when indexing keys.

### `key`

Type `string | ((element: Element) => string | null | undefined)` · Default `'id'`

Identify elements by an attribute name or a function. A unique key lets
Morphin reuse an element across parents when its tag and namespace match.
Return `null`, `undefined` or an empty string for an unkeyed element.
Duplicate keys disable identity matching for those keys and trigger `onWarning`.

### `contentOnly`

Type `boolean` · Default `false`

Update only the children of the current node. The wrapper and its attributes
stay intact. Pass any number of children, or `null` to clear unprotected children.

### `consumeInput`

Type `boolean` · Default `false`

Allow Morphin to move incoming nodes out of their original tree. Enable this
when you can discard the input DOM after the update. HTML strings always
produce a new tree.

### `skip`

Type `MorphRule` · Default `'[data-morphin="false"]'`

Preserve matching elements, their attributes and their descendants. A custom
rule replaces the default. Keys inside a skipped region stay local to it.
Use `keepMissing` if the response may omit the element entirely.

### `islands`

Type `string | null` · Default `null`

Update selected descendants inside a region protected by `skip`. Both the
current and incoming elements must match the selector and share a unique key,
tag and namespace within that region.

With the default `null`, Morphin skips island discovery. For example, set
`islands: 'output[data-live]'` to refresh a keyed total inside a skipped
widget while leaving its input fields alone.

Morphin updates each outermost match in place. It leaves missing or ambiguous
matches untouched and never inserts, moves or removes island roots during discovery.

### `skipAttributes`

Type `MorphRule` · Default `undefined`

Preserve all attributes on matching elements while updating their children.
This takes precedence over `keepAttributes`. Use `keepValue` to preserve user input.

### `keepAttributes`

Type `readonly string[] | ((element: Element, name: string) => boolean)` · Default `undefined`

Preserve selected attributes, including their absence. Pass qualified names
such as `xlink:href`, or return `true` for each attribute to protect.

### `skipContent`

Type `MorphRule` · Default `undefined`

Update attributes while preserving children. This takes precedence over
`replaceContent`. Islands only apply to regions protected by `skip`.

### `replaceContent`

Type `MorphRule` · Default `undefined`

Rebuild the children of matching elements when their content changes.
The wrapper keeps its identity. These removals bypass `beforeRemove`.

### `keepMissing`

Type `MorphRule` · Default `undefined`

Keep matching elements when the response omits them. Give a retained widget a
stable key so Morphin can match it when it returns. An unkeyed widget stays
in place and an incoming widget of the same kind can appear alongside it.

### `keepValue`

Type `boolean | ((element: Element) => boolean)` · Default `undefined`

Preserve current field values, checked states and selected options. Pass `true`
for all controls or a predicate for individual fields. An input can keep a
user's draft while its `value` attribute receives a new default from the server.

### `keepFocus`

Type `boolean` · Default `true`

Try to restore focus and text selection after the update. If the focused
element was replaced, Morphin can focus a replacement with the same ID.
Use `keepValue` separately to preserve user input.

## Hooks and diagnostics

Hooks run synchronously. Return `false` to cancel an operation. Throwing stops
the update and leaves earlier changes in place.

### `beforeAdd`

Type `(incoming: Node, parent: Node) => boolean | void` · Default `undefined`

Runs before inserting a new node, including text and comments. An intact
subtree triggers one call for its root. Moving an existing node skips this hook.
Returning `false` for a replacement root keeps the original root in place.

### `beforeUpdate`

Type `(current: Element, incoming: Element) => boolean | void` · Default `undefined`

Runs before updating a matched element, parents first. Unchanged subtrees may
skip this hook. Returning `false` still allows keyed descendants to move elsewhere.
Use `skip` to isolate the entire subtree.

### `beforeRemove`

Type `(current: Node) => boolean | void` · Default `undefined`

Runs before directly removing an unmatched node. Descendants removed with an
ancestor and removals requested by `replaceContent` bypass this hook.

### `onWarning`

Type `(warning: MorphWarning) => void` · Default `console.warn`

Handles duplicate keys. The warning contains the code `'duplicate-key'`,
a message and the conflicting keys in `warning.details.keys`.

## Credits

Morphin was created by [Simon André](https://github.com/smnandre) and is part of [Symfony UX](https://ux.symfony.com).

## Resources

- [Source code](https://github.com/symfony/ux)
- [Report an issue](https://github.com/symfony/ux/issues)

## License

Morphin is released under the [MIT license](LICENSE).
