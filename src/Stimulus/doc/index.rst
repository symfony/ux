Symfony UX Stimulus
===================

Symfony UX Stimulus is a fork of `Stimulus`_, maintained by
`the Symfony UX initiative`_. It keeps the Stimulus API and the HTML
attributes (``data-controller``, ``data-action``, ...): an existing controller
runs on it unchanged.

It ships as the ``symfony/ux-stimulus`` Composer package and the
``@symfony/ux-stimulus`` npm package.

Installation
------------

.. code-block:: terminal

    $ composer require symfony/ux-stimulus

In Symfony UX 3.x, the UX packages and third-party controllers still import
``@hotwired/stimulus``. To run them on this package, make that name resolve to
it. Keep importing ``@hotwired/stimulus`` in your own controllers too, so that
one copy of Stimulus is loaded.

Using with AssetMapper
~~~~~~~~~~~~~~~~~~~~~~

In ``importmap.php``, replace the ``@hotwired/stimulus`` entry with a path to
the package::

    // importmap.php
    return [
        // ...
        '@hotwired/stimulus' => [
            'path' => './vendor/symfony/ux-stimulus/assets/dist/stimulus.js',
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
            "@hotwired/stimulus": "npm:@symfony/ux-stimulus@^3"
        }
    }

Then run:

.. code-block:: terminal

    $ npm install --force

Reference
---------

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
