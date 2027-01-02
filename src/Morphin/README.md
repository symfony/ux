# Symfony UX Morphin

**EXPERIMENTAL** This component is currently experimental and is likely to change,
possibly significantly, before its first stable release.

Symfony UX Morphin is a standalone JavaScript component that updates an existing
DOM tree from HTML or DOM nodes. It preserves the identity of keyed elements
when they move and can keep form values while updating the rest of the page.

## Usage

Give each task a stable ID so Morphin can recognize it when the order changes.

```html
<ul id="tasks">
    <li id="draft">Write a draft</li>
    <li id="review">Review the draft</li>
</ul>
```

```js
import { morph } from '@symfony/ux-morphin';

const tasks = document.querySelector('#tasks');

morph(tasks, '<li id="review">Review the draft</li><li id="draft">Draft complete</li>', {
    contentOnly: true,
});
```

Morphin moves the review task to the top and updates the draft's text.
Both list items keep their DOM identity. With `contentOnly: true`, the
`<ul>` and its attributes stay intact.

## Credits

Morphin was created by [Simon André](https://github.com/smnandre).

## Resources

- [Installation, usage and API reference](assets/README.md)
- [Report issues](https://github.com/symfony/ux/issues) and
  [send Pull Requests](https://github.com/symfony/ux/pulls)
  in the [main Symfony UX repository](https://github.com/symfony/ux)

## License

Morphin is released under the MIT license.
