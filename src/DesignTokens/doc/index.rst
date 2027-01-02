Symfony UX Design Tokens
========================

.. caution::

    **EXPERIMENTAL** This bundle is currently experimental and is likely to
    change, possibly significantly, before its first stable release.

Design Tokens
-------------

A design token is a named design decision, such as a brand color or a spacing
step. This bundle reads tokens written in the `Design Tokens Format 2025.10`_ of
the W3C Design Tokens Community Group, and hands their resolved values to CSS,
Twig, PHP and other build tools.

* **One source.** A brand color used in a stylesheet, a template, an email and
  a design file lives in the token file, and everything else reads it.
* **Values, not strings.** In PHP, a token keeps the structure of the file: a color
  has a color space and components. CSS is one projection among several.
* **Resolution on the server.** A public site, a customer area, an admin or a
  tenant is a Resolver input, not a rebuild; see `Areas and Tenants`_.

Installation
------------

.. code-block:: terminal

    $ composer require symfony/ux-design-tokens

With Symfony Flex, the bundle is registered for you. Without Flex, register it
in ``config/bundles.php``::

    // config/bundles.php
    return [
        // ...
        Symfony\UX\DesignTokens\UXDesignTokensBundle::class => ['all' => true],
    ];

The Twig functions need TwigBundle. PHP code and the console commands work
without it.

Quick Start
-----------

Point the bundle at a token file, such as the one of `Format`_:

.. code-block:: yaml

    # config/packages/ux_design_tokens.yaml
    ux_design_tokens:
        paths:
            - '%kernel.project_dir%/design/brand.tokens.json'

Render the tokens as CSS variables in the base template:

.. code-block:: twig

    {# templates/base.html.twig #}
    {% block stylesheets %}
        {{ ux_token_css() }}
    {% endblock %}

Then use them in your stylesheets:

.. code-block:: css

    /* assets/styles/app.css */
    .button {
        background: var(--dt-color-action-primary);
        border-radius: var(--dt-dimension-radius-control);
    }

The rest of this page covers the token file, themes such as dark mode, the
stylesheet the browser can cache, several areas of one application, and the
values in Twig, PHP and other formats.

Token File
----------

Format
~~~~~~

A token file is JSON: a tree of groups, where a node with ``$value`` is a token
and its path is its position in the tree. Values are objects, not CSS strings:

.. code-block:: json

    {
        "color": {
            "palette": {
                "$type": "color",
                "blue-300": { "$value": { "colorSpace": "oklch", "components": [0.78, 0.11, 255], "hex": "#87bafd" } },
                "blue-500": { "$value": { "colorSpace": "oklch", "components": [0.62, 0.18, 255], "hex": "#2885ef" } },
                "slate-100": { "$value": { "colorSpace": "oklch", "components": [0.96, 0.01, 255], "hex": "#edf2f9" } },
                "slate-900": { "$value": { "colorSpace": "oklch", "components": [0.24, 0.02, 255], "hex": "#192029" } }
            },
            "action": {
                "primary": { "$value": "{color.palette.blue-500}" }
            },
            "content": {
                "default": { "$value": "{color.palette.slate-900}" }
            }
        },
        "dimension": {
            "$type": "dimension",
            "radius": { "control": { "$value": { "value": 0.375, "unit": "rem" } } },
            "spacing": { "md": { "$value": { "value": 1, "unit": "rem" } } }
        }
    }

The examples of this page use this file, saved as ``design/brand.tokens.json``.
Keep token files outside ``assets/``, since AssetMapper publishes every file
under that directory.

``$type`` set on a group applies to every token under it. ``hex`` is an
optional sRGB fallback for tools that read only hex colors.

Types
~~~~~

The bundle supports the 13 token types of the format. ``$value`` follows the type, and
printing the token gives its CSS value:

=============== ================================================== ======================================================================
Type            ``$value``                                         CSS value
=============== ================================================== ======================================================================
``color``       ``{"colorSpace": "srgb", "components": [...]}``    ``color(srgb 0.2 0.4 0.8)``
``dimension``   ``{"value": 16, "unit": "px"}``                    ``16px``
``number``      ``1.5``                                            ``1.5``
``duration``    ``{"value": 200, "unit": "ms"}``                   ``200ms``
``fontFamily``  ``["Inter", "sans-serif"]``                        ``Inter, sans-serif``
``fontWeight``  ``600``                                            ``600``
``cubicBezier`` ``[0.4, 0, 0.2, 1]``                               ``cubic-bezier(0.4, 0, 0.2, 1)``
``strokeStyle`` ``"dashed"``, or ``dashArray`` and ``lineCap``       ``dashed``
``border``      ``width``, ``style``, ``color``                    ``1px solid color(srgb 0.2 0.4 0.8)``
``transition``  ``duration``, ``delay``, ``timingFunction``        ``200ms cubic-bezier(0.4, 0, 0.2, 1) 0ms``
``shadow``      ``color``, ``offsetX``, ``offsetY``, ``blur``,     ``0px 2px 4px 0px color(srgb 0 0 0 / 0.2)``
                ``spread``, ``inset``; or a list of layers
``gradient``    A list of ``color`` and ``position`` stops         ``linear-gradient(color(srgb 0.2 0.4 0.8) 0%, color(srgb 1 1 1) 100%)``
``typography``  ``fontFamily``, ``fontSize``, ``fontWeight``,      ``400 1rem/1.5 Inter, sans-serif``
                ``letterSpacing``, ``lineHeight``
=============== ================================================== ======================================================================

The last six are composite: their members are values of the other types, or
aliases to tokens of those types. In CSS, a border, shadow, transition or
typography token also gets one variable per member; see `CSS`_.

Aliases
~~~~~~~

``color.action.primary`` is an alias: it names a role and points at a palette
token instead of repeating its value. A ``$ref`` JSON Pointer can also address
a token, a group or a member of a value, in the same file or in another local
file. Cycles, missing targets and values that do not match their type fail
with the path of the token.

A group can start from another group with ``$extends``. It gets every token
of the target, and its own tokens replace the ones with the same name:

.. code-block:: json

    {
        "dimension": {
            "$type": "dimension",
            "compact": {
                "gap": { "$value": { "value": 0.5, "unit": "rem" } },
                "padding": { "$value": { "value": 0.5, "unit": "rem" } }
            },
            "comfortable": {
                "$extends": "{dimension.compact}",
                "padding": { "$value": { "value": 1, "unit": "rem" } }
            }
        }
    }

``dimension.comfortable.gap`` is ``0.5rem``, taken from ``compact``, and
``dimension.comfortable.padding`` is ``1rem``.

Loading
~~~~~~~

The bundle reads nothing until it knows the token files:

.. code-block:: yaml

    # config/packages/ux_design_tokens.yaml
    ux_design_tokens:
        paths:
            - '%kernel.project_dir%/design/brand.tokens.json'

Several files are merged in order: a later file overrides the tokens it
redefines and keeps the others. Aliases are resolved after the merge, so an
alias sees the final value. A list value, such as a ``fontFamily``, is
replaced as a whole.

To check the files, run ``lint:design-tokens``; see `Lint`_.

Design Tools
~~~~~~~~~~~~

Tokens Studio exports this format. Figma exports a variable collection in it from
the context menu of the collection in the variables panel, with these limits:

* one file per mode, and nothing that ties the modes together;
* an alias is exported as the value it points to; the link survives only in
  ``$extensions.com.figma.aliasData``;
* a number variable is a ``number`` without unit, even for a spacing or a
  radius;
* a string variable has the ``string`` type, which the format does not define, so the
  file fails validation until that variable is removed;
* numbers keep the 32-bit precision Figma stores, such as
  ``0.699999988079071`` for ``0.7``.

A Resolver document then ties the files together: a collection with one mode
becomes a set, a collection with several modes a modifier. See `Themes`_.

Themes
------

Resolver
~~~~~~~~

A design token holds one value. A theme is a second token file that overrides
some tokens, and a Resolver document says when to apply it. A dark theme
reassigns the roles of the brand file to other palette colors:

.. code-block:: json

    {
        "color": {
            "action": {
                "primary": { "$value": "{color.palette.blue-300}" }
            },
            "content": {
                "default": { "$value": "{color.palette.slate-100}" }
            }
        }
    }

The Resolver, saved next to it as ``design/theme.resolver.json``, always
includes the brand file and adds ``dark.tokens.json`` in the ``dark`` context
of a ``scheme`` modifier:

.. code-block:: json

    {
        "version": "2025.10",
        "sets": {
            "brand": { "sources": [{ "$ref": "brand.tokens.json" }] }
        },
        "modifiers": {
            "scheme": {
                "contexts": {
                    "light": [],
                    "dark": [{ "$ref": "dark.tokens.json" }]
                },
                "default": "light"
            }
        },
        "resolutionOrder": [
            { "$ref": "#/sets/brand" },
            { "$ref": "#/modifiers/scheme" }
        ]
    }

A set is always included. A modifier includes the sources of one of its
contexts; ``light`` adds nothing, so light is the brand file as written. The
selected sources are merged in ``resolutionOrder``, later ones winning, and
aliases are resolved after the merge.

Point the bundle at the Resolver instead of the token file:

.. code-block:: yaml

    # config/packages/ux_design_tokens.yaml
    ux_design_tokens:
        resolver:
            path: '%kernel.project_dir%/design/theme.resolver.json'

The Resolver lists the token files itself. Files left in ``paths`` are merged
after its selection.

Every modifier needs a context: the input selects it, or the ``default`` of
the modifier applies. A modifier with neither fails the resolution:

.. code-block:: text

    Missing required modifier "scheme".

Modifier and context names are case-insensitive. An unknown modifier or
context raises a ``ResolverException`` that lists every problem at once.

Inputs
~~~~~~

An input selects a context per modifier. ``resolver.inputs`` sets the
application default:

.. code-block:: yaml

    # config/packages/ux_design_tokens.yaml
    ux_design_tokens:
        resolver:
            path: '%kernel.project_dir%/design/theme.resolver.json'
            inputs:
                scheme: dark

Twig functions and registry methods accept other inputs for one call, and
keep the configured value for every modifier the call does not name. An email
has no dark mode, so it asks for the light value, and uses its ``hex``
fallback (see `Twig`_):

.. code-block:: html+twig

    {# templates/email/welcome.html.twig #}
    <h1 style="color: {{ ux_token('color.action.primary', {scheme: 'light'}).value.hex }}">Welcome</h1>

In PHP::

    $tokens->get('color.action.primary', ['scheme' => 'dark']); // ColorToken, prints oklch(78% 0.11 255)

    $tokens->getModifiers();
    // ['scheme' => ['contexts' => ['light', 'dark'], 'default' => 'light']]

Use Tokens
----------

CSS
~~~

With TwigBundle installed, call ``ux_token_css()`` once in the document head:

.. code-block:: twig

    {# templates/base.html.twig #}
    {% block stylesheets %}
        {{ ux_token_css() }}
    {% endblock %}

The bundle generates this CSS from the token files: you write no CSS file and
keep none in sync. ``ux_token_css()`` returns a complete ``<style>``
element; do not wrap it in another one. The token file renders:

.. code-block:: html

    <style>
    @property --dt-color-palette-blue-300 { syntax: '\3C color>'; inherits: true; initial-value: oklch(78% 0.11 255); }
    @property --dt-color-palette-blue-500 { syntax: '\3C color>'; inherits: true; initial-value: oklch(62% 0.18 255); }
    @property --dt-color-palette-slate-100 { syntax: '\3C color>'; inherits: true; initial-value: oklch(96% 0.01 255); }
    @property --dt-color-palette-slate-900 { syntax: '\3C color>'; inherits: true; initial-value: oklch(24% 0.02 255); }
    @property --dt-color-action-primary { syntax: '\3C color>'; inherits: true; initial-value: oklch(62% 0.18 255); }
    @property --dt-color-content-default { syntax: '\3C color>'; inherits: true; initial-value: oklch(24% 0.02 255); }

    :root {
      --dt-color-palette-blue-300: oklch(78% 0.11 255);
      --dt-color-palette-blue-500: oklch(62% 0.18 255);
      --dt-color-palette-slate-100: oklch(96% 0.01 255);
      --dt-color-palette-slate-900: oklch(24% 0.02 255);
      --dt-color-action-primary: oklch(62% 0.18 255);
      --dt-color-content-default: oklch(24% 0.02 255);
      --dt-dimension-radius-control: 0.375rem;
      --dt-dimension-spacing-md: 1rem;
    }
    </style>

Stylesheets read the variables and never mention the token file:

.. code-block:: css

    /* assets/styles/app.css */
    .button {
        background: var(--dt-color-action-primary);
        color: var(--dt-color-content-default);
        border-radius: var(--dt-dimension-radius-control);
        padding: var(--dt-dimension-spacing-md);
    }

States, pseudo-elements and media queries stay in the stylesheet, where CSS
supports them:

.. code-block:: css

    /* assets/styles/app.css */
    .link:hover,
    .link:focus-visible {
        color: var(--dt-color-action-primary);
    }

    .link::after {
        border-bottom: 1px solid var(--dt-color-action-primary);
    }

A few rules shape the output:

* Aliases are resolved first: ``--dt-color-action-primary`` holds the value,
  not a ``var()`` chain.
* Color, duration, number and ``px`` dimension tokens get an ``@property``
  rule, which types the variable and makes it animatable. A ``rem`` dimension
  gets none, since an ``@property`` initial value must not depend on a font
  size.
* ``\3C`` is the CSS escape of ``<``, so no token value can close the
  ``<style>`` element.
* Dots in a path become hyphens, after the ``css_prefix``. Two paths that give
  the same variable name fail the rendering.
* A typography, border, shadow or transition token writes its composite value
  and one variable per member: ``--dt-typography-heading`` comes with
  ``--dt-typography-heading-font-size`` and the other members. A shadow with
  several layers numbers them from 1.

Light and Dark
~~~~~~~~~~~~~~

With the Resolver of `Themes`_ and no ``scheme`` input configured,
``ux_token_css()`` renders both schemes. The light context fills ``:root``,
and only the variables whose value changes in the dark context follow:

.. code-block:: html

    <style>
    /* @property rules */

    :root {
      /* ... */
      --dt-color-action-primary: oklch(62% 0.18 255);
      --dt-color-content-default: oklch(24% 0.02 255);
      /* ... */
    }

    @media (prefers-color-scheme: dark) {
      :root:not([data-theme="light"]):not([data-theme="dark"]) {
        --dt-color-action-primary: oklch(78% 0.11 255);
        --dt-color-content-default: oklch(96% 0.01 255);
      }
    }

    :root[data-theme="dark"] {
      --dt-color-action-primary: oklch(78% 0.11 255);
      --dt-color-content-default: oklch(96% 0.01 255);
    }
    </style>

Stylesheets keep reading ``var(--dt-color-action-primary)``: the value
switches with the scheme. The page follows the operating system until
``data-theme="light"`` or ``data-theme="dark"`` is set on ``<html>``. To let a
visitor choose, set the attribute from the saved choice:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    <html data-theme="{{ app.request.cookies.get('theme', 'system') }}">

Any value other than ``light`` or ``dark``, here ``system``, keeps the
operating system preference. The attribute name is fixed.

The comparison runs variable by variable, after composite tokens are split: a
border whose color alone changes writes its value and its color, not its
width. A ``scheme`` input, configured or passed to the call, renders that one
context under ``:root``.

Light and dark are CSS concepts: the format only knows modifiers and contexts. When
the Resolver names them differently, the ``color_scheme`` option maps them:

.. code-block:: yaml

    # config/packages/ux_design_tokens.yaml
    ux_design_tokens:
        color_scheme:
            modifier: mode
            light: day
            dark: night

Stylesheet
~~~~~~~~~~

``ux_token_css()`` writes the CSS into every response. When the stylesheet is
the same for every visitor, let the browser cache it: the bundle also writes it
to ``var/design-tokens/tokens.css``, a plain CSS file that your own stylesheet
imports:

.. code-block:: css

    /* assets/styles/app.css */
    @import '../../var/design-tokens/tokens.css';

    /* ... your own styles */

CSS only accepts ``@import`` at the top of a stylesheet. This line works the
same way with AssetMapper, Symfony Reprise and Webpack Encore.

Pick one of the two ways, since each declares every variable:

* the same tokens for every visitor: import ``tokens.css``, which the browser
  caches;
* tokens that depend on the page or the request, such as an admin or a tenant:
  see `Areas and Tenants`_.

The file is generated from the token files, so leave it out of version
control, like the rest of ``var/``. ``cache:warmup`` writes it. In debug mode,
the bundle writes it again before a page is rendered, each time a token file or
the configuration changes. ``ux_token_css()`` inlines the same file while it is
up to date.

An editor completes ``var(--dt-...)`` in your stylesheets when it indexes this
file. Some editors exclude ``var/`` from the project; include
``var/design-tokens/`` again in that case.

AssetMapper
...........

The bundle registers the directory in AssetMapper, under the ``design-tokens``
namespace. AssetMapper rewrites the ``@import`` to the versioned URL of the
file, and ``asset-map:compile`` writes the stylesheet before it copies the
assets to ``public/assets/``:

.. code-block:: css

    /* public/assets/styles/app-86glg3p.css */
    @import "../design-tokens/tokens-8N5R9hk.css";

Symfony Reprise and Webpack Encore
..................................

The rules end up in the CSS file of the entry, which
``reprise_entry_link_tags()`` or ``encore_entry_link_tags()`` already loads. In
dev, keep the watch mode or the dev server of your bundler running, so it
rebuilds when the file changes.

The file must exist before the bundler runs. In dev, the first request writes
it. On a fresh checkout, in CI and for production, warm up the cache before the
build:

.. code-block:: terminal

    $ php bin/console cache:warmup
    $ npm run build

With a multi-stage Docker build, copy ``var/design-tokens/`` from the PHP stage
into the Node.js stage before that build.

Areas and Tenants
~~~~~~~~~~~~~~~~~

A public site, a customer area and an admin share a brand, not a look: the
customer area is softer, the admin denser. Each one is a context of an
``area`` modifier. The brand file stays the only source, and each area
overrides what sets it apart. ``design/account.tokens.json`` rounds the
controls:

.. code-block:: json

    {
        "dimension": {
            "radius": {
                "control": { "$value": { "value": 0.75, "unit": "rem" } }
            }
        }
    }

``design/admin.tokens.json`` squares them and tightens the spacing:

.. code-block:: json

    {
        "dimension": {
            "radius": {
                "control": { "$value": { "value": 0.125, "unit": "rem" } }
            },
            "spacing": {
                "md": { "$value": { "value": 0.5, "unit": "rem" } }
            }
        }
    }

The Resolver of `Themes`_ gets the ``area`` modifier, before ``scheme`` so that
dark mode applies to every area:

.. code-block:: json

    {
        "version": "2025.10",
        "sets": {
            "brand": { "sources": [{ "$ref": "brand.tokens.json" }] }
        },
        "modifiers": {
            "area": {
                "contexts": {
                    "site": [],
                    "account": [{ "$ref": "account.tokens.json" }],
                    "admin": [{ "$ref": "admin.tokens.json" }]
                },
                "default": "site"
            },
            "scheme": {
                "contexts": {
                    "light": [],
                    "dark": [{ "$ref": "dark.tokens.json" }]
                },
                "default": "light"
            }
        },
        "resolutionOrder": [
            { "$ref": "#/sets/brand" },
            { "$ref": "#/modifiers/area" },
            { "$ref": "#/modifiers/scheme" }
        ]
    }

The site keeps the default context: ``tokens.css`` and ``ux_token_css()``
without inputs serve it. Every other area loads its own tokens instead of
those of the site.

Customer Area
.............

The layout of the area renders its context, in place of the stylesheet of the
site:

.. code-block:: html+twig

    {# templates/account/layout.html.twig #}
    {% extends 'base.html.twig' %}

    {% block stylesheets %}
        {{ ux_token_css({area: 'account'}) }}
        <link rel="stylesheet" href="{{ asset('styles/account.css') }}">
    {% endblock %}

``assets/styles/account.css`` holds the styles of the area, and does not
import ``tokens.css``. The CSS follows every change of a token file, dark mode
included, but the browser does not cache it: a few kilobytes on each page.

To let the browser cache it, export it when you build the assets, into the
directory of ``tokens.css``:

.. code-block:: terminal

    $ php bin/console ux:design-tokens:export css var/design-tokens/account.css --input=area=account

Then import it at the top of the stylesheet of the area:

.. code-block:: css

    /* assets/styles/account.css */
    @import '../../var/design-tokens/account.css';

AssetMapper versions it like ``tokens.css``, and bundlers read it the same
way. Nothing writes it again when a token changes: run the command in the
build, before ``asset-map:compile`` or the bundler, and again in dev after
editing a token file.

Admin
.....

An admin built with its own templates works like the customer area.
EasyAdmin 5.11 and later has a theme configured in PHP instead: give it the
values of the tokens, and the admin follows the brand in both schemes::

    // src/Controller/Admin/DashboardController.php
    namespace App\Controller\Admin;

    use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
    use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
    use EasyCorp\Bundle\EasyAdminBundle\Config\Theme;
    use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
    use Symfony\UX\DesignTokens\TokenRegistryInterface;

    #[AdminDashboard(routePath: '/admin', routeName: 'admin')]
    final class DashboardController extends AbstractDashboardController
    {
        public function __construct(private readonly TokenRegistryInterface $tokens)
        {
        }

        public function configureDashboard(): Dashboard
        {
            $light = ['area' => 'admin', 'scheme' => 'light'];
            $dark = ['area' => 'admin', 'scheme' => 'dark'];

            return Dashboard::new()
                ->setTitle('Acme')
                ->setTheme(Theme::new()
                    ->primaryColor(
                        (string) $this->tokens->get('color.action.primary', $light),
                        dark: (string) $this->tokens->get('color.action.primary', $dark),
                    )
                    ->radius((string) $this->tokens->get('dimension.radius.control', $light))
                );
        }
    }

EasyAdmin accepts hexadecimal, ``rgb()``, ``hsl()`` and ``oklch()`` colors
without alpha, and lengths in ``px`` or ``rem``. For a color in another color
space, such as ``color(srgb ...)``, pass its ``hex`` fallback:
``$token->getValue()['hex']``.

Tenant
......

A tenant is known only per request, and there may be too many to export. With
a ``brand`` modifier that has one context per tenant, the layout can render the
tokens of the current one with ``ux_token_css({brand: app.user.brand})``.

To let the browser cache them, serve them from a controller. ``CssDumper``
writes the CSS of resolved tokens without the ``<style>`` element: ``dump()``
writes one resolution to ``:root``, and ``dumpColorSchemes()`` adds the dark
block of `Light and Dark`_::

    // src/Controller/BrandStylesheetController.php
    namespace App\Controller;

    use Symfony\Component\HttpFoundation\Request;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
    use Symfony\Component\Routing\Attribute\Route;
    use Symfony\UX\DesignTokens\Dumper\CssDumper;
    use Symfony\UX\DesignTokens\Exception\ResolverException;
    use Symfony\UX\DesignTokens\TokenRegistryInterface;

    final class BrandStylesheetController
    {
        #[Route('/brands/{brand}/tokens.css', name: 'brand_tokens')]
        public function __invoke(Request $request, string $brand, TokenRegistryInterface $tokens): Response
        {
            try {
                $css = new CssDumper('dt')->dumpColorSchemes(
                    $tokens->resolve(['brand' => $brand, 'scheme' => 'light']),
                    $tokens->resolve(['brand' => $brand, 'scheme' => 'dark']),
                );
            } catch (ResolverException) {
                throw new NotFoundHttpException();
            }

            $response = new Response($css, headers: [
                'Content-Type' => 'text/css; charset=utf-8',
                'Cache-Control' => 'public, no-cache',
            ]);
            $response->setEtag(hash('xxh128', $css));
            $response->isNotModified($request);

            return $response;
        }
    }

The base template links the stylesheet of the current tenant:

.. code-block:: html+twig

    {# templates/base.html.twig #}
    <link rel="stylesheet" href="{{ path('brand_tokens', {brand: app.user.brand}) }}">

An unknown tenant fails the resolution, and the controller answers 404. The
prefix given to ``CssDumper`` must match ``css_prefix``. ``no-cache`` makes the
browser ask again on each page, and the ETag turns the answer into an empty
``304`` while the tokens stay the same.

Twig
~~~~

Custom properties do not reach everywhere: an email client, a PDF, an SVG
attribute or a ``<meta>`` tag needs the value itself. ``ux_token()`` returns
one token, and printing it gives its CSS value:

.. code-block:: html+twig

    {# templates/components/logo.html.twig #}
    <svg viewBox="0 0 16 16" aria-hidden="true">
        <circle cx="8" cy="8" r="8" fill="{{ ux_token('color.action.primary') }}"/>
    </svg>

Here it prints ``oklch(62% 0.18 255)``. A missing path fails the render.

Many email clients, Outlook on Windows among them, do not support
``oklch()``. In an email, print the ``hex`` fallback of the color instead:

.. code-block:: html+twig

    {# templates/email/welcome.html.twig #}
    <h1 style="color: {{ ux_token('color.action.primary').value.hex }}">Welcome</h1>

``.value`` is the structured value of the token (see `PHP`_), and ``hex`` the
optional fallback of `Format`_: give one to every color an email uses.

PHP
~~~

Inject ``TokenRegistryInterface``::

    // src/Mailer/BrandMailer.php
    namespace App\Mailer;

    use Symfony\UX\DesignTokens\TokenRegistryInterface;

    final class BrandMailer
    {
        public function __construct(private readonly TokenRegistryInterface $tokens)
        {
        }

        public function brandColor(): string
        {
            // "oklch(62% 0.18 255)"
            return (string) $this->tokens->get('color.action.primary');
        }
    }

Casting to a string is the output edge. Before it, the token keeps its structured
value::

    $token = $this->tokens->get('color.action.primary');

    $token->getType();  // "color"
    $token->getValue(); // ['colorSpace' => 'oklch', 'components' => [0.62, 0.18, 255], 'hex' => '#2885ef']

A token also exposes ``getDescription()``, ``getExtensions()``,
``isDeprecated()`` and ``getDeprecationMessage()``. The registry offers:

============================ ==============================================================
Method                       Returns
============================ ==============================================================
``get($path)``               The token, or throws ``TokenNotFoundException``
``find($path)``              The token, or ``null``
``has($path)``               Whether the path names a token, not a group
``resolve()``                Every token, keyed by its dot-notation path, as ``ResolvedTokens``
``getModifiers()``           The Resolver modifiers, with their contexts and default
``getPermutations()``        Every combination of inputs the Resolver can produce
============================ ==============================================================

``TokenNotFoundException::getPath()`` returns the path that did not resolve.

Commands
--------

Export
~~~~~~

The bundle keeps one stylesheet up to date, for the default selection of the
application: see `Stylesheet`_. When another tool needs the tokens, in another
format or for another selection, export them to a file with
``ux:design-tokens:export``. The command takes a format and an output path;
without a path, the result goes to standard output.

Every format is generated from the resolved tokens, so none keeps the
authoring structure of the source files:

============== ================================ =========================================================
Format         For                              Keeps
============== ================================ =========================================================
``css``        Browsers                         Final values, light and dark as in ``ux_token_css()``
``javascript`` Browser and Node.js code         Final CSS values by path, in a dependency-free module
``dtcg``       Other design token tools         Structured values, types and metadata; aliases resolved
============== ================================ =========================================================

The export uses the configured resolution. ``--input`` selects another
context, once per modifier:

.. code-block:: terminal

    $ php bin/console ux:design-tokens:export css build/dark.css --input=scheme=dark

CSS Format
..........

.. code-block:: terminal

    $ php bin/console ux:design-tokens:export css public/build/tokens.css

The file holds the rules that ``ux_token_css()`` renders, without the
``<style>`` element, so ``<`` needs no escape:

.. code-block:: css

    /* public/build/tokens.css */
    @property --dt-color-palette-blue-500 { syntax: '<color>'; inherits: true; initial-value: oklch(62% 0.18 255); }
    /* ... */

    :root {
      --dt-color-palette-blue-500: oklch(62% 0.18 255);
      /* ... */
      --dt-dimension-spacing-md: 1rem;
    }

With a ``scheme`` modifier, it also holds the dark blocks of
`Light and Dark`_. ``--css-prefix`` overrides ``css_prefix`` for one export.

JavaScript Format
.................

.. code-block:: terminal

    $ php bin/console ux:design-tokens:export javascript assets/generated/tokens.js

The module exports a frozen ``tokens`` object, keyed by path, and a
``token()`` function that throws on an unknown path:

.. code-block:: javascript

    // assets/generated/tokens.js
    export const tokens = Object.freeze(JSON.parse("{\"color.palette.blue-300\":\"oklch(78% 0.11 255)\",...,\"dimension.spacing.md\":\"1rem\"}"));

    export function token(path) {
        if (!Object.hasOwn(tokens, path)) {
            throw new Error(`Unknown design token: "${path}".`);
        }

        return tokens[path];
    }

Values are the CSS values, ready for a style or a canvas:

.. code-block:: javascript

    import { token, tokens } from './generated/tokens.js';

    document.documentElement.style.setProperty('--preview-accent', token('color.action.primary'));
    console.log(tokens['dimension.spacing.md']); // "1rem"

Token File Format
.................

.. code-block:: terminal

    $ php bin/console ux:design-tokens:export dtcg build/brand.tokens.json

The file is a token file in the same format, that another tool can import. Every token carries
its ``$type``, and an alias carries the value it points at. One token of the
file:

.. code-block:: json

    {
        "color": {
            "action": {
                "primary": {
                    "$type": "color",
                    "$value": {
                        "colorSpace": "oklch",
                        "components": [0.62, 0.18, 255],
                        "hex": "#2885ef"
                    }
                }
            }
        }
    }

Custom Format
.............

A format the bundle does not ship, such as the color resources of an Android
app, is a class that implements ``DumperInterface`` and carries the
``#[AsDesignTokensDumper]`` attribute. The attribute names the format::

    // src/DesignTokens/AndroidColorsDumper.php
    namespace App\DesignTokens;

    use Symfony\UX\DesignTokens\Attribute\AsDesignTokensDumper;
    use Symfony\UX\DesignTokens\Dumper\DumperInterface;
    use Symfony\UX\DesignTokens\ResolvedTokens;
    use Symfony\UX\DesignTokens\Token\ColorToken;

    #[AsDesignTokensDumper(format: 'android')]
    final class AndroidColorsDumper implements DumperInterface
    {
        public function dump(ResolvedTokens $tokens, array $options = []): string
        {
            $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<resources>\n";

            foreach ($tokens as $path => $token) {
                $hex = $token instanceof ColorToken ? $token->getValue()['hex'] ?? null : null;
                if (null !== $hex) {
                    $xml .= sprintf("    <color name=\"%s\">%s</color>\n", strtr($path, '.-', '__'), $hex);
                }
            }

            return $xml."</resources>\n";
        }
    }

The dumper receives the tokens of one resolution, keyed by path, and writes
one file. The new format works with the same command:

.. code-block:: terminal

    $ php bin/console ux:design-tokens:export android app/src/main/res/values/colors.xml

It writes the ``hex`` fallback of each color:

.. code-block:: xml

    <!-- app/src/main/res/values/colors.xml -->
    <?xml version="1.0" encoding="UTF-8"?>
    <resources>
        <color name="color_palette_blue_300">#87bafd</color>
        <color name="color_palette_blue_500">#2885ef</color>
        <color name="color_palette_slate_100">#edf2f9</color>
        <color name="color_palette_slate_900">#192029</color>
        <color name="color_action_primary">#2885ef</color>
        <color name="color_content_default">#192029</color>
    </resources>

Android reads dark colors from ``values-night/``. The dark scheme is a second
export with ``--input``:

.. code-block:: terminal

    $ php bin/console ux:design-tokens:export android app/src/main/res/values-night/colors.xml --input=scheme=dark

With the Resolver of `Themes`_, that file gives ``color_action_primary`` the
value ``#87bafd`` and ``color_content_default`` the value ``#edf2f9``.

Lint
~~~~

``lint:design-tokens`` validates token and Resolver documents. Without
arguments, it lints the configured files, then checks that the application's
own resolution succeeds:

.. code-block:: terminal

    $ php bin/console lint:design-tokens
    $ php bin/console lint:design-tokens design/
    $ php bin/console lint:design-tokens design/theme.resolver.json --format=json

A Resolver document is checked in every permutation, so an alias that breaks
only in a context nobody configured still fails. On GitHub Actions, the output
defaults to annotations (``--format=github``).

In a layered theme, a file can alias a token that another file defines:
``design/foundation.tokens.json`` points at ``color.palette.brand``, which only
the brand files define. When the same run lints the Resolver that uses such a
file, the file is checked for everything but those references, and the
Resolver checks them. Lint the directory, or the file with its Resolver:

.. code-block:: terminal

    $ php bin/console lint:design-tokens design/foundation.tokens.json design/theme.resolver.json

A file linted without the Resolver that completes it must resolve on its own.

``--fix`` rewrites each valid document in canonical form: four-space
indentation, unescaped Unicode and slashes, and one final newline. It keeps
references, metadata and entry order, and resolves nothing. Gate it in CI like
any formatter:

.. code-block:: terminal

    $ php bin/console lint:design-tokens design/ --fix
    $ git diff --exit-code design/

Debug
~~~~~

``debug:design-tokens`` prints the resolved tokens, optionally under a path
prefix. ``--sources`` names the file each value comes from, and the files it
replaced:

.. code-block:: terminal

    $ php bin/console debug:design-tokens color.action --sources

.. code-block:: text

     ---------------------- ------- --------------------- -------------------------- ---------- -------------
      Path                   Type    CSS value             Source                     Replaced   Description
     ---------------------- ------- --------------------- -------------------------- ---------- -------------
      color.action.primary   color   oklch(62% 0.18 255)   design/brand.tokens.json
     ---------------------- ------- --------------------- -------------------------- ---------- -------------

Configuration
-------------

.. code-block:: yaml

    # config/packages/ux_design_tokens.yaml
    ux_design_tokens:
        paths:
            - '%kernel.project_dir%/design/base.tokens.json'
            - '%kernel.project_dir%/design/brand.tokens.json'
        color_scheme:
            modifier: scheme
            light: light
            dark: dark
        css_prefix: dt
        dump_directory: '%kernel.project_dir%/var/design-tokens'

========================= ================ ========================================== =====================================
Option                    Type             Default                                    Purpose
========================= ================ ========================================== =====================================
``paths``                 list of strings  ``[]``                                     Token files, merged in order
``resolver.path``         string or null   ``null``                                   Resolver document
``resolver.inputs``       map              ``{}``                                     Context selected per modifier
``color_scheme.modifier`` string           ``scheme``                                 Modifier of the color schemes
``color_scheme.light``    string           ``light``                                  Context written to ``:root``
``color_scheme.dark``     string           ``dark``                                   Context written for dark
``css_prefix``            string           ``dt``                                     Prefix of the CSS variables
``dump_directory``        string           ``%kernel.project_dir%/var/design-tokens`` Directory of the generated stylesheet
========================= ================ ========================================== =====================================

The bundle reads nothing until ``paths`` or ``resolver.path`` is set.

A path is absolute or relative to the project directory, and may use container
parameters. Every configured file is tracked, so editing it rebuilds the
container. Environment variables work in paths and Resolver inputs:

.. code-block:: yaml

    # config/packages/ux_design_tokens.yaml
    ux_design_tokens:
        resolver:
            path: '%env(resolve:DESIGN_TOKENS_RESOLVER)%'
            inputs:
                scheme: '%env(DESIGN_TOKENS_SCHEME)%'

.. caution::

    A path built from an environment variable must be **absolute**, or start
    with ``%kernel.project_dir%``: its value is unknown while the container
    compiles. Such a file is not tracked either, so run ``cache:clear`` after
    changing it.

A ``$ref`` can point at another document, and that document is read as data.
Reads are confined to the project directory and the directories of the
configured files, symlinks resolved. To read documents from elsewhere, such as
an object store, decorate the service aliased on
``Symfony\UX\DesignTokens\Resolver\DocumentLoaderInterface``.

Each resolution is stored in the system cache the first time it is needed, and
``cache:clear`` empties it. In debug mode, a resolution is computed again when
one of the documents it read changes.

.. _`Design Tokens Format 2025.10`: https://www.designtokens.org/tr/2025.10/
