Symfony UX Synapse
==================

Symfony UX Synapse is a fork of `Stimulus`_, maintained by
`the Symfony UX initiative`_. It keeps the Stimulus API and the HTML
attributes (``data-controller``, ``data-action``, ...): an existing controller
runs on it unchanged.

It ships as the ``symfony/ux-synapse`` Composer package and the
``@symfony/ux-synapse`` npm package.

Installation
------------

.. code-block:: terminal

    $ composer require symfony/ux-synapse

In Symfony UX 3.x, the UX packages and third-party controllers still import
``@hotwired/stimulus``. To run them on this package, make that name resolve to
it. Keep importing ``@hotwired/stimulus`` in your own controllers too, so that
one copy of Stimulus is loaded.

Using with AssetMapper
~~~~~~~~~~~~~~~~~~~~~~

In ``importmap.php``, add or replace the ``@hotwired/stimulus`` entry with a
path to the package::

    // importmap.php
    return [
        // ...
        '@hotwired/stimulus' => [
            'path' => './vendor/symfony/ux-synapse/assets/dist/synapse.js',
        ],
    ];

.. caution::

    ``importmap:require`` replaces this entry with a ``version`` entry when it
    installs a package that depends on ``@hotwired/stimulus``. Check the entry
    after running the command.

Using with a Bundler
~~~~~~~~~~~~~~~~~~~~

With `Symfony Reprise`_ or `Webpack Encore`_, add an alias in ``package.json``:

.. code-block:: json

    {
        "dependencies": {
            "@hotwired/stimulus": "npm:@symfony/ux-synapse@^3"
        }
    }

Then run:

.. code-block:: terminal

    $ npm install --force

Switching from StimulusBundle
-----------------------------

This bundle replaces StimulusBundle. It provides the same Twig functions, PHP
service and configuration. Composer never installs both packages.

#. Commit your changes, then install the package:

   .. code-block:: terminal

       $ composer require symfony/ux-synapse

   If ``symfony/stimulus-bundle`` is still in your ``composer.json`` file, remove
   it now. Do not remove it first, or Symfony Flex deletes your controllers:

   .. code-block:: terminal

       $ composer remove symfony/stimulus-bundle

#. Make ``@hotwired/stimulus`` resolve to this package, as explained above.
   Without this step, your application keeps running on Stimulus.

#. With AssetMapper, check that ``assets/stimulus_bootstrap.js`` imports the new
   loader:

   .. code-block:: diff

       - import { startStimulusApp } from '@symfony/stimulus-bundle';
       + import { startStimulusApp } from '@symfony/ux-synapse/loader';

   Then check that ``importmap.php`` has no ``@symfony/stimulus-bundle`` entry.
   Symfony Flex 2.12 and newer versions remove it. Older versions keep it. If
   the entry is still there, remove it. Its file is gone, so a leftover entry
   makes every page fail.

#. If your application does not use Symfony Flex, replace the bundle in
   ``config/bundles.php``:

   .. code-block:: diff

       - Symfony\UX\StimulusBundle\StimulusBundle::class => ['all' => true],
       + Symfony\UX\Synapse\UXSynapseBundle::class => ['all' => true],

   Do not keep both lines. They name the same bundle, and Symfony 7.4 refuses
   to register a bundle twice.

These StimulusBundle names keep working until Symfony UX 4.0:

* the ``StimulusBundle``, ``StimulusHelper``, ``StimulusAttributes`` and
  ``StimulusTwigExtension`` classes;
* the ``stimulus.helper`` and ``stimulus.twig_extension`` services;
* the ``stimulus`` configuration key.

If you configure both the ``stimulus`` and ``ux_synapse`` keys, ``ux_synapse``
always wins. This is also true when a third-party bundle sets ``ux_synapse``.

If you wrote a bundle or a compiler pass that uses StimulusBundle, check two
things:

* the old service ids are now aliases. Call ``findDefinition()`` to get their
  definition, because ``getDefinition()`` does not accept an alias;
* the ``kernel.bundles`` parameter contains ``UXSynapseBundle``, and no longer
  ``StimulusBundle``.

Reference
---------

* :doc:`symfony` (loading controllers, Twig functions, PHP service,
  configuration)
* :doc:`controllers` (controllers, identifiers, registration, cross-controller
  events)
* :doc:`lifecycle-callbacks` (initialize, connect, disconnect)
* :doc:`actions` (handling DOM events)
* :doc:`targets` (referencing important elements)
* :doc:`outlets` (referencing other controllers)
* :doc:`values` (typed data attributes)
* :doc:`css-classes` (CSS classes by logical name)
* :doc:`using-typescript` (typing controllers)
* :doc:`typed-controllers` (typing controllers from a definition object)

Backward Compatibility Promise
------------------------------

This bundle aims to follow the same Backward Compatibility promise as the
Symfony framework:

https://symfony.com/doc/current/contributing/code/bc.html

The promise covers what this documentation describes; other exports of the npm
package are internal.

.. _`Stimulus`: https://github.com/hotwired/stimulus
.. _`the Symfony UX initiative`: https://ux.symfony.com/
.. _`Symfony Reprise`: https://github.com/symfony/reprise
.. _`Webpack Encore`: https://symfony.com/doc/current/frontend/encore/index.html
