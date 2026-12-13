Configuration reference
=======================

Every option of the bundle, with its default value:

.. code-block:: yaml

    # config/packages/ux_css.yaml
    ux_css:
        # "panda" adds the default tokens of Panda CSS under your tokens
        default_tokens: null

        # Raw values, grouped by category: colors, spacing, sizes, radii,
        # fontSizes, fontWeights, lineHeights, letterSpacings, fonts, shadows,
        # borders, borderWidths, blurs, zIndex, opacity, cursor, aspectRatios,
        # gradients, assets, animations, containerNames, durations, easings
        tokens: {}

        # References to other tokens, like "{colors.blue.500}". A value with a
        # "base" key changes with the conditions it lists.
        semantic_tokens: {}

        # Added to the default conditions, or replacing the one with the same
        # name: a selector with "&", or an at-rule
        conditions: {}

        # Minimum widths, replacing the default breakpoints
        breakpoints: {}

        # Properties that css() does not know, with a "class_name" and the
        # "values" they take. One with the name of a default property is merged
        # into it
        utilities: {}

        # Only accept tokens for properties bound to a token category; other
        # values must be written between brackets
        strict_tokens: true

        # Only accept the keywords of a property whose values are keywords
        strict_property_values: true

        # Write a CSS reset in the "reset" layer: true, or a "scope" (a
        # selector) with a "level" ("parent" or "element")
        preflight: false

        # Files, and directories of CSS, JavaScript and TypeScript files, that
        # may use the CSS variable of a token. Outside of debug, a token is only
        # written when the stylesheet, a template or one of these files uses it
        token_usage_paths:
            - '%kernel.project_dir%/assets'

        # Values to write to the stylesheet even when no template uses them,
        # for css() calls with values only known at runtime
        static_css:
            css:
                -
                    # The values of each property, or "*" for every value it
                    # declares
                    properties: {}

                    # Conditions and breakpoints each value is also written for
                    conditions: []

                    # Also write each value for every breakpoint
                    responsive: false

``php bin/console config:dump-reference ux_css`` prints the same reference.

default_tokens
--------------

**type**: ``string`` **default**: ``null``

When set to ``panda``, this adds the default tokens of Panda CSS under the
project's tokens. See :doc:`tokens`.

tokens
------

**type**: ``array`` **default**: ``[]``

Raw token values, by category, then by name. Names can be nested in groups.
See :doc:`tokens`.

semantic_tokens
---------------

**type**: ``array`` **default**: ``[]``

Tokens that refer to other tokens with ``{category.path}``. A value with a
``base`` key is a conditional value. See :doc:`tokens`.

conditions
----------

**type**: ``array`` **default**: ``[]``

Conditions to add to the default ones of Panda CSS, or to replace them. The
name is written without the leading underscore. See :doc:`conditions`.

breakpoints
-----------

**type**: ``array`` **default**: ``[]``

Breakpoint names and their minimum widths. When set, the list replaces the
default breakpoints (``sm``, ``md``, ``lg``, ``xl``, ``2xl``). See
:doc:`conditions`.

utilities
---------

**type**: ``array`` **default**: ``[]``

Properties to add to the ones ``css()`` knows, by name in camelCase. Each one
takes:

``class_name``
    The start of its class names: with ``class_name: stg``, the class of
    ``scrollTargetGroup: 'auto'`` is ``stg_auto``. The property name in
    kebab-case when not set.

``values``
    What it accepts. Any value when not set. One of:

    * a list of values, like ``[none, auto]``;
    * a token category, like ``spacing``: the property takes the tokens of
      that category, as ``p`` does;
    * a map of names to CSS values, like ``{ on: auto, off: none }``: the
      template uses the name and the stylesheet gets the value.

A property with the name of a default one, like ``padding``, only replaces
the keys it sets. The other ones, like its ``p`` shorthand, are kept. See
:doc:`css-function`.

strict_tokens
-------------

**type**: ``boolean`` **default**: ``true``

When enabled, a property bound to a token category only accepts the tokens of
that category, and other values must be written between square brackets. When
disabled, any string is accepted as is. This is the ``strictTokens`` option of
Panda CSS, which Panda disables by default.

strict_property_values
----------------------

**type**: ``boolean`` **default**: ``true``

When enabled, a property whose values are keywords, such as ``display`` or
``position``, only accepts those keywords. This is the
``strictPropertyValues`` option of Panda CSS, which Panda disables by default.

preflight
---------

**type**: ``boolean`` or ``array`` **default**: ``false``

When enabled, the stylesheet starts with a CSS reset, in the ``reset`` layer,
and declares ``@layer reset, tokens, utilities;``. This is the ``preflight``
option of Panda CSS. See :doc:`preflight`.

.. code-block:: yaml

    # config/packages/ux_css.yaml
    ux_css:
        # the reset applies to the whole page
        preflight: true

        # or to what is inside the elements that match the scope
        preflight:
            scope: '.reset'
            level: parent

``scope``
    A CSS selector that limits the reset to a part of the page. Without it, the
    reset applies to the whole page.

``level``
    ``parent`` (the default) writes the reset for the elements inside the
    scope, and ``element`` writes it for the elements that match the scope.
    Setting ``level`` requires a ``scope``.

token_usage_paths
-----------------

**type**: ``array`` **default**: ``['%kernel.project_dir%/assets']``

Paths read for the CSS variables of tokens, as in ``var(--colors-primary)``.
Outside of debug mode, the tokens they use are written to the stylesheet.

A path can be:

* a directory, read for its CSS, JavaScript and TypeScript files (``.css``,
  ``.js``, ``.mjs``, ``.jsx``, ``.ts`` and ``.tsx``);
* a file, read whatever its extension.

A path that does not exist is ignored. See :doc:`production`.

static_css
----------

**type**: ``array`` **default**: ``{ css: [] }``

Rules to write to the stylesheet whether or not a template uses them. Each
entry of ``css`` takes:

``properties``
    The values to write for each property. ``*`` stands for every value the
    property declares.

``conditions``
    Conditions (without the underscore) and breakpoints under which each value
    is also written.

``responsive``
    When ``true``, each value is also written for every breakpoint.

See :doc:`dynamic-styles`.
