Typed Controllers
=================

With TypeScript, a controller declares its targets, values and classes twice:
once in the ``static`` properties that Synapse reads, and once in ``declare``
lines that give their types (see :doc:`using-typescript`).

``TypedController()`` builds the controller class from one definition object
instead, and TypeScript types the members Synapse generates from it:

.. code-block:: typescript

    import { TypedController } from '@hotwired/stimulus';

    export default class extends TypedController({
        targets: { input: HTMLTextAreaElement, count: HTMLOutputElement },
        values: { max: Number },
        classes: ['over'],
    }) {
        update(): void {
            const length = this.inputTarget.value.length; // HTMLTextAreaElement

            this.countTarget.textContent = `${length} / ${this.maxValue}`; // number
            this.element.classList.toggle(this.overClass, length > this.maxValue);
        }
    }

The markup and the body of the controller are those of a ``Controller``. The
members keep their names and their behavior: a missing target still throws on
``this.inputTarget``, and writing ``this.maxValue`` still writes the attribute.
``TypedController()`` only fills the ``static`` properties from the
definition.

The types need TypeScript 5.0 or later.

.. note::

    In Symfony UX 3.x, import from ``@hotwired/stimulus``, which your
    application resolves to this package (see :doc:`index`). Importing both
    names loads two copies of Synapse with a bundler.

    With AssetMapper, the ``importmap.php`` entry does not give TypeScript the
    types of the package. Map the name in ``tsconfig.json``:

    .. code-block:: json

        {
            "compilerOptions": {
                "paths": {
                    "@hotwired/stimulus": ["./vendor/symfony/ux-synapse/assets/dist/synapse.d.ts"]
                }
            }
        }

The Definition Object
---------------------

All the keys are optional.

``targets``
    Maps each target name to the class of its element.
    ``input: HTMLInputElement`` types ``inputTarget``, ``inputTargets`` and
    ``hasInputTarget``.

``values``
    Takes the same definitions as ``static values``. The type of each value
    comes from its type or from its default:

    .. code-block:: typescript

        values: {
            max: Number,                              // number
            label: 'Save',                            // string, default 'Save'
            step: { type: Number, default: 10 },      // number
            tags: ['a', 'b'],                         // string[]
            config: { type: Object, default: { id: 1 } }, // { id: number }
        }

    When neither gives the type you want, declare it with ``typedValue()``:

    .. code-block:: typescript

        import { TypedController, typedValue } from '@hotwired/stimulus';

        values: {
            ids: typedValue<number[]>(Array, []),
            size: typedValue<'sm' | 'md' | 'lg'>(String, 'md'),
        }

``classes``
    The list of class names, as in ``static classes``. ``['over']`` types
    ``overClass``, ``overClasses`` and ``hasOverClass``.

``outlets``
    Maps each outlet identifier to the class of its controller.
    ``'user-status': UserStatusController`` types ``userStatusOutlet``,
    ``userStatusOutlets``, ``userStatusOutletElement``,
    ``userStatusOutletElements`` and ``hasUserStatusOutlet``.

``element``
    The class of the controller element, ``Element`` by default.
    ``element: HTMLFormElement`` types ``this.element`` as a form.

TypeScript reports a misspelled member, a value of the wrong type, and a
write to a target, a class or a ``has*`` member, which are read-only.

A controller can still add ``static`` targets, values, classes or outlets in a
subclass. They work, but TypeScript does not type them.

Watching Values, Targets and Outlets
------------------------------------

TypeScript does not check the callbacks that Synapse finds by name, like
``maxValueChanged()`` or ``inputTargetConnected()``: a misspelled name is
never called, and their parameters are the ones you write.

``WatchedController()`` takes the same definition as ``TypedController()``,
and adds three methods whose names and parameters are checked:

.. code-block:: typescript

    import { WatchedController } from '@hotwired/stimulus';
    import PopoverController from './popover_controller';

    export default class extends WatchedController({
        targets: { row: HTMLTableRowElement },
        values: { minLength: 2 },
        outlets: { popover: PopoverController },
    }) {
        connect(): void {
            // value: number; called now with the current value, then at each change
            this.watchValue('minLength', (value) => this.filter(value), { immediate: true });

            // row: HTMLTableRowElement; for the rows already there, then those added and removed
            this.watchTarget('row', {
                connected: (row) => row.classList.add('is-new'),
                disconnected: (row) => console.debug('row removed', row.rowIndex),
            });

            // popover: PopoverController
            this.watchOutlet('popover', {
                connected: (popover) => popover.open(),
            });
        }

        filter(minLength: number): void {
            // ...
        }
    }

``watchValue(name, callback, options)``
    Calls ``callback(value, previous)`` when the value changes. With
    ``{ immediate: true }``, it also calls it once now, with no previous
    value.

``watchTarget(name, { connected, disconnected }, options)``
    Calls the handlers with the target element. ``connected`` is called for
    the targets already there, unless ``{ immediate: false }`` is given.

``watchOutlet(identifier, { connected, disconnected }, options)``
    Calls the handlers with the outlet controller and its element.
    ``connected`` is called for the outlets already there, unless
    ``{ immediate: false }`` is given. The outlet is named by its identifier,
    like ``'user-status'``.

Add watchers in ``connect()`` or later. Calling these methods before that
throws an error. Watchers are dropped when the controller disconnects, and
``connect()`` adds them again at the next connection. You cannot remove a
watcher before that.

Several watchers can watch the same value, target or outlet. They run in the
order you added them. A function added twice runs once.

A callback written in the class, like ``minLengthValueChanged()``, still runs.
It runs before the watchers.

If a watcher throws, or an ``async`` watcher rejects, Synapse reports the error
to the error handler of the application. The other watchers still run.

Watching Values
~~~~~~~~~~~~~~~

``watchValue()`` behaves like the value callbacks. Several writes to a value
in the same task make one call, with the last value.

With ``{ immediate: true }``, a value that has no attribute gives its default.

A value keeps the name of its definition: ``watchValue('user-id', ...)``
watches ``userIdValue``.

Watching Targets and Outlets
~~~~~~~~~~~~~~~~~~~~~~~~~~~~

The ``disconnected`` handlers also run when the controller disconnects, for
the targets and the outlets that leave with it.

``watchOutlet()`` skips a matching element whose controller is not connected
yet. It calls ``connected`` when that controller connects.

The ``[name]TargetChanged()`` and ``elementChanged()`` callbacks have no
watcher. Write them in the class, as described in
:ref:`Lifecycle Callbacks: Changes <synapse-changes>`.
