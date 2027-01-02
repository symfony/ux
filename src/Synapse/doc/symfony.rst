Using Synapse in a Symfony Application
======================================

This bundle finds the controllers of your application and of the UX packages,
and starts Synapse with them. It also provides Twig functions and a PHP service
to render the ``data-*`` attributes.

Starting the Application
------------------------

The ``startStimulusApp()`` function registers every controller and starts
Synapse:

.. code-block:: javascript

    // assets/stimulus_bootstrap.js
    import { startStimulusApp } from '@symfony/ux-synapse/loader';

    const app = startStimulusApp();
    // app.register('some_controller_name', SomeImportedController);

It registers:

* the files of ``assets/controllers/`` whose name ends with
  ``_controller.js`` or ``-controller.js``. ``.ts`` files also work if you use
  `sensiolabs/typescript-bundle`_;
* the controllers enabled in ``assets/controllers.json``. `Symfony Flex`_
  updates this file when you install a UX package.

It also turns on the debug mode of Synapse when your application runs in debug
mode.

.. note::

    The ``@symfony/ux-synapse/loader`` module is for `AssetMapper`_. With
    `Symfony Reprise`_, import ``startStimulusApp()`` from
    ``@symfony/reprise/stimulus``. With `Webpack Encore`_, import it from
    ``@symfony/stimulus-bridge``.

Lazy Controllers
~~~~~~~~~~~~~~~~

By default, the browser downloads all the controllers on every page. It only
downloads a lazy controller when an element that uses it appears on the page.
To make a controller lazy, add this comment:

.. code-block:: javascript

    import { Controller } from '@hotwired/stimulus';

    /* stimulusFetch: 'lazy' */
    export default class extends Controller {
        // ...
    }

For the controller of a UX package, set ``fetch`` to ``lazy`` in
``assets/controllers.json``.

Rendering the Attributes in Twig
--------------------------------

You can write the ``data-*`` attributes by hand. These functions are useful when
the values come from variables, because they encode and escape the values.

``stimulus_controller()`` takes the name of the controller, then its values, CSS
classes and outlets:

.. code-block:: html+twig

    <div {{ stimulus_controller('hello', { name: 'World', data: [1, 2] }, { loading: 'spinner' }, { other: '.target' }) }}>
        Hello
    </div>

    <!-- renders -->
    <div
        data-controller="hello"
        data-hello-name-value="World"
        data-hello-data-value="[1,2]"
        data-hello-loading-class="spinner"
        data-hello-other-outlet=".target"
    >
        Hello
    </div>

``stimulus_action()`` takes the controller, the method, and optionally the event
and the action parameters:

.. code-block:: html+twig

    <button {{ stimulus_action('hello', 'greet', 'click', { count: 3 }) }}>Greet</button>

    <!-- renders -->
    <button data-action="click->hello#greet" data-hello-count-param="3">Greet</button>

``stimulus_target()`` takes the controller and one or more target names,
separated by spaces:

.. code-block:: html+twig

    <input {{ stimulus_target('hello', 'name') }}>

    <!-- renders -->
    <input data-hello-target="name">

Each function is also a filter. Use the filters to put several attributes on one
element:

.. code-block:: html+twig

    <form {{ stimulus_controller('search')|stimulus_controller('autosave')|stimulus_action('search', 'submit') }}>

    <!-- renders -->
    <form data-controller="search autosave" data-action="search#submit">

When you need an array, for example for a form field, call ``toArray()``:

.. code-block:: twig

    {{ form_row(form.password, { attr: stimulus_target('hello', 'password').toArray() }) }}

Rendering the Attributes in PHP
-------------------------------

Autowire the ``StimulusHelper`` service to build the same attributes in PHP::

    // src/Form/EventType.php
    namespace App\Form;

    use Symfony\Component\Form\AbstractType;
    use Symfony\Component\Form\Extension\Core\Type\CountryType;
    use Symfony\Component\Form\FormBuilderInterface;
    use Symfony\UX\Synapse\Helper\StimulusHelper;

    class EventType extends AbstractType
    {
        public function __construct(private StimulusHelper $stimulusHelper)
        {
        }

        public function buildForm(FormBuilderInterface $builder, array $options): void
        {
            $attributes = $this->stimulusHelper->createStimulusAttributes();
            $attributes->addController('country-picker', ['locale' => 'fr']);
            $attributes->addTarget('country-picker', 'select');
            $attributes->addAction('country-picker', 'refresh', 'change');

            $builder->add('country', CountryType::class, [
                'attr' => $attributes->toArray(),
            ]);
        }
    }

Cast the object to a string to get the rendered attributes. Call
``addAttribute()`` to add an attribute that is not related to Synapse.

Configuration
-------------

With AssetMapper, you can change where the bundle looks for the controllers:

.. code-block:: yaml

    # config/packages/ux_synapse.yaml
    ux_synapse:
        # the default values
        controller_paths:
            - '%kernel.project_dir%/assets/controllers'
        controllers_json: '%kernel.project_dir%/assets/controllers.json'

.. _`AssetMapper`: https://symfony.com/doc/current/frontend/asset_mapper.html
.. _`Symfony Flex`: https://symfony.com/doc/current/setup/flex.html
.. _`Symfony Reprise`: https://github.com/symfony/reprise
.. _`Webpack Encore`: https://symfony.com/doc/current/frontend/encore/index.html
.. _`sensiolabs/typescript-bundle`: https://github.com/sensiolabs/AssetMapperTypeScriptBundle
