# CHANGELOG

## 3.10.0

- Add component, a fork of Stimulus at hotwired/stimulus@cec6eec18dd63f178f9e2e76242d290cbb118093
- Add `TypedController()` and `typedValue()`, to type the members of a controller from a definition object
- Add `WatchedController()`, with `watchValue()`, `watchTarget()` and `watchOutlet()`
- Add the `stimulus_*()` Twig functions and filters, the `StimulusHelper` service, the `ux_synapse` configuration and the AssetMapper loader, to use Synapse without StimulusBundle
- Replace `symfony/stimulus-bundle` and keep its class names, service ids and `stimulus` configuration key working

### Changes since Stimulus 3.2.2

The fork starts from the `main` branch of Stimulus, which has had no release since 3.2.2. Compared to `@hotwired/stimulus` 3.2.2:

- The package ships one ES module, `dist/synapse.js`. The UMD build, the legacy `stimulus` package and its `stimulus/webpack-helpers` module are not part of the fork.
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
- Add the `actionHandlerMissing(methodName, event)` controller callback, called when an action names a method the controller does not define
- Add the `elementChanged(mutations)` and `[name]TargetChanged(mutations)` controller callbacks, called with the `MutationRecord`s of the controller element or of its targets
- An action, a lifecycle callback or a value, target or outlet callback that returns a rejected promise reports the error through `Application#handleError`
- An exception thrown by a value, target or outlet callback is reported through `Application#handleError` and no longer stops the rest of the controller lifecycle
- Value, target and outlet attributes are found when the controller identifier contains uppercase letters
- An outlet read in `initialize()` or `connect()` connects once, and disconnects when its element is removed before the outlet is observed
- An outlet whose identifier is not a valid CSS identifier, like `3d-viewer`, no longer throws
- The nesting rule of actions applies to elements from another window and to forms with a control named `nodeType`
- An event that a controller dispatches while it connects reaches the actions of its ancestors
- A letter key filter, like `keydown.k`, also matches its physical key on a non-Latin keyboard layout
- In debug mode, log the identifiers of controllers that are not registered and the controllers that `getControllerForElementAndIdentifier()` does not find
- Error and warning messages name Synapse instead of Stimulus
