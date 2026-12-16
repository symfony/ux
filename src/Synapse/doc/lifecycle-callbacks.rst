
Lifecycle Callbacks
===================

Special methods called *lifecycle callbacks* allow you to respond whenever a
controller or certain targets connects to and disconnects from the document.

.. code-block:: javascript

    import { Controller } from "@hotwired/stimulus"

    export default class extends Controller {
      connect() {
        // …
      }
    }

Methods
-------

You may define any of the following methods in your controller:

================================================  ==========================================================================
Method                                            Invoked by Synapse…
================================================  ==========================================================================
initialize()                                      Once, when the controller is first instantiated
[name]TargetConnected(target: Element)            Anytime a target is connected to the DOM
[name]TargetChanged(mutations: MutationRecord[])  After a batch of changes to targets of that name or their descendants
elementChanged(mutations: MutationRecord[])       After a batch of changes to the controller element or its descendants
connect()                                         Anytime the controller is connected to the DOM
[name]TargetDisconnected(target: Element)         Anytime a target is disconnected from the DOM
disconnect()                                      Anytime the controller is disconnected from the DOM
================================================  ==========================================================================

Connection
----------

A controller is *connected* to the document when both of the following
conditions are true:

* its element is present in the document (i.e., a descendant of
  ``document.documentElement``, the ``<html>`` element)
* its identifier is present in the element's ``data-controller`` attribute

When a controller becomes connected, Synapse calls its ``connect()`` method.

Actions
~~~~~~~

Synapse starts listening for a controller's :doc:`actions <actions>` when the
controller connects, before calling its ``connect()`` method. The
``initialize()`` method runs earlier, before any of the controller's actions
are bound.

This means that events dispatched synchronously from ``initialize()``, for
example with :ref:`this.dispatch() <synapse-cross-controller-events>`, won't
invoke actions that route to the same controller. Dispatch them from
``connect()`` instead:

.. code-block:: html

    <div data-controller="greeter" data-action="greeter:ready->greeter#greet">…</div>

.. code-block:: javascript

    import { Controller } from "@hotwired/stimulus"

    export default class extends Controller {
      initialize() {
        this.dispatch("ready") // greet() is not called
      }

      connect() {
        this.dispatch("ready") // greet() is called
      }

      greet() {
        // …
      }
    }

Targets
~~~~~~~

A target is *connected* to the document when both of the following conditions
are true:

* its element is present in the document as a descendant of its corresponding
  controller's element
* its identifier is present in the element's ``data-{identifier}-target``
  attribute

When a target becomes connected, Synapse calls its controller's
``[name]TargetConnected()`` method, passing the target element as a parameter.
The ``[name]TargetConnected()`` lifecycle callbacks will fire *before* the
controller's ``connect()`` callback.

.. _synapse-changes:

Changes
~~~~~~~

Synapse observes changes to a controller's element and its targets only when
the controller defines the corresponding callback.

When the controller element or any of its descendants change, Synapse calls
the controller's ``elementChanged()`` method. When a target element or any of
its descendants change, Synapse calls the controller's ``[name]TargetChanged()``
method. Both methods receive an array of `MutationRecord`_ instances as their
only argument.

.. code-block:: javascript

    import { Controller } from "@hotwired/stimulus"

    export default class extends Controller {
      static targets = [ "item" ]

      elementChanged(mutations) {
        // …
      }

      itemTargetChanged(mutations) {
        // …
      }
    }

Synapse observes changes to the controller element from the moment the
controller connects until it disconnects. Synapse delivers changes in batches
after the synchronous code that made them finishes. Changes made by the
callbacks themselves can trigger another call, so avoid unconditionally
modifying the element or target from within them.

Disconnection
-------------

A connected controller will later become *disconnected* when either of the
preceding conditions becomes false, such as under any of the following
scenarios:

* the element is explicitly removed from the document with
  ``Node#removeChild()`` or ``ChildNode#remove()``
* one of the element's parent elements is removed from the document
* one of the element's parent elements has its contents replaced by
  ``Element#innerHTML=``
* the element's ``data-controller`` attribute is removed or modified
* the document installs a new ``<body>`` element, such as during a
  `Symfony UX Turbo`_ page change

When a controller becomes disconnected, Synapse calls its ``disconnect()``
method.

Targets
~~~~~~~

A connected target will later become *disconnected* when either of the
preceding conditions becomes false, such as under any of the following
scenarios:

* the element is explicitly removed from the document with
  ``Node#removeChild()`` or ``ChildNode#remove()``
* one of the element's parent elements is removed from the document
* one of the element's parent elements has its contents replaced by
  ``Element#innerHTML=``
* the element's ``data-{identifier}-target`` attribute is removed or modified
* the document installs a new ``<body>`` element, such as during a
  `Symfony UX Turbo`_ page change

When a target becomes disconnected, Synapse calls its controller's
``[name]TargetDisconnected()`` method, passing the target element as a
parameter. The ``[name]TargetDisconnected()`` lifecycle callbacks will fire
*after* the controller's ``disconnect()`` callback.

Reconnection
------------

A disconnected controller may become connected again at a later time.

When this happens, such as after removing the controller's element from the
document and then re-attaching it, Synapse will reuse the element's previous
controller instance, calling its ``connect()`` method multiple times.

Similarly, a disconnected target may be connected again at a later time.
Synapse will invoke its controller's ``[name]TargetConnected()`` method
multiple times.

Order and Timing
----------------

Synapse watches the page for changes asynchronously using the `DOM MutationObserver API`_.

This means that Synapse calls your controller's lifecycle methods
asynchronously after changes are made to the document, in the next `microtask`_
following each change.

Lifecycle methods still run in the order they occur, so two calls to a
controller's ``connect()`` method will always be separated by one call to
``disconnect()``. Similarly, two calls to a controller's
``[name]TargetConnected()`` for a given target will always be separated by one
call to ``[name]TargetDisconnected()`` for that same target.

.. _`DOM MutationObserver API`: https://developer.mozilla.org/en-US/docs/Web/API/MutationObserver
.. _`microtask`: https://jakearchibald.com/2015/tasks-microtasks-queues-and-schedules/
.. _`Symfony UX Turbo`: https://symfony.com/bundles/ux-turbo/current/index.html
.. _`MutationRecord`: https://developer.mozilla.org/en-US/docs/Web/API/MutationRecord
