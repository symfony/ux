# Threat model

This file steers the [OSS Scanner](https://github.com/anthropics/oss-scanner). Vulnerabilities found by other means are reported as the [security policy](https://symfony.com/security) describes, to security@symfony.com.

## What this project does

`symfony/ux` is the monorepo of Symfony UX: Symfony bundles that add front-end features to Symfony applications. Each package lives in `src/<Package>`, with its PHP code in `src`, its front-end code in TypeScript in `assets/src` (built into the committed `assets/dist`), and its tests in `tests` and `assets/test`. The bridges of `Image` and `Map` live in `src/<Package>/src/Bridge/<Bridge>`. Each package is split to a read-only repository (`splitsh.json`) and installed on its own: the PHP package from Packagist, the front-end code from npm or from `assets/dist` through AssetMapper.

- Packages that answer HTTP requests: `LiveComponent` (re-renders components and runs their actions), `Autocomplete` (searches entities or choices), `Upload` (receives files in chunks, experimental) and `Native` (Hotwire Native).
- Packages that render HTML from Twig: `TwigComponent`, `Icons`, `StimulusBundle`, `Turbo`, `Image`, `Map`, `Chartjs`, `React`, `Vue`, `CalendarLink`, `Css`, `Notify` and `Pagination`.
- Packages that expose server data to JavaScript at build time: `Translator` and `Router`.
- `Toolkit` installs the Twig components of a kit into an application, from the kits it ships or from a GitHub repository.

The application is the code built on Symfony that renders pages with these packages, and the browser that runs their Stimulus controllers.

## Where untrusted input enters

The attacker is anyone who can send an HTTP request to the application, anyone whose data the application renders with these packages, the source of an SVG icon, and the author of a kit installed from GitHub. Untrusted:

- The requests to the live component route (`ux_live_component`, `/_components/{_live_component}/{_live_action}` by default, or the route set with `#[AsLiveComponent(route: ...)]`): the component and action names, and the `data` field with `props` and their checksum, `updated`, `propsFromParent`, `children` (fingerprints and tags), action `args`, the `actions` of a `_batch` request, uploaded files and the headers. The values hydrate the writable `LiveProp`s: scalars, enums, dates, DTOs, entities by identifier (`DoctrineEntityHydrationExtension`) and form data (`ComponentWithFormTrait`). The props bound to the URL (`url: true`) are read from the query string of the page.
- The requests to the autocomplete route (`ux_autocomplete`, `/{alias}`): `query`, `page`, the excluded values and `extra_options` with its checksum. The JSON results come back to the Stimulus controller, which renders them.
- The requests to the upload routes (`ux_upload_init`, `ux_upload_direct`, `ux_upload_resume`, `ux_upload_handle`, `ux_upload_remove`): file names, sizes, MIME types, chunks and their offsets, upload identifiers, the upload, resume and policy tokens, the CSRF token. The upload tokens come back to the server in form fields (`UploadType`) and live components (`ComponentWithUploadTrait`).
- The page and cursor query parameters of `Pagination` (`CursorCodec`), and the query string it copies into its links (`PaginationUrlGenerator`, `QueryStringPolicy`).
- The values that an application gives to the helpers that escape them: the attributes of components (`ComponentAttributes`, `cva`), `stimulus_controller()`, `stimulus_action()` and `stimulus_target()`, the props of `react_component()`, `vue_component()` and `live_action()`, the data of `render_chart()`, the markers and options of `ux_map()`, the sources and attributes of `ux_image()` and `ux_picture()`, the events of `ux_calendar_link()` (including the generated `.ics` file), the topics of `turbo_stream_from()` and `stream_notifications()`. The Stimulus controllers read these values back from the data attributes.
- The SVG of icons: the files of the icon directory, which often come from third-party icon sets, and the responses of the Iconify API (`IconifyOnDemandRegistry`, `ux:icons:import`, `ux:icons:lock`).
- A kit fetched from GitHub by `GitHubRegistry` (`ux:install --kit=github.com/<user>/<repo>`): its archive, its manifests and its files.

What is trusted:

- The configuration and the code of the application: `config/`, the environment variables, `kernel.secret` (which signs, by default, the props checksum, the autocomplete `extra_options`, the pagination cursors and, through `UriSigner`, the upload tokens), the routes, the security configuration, the templates and anonymous components, the component classes and their `LiveProp`, `LiveAction` and `LiveListener` metadata, the autocompleters and their options, the upload policies.
- What the application marks as safe: `|raw`, `Markup`, `options_as_html: true`.
- The kits shipped in `src/Toolkit/kits`, the Iconify endpoint (`ux_icons.iconify.endpoint`), the translations and the routes that `Translator` and `Router` expose.
- The storage the application owns: database, cache, the upload directories and Flysystem storages, the Mercure hub.
- The operator: console commands, their arguments and their environment. What these commands fetch from the network is not trusted.

## Security properties that must hold

- A live component accepts props only with a valid checksum, compared in constant time and bound to the component name and the slot (`props` or `propsFromParent`), so a payload cannot be replayed on another component or slot. Only writable props and their writable paths change from `updated`, and each value is parsed strictly for its declared type, or rejected.
- A live request is accepted only with the `X-Requested-With` header, which another origin cannot send without a preflight. A component is served only by its configured route, only when it is a live component, and an action runs only when it is a `LiveAction`. The controller attributes of the component, like `#[IsGranted]`, apply to every render and every action, `_batch` requests included. A `_batch` request holds between 1 and 50 actions.
- The tag of a child component taken from a request matches a strict grammar before it reaches the HTML of the response.
- Every Twig function or filter declared `is_safe` escapes, for the declared context, every value that it does not produce itself: `component()`, `live_action()`, `ux_icon()`, `ux_image()`, `ux_picture()`, `ux_map()`, `render_chart()`, `react_component()`, `vue_component()`, `stimulus_*()`, `turbo_stream_from()`, `stream_notifications()`, `css()`. `ComponentAttributes` escapes the names and the values of attributes in every way it renders.
- The SVG that `Icons` renders inline holds no script, event handler, `javascript:` URL, comment, element that makes browsers switch to HTML parsing, or markup that becomes live once a browser parses it as HTML, whatever the source, the namespaces, the prefixes or the case of the names.
- The Stimulus controllers escape the data they render, unless the application opts in to HTML (`options_as_html`). Autocomplete matches the query literally, with `%`, `_` and the escape character escaped, and checks the `security` option of an autocompleter before it fetches results.
- An upload token resolves only to a file of the temporary upload storage, for the uploader, the owner, the tenant and the field it was issued for, and only before it expires. A resume token is bound to the same context. A policy token is signed and expires, and the size and MIME type limits it carries are enforced. A chunk is written only into the storage of its own upload, at a valid offset. Requests that change state carry a valid CSRF token when CSRF protection is enabled.
- A pagination cursor is accepted only with a valid signature, for the order and the context it was issued for. Page numbers, offsets and navigation stay within their limits.
- `Toolkit` reads only files of the kit and writes only under the destination directory, whatever the paths of the manifests and of the archive entries.
- An `.ics` file built by `CalendarLink` holds only the properties and components it builds: a field value cannot add a line.
- Secrets and the values derived from them are compared in constant time.

## Components that matter most

- `LiveComponent`: `LiveComponentSubscriber`, `BatchActionController`, `LiveComponentHydrator` and its checksum, `DoctrineEntityHydrationExtension`, `RequestPropsExtractor`, `ChildComponentPartialRenderer`, `InterceptChildComponentRenderSubscriber`, `LiveUrlSubscriber`, `RequestInitializeSubscriber`, `ComponentWithFormTrait`, `LiveCollectionType`, and the client in `assets/src`.
- `TwigComponent`: `ComponentAttributes`, `ComponentRenderer`, `ComponentFactory`, `ComponentExtension`, `cva`.
- `Icons`: `IconFactory`, `Icon`, `IconRenderer`, `LocalSvgIconRegistry`, `IconifyOnDemandRegistry`, `Iconify`.
- `Autocomplete`: `AutocompleteController`, `AutocompleteResultsExecutor`, `EntitySearchUtil`, the form type extensions, and the Stimulus controller.
- `Upload`, experimental: `UploadController`, `UploadTokenHandler`, `ResumeTokenHandler`, `UploadPolicySigner`, the storages (`LocalStorage`, `FlysystemStorage`), `UploadType`, `ComponentWithUploadTrait`, `FileValidationListener`.
- `Pagination`: `CursorCodec`, `CursorPaginationBuilder`, the Doctrine adapters that build queries from cursor values, `PaginationUrlGenerator`.
- `Toolkit`: `GitHubRegistry`, `RecipeManifest`, `File`, `Installer` and `Assert`.
- The renderers behind the helpers declared `is_safe`: `StimulusAttributes`, the Twig extensions of `Turbo`, `Image`, `Map`, `Chartjs`, `React`, `Vue` and `Notify`, `CssRuntime`, and `IcsBuilder` with the link providers of `CalendarLink`.

Less important but in scope: the image providers of the `Image` bridges, the `Map` bridges, `Turbo` (broadcasts, `TurboStreamResponse`), `Native`, `Translator`, `Router` (which routes it exposes), `Cropperjs` (the crop data of `CropperType`), `Dropzone`. Deprecated code paths are in scope as long as they ship.

## How to exercise it

The image has PHP 8.5 with `gd`, `imagick`, `intl` and `zip`, and Node 22 with pnpm. Each package has its dependencies in its own `vendor`, where the other UX packages it requires link to their directory in the checkout, so a change to one package reaches the tests of the others. The JS dependencies of the workspace are in `node_modules`. Run the tests of one package at a time:

    cd src/LiveComponent && vendor/bin/phpunit --exclude-group network --exclude-group not-root
    cd src/LiveComponent && vendor/bin/phpunit --filter LiveComponentSubscriberTest
    cd src/Autocomplete/assets && pnpm exec vitest --run

- Each package has its PHPUnit tests in `tests`. The functional tests boot the kernel of `tests/Fixtures` and send requests through the test client. `src/LiveComponent/tests/Functional/EventListener/LiveComponentSubscriberTest.php` and `src/Autocomplete/tests/Functional` show it end to end. A reproducer for a request goes there.
- The front-end tests are in `assets/test/unit` and import `assets/src` directly. Run them with `pnpm exec vitest --run` from the `assets` directory of the package: `pnpm run test:unit` installs other versions of the peer dependencies, which needs the network. The browser tests need Playwright browsers and the application of `apps/e2e`, which are not in the image.
- The `network` group needs the Internet, which the scan does not have: its tests call the Iconify API.
- The scan runs as root, and root bypasses file permissions: the `not-root` group holds the tests that expect a permission to be denied.

## How we rate severity

Severity follows the CVSS score computed when the CVE is requested. The vulnerability classes already met, with the shapes ruled out, are in `.agents/skills/symfony-security-review/hardening-families.md`.

- Critical: code execution, or authentication as any user, for an unauthenticated client in a default or documented configuration.
- High: reading or writing files outside the intended directories; accepting props, tokens or cursors with a forged or missing signature; resolving an upload token to a file that the client did not upload.
- Medium: XSS through a helper, a component or an icon that should escape or sanitize; rendering a component or running its actions outside the firewall, the access rules or the controller attributes configured for it; a bypass that needs a non-default but documented configuration.
- Low: a cross-origin request that the CSRF gate lets through; a signed value replayed in a context it was not issued for; lenient parsing of a writable value; a list from the client that fans out into server work without a cap; a search that matches more than the literal query; defense in depth.

For calibration, the published advisories were rated as follows:

- GHSA-p9xj-fpr2-jf2q, the manifest of a kit installed from GitHub read and wrote files outside the project through `..` segments: high.
- GHSA-6v8j-33hc-mv84, `Icons` rendered the SVG of local files and of Iconify responses without removing scripts and event handlers: medium.
- GHSA-5g2h-25jh-cw8r, the icon sanitizer kept scripts nested in SVG `<style>` elements: medium.
- GHSA-jggp-vq9v-563x, the icon sanitizer wrote icons out as HTML, so escaped markup in a `<style>` element became live inside `<svg>`: medium.
- GHSA-f932-3w98-76gr, elements that make browsers switch to HTML parsing, and comments, let markup of an icon become live: medium.
- GHSA-x2m8-8v86-fjvx, the icon sanitizer read some attribute names differently than browsers (`x:onload`, `ATTRIBUTENAME`, another XLink prefix): medium.
- GHSA-5j3w-5pcr-f8hg, `ComponentAttributes` rendered the names and values of attributes without escaping them: medium.
- GHSA-38x5-rcv4-xf7x, the tag of a child component in a live request was written into the HTML of the response: medium.
- GHSA-mwqm-4fw3-cjvr, the Autocomplete controller rendered the results of the endpoint as HTML: medium.
- GHSA-jfj9-m9fq-2cmv, a `_batch` request without actions rendered a component protected by `#[IsGranted]`: medium.
- GHSA-xxrr-rhw9-37p7, a component configured with its own route was still served by the default route, outside the firewall of the configured one: medium.
- GHSA-4m4j-hmqq-3gxm, a live request was accepted with the CORS-safelisted `Accept` header alone, so another origin could send it: low.
- GHSA-34w5-c283-j9fg, the props checksum bound neither the component name nor the slot, so signed props could be replayed on another component: low.
- GHSA-89g7-22c8-3j23, a date `LiveProp` without a format was parsed by the `DateTime` constructor, which accepts relative dates: low.
- GHSA-mm82-c99c-h2cf, a `_batch` request ran any number of actions: low.
- GHSA-946h-jp5c-8fvh, the autocomplete search did not escape `%` and `_`, so a query could match values that do not contain it: low.

## Anything to leave alone

- What the security policy excludes: debug tools that must never run in production (`Inspector`, anything enabled by `APP_DEBUG=1` or by an environment other than `prod`), test helpers (the `Test` namespaces of the packages), and hardening: timing attacks, a denial of service that needs sustained traffic.
- What the documentation leaves to the application: the values of writable `LiveProp`s, which the client chooses, an entity identifier included; `options_as_html: true`; an autocompleter left public (`security` is `false` by default) and its default `searchable_fields`; the `<style>` elements that `Icons` keeps, apart from their markup; HTML that the application marks as safe.
- Preconditions that are already a compromise: knowing `kernel.secret`, writing to the templates, the cache, the upload storage or the database, controlling the configuration or the environment, local access.
- Bugs in the dependencies (Twig, the Symfony components, Doctrine, Flysystem, Stimulus, Turbo, Tom Select, Leaflet, Chart.js, Cropper.js, React, Vue, PHP and its extensions): they are separate projects. The way Symfony UX uses them is in scope.
- `tests` and `assets/test`, `assets/dist` (built from `assets/src`), `doc`, `apps`, `ux.symfony.com`, `bin`, `.github` and `.agents`.

## Reports

Include a reproducer written as a PHPUnit test in the `tests` directory of the affected package, or as a Vitest test in its `assets/test/unit` directory for front-end code, the configuration it needs when it is not the default one, and a patch against the scanned branch. The security team ports the fix to the maintained branches.
