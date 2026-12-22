# Hardening families

Reference catalogue for the `symfony-security-review` skill. Each family comes from a real ux fix and lists:

- **Anchor**: how to find the sinks in scope (grep, run against the scope, not the whole tree).
- **Invariant / check**: the question to answer at every sink.
- **Source**: the fix the family comes from (advisory, CVE, merge). Entries marked *extrapolation* extend a fixed class to code that has not had a report; say so when you raise them.
- **Decision boundary**: shapes that look unsafe but are accepted. Do not flag these.

No family has an automated gate except W1 (zizmor). Families are grouped by package.

---

## LiveComponent

### L1. Props checksum (HMAC) binding and verification
- **Anchor**: `git grep -n "hash_hmac\|calculateChecksum\|verifyChecksum\|CHECKSUM_" -- src/LiveComponent/src`
- **Invariant**: the checksum over client-held props binds every context the blob is valid for, with unambiguous separators: `LiveComponentHydrator::calculateChecksum()` hashes `<component name>\0<slot>\0<json>`, where the slot is `props` or `propsFromParent`, so a blob minted for one component or slot cannot be replayed as another. A `propsFromParent` blob also binds the id of its child (`<component name>\0<slot>\0<child id>\0<json>`), so it cannot be replayed on a sibling. The signed data carries an `@expires` timestamp, checked by `verifyExpiry()` unless the props lifetime is `false`. Verification runs before the props are used, and compares with `hash_equals()` (see X1). A new signed blob (a new slot, a new component-scoped payload) gets its own slot value.
- **Source**: CVE-2026-49212 (GHSA-34w5-c283-j9fg, low), "Bind HMAC checksum to component name and slot"; CVE-2026-152722 (GHSA-c9c9-wvx2-jqr8, low), "Bind the checksum of the props sent by a parent to their child".
- **Decision boundary**: `writable: true` LiveProps are outside the checksum by design; the client sets them. Treat their values as untrusted input (L2), not as a checksum bypass.

### L2. Strict hydration of client-writable values
- **Anchor**: `git grep -nE "new \\\$[a-zA-Z]+\(|createFromFormat|function hydrate" -- src/LiveComponent/src`, plus every `HydrationExtensionInterface` implementation.
- **Invariant**: a value the client can write is parsed strictly for its declared type and rejected (`BadRequestHttpException`) when it does not parse. Lenient constructors that accept relative or magic input are not a parser: a format-less `DateTimeInterface` prop is parsed with `createFromFormat(\DateTimeInterface::RFC3339, ...)`, matching what dehydration emits, instead of `new $className($value)`, which accepts `"now"`, `"+10 years"`.
- **Source**: CVE-2026-49208 (GHSA-89g7-22c8-3j23, low), "Parse format-less date LiveProps strictly with RFC 3339".
- **Decision boundary**: which props are writable is the app's choice; a writable prop receiving any well-typed value the app did not expect is app logic, not a ux finding.

### L3. Request gate on live endpoints (CSRF)
- **Anchor**: `git grep -n "isLiveComponentRequest\|testMode\|X-Requested-With\|HTML_CONTENT_TYPE" -- src/LiveComponent/src`
- **Invariant**: a live request is accepted only with a non-CORS-safelisted header (`X-Requested-With: XMLHttpRequest`) in addition to `Accept: application/vnd.live-component+html`, so a cross-origin page cannot send it without a preflight that Symfony does not answer. `Accept` alone is CORS-safelisted and is no gate. Any switch that skips the gate defaults to off: `LiveComponentSubscriber::$testMode` defaults to `false`, and `OptionalDependencyPass` turns it on only when `test.client` is defined.
- **Source**: CVE-2026-49215 (GHSA-4m4j-hmqq-3gxm, low), "Require X-Requested-With header to prevent CSRF" (merge `security #557`); hardening #3566, "Make `LiveComponentSubscriber` safe-by-default".
- **Decision boundary**: test mode on in the test kernel is intended. The bundled Stimulus controller sends the header, and clients calling live endpoints cross-origin have to allow it in CORS (documented BC note in the LiveComponent `2.36` CHANGELOG).

### L4. Fan-out caps on client-supplied lists
- **Anchor**: `git grep -n "MAX_ACTIONS_PER_BATCH\|foreach (\$actions" -- src/LiveComponent/src src/LiveComponent/assets/src`, then any loop over a request array that issues a sub-request, a render, or a query per entry.
- **Invariant**: a client-supplied list that fans out into server work has a server-side cap checked before the loop, rejected with `BadRequestHttpException`. When the client batches the same list, the client caps at the same value and queues the overflow: `BatchActionController::MAX_ACTIONS_PER_BATCH` and `MAX_ACTIONS_PER_BATCH` in `assets/src/Component/index.ts` are both `50`. `ComponentWithFormTrait` likewise rejects more than 1000 `validatedFields`.
- **Source**: CVE-2026-49209 (GHSA-mm82-c99c-h2cf, low), "Cap the number of actions per `_batch` request".
- **Decision boundary**: none recorded. A cap far above real usage is fine; a cap on one side only is the finding.

### L5. Client values interpolated into generated HTML
- **Anchor**: `git grep -nE "sprintf\(.*<|'<'\s*\.|VALID_TAG|createHtml" -- src/LiveComponent/src src/TwigComponent/src`
- **Invariant**: a client-supplied value that ends up inside HTML the server builds by hand (a tag name, an attribute name) is validated against a strict grammar before use: the child placeholder tag must match `VALID_TAG` (`/\A[a-zA-Z][a-zA-Z0-9-]*+\z/`) in `ChildComponentPartialRenderer`, else `BadRequestHttpException`. Values in text or attribute-value positions are escaped instead (T1).
- **Source**: CVE-2026-49210 (GHSA-38x5-rcv4-xf7x, medium), "Reject malicious child component tags" (the `children[id].tag` payload).
- **Decision boundary**: the fix is still required even though the L3 gate stands in front of it in a default install; ux published a CVE for it.

### L6. Access rules of a component
- **Anchor**: `git grep -n "_canonical_route\|No actions in batch\|LivePropWriter\|propWriter\|propertyAccessor->setValue" -- src/LiveComponent/src`
- **Invariant**: a component is never rendered, and an action never runs, without the access rules the app set on it. A component is served only by the route it is configured with, since the app may protect that route with a firewall. `BatchActionController` has no controller attributes of its own: those of the component, like `#[IsGranted]`, are checked by the sub-request of each action, so a batch without any action is rejected. A prop is written through `LivePropWriter`, which assigns it directly when its mutator is a `LiveAction`; `PropertyAccessor` alone would call the action without its attributes.
- **Source**: CVE-2026-133778 (GHSA-xxrr-rhw9-37p7, medium), "Only serve a component on the route it is configured with"; CVE-2026-133774 (GHSA-jfj9-m9fq-2cmv, medium), "Reject a batch request without any action"; CVE-2026-152709 (GHSA-fcjr-rg66-853g, medium), "Never call a LiveAction to write a prop".
- **Decision boundary**: a mutator that is not a `LiveAction` is still called when a prop is written. A component without access rules is public by the app's choice.

### L7. Entities changed through props
- **Anchor**: `git grep -n "setWritablePaths\|calculateWritablePaths\|isPathInsideObjectOfHydrationExtension\|isIdentityWritable" -- src/LiveComponent/src/LiveComponentHydrator.php`
- **Invariant**: the client changes only the entity fields that the `LiveProp` lists as writable, and only on the current entity. When the identity of a prop changes, the edits of the previous request are not applied to the previous entity: it stays managed by Doctrine, and a later flush would save them. In a fully writable array, a path that goes through an object of a hydration extension, like a Doctrine entity, is refused.
- **Source**: CVE-2026-152708 (GHSA-625f-qr8m-g6x3, low), "Leave the previous entity untouched when the identity of a LiveProp changes"; CVE-2026-152727 (GHSA-25f3-c8pm-867w, medium), "Reject updates to the properties of entities held by a writable array".
- **Decision boundary**: in a fully writable array, the client can change which entities the array holds and the properties of its DTOs. Checking access to the chosen entity is the app's job.

### L8. Responses handled by the JavaScript client
- **Anchor**: `git grep -n "isHttpUrl\|isHtmlPage\|renderError\|document.write\|location.href" -- src/LiveComponent/assets/src`
- **Invariant**: the client treats a response no more loosely than a browser would. It follows a redirect only to an HTTP or HTTPS URL, because assigning a `javascript:` URL to `window.location.href` runs it. The error modal is an iframe with the origin of the page, so it parses a response as HTML only when it is an HTML page of the same origin, and shows anything else as text.
- **Source**: CVE-2026-152733 (GHSA-5w74-f5vc-mvqj, low), "Follow a live redirect only to an HTTP or HTTPS URL"; CVE-2026-152734 (GHSA-vvm9-9738-r68q, low), "Display a response that is not an HTML page as text in the error modal".
- **Decision boundary**: a redirect to another HTTP or HTTPS host is followed; validating the target is the app's job.

### L9. Values computed from server state and sent to the browser
- **Anchor**: `git grep -n "FingerprintCalculator\|dehydrateForFingerprint\|serialize(" -- src/LiveComponent/src`
- **Invariant**: a hash sent to the browser does not depend on state the client can probe. The fingerprint of a child component covers the fields of an entity and the identifiers of its to-one associations, never what Doctrine has loaded: otherwise a client that makes the parent load a chosen entity learns whether it is the associated one.
- **Source**: CVE-2026-153407 (GHSA-j826-mx6p-7mh5, medium), "Don't let the fingerprint of child components depend on what Doctrine has loaded".
- **Decision boundary**: none recorded.

## TwigComponent

### T1. Attribute and `is_safe` output escaping
- **Anchor**: `git grep -n "function __toString\|function render\|->escape(" -- src/TwigComponent/src/ComponentAttributes.php`, and every Twig function or filter declared `'is_safe' => ['html']` or `['html_attr']`: `git grep -n "is_safe" -- 'src/*/src/*.php'`
- **Invariant**: every path that returns or renders `ComponentAttributes` (`{{ attributes }}`, `render()`, `defaults()`, `only()`, `without()`) escapes keys and values for their context through Twig's `EscaperRuntime` (keys with `html_attr_relaxed`, values with `html`). A function declared `is_safe` escapes every value it did not produce itself, because Twig will not.
- **Source**: CVE-2025-47946 (GHSA-5j3w-5pcr-f8hg, medium), "Unsanitized HTML attribute injection via ComponentAttributes", fixed in 2.25.1 by escaping through `EscaperRuntime`. Applying the check to the other `is_safe` functions (such as `render_chart`, `ux_map`, `react_component`, `stimulus_*`, `turbo_stream_from`, `stream_notifications`, `live_action`) is an *extrapolation*: none has had a report.
- **Decision boundary**: attributes an app marks as already safe through Twig's own mechanisms are the app's call.

## Icons

### I1. SVG sanitization for every icon source
- **Anchor**: `git grep -n "IconFactory\|fromBody\|fromFile\|ALLOWED_ELEMENTS\|ALLOWED_ATTRIBUTES\|ALLOWED_XLINK_ATTRIBUTES" -- src/Icons/src`
- **Invariant**: every SVG that reaches output, whether from the Iconify API or from a local file, goes through `IconFactory`, which works from allowlists: it keeps only the elements of `ALLOWED_ELEMENTS`, in the SVG namespace or without one, and the attributes of `ALLOWED_ATTRIBUTES`, `ALLOWED_XLINK_ATTRIBUTES` and `aria-*`. It also removes SMIL animations targeting a dangerous attribute, every `on*` and `data-*` attribute (Stimulus, Turbo and LiveComponent run code from `data-*`), attribute values that contain `<`, comments, processing instructions, and CDATA sections outside `<style>` (the tree is serialized as HTML, which would re-emit their payload). It checks `href`/`xlink:href` against a scheme allowlist (http(s), mailto, tel, raster `data:image/*`, fragments, relative URLs), rejects a body that contains a NUL byte, and resolves the DTD entities of a file before checking its values. A new icon source or a new way to build an `Icon` goes through the same factory.
- **Source**: CVE-2026-55877 (GHSA-6v8j-33hc-mv84, medium), "Sanitize Iconify SVG output and unify icon creation", and the fixes that completed it: CVE-2026-133775 (descendants of `<style>`), CVE-2026-133776 (escaped text written back unescaped), CVE-2026-133777 (elements that switch browsers to HTML, comments), CVE-2026-133779 (attribute names read differently by browsers), CVE-2026-152728 (attribute names printed unescaped by `Icon`), CVE-2026-152729 (DTD entities), CVE-2026-152730 (non-SVG elements), CVE-2026-152731 (NUL byte), CVE-2026-152732 (`data-*` attributes).
- **Decision boundary**: `<style>` is kept on purpose (themes use `prefers-color-scheme`); it is dropped only when its content contains a `</style>` breakout. `data-*` attributes that the app passes to `ux_icon()` or sets with `icon_attributes` are kept. Safe bodies are returned untouched so cached icons stay byte-identical. The Iconify base URI is app configuration (`ux_icons.iconify.endpoint`), not request input. The element, attribute and scheme lists are an answer-key: flag gaps for a data-provider test.

## Autocomplete

### A1. Rendering remote results in the Stimulus controller
- **Anchor**: `git grep -nE "option:|item:|render:|optionsAsHtml|innerHTML" -- src/Autocomplete/assets/src`
- **Invariant**: values from the AJAX response are escaped by default (TomSelect's `escape`) in every render callback; raw HTML is rendered only when `options_as_html` / `optionsAsHtmlValue` is explicitly true. A form-layer normalizer must not force the option one way and make the escape hatch unreachable.
- **Source**: CVE-2026-49216 (GHSA-mwqm-4fw3-cjvr, medium), "Fix XSS via unescaped AJAX response data". Checking other controllers that build HTML from fetched data with template literals or `innerHTML` is an *extrapolation*.
- **Decision boundary**: `options_as_html: true` is a documented opt-in; escaping is then the app's job. LiveComponent's `htmlToElement()` parses HTML the server rendered for the component; the server-side escaping (T1) is the control there.

### A2. Search query handling and endpoint exposure
- **Anchor**: `git grep -n "LIKE\|LIKE_ESCAPE_CHARACTER\|addcslashes\|searchable_fields\|filter_query" -- src/Autocomplete/src`
- **Invariant**: the user query is matched literally: `%`, `_` and the escape character itself are escaped, with an `ESCAPE` clause that is valid on every supported database. The escape character is `!` because `\` produced invalid SQL on PostgreSQL.
- **Source**: CVE-2026-49211 (GHSA-946h-jp5c-8fvh, low), "Escape LIKE wildcards in the search query"; portability fix #3685, "Fix LIKE ESCAPE clause breaking search on PostgreSQL".
- **Decision boundary**: `security` defaults to `false` (the endpoint is public) and `searchable_fields` defaults to every field; both are documented in `src/Autocomplete/doc/index.rst`. An endpoint an app leaves public is app configuration. Authorization, when configured and SecurityBundle is installed, runs in `AutocompleteResultsExecutor::fetchResults()` through `isGranted()` before results are fetched; a new results path that skips it is a finding.

### A3. Field served by the wrong endpoint
- **Anchor**: `git grep -n "getAutocompleterRoute\|_canonical_route\|calculateForArray\|validateExtraOptionsChecksum\|getUrlPath" -- src/Autocomplete/src`
- **Invariant**: a field is served only by the route set on its attribute, since the app may protect that route with a firewall; other routes return a 404. The checksum of `extra_options` covers the path of the endpoint (`<path>\0<json>`), so options signed for one field are refused by another.
- **Source**: CVE-2026-152707 (GHSA-qfv3-qrrf-h3rg, medium), "Only serve a field on the route it is configured with"; CVE-2026-152719 (GHSA-vq3m-q3xf-xr4c, low), "Bind the checksum of the extra options to the path of the endpoint".
- **Decision boundary**: an autocompleter registered with a service tag has no route of its own, so any route serves it; its `isGranted()` method has to check access.

### A4. Submitted identifiers that remove the query condition (2.x only)
- **Anchor**: `git grep -n "AutocompleteEntityTypeSubscriber" 2.x -- src/Autocomplete/src`
- **Invariant**: a submitted value that is empty or malformed loads nothing. `AutocompleteEntityTypeSubscriber` ran its query without the `IN (...)` condition for such a value, and loaded the whole table. On any branch, a query built from a client list handles the empty list before it runs.
- **Source**: CVE-2026-152712 (GHSA-8xhm-3qpq-jx77, medium), "Load no choice when the submitted identifiers are malformed". `ParentEntityAutocompleteType` does not exist on 3.x; checking other queries built from client lists is an *extrapolation*.
- **Decision boundary**: `BaseEntityAutocompleteType` is not affected.

## Turbo

### M1. Mercure topics of entities
- **Anchor**: `git grep -n "getEntityTopic\|getIdentifierValues\|TOPIC_PATTERN" -- src/Turbo/src`
- **Invariant**: two entities never share a default topic, since access to a topic gives access to its private updates. The values of a composite identifier are joined with `-`, so a `-` inside a value is written `%2D`. An identifier that is an association uses the identifier of the related entity, never its `__toString()`, which may not be unique. The publishing side (`Broadcaster`) and the subscribing side (`TopicResolver`) build the topic with the same method.
- **Source**: CVE-2026-152716 (GHSA-735g-wq6p-mw6j, low), "Escape dashes in the values of composite identifiers in Mercure topics"; CVE-2026-152717 (GHSA-5gh9-wjjc-qr8p, low), "Don't use the string representation of an association in the Mercure topic of an entity".
- **Decision boundary**: topics that the app sets itself with the `topics` option are its own responsibility.

## Image

### G1. Signed image URLs
- **Anchor**: `git grep -n "checkPublicId\|TRANSFORMATION_PARAMETER\|hash_hmac\|sha1(\|hash(" -- src/Image/src`
- **Invariant**: a signed URL only grants the transformation the app asked for, even when the path of the image comes from a user. Cloudinary reads the first folders of a URL as transformations, so `CloudinaryProvider` refuses a public ID whose decoded first folder reads as one when it signs URLs without an `origin`.
- **Source**: CVE-2026-152726 (GHSA-6232-764v-84cv, low), "Reject Cloudinary public IDs whose first folder reads as a transformation when signing". Checking the other signing providers, such as Imagor, is an *extrapolation*.
- **Decision boundary**: none recorded.

## Upload

### U1. Signed upload tokens
- **Anchor**: `git grep -n "uriSigner\|parse_str\|http_build_query\|resolveForLiveTarget\|isTemporaryPath" -- src/Upload/src`
- **Invariant**: a signed token is used only in the exact form it was issued: after `UriSigner` accepts it, `http_build_query()` of the parsed payload must give back the same string, because `parse_url()` and `parse_str()` do not read control characters the same way. Each token type carries its own kind (`k`), so one type cannot be replayed as another. A path read from a token must stay under `completed_prefix`, with `\` read as a separator and no empty, `.` or `..` segment. A new token type gets the same form and kind checks, and any path it carries gets the path check.
- **Source**: CVE-2026-152723 (GHSA-qm8w-g722-rpf2, high), "Accept signed tokens only in the form they were issued".
- **Decision boundary**: none recorded.

### U2. Field policy on Live upload targets
- **Anchor**: `git grep -n "UploadTarget\|resolveForLiveTarget\|getFieldName" -- src/Upload/src`
- **Invariant**: an upload is accepted only when the policy of a field (`max_size`, `allowed_types`) was applied to it. `UploadTokenHandler::resolveForLiveTarget()` refuses an upload that is not bound to a field, and checks the uploader and the field that `#[UploadTarget]` names. The client sends the name of the target property, so `#[UploadTarget]` is the allow-list of writable properties.
- **Source**: CVE-2026-152710 (GHSA-rf2h-wwrx-vqq9, low), "Ignore uploads made without the policy of a field in Live targets".
- **Decision boundary**: `#[UploadTarget]` without `field` accepts the uploads of any field; naming the field is the app's choice.

### U3. Storage used by failed or repeated uploads
- **Anchor**: `git grep -n "completeSession\|claimSubmittedUpload\|->assemble\|->abort(" -- src/Upload/src`
- **Invariant**: a request that fails or repeats leaves no extra file behind. `Uploader` removes the assembled file after any failed completion, unless the session may already refer to it. `UploadType` refuses the same upload twice in one form submission, collection rows included, because each resolved token makes its own local copy.
- **Source**: CVE-2026-152724 (GHSA-ch6v-vr2x-wvx5, low), "Remove the assembled file when a completion fails"; CVE-2026-152725 (GHSA-fc93-m6rm-ww6v, low), "Refuse the same upload twice in one form submission".
- **Decision boundary**: chunks kept so that the client can retry a completion are intended.

## Router

### R1. Generated URLs that point to another host
- **Anchor**: `git grep -n "FORBIDDEN_HOST_CHARS\|checkHost\|schemeAuthority\|getRelativePath" -- src/Router/assets/src`
- **Invariant**: a route parameter cannot change the host that a generated URL points to. A host parameter with a character that is forbidden in a host, or that IDNA maps to `.`, throws `InvalidParameterError`, except a valid IPv6 address in brackets. A URL generated without scheme and host never starts with `//`. A relative path that starts with a backslash, a space or a control character gets a `./` prefix, because browsers read a leading backslash as a slash and ignore the others.
- **Source**: CVE-2026-152720 (GHSA-qjvw-855v-77gv, medium), "Reject host parameters that contain characters forbidden in a host"; CVE-2026-152721 (GHSA-q56m-j553-px99, medium), "Don't let generated paths point to another host".
- **Decision boundary**: a host parameter that is a valid host is accepted; restricting it to known hosts is the job of the route requirements.

## CalendarLink

### D1. Event data written to ICS files
- **Anchor**: `git grep -n "x1F\|mb_scrub\|mb_strcut\|function " -- src/CalendarLink/src/Ics/IcsBuilder.php src/CalendarLink/src/CalendarEvent.php`
- **Invariant**: event data cannot add a line to the ICS file, nor make its generation endless. A value written without text escaping, like the event URL, is rejected when it contains control characters. Malformed UTF-8 is replaced with `mb_scrub()` before lines are folded, because `mb_strcut()` can return empty chunks on it.
- **Source**: CVE-2026-152711 (GHSA-7w7c-p2mf-3jg9, low), "Reject an event URL that contains control characters"; CVE-2026-152713 (GHSA-c956-7cgr-vh3q, medium), "Fix an endless loop when folding lines that contain malformed UTF-8".
- **Decision boundary**: none recorded.

## Cropperjs

### P1. Crop options sent by the client
- **Anchor**: `git grep -n "boundToTheImage\|->crop(\|setOptions" -- src/Cropperjs/src`
- **Invariant**: the offsets and the size of the cropped area are bounded to the size of the image before they reach Intervention Image, which allocates the area at its full size and, with the GD driver, iterates over the distance to it. A negative width or height is rejected. A new option that drives an allocation or a loop is bounded the same way.
- **Source**: CVE-2026-152714 (GHSA-qrp6-356h-8h3q, medium), "Bound the crop offsets to the size of the image"; CVE-2026-152715 (GHSA-x8jw-2g3p-975c, medium), "Bound the size of the cropped area to the size of the image".
- **Decision boundary**: none recorded.

## Cross-package

### X1. Constant-time comparison of secret-derived values
- **Anchor**: `git grep -nE "hash_hmac|hash_equals|checksum.*(!==|===)|(!==|===).*checksum" -- 'src/*/src/*.php'`
- **Invariant**: every comparison of a secret-derived value (LiveComponent checksum and CSRF token, Autocomplete `extra_options` checksum, Pagination cursor signature, Upload token bindings) uses `hash_equals(<known>, <user>)`. HMAC inputs have unambiguous field boundaries (see L1).
- **Source**: hardening #3565, "Use `hash_equals()` to compare the `extra_options` checksum" (Autocomplete). Current sites include `LiveComponentHydrator`, `LiveRequestCsrfTokenManager`, `AutocompleteController`, `Pagination\Cursor\CursorCodec`, and the token handlers and `UploadContext` of Upload; the anchor lists the others.
- **Decision boundary**: a non-constant-time compare without a working exploit was handled as public hardening, not a CVE.

## Toolkit

### K1. Path confinement when installing a kit
- **Anchor**: `git grep -n "copy-files\|pathDoesNotEscapeDirectory\|isBasePath\|isWrittenInside\|Path::join" -- src/Toolkit/src`
- **Invariant**: every path taken from a kit manifest is rejected if any segment is `..` (either `/` or `\` separator), through `Assert::pathDoesNotEscapeDirectory()` in both `RecipeManifest` and `File`, and the installer re-checks the fully resolved source and destination with `Path::isBasePath()` for every file before it writes the first one. `Path::isBasePath()` compares strings, so `Installer::isWrittenInside()` also refuses a destination that a symbolic link leads out of the target directory. `Assert` refuses any path in a `.git` directory, whose configuration can make Git run commands. `Path::isRelative()` is not containment: it returns true for `../../../etc`.
- **Source**: CVE-2026-55878 (GHSA-p9xj-fpr2-jf2q, high), "Harden recipe installer against path traversal"; CVE-2026-152718 (GHSA-gwww-ww43-wv66, low), "Don't write recipe files through links that leave the destination directory".
- **Decision boundary**: first-party kits under `src/Toolkit/kits/` are trusted; the risk is a remote kit (`ux:install --kit=https://github.com/...`, fetched by `GitHubRegistry`), whose author is the attacker.

## Repository

### W1. GitHub Actions workflows
- **Anchor**: any change under `.github/workflows/`.
- **Invariant**: workflows pass zizmor, and keep the shape the existing ones have: actions pinned to a commit SHA with the version in a comment, `permissions: {}` at the top and per-job grants, `persist-credentials: false` on checkout.
- **Source**: "[CI] Workflows hardenings, thanks to Zizmor" (24dc0e4) and "[CI] Pin explicit versions of external actions" (a57da9a); `.github/workflows/zizmor.yaml` runs on every PR.
- **Decision boundary**: none recorded; zizmor's CI result is the gate.

---

## Reviewer checklist (not tied to a single sink)

Confirm by reading. Raise as needs-human-judgement.

### C1. Secure-default regressions
- A constructor default, config default, or compiler pass that turns a check off outside tests (source: #3566). A default that turns a documented protection off without a CHANGELOG BC note.

### C2. Authorization on new endpoints (*extrapolation*)
- A new controller or route that returns data or runs actions has the same authorization hook its siblings have (Autocomplete: `isGranted()` through `AutocompleteResultsExecutor`). L6 and A3 cover the bypasses that had an advisory; for a new endpoint without any check, raise it with the boundary named.
