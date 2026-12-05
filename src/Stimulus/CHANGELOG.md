# CHANGELOG

## 3.9.0

- Add component, a fork of Stimulus at hotwired/stimulus@b8882b698f0a0ec967903907156d1159048fe53a
- Add `TypedController()` and `typedValue()`, to type the members of a controller from a definition object
- Add `WatchedController()`, with `watchValue()`, `watchTarget()` and `watchOutlet()`

### Changes since Stimulus 3.2.2

The fork starts from the `main` branch of Stimulus, which has had no release since 3.2.2. Compared to `@hotwired/stimulus` 3.2.2:

- The package ships one ES module, `dist/stimulus.js`. The UMD build, the legacy `stimulus` package and its `stimulus/webpack-helpers` module are not part of the fork.
- Actions on the same element and event run in the order of the `data-action` attribute, even when some use `:stop`, `:prevent` or `:self`
- An event with a colon in its name, like `dialog:capture`, no longer shares a listener with the `dialog` event listened to with the `:capture` option
- An action with a key filter, like `keydown.enter`, ignores `keydown`, `keyup` and `keypress` events that are not a `KeyboardEvent`. Chrome dispatches such events when the user accepts an autocomplete suggestion.
- Event listeners of an action element are released when the element is removed from the document but its controller stays connected. Before, they stayed in memory as long as the application ran.
- `has[Name]Value` returns `false` for a value declared with only a type, like `{ type: String }`, when its attribute is missing. It always returned `true`.
- Target callbacks (`[name]TargetConnected()` and `[name]TargetDisconnected()`) use the custom `targetAttributeForScope` schema option
- Outlets match controllers when `data-controller` identifiers are separated by any whitespace, like a line break, not only a single space
- A controller element with a form control named `contains` no longer throws `TypeError: this.element.contains is not a function`
- Registering a controller that overrides `context`, `application`, `scope`, `element`, `identifier`, `targets`, `outlets`, `classes` or `data` logs a warning
- Find a controller from its element faster, and update outlets faster, on pages with many controllers
