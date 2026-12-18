# CHANGELOG

## 3.10.0

- Keep only the SVG and `aria-*` attributes in the SVG of icons, and remove other attributes like `x-init` or `hx-get`, but keep the ones passed to `ux_icon()` or set with `icon_attributes`.

## 3.9.1

- Reject icon attribute names that contain characters other than letters, digits, `_`, `:`, `.`, `@` and `-` (security fix).
- Reject icon bodies that contain a NUL byte (security fix).
- Replace the references to entities declared in the DTD of an icon file with their value in attributes, and remove them from text (security fix).
- Remove `data-*` attributes from the SVG of icons, but keep the ones passed to `ux_icon()` or set with `icon_attributes` (security fix).
- Keep only the SVG elements that icons need, and remove other elements like `<noscript>`, `<frame>` or `<base>` (security fix).

## 3.9.0

- Move `symfony/framework-bundle`, `symfony/twig-bundle`, `symfony/dependency-injection` and `symfony/config` to `require-dev`, as they are only needed by `UXIconsBundle`.
  If your app does not require `symfony/framework-bundle` and `symfony/twig-bundle` itself, add them to your `composer.json`

## 3.6.0

- Warm local icons on `cache:warmup`

## 3.5.0

- Add `IconFinderInterface` to register custom icon finders, providing icon names to lock and warm up in addition to the ones found in Twig templates
- Migrate SVG parsing to the PHP 8.4 `Dom\XMLDocument` API, icons rendered from local files now correctly include the `xmlns` attribute.
  It **may break your pipeline** if you assert on `ux_icon()` or `<twig:ux:icon>` output in your tests. Re-generate those assertions and clear your icon cache after upgrading.
- Resolve icon attribute values through twig/html-extra's `html_attr()` logic, so `ux_icon()` and `<twig:ux:icon>` render attributes like any other component: the typed values of `html_attr_type()` and `tailwind_classes` are now accepted, `null` omits an attribute, `aria-*` booleans render `"true"`/`"false"`, and a boolean `true` renders `name=""` (`data-*` renders `"true"`).
  It **may change your markup** if you assert on the `<svg>` tag's attributes: `null`, boolean and `aria-*` values no longer render the way they used to. Update those assertions after upgrading.
- Fix an omitted `aria-label`, `aria-labelledby` or `title` attribute suppressing the automatic `aria-hidden="true"`, which left the icon without any textual alternative.
- Add support for Twig 4

## 3.4.0

- Add `iconify.auto_lock` option to persist "on demand" icons to the local icon directory as they are rendered

## 3.2.0

- Sanitize rendered SVG icons (Iconify bodies and local files) to prevent XSS. See section 2.36.1 below for details

## 3.0.0

- Minimum required Symfony version is now 7.4
- Minimum required PHP version is now 8.4

## 2.36.1

- Sanitize rendered SVG icons (Iconify bodies and local files) to prevent XSS.
  Removed from icon output:
    - Elements: `<script>`, `<foreignObject>`, `<iframe>`, `<object>`, `<embed>`, `<handler>`
    - SMIL animation elements (`<animate>`, `<set>`, `<animateTransform>`, `<animateMotion>`) when they target an `on*`, `href` or `xlink:href` attribute
    - CDATA sections and processing instructions (otherwise re-serialized as raw HTML)
    - Event-handler attributes (`on*`, e.g. `onload`, `onclick`) on every element
    - `href` / `xlink:href` values with a non-allowlisted scheme such as `javascript:`, `vbscript:`, `data:text/html` or `data:image/svg+xml` (allowed: `http(s)`, `mailto`, `tel`, `data:image/*` raster, fragments and relative URLs)

    `<style>` elements are kept (so light/dark-mode theming keeps working), with their event-handler attributes stripped and `</style>` breakouts dropped.

    Clear your icon cache after upgrading so already-cached icons are re-sanitized.

## 2.35

- Allow Symfony UX 3.x packages

## 2.33

- Add support for suffixes

## 2.30

- Ensure compatibility with PHP 8.5

## 2.29.0

- Add Symfony 8 support

## 2.25.0

- Improve DX when `symfony/http-client` is not installed.

## 2.24.0

- Add `xmlns` attribute to icons downloaded with Iconify, to correctly render icons browser as an external file, in SVG editors, and in files explorers or text editors previews.
  It **may breaks your pipeline** if you assert on `ux_icon()` or `<twig:ux:icon>` output in your tests, and forgot [to lock your icons](https://symfony.com/bundles/ux-icons/current/index.html#locking-on-demand-icons).
  We recommend you to **lock** your icons **before** upgrading to UX Icons 2.24. We also suggest you to to **force-lock** your icons **after** upgrading to UX Icons 2.24, to add the attribute `xmlns` to your icons already downloaded from Iconify.

## 2.20.0

- Add `aliases` configuration option to define icon alternative names.
- Add support for `int` and `float` attribute values in `<twig:ux:icon />`.
- Add support for Icon sets, configurable with `icon_sets` option.

## 2.19.0

- Add `ignore_not_found` option to silence error during rendering if the
  icon is not found.

## 2.17.0

- Add component
