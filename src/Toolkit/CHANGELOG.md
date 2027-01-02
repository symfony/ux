# CHANGELOG

## 3.10.0

- [Common] Add the `theme-switcher` recipe
- [Shadcn] Fix a field inside a menu or a popover opened from an `InputGroup:Addon` showing the `input-group` as focused, invalid or disabled, and a click inside that popup moving the focus to the input of the group
- [Flowbite v5] Align the focus ring of the form controls with Flowbite: `Input`, `Select`, `Textarea`, `FileInput`, `Checkbox`, `Radio`, `Toggle`, `FloatingLabel` and `NumberInput` now show a 4px `brand-medium` ring (an underline shadow for the filled and standard `FloatingLabel`)
- [Flowbite v4][Flowbite v5] Fix `modal` closing on a click in its padding, or when a text selection ends on its backdrop
- [Flowbite v4][Flowbite v5] Fix `modal` staying hidden from assistive technologies when it opens without a trigger, and its trigger staying expanded when something else closes it
- Fix `ux:install` asking to overwrite a file without showing the diff when the global Git configuration has an `includeIf "gitdir:..."` section
- [Flowbite v4][Flowbite v5] Fix `tabs` submitting the form they are in
- [Flowbite v5] Fix `drawer` letting the keyboard focus in while it is closed
- [Flowbite v5] Fix `sidebar` being hidden from assistive technologies on large screens, and letting the keyboard focus in while it is closed on small ones
- [Shadcn][Flowbite v4][Flowbite v5] Fix `Avatar` showing the fallback next to the image when the image loads before the fallback is parsed
- [Shadcn] Make `tabs` a single tab stop, and select its tabs with the arrow, `Home` and `End` keys
- [Shadcn] Fix `tabs` submitting the form they are in
- Fix the kit linter reporting the hidden directories, `node_modules/` and `vendor/` of a kit as recipes without a `manifest.json`
- [Shadcn] Fix `Sidebar` failing to initialize when its persistence cookie contains a malformed percent-encoded value
- [Shadcn] Fix `questionnaire` moving to the next question, or submitting the form, on the `Enter` that confirms an IME conversion
- [Shadcn] Fix `combobox` selecting the highlighted item on the `Enter` that confirms an IME conversion, and closing on the `Escape` that cancels it

## 3.9.1

- Refuse to install a recipe when a symbolic link would lead one of its files out of the destination directory, before writing any file (security fix).
- Refuse to install files of a kit or recipe in a `.git` directory, and run the diff of `ux:install` outside of any Git repository.

## 3.9.0

- [daisyUI v5] Add the `daisyui-5` kit, with the `button` recipe
- [daisyUI v5] Add the `alert` recipe
- [daisyUI v5] Add the `badge` recipe
- [daisyUI v5] Add the `card` recipe
- [daisyUI v5] Add the `checkbox` recipe
- [daisyUI v5] Add the `dropdown` recipe
- [daisyUI v5] Add the `input` recipe
- [daisyUI v5] Add the `modal` recipe
- [daisyUI v5] Add the `select` recipe
- [daisyUI v5] Add the `tabs` recipe
- [daisyUI v5] Add the `textarea` recipe
- [daisyUI v5] Add the `toggle` recipe
- [daisyUI v5] Add the `radio` recipe
- [daisyUI v5] Add the `range` recipe
- [daisyUI v5] Add the `file-input` recipe
- [daisyUI v5] Add the `fieldset` recipe
- [daisyUI v5] Add the `label` recipe
- [daisyUI v5] Add the `loading` recipe
- [daisyUI v5] Add the `skeleton` recipe
- [daisyUI v5] Add the `progress` recipe
- [daisyUI v5] Add the `radial-progress` recipe
- [daisyUI v5] Add the `status` recipe
- [daisyUI v5] Add the `avatar` recipe
- [daisyUI v5] Add the `breadcrumbs` recipe
- [daisyUI v5] Add the `divider` recipe
- [daisyUI v5] Add the `kbd` recipe
- [daisyUI v5] Add the `link` recipe
- [daisyUI v5] Add the `steps` recipe
- [daisyUI v5] Add the `timeline` recipe
- [daisyUI v5] Add the `chat` recipe
- [daisyUI v5] Add the `diff` recipe
- [daisyUI v5] Add the `stat` recipe
- [daisyUI v5] Add the `stack` recipe
- [daisyUI v5] Add the `mask` recipe
- [daisyUI v5] Add the `indicator` recipe
- [daisyUI v5] Add the `join` recipe
- [daisyUI v5] Add the `list` recipe
- [daisyUI v5] Add the `table` recipe
- [daisyUI v5] Add the `hero` recipe
- [daisyUI v5] Add the `footer` recipe
- [daisyUI v5] Add the `collapse` recipe
- [daisyUI v5] Add the `accordion` recipe
- [daisyUI v5] Add the `swap` recipe
- [daisyUI v5] Add the `toast` recipe
- [daisyUI v5] Add the `rating` recipe
- [daisyUI v5] Add the `tooltip` recipe
- [daisyUI v5] Add the `filter` recipe
- [daisyUI v5] Add the `carousel` recipe
- [daisyUI v5] Add the `countdown` recipe
- [daisyUI v5] Add the `otp` recipe
- [daisyUI v5] Add the `menu` recipe
- [daisyUI v5] Add the `megamenu` recipe
- [daisyUI v5] Add the `fab` recipe
- [daisyUI v5] Add the `navbar` recipe
- [daisyUI v5] Add the `dock` recipe
- [daisyUI v5] Add the `drawer` recipe
- [Shadcn] Add the `Popover:Header`, `Popover:Title` and `Popover:Description` components
- [Shadcn] Add the `inset` prop to `Menubar:Item`, to align it with the checkbox and radio items
- [Shadcn] Add the `Invalid` example to `checkbox`, `Spacing` and `Edge to Edge` to `card`, `Radio` and `Responsive Layout` to `field`, `Dropdown` to `item` and `Actions` to `table`
- [Shadcn] Show the focus ring on the `Field:Label` used as a choice card when the control it contains has keyboard focus, and no longer draw a second ring on that `checkbox`, `radio-group` item or `switch`
- [Shadcn] Keep the primary border of a checked `checkbox` marked as invalid
- [Shadcn] Fix every `progress` bar being drawn full when a strict CSP blocks inline styles
- [Flowbite v4] Add the `dark`, `purple`, `indigo` and `teal` variants to `indicator`
- [Flowbite v4] Use the border color of the active tab on hover in the `line` variant of `tabs`
- [Flowbite v4] Fix the vertical `button-group` shifting its buttons sideways and doubling the border between them
- [Flowbite v4] Fix the `pagination` arrows pointing the wrong way in right-to-left, and the current page losing its color on hover
- [Flowbite v4] Install Flowbite v4 in the installation commands, which have installed Flowbite v5 since its release
- [Flowbite v5] Add the `flowbite-5` kit, with the 22 recipes of the `flowbite-4` kit and 35 new ones: `accordion`, `banner`, `bottom-navigation`, `breadcrumb`, `carousel`, `chat-bubble`, `clipboard`, `collapse`, `datepicker`, `device-mockup`, `drawer`, `file-input`, `floating-label`, `footer`, `gallery`, `jumbotron`, `list-group`, `mega-menu`, `navbar`, `number-input`, `phone-input`, `popover`, `progress`, `qr-code`, `range`, `rating`, `search-input`, `sidebar`, `speed-dial`, `stepper`, `timeline`, `timepicker`, `toast`, `tooltip` and `video`
- [Bootstrap] Require Bootstrap 5.3.9, and add the `xxl` size to `modal`
- [Bootstrap] Add the `Nested collapse` example to `collapse`
- [Bootstrap] Render the current page as a link in the `Sizing` example of `pagination`, and remove the label overflowing its bar from the `Labels` example of `progress`, which was hard to read
- [Bootstrap] Use the `data-bs-theme="dark"` color mode instead of the deprecated dark variant classes in the `Dark dropdowns` example of `dropdown` and the `Dark offcanvas` example of `navbar`
- [Common] Make the `sortable` controller refuse an update URL of another origin, instead of sending it the CSRF token
- [Common] Add `password-strength` recipe
- Allow a kit to ship kit-global files, like the fonts it needs, with a `copy-files` entry in its `manifest.json`: `ux:install` installs them with every recipe of the kit
- Add version constraints to the `importmap` dependencies of a kit or a recipe, e.g. `flowbite@^4`
- Fix the utilities of a prebuilt stylesheet, like `flowbite/dist/flowbite.min.css`, overriding the ones of the kit in its preview
- Add the `ux_toolkit.preview.importmap_aliases` option, to preview a kit with another version of a package than the application requires, like Flowbite 4 next to Flowbite 5
- Refuse control characters in the paths and recipe names of a kit, and print them literally in `ux:install` and `ux:toolkit:debug-kit`

## 3.8.1

- [Shadcn] Fix the content of `dropdown-menu`, `popover`, `date-picker`, `select`, `combobox`, `menubar`, `hover-card` and `navigation-menu` misplaced in the top layer: ignoring its alignment in Firefox, and leaving its trigger on scroll in Chrome

## 3.8.0

- [Shadcn] Use the native invoker commands (`command` and `commandfor`) and the native `<dialog>` centering in `alert-dialog`
- [Shadcn] Use the native invoker commands (`command` and `commandfor`), `closedby="any"` and the native `<dialog>` centering in `dialog`
- [Shadcn] Use the native invoker commands (`command` and `commandfor`) and `closedby="any"` in `sheet`
- [Shadcn] Use the native invoker commands (`command` and `commandfor`) and `closedby="any"` in `drawer`
- [Shadcn] Render the closed panels of `accordion` with `hidden="until-found"`, so find-in-page and fragment links open them where supported
- [Shadcn] Fix `tooltip` staying behind the modal `dialog` that contains its trigger: it now opens in the top layer, with the Popover API
- [Shadcn] Show the `popover` and `date-picker` content in the top layer with anchor positioning where supported, so an ancestor hiding its overflow no longer clips it
- [Shadcn] Show the `hover-card` content in the top layer with anchor positioning where supported, so an ancestor hiding its overflow no longer clips it, and close it on `Escape`
- [Shadcn] Show the `dropdown-menu` content and its submenus in the top layer with anchor positioning where supported, so no ancestor clips them
- [Shadcn] Add a `--dropdown-menu-trigger-width` variable to `DropdownMenu:Content`, to use instead of `w-full`
- [Shadcn] Show the `select` popup in the top layer with anchor positioning where supported, so no ancestor clips it
- [Shadcn] Show the `combobox` list in the top layer with anchor positioning where supported, so no ancestor clips it
- [Shadcn] Show the `menubar` menus and their submenus in the top layer with anchor positioning where supported, so no ancestor clips them
- [Shadcn] Fix `menubar` menus wrapping their items to the width of their trigger
- [Shadcn] Place `tooltip` with anchor positioning where supported, so it follows its trigger on scroll and resize
- [Shadcn] Fix the `tooltip` arrow style being blocked by a strict CSP
- [Shadcn] Show the `navigation-menu` panels in the top layer with anchor positioning where supported, so no ancestor clips them
- [Shadcn] Fix `navigation-menu` ignoring `Escape`, closing on a click inside a panel, and not opening after a Turbo cache restore

## 3.7.1

- Fix `ux:install` not prefixing `data-controller` and `data-action` values written as a Twig expression (array, ternary, concatenation) when `controllers.subdirectory` is set, which left the `questionnaire` recipe inert, broke the scroll buttons of `message-scroller`, and broke keyboard navigation, closing on Escape or on outside click, and date selection in the `calendar`, `combobox`, `date-picker` and `popover` recipes
- [Shadcn] Fix `calendar` and `message-scroller` controllers hardcoding their Stimulus identifier in `dataset` accesses, which duplicated hidden inputs in `multiple` calendars and left `message-scroller` without its current anchor link and with ever-growing spacers when installed in a subdirectory
- [Shadcn] Fix installing the `sidebar-12` or `sidebar-15` block silently replacing the `<twig:DatePicker>` component of the `date-picker` recipe, or the other way around

## 3.7.0

- [Shadcn] Add `message-scroller` recipe
- [Shadcn] Fix the empty toast list of `sonner` catching clicks when a Content Security Policy blocks inline styles
- [Shadcn] Fix the rich color toasts of `sonner` being see-through in dark mode
- [Shadcn] Add `trace` recipe
- [Shadcn] Add `code-block` recipe
- [Shadcn] Add an `as` prop to `Sidebar:GroupLabel`, to render it as the button that toggles a collapsible group
- [Shadcn] Add the `login-03` to `login-05`, `signup-01` to `signup-05` and `sidebar-01` to `sidebar-16` blocks
- [Shadcn] Align the `login-01` and `login-02` blocks with the upstream Shadcn Nova reference
- [Shadcn] Fix the content of `sidebar` not scrolling when it is taller than the sidebar, which left its last entries out of reach
- [Shadcn] Fix `dropdown-menu` ignoring `align` when it opens on the left or the right of its trigger, which always centered the menu
- Add the `components` and `controllers` options (`dir`, `subdirectory`) to choose where `ux:install` writes recipe files
- Add the `%COMPONENTS_DIR%` and `%CONTROLLERS_DIR%` placeholders in recipe `copy-files` destinations
- [Common] Add `sortable` recipe
- [Common] Add `password-visibility` recipe
- The Toolkit is no longer experimental, and follows the Symfony Backward Compatibility promise

## 3.6.0

- [Shadcn] Declare the `shadcn` and `tw-animate-css` packages as dependencies of the kit, so `ux:install` suggests installing them
- [Flowbite v4] Declare the `flowbite/dist/flowbite.min.css` stylesheet as a dependency of the kit, so `ux:install` suggests installing it
- [Flowbite v4] Install the Stimulus controller of the `alert` recipe, which its `Alert` component needs to be dismissed
- [Flowbite v4] Fix `modal` rendering `aria-labelledby` on a roleless wrapper instead of the `<dialog>`, leaving it without an accessible name
- [Flowbite v4] Fix an open `modal` no longer being modal, and a closed one opening again, once its element was moved in the DOM
- [Flowbite v4] Fix the inactive triggers of `tabs` being unreadable in dark mode
- [Shadcn] Fix the arrow keys of `accordion` getting stuck before a disabled item
- [Shadcn] Fix `alert-dialog` opening on page load
- [Shadcn] Fix an open `alert-dialog` no longer being modal once its element was moved in the DOM
- [Shadcn] Fix `Avatar:Image` ignoring its `alt` attribute
- [Shadcn] Fix a closed `drawer` staying reachable with the keyboard and exposed to screen readers
- [Shadcn] Fix `tooltip` overflowing the viewport, and leaving an empty gap after the longest line of a wrapped text
- [Shadcn] Align the text of `tooltip` toward its trigger: centered above or below it, toward it on the left or right
- [Shadcn] Fix `tooltip` never opening again once its element was moved in the DOM, e.g. by a table redrawing its rows
- [Shadcn] Fix the checked radio item of `dropdown-menu` showing a ring instead of a check mark
- [Shadcn] Fix `dropdown-menu` submenus wrapping their labels
- [Shadcn] Fix `date-picker` focusing "Previous month" instead of a day when it opens
- [Shadcn] Fix the checked radio item of `menubar` showing a ring instead of a check mark
- [Shadcn] Fix `menubar` submenus wrapping long labels
- [Shadcn] Fix invisible keyboard focus on `Menubar:CheckboxItem` and `Menubar:RadioItem`
- [Shadcn] Fix the `aria-expanded` of the `dialog` trigger getting out of sync on close and on a second opening
- [Shadcn] Fix an open `dialog`, `drawer` or `sheet` no longer being modal once its element was moved in the DOM
- [Shadcn] Fix Tab skipping the panels of `navigation-menu`
- [Shadcn] Fix `navigation-menu` never opening again once its element was moved in the DOM
- [Shadcn] Fix the `resizable` handle missing its `aria-orientation` and `aria-valuenow`
- [Shadcn] Fix the arrow keys of `resizable` moving its handle twice as far once its element was moved in the DOM
- [Shadcn] Fix a closed `sheet` staying reachable with the keyboard and exposed to screen readers
- [Shadcn] Fix a disabled `slider` still reacting to the keyboard
- [Shadcn] Fix `slider` losing the focus after a click on its track
- [Shadcn] Fix the close button and the action of a `sonner` toast ignoring mouse clicks
- [Shadcn] Fix `sonner` replacing a toast still on screen with the next one, once its element was moved in the DOM
- [Shadcn] Fix the bookmark icon of the `toggle` examples not filling when pressed
- [Shadcn] Fix the tooltip of the disabled button example of `tooltip` never opening
- [Shadcn] Fix the freeform answer of `questionnaire` no longer being submitted once its element was moved in the DOM
- [Shadcn] Rewrite `combobox` to match the upstream Shadcn UI component, as `Combobox:*` sub-components with multiple selection
- [Shadcn] Focus the input of `input-group` when one of its addons is clicked, through a new `input-group` Stimulus controller
- [Shadcn] Fix `InputGroup:Button` stacking the `Button` size classes on top of its own
- [Shadcn] Fix a `data-slot` passed to `Button`, `Input`, `Label`, and other components being ignored, leaving `input-group` without its focus ring
- [Shadcn] Fix `breadcrumb`, `calendar`, `carousel`, `input-otp`, `navigation-menu`, `pagination`, `questionnaire` and `sidebar` ignoring a caller's `aria-label`, keeping the hard-coded English default
- [Shadcn] Rewrite `select` to match the upstream Shadcn Select, as `Select:*` sub-components; use `native-select` for a native `<select>`
- Show a diff before `ux:install` asks to overwrite an existing file, and skip the question when the file already matches the recipe
- Fix installing a recipe from a GitHub kit pinned to a tag prefixed with `v`, e.g. `--kit=github.com/user/repo:v1.0.0`
- [Shadcn] Add `toast` recipe
- [Shadcn] Add `context-menu` recipe
- [Shadcn] Rename the `sonner` recipe's `Toast` component to `Sonner:Toast`, freeing the `Toast` component name for the new `toast` recipe
- [Shadcn] Fix the `top` and `bottom` sides of `sheet` being only as wide as their content instead of the viewport
- [Shadcn] Fix `dialog`, `sheet` and `drawer` closing without their exit transition outside Chromium
- [Shadcn] Align the kit with the upstream Shadcn Nova reference, and add a `destructive` variant to `DropdownMenu:Item` and `Menubar:Item`
- [Shadcn] Add `command` recipe

## 3.5.0

- Add support for blocks: ready-to-use page sections built from a kit's components, installed and previewed as a unit
- [Shadcn] Add the `login-01` and `login-02` login blocks
- [Shadcn] Add `attachment` recipe
- [Shadcn] Add `bubble` recipe
- [Shadcn] Add `calendar` recipe
- [Shadcn] Add `carousel` recipe
- [Shadcn] Add `date-picker` recipe
- [Shadcn] Add `drawer` recipe
- [Shadcn] Add `dropdown-menu` recipe
- [Shadcn] Add `form` recipe
- [Shadcn] Add `input-otp` recipe
- [Shadcn] Add `marker` recipe
- [Shadcn] Add `menubar` recipe
- [Shadcn] Add `message` recipe
- [Shadcn] Add `native-select` recipe
- [Shadcn] Add `navigation-menu` recipe
- [Shadcn] Add `popover` recipe
- [Shadcn] Add `questionnaire` recipe
- [Shadcn] Add `scroll-area` recipe
- [Shadcn] Add `sheet` recipe
- [Shadcn] Add `sidebar` recipe
- [Shadcn] Add `slider` recipe
- [Shadcn] Document the accessibility surface of every recipe in an `## Accessibility` section of its `README.md`
- [Flowbite v4] Rename the `modal` Stimulus controller to `flowbite-modal`, so its `data-modal-target` attributes no longer collide with the attribute of the same name in Flowbite's own JavaScript
- [Shadcn][Flowbite] Merge component classes with `attributes.defaults({ class: '...'|tailwind_classes })` instead of `tailwind_merge` (consumer classes now override component variants)
- [Shadcn] Focus the first form field (or the `[autofocus]` element) when a `dialog` opens
- [Shadcn] Fix `alert-dialog`, `dialog`, `drawer` and `sheet` rendering `aria-labelledby`/`aria-describedby` on a roleless wrapper instead of the `<dialog>` element, leaving the modal without an accessible name
- [Shadcn] Fix right-to-left layouts by replacing physical spacing, alignment and border utilities with their logical counterparts, and drop the redundant `ltr:`/`rtl:` pairs that resolved to the same rule
- [Shadcn] Fix `button` rendering `type="button"` when `as` is not `button`
- [Shadcn] Fix `dialog` opening on initial render when `open` is `false`
- [Shadcn] Fix Field/Label, InputGroup and Pagination silently dropping their own base classes when forwarding to a child component (their checked/disabled/nested/dark styles now apply)
- [Shadcn] Remove `typography` recipe
- Remove the now-obsolete `ClassMergeSpacingChecker` linter
- Add support for Twig 4
- Document component props and blocks with the Twig 3.29 comment syntax: a `## <type> <description>` comment above each prop inside `{% props %}`, and a `{##- <description> -#}` doc comment above each block, replacing the `{# @prop #}` and `{# @block #}` docblocks

## 3.4.0

- [Bootstrap] Add the Bootstrap kit
- [Common] Add the `common` kit, with design-system agnostic `clipboard`, `closeable`, `logout-link`, `post-link` and `tooltip` recipes
- Add new linter checker `ClassMergeSpacingChecker` that checks for invalid `'<literal>' ~ attributes.render(...)` pattern
- Add new linter checker `AttributesDefaultsChecker` that forbids `data-slot` (and, in Tailwind kits, ARIA, Stimulus value `data-*-value` and state `data-*` attributes) inside `attributes.defaults()`
- [Shadcn][Flowbite] Normalize `attributes.defaults()` usage: render `data-slot`, state `data-*` and ARIA attributes directly, and keep only `data-controller`/`data-action` (plus overridable HTML defaults) in `attributes.defaults()`
- Add per-recipe `README.md` documentation
- Document Stimulus controllers in the recipe API reference from their `@value`/`@target`/`@css-class`/`@outlet`/`@action` docblocks, and lint those docblocks with the new `StimulusControllerDocChecker`
- Add `RecipeDocRenderer` that renders recipes docs as HTML or Markdown, to ease wiring official kits into ux.symfony.com and, in the future, previewing community kits
- Add optional `color` and `icon` fields to the kit manifest
- Include kit-global dependencies when installing a recipe

## 3.3.0

- Lint component docblocks: check the `{# @prop #}` and `{# @block #}` format and their consistency with the `{% props %}` declaration and the rendered blocks
- [Shadcn] Add `combobox` recipe
- [Shadcn] Add `sonner` recipe
- [Shadcn] Dismiss the `tooltip` on scroll and resize, and stop it from intercepting pointer events while hidden

## 3.2.0

- Add lint kit command `bin/ux-toolkit-kit-lint` to check for issues in local kits
- Allow declaring kit-global dependencies in a kit manifest
- Harden recipe installer against path traversal (security fix).
- Fix dependencies in several Shadcn recipe manifests
- Fix dependencies in several Flowbite v4 recipe manifests
- Fix position and remove phantom text node in the Shadcn `tooltip` recipe

## 3.1

- [Flowbite] Add `avatar` recipe
- [Flowbite] Add `dropdown` recipe
- [Shadcn] Add `hover-card` recipe
- [Shadcn] Add `resizable` recipe
- [Shadcn] Rework `accordion` recipe to use `provide()`/`inject()`
- [Shadcn] Rework `alert-dialog` recipe to use `provide()`/`inject()`
- [Shadcn] Rework `collapsible` recipe to use `provide()`/`inject()`
- [Shadcn] Rework `dialog` recipe to use `provide()`/`inject()`
- [Shadcn] Rework `tabs` recipe to use `provide()`/`inject()`
- [Shadcn] Rework `toggle-group` recipe to use `provide()`/`inject()`
- [Shadcn] Rework `tooltip` recipe to use `provide()`/`inject()`
- [Shadcn] Align `accordion` with shadcn reference
- [Shadcn] Align `alert` with shadcn reference
- [Shadcn] Align `alert-dialog` with shadcn reference
- [Shadcn] Align `aspect-ratio` with shadcn reference
- [Shadcn] Align `avatar` with shadcn reference
- [Shadcn] Align `badge` with shadcn reference
- [Shadcn] Align `button` with shadcn reference
- [Shadcn] Align `button-group` with shadcn reference
- [Shadcn] Align `breadcrumb` with shadcn reference
- [Shadcn] Align `card` with shadcn reference
- [Shadcn] Align `checkbox` with shadcn reference
- [Shadcn] Align `collapsible` with shadcn reference
- [Shadcn] Align `dialog` with shadcn reference
- [Shadcn] Align `empty` with shadcn reference
- [Shadcn] Align `field` with shadcn reference
- [Shadcn] Align `hover-card` with shadcn reference
- [Shadcn] Align `input` with shadcn reference
- [Shadcn] Align `input-group` with shadcn reference
- [Shadcn] Align `item` with shadcn reference
- [Shadcn] Align `kbd` with shadcn reference
- [Shadcn] Align `label` with shadcn reference
- [Shadcn] Align `pagination` with shadcn reference
- [Shadcn] Align `progress` with shadcn reference
- [Shadcn] Align `radio-group` with shadcn reference
- [Shadcn] Align `separator` with shadcn reference
- [Shadcn] Align `skeleton` with shadcn reference
- [Shadcn] Align `spinner` with shadcn reference
- [Shadcn] Align `switch` with shadcn reference
- [Shadcn] Align `table` with shadcn reference
- [Shadcn] Align `tabs` with shadcn reference
- [Shadcn] Align `textarea` with shadcn reference
- [Shadcn] Align `toggle` with shadcn reference
- [Shadcn] Align `toggle-group` with shadcn reference
- [Shadcn] Align `tooltip` with shadcn reference

## 3.0.0

- Minimum required Symfony version is now 7.4
- Minimum required PHP version is now 8.4
- [Shadcn] Add `radio-group` recipe
- [Shadcn] Add `collapsible` recipe
- [Shadcn] Add `typography` recipe
- [Shadcn] Add `toggle-group` recipe

## 2.36.4

- Reject glob characters in the sources of the `copy-files` of a recipe manifest.
- Validate the version constraints and the Importmap package names of recipe dependencies, and shell-quote the suggested install commands.

## 2.36.1

- Harden recipe installer against path traversal (security fix).

## 2.35

- [Flowbite] Add Flowbite v4 kit
- [Shadcn] Add `toggle` recipe
- [Shadcn] Use `html_attr_type` filter from `twig/html-extra:^3.24` for composable trigger attributes
- [Shadcn] Rename `trigger_attrs` to `alert_dialog_trigger_attrs` in `AlertDialog:Trigger`
- [Shadcn] Rename `trigger_attrs` to `dialog_trigger_attrs` in `Dialog:Trigger`
- [Shadcn] Rename `close_attrs` to `dialog_close_attrs` in `Dialog:Close`
- [Shadcn] Rename `trigger_attrs` to `tooltip_trigger_attrs` in `Tooltip:Trigger`
- Allow Symfony UX 3.x packages

## 2.33.0

- [Shadcn] Add `accordion` recipe
- [Shadcn] Add `tabs` recipe
- [Shadcn] Add `tooltip` recipe
- [Shadcn] Rework templates of `alert` recipe
- [Shadcn] Rework templates of `avatar` recipe
- [Shadcn] Rework templates of `badge` recipe
- [Shadcn] Rework templates of `button` recipe
- [Shadcn] Rework templates of `card` recipe
- [Shadcn] Rework templates of `input-group` recipe
- [Shadcn] Rework templates of `table` recipe
- [Shadcn] Rework templates of `textarea` recipe
- [Shadcn] Add `Avatar:Badge` component
- [Shadcn] Add `Avatar:Fallback` component
- [Shadcn] Add `Avatar:Group` component
- [Shadcn] Add `Avatar:GroupCount` component
- [Shadcn] Add `Alert:Action` component
- [Shadcn] Remove `Avatar:Text` component

## 2.29.0

- Add Symfony 8 support

## 2.25

- Package added
