Using a Kit with Symfony Forms
==============================

The kits ship Twig components, not form themes. When you call ``form_row()`` or
``form_widget()``, Symfony renders the field with the form theme configured in
your application, so it does not look like the components of your kit.

You can either use an existing form theme made for the same design system, or
write a theme that renders the components you installed.

Using an Existing Form Theme
----------------------------

These form themes match the design system of a kit:

===============================  =====================================================
Kit                              Form theme
===============================  =====================================================
``bootstrap``                    ``bootstrap_5_layout.html.twig``, included in Symfony
``daisyui-5``                    ``daisyui_5_layout.html.twig``, included in Symfony
                                 8.1 and higher
``flowbite-4``, ``flowbite-5``   `tales-from-a-dev/flowbite-bundle`_
``shadcn``                       `tales-from-a-dev/shadcn-bundle`_
===============================  =====================================================

The last two are community bundles, maintained outside of Symfony UX. Follow
their documentation to install and configure them.

The daisyUI theme is in the ``vendor/`` directory, which Tailwind CSS does not scan
when Git ignores it. Add the theme to the sources of your CSS, otherwise its
classes are not generated:

.. code-block:: css

    /* assets/styles/app.css */
    @source '../../vendor/symfony/twig-bridge/Resources/views/Form/daisyui_5_layout.html.twig';

All these themes render plain HTML fields with the CSS classes of the design
system. They do not use the components copied into your project: if you edit
``Input.html.twig``, the fields of your forms do not change. To share the same
components everywhere, write your own theme.

Writing Your Own Form Theme
---------------------------

The example below uses the Shadcn kit. The Flowbite and daisyUI kits work the same
way, but the names and the props of their components can be different. The
Bootstrap kit has no form components, so use the theme included in Symfony.

First, install the recipes that the theme needs:

.. code-block:: terminal

    $ php bin/console ux:install field --kit=shadcn
    $ php bin/console ux:install input --kit=shadcn
    $ php bin/console ux:install textarea --kit=shadcn

Then, create the theme on top of ``form_div_layout.html.twig``, the default theme
of Symfony. The blocks that you do not override keep their default rendering:

.. code-block:: html+twig

    {# templates/form/theme.html.twig #}
    {% use 'form_div_layout.html.twig' %}

    {%- block form_widget_compound -%}
        {%- set rows_content -%}
            {%- if form is rootform -%}{{ form_errors(form) }}{%- endif -%}
            {{- block('form_rows') -}}
            {{- form_rest(form) -}}
        {%- endset -%}
        <twig:Field:Group id="{{ id }}" {{ ...attr }}>{{ rows_content }}</twig:Field:Group>
    {%- endblock form_widget_compound -%}

    {%- block form_row_render -%}
        <twig:Field data-invalid="{{ errors|length > 0 ? 'true' : 'false' }}" {{ ...row_attr }}>
            {{- form_label(form) -}}
            {{- form_widget(form, widget_attr) -}}
            {{- form_help(form) -}}
            {{- form_errors(form) -}}
        </twig:Field>
    {%- endblock form_row_render -%}

    {%- block form_label -%}
        {%- if label is not same as(false) -%}
            {%- set label_content -%}{{ block('form_label_content') }}{%- endset -%}
            <twig:Field:Label for="{{ compound ? false : id }}" {{ ...label_attr }}>{{ label_content }}</twig:Field:Label>
        {%- endif -%}
    {%- endblock form_label -%}

    {%- block form_help -%}
        {%- if help -%}
            {%- set help_content -%}{{ block('form_help_content') }}{%- endset -%}
            <twig:Field:Description id="{{ id }}_help" {{ ...help_attr }}>{{ help_content }}</twig:Field:Description>
        {%- endif -%}
    {%- endblock form_help -%}

    {%- block form_errors -%}
        {%- for error in errors -%}
            <twig:Field:Error id="{{ id }}_error{{ loop.index }}">{{ error.message }}</twig:Field:Error>
        {%- endfor -%}
    {%- endblock form_errors -%}

    {%- block form_widget_simple -%}
        {%- set type = type|default('text') -%}
        {%- if type == 'hidden' -%}
            {{- parent() -}}
        {%- else -%}
            {%- set attr = attr|map((value, name) => name in ['placeholder', 'title'] and translation_domain is not same as(false)
                ? value|trans(attr_translation_parameters, translation_domain)
                : value
            ) -%}
            <twig:Input
                type="{{ type }}"
                id="{{ id }}"
                name="{{ full_name }}"
                value="{{ value }}"
                required="{{ required }}"
                disabled="{{ disabled }}"
                {{ ...attr }}
            />
        {%- endif -%}
    {%- endblock form_widget_simple -%}

    {%- block textarea_widget -%}
        {%- set attr = attr|map((value, name) => name in ['placeholder', 'title'] and translation_domain is not same as(false)
            ? value|trans(attr_translation_parameters, translation_domain)
            : value
        ) -%}
        <twig:Textarea
            id="{{ id }}"
            name="{{ full_name }}"
            required="{{ required }}"
            disabled="{{ disabled }}"
            {{ ...attr }}
        >{{ value }}</twig:Textarea>
    {%- endblock textarea_widget -%}

Keep the ``_help`` and ``_error`` suffixes of the ``id`` attributes. Symfony uses
them in the ``aria-describedby`` attribute of the field, so that screen readers
announce the help and the errors.

Finally, enable the theme for all your forms:

.. code-block:: yaml

    # config/packages/twig.yaml
    twig:
        form_themes: ['form/theme.html.twig']

See `How to Work with Form Themes`_ to apply a theme to a single form, or to find
the name of the block that renders a field.

Passing the Attributes to a Component
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

The default theme renders the attributes of a field with
``{{ block('widget_attributes') }}``. This does not work on a component, because
``block()`` returns a string of HTML and the ``<twig:...>`` syntax only accepts
attributes or a spread hash:

.. code-block:: html+twig

    {# throws a syntax error #}
    <twig:Input {{ block('widget_attributes') }} />

    {# works #}
    <twig:Input id="{{ id }}" name="{{ full_name }}" {{ ...attr }} />

This is why the theme above passes ``id``, ``name``, ``required`` and
``disabled`` one by one, then spreads the ``attr`` variable.

The default theme also translates the ``placeholder`` and ``title`` attributes.
The theme above does it with ``attr|map(...)`` before it renders the component.
Keep this step: without it, translation keys are displayed as they are, and a
``TranslatableMessage`` throws an exception. Do the same with ``row_attr``,
``label_attr`` and ``help_attr`` if you translate their ``title``.

Calling a Block inside a Component
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

Between the tags of a component, ``block()`` looks for the blocks of that
component, not for the blocks of your form theme. Render the block into a
variable first, as the theme does with ``rows_content``, ``label_content`` and
``help_content``.

The same technique lets you reuse the default blocks. For example, this block
renders the ``native-select`` recipe, and leaves the options and their groups to
Symfony:

.. code-block:: html+twig

    {%- block choice_widget_collapsed -%}
        {%- if multiple -%}
            {{- parent() -}}
        {%- else -%}
            {%- set options_content -%}
                {%- if placeholder is not none -%}
                    <option value="">{{ translation_domain is same as(false) ? placeholder : placeholder|trans({}, translation_domain) }}</option>
                {%- endif -%}
                {%- if preferred_choices|length > 0 -%}
                    {%- set options = preferred_choices -%}
                    {%- set render_preferred_choices = true -%}
                    {{- block('choice_widget_options') -}}
                    {%- if choices|length > 0 and separator is not none -%}
                        {%- if separator_html -%}
                            {{- separator|raw -}}
                        {%- else -%}
                            <option disabled>{{ separator }}</option>
                        {%- endif -%}
                    {%- endif -%}
                {%- endif -%}
                {%- set options = choices -%}
                {%- set render_preferred_choices = false -%}
                {{- block('choice_widget_options') -}}
            {%- endset -%}
            {%- set attr = attr|map((value, name) => name in ['placeholder', 'title'] and translation_domain is not same as(false)
                ? value|trans(attr_translation_parameters, translation_domain)
                : value
            ) -%}
            <twig:NativeSelect
                id="{{ id }}"
                name="{{ full_name }}"
                required="{{ required }}"
                disabled="{{ disabled }}"
                {{ ...attr }}
            >{{ options_content }}</twig:NativeSelect>
        {%- endif -%}
    {%- endblock choice_widget_collapsed -%}

Checkboxes, radio buttons and buttons follow the same pattern, with the
``checkbox_widget``, ``radio_widget`` and ``button_widget`` blocks. A checkbox also
needs another row, with the field before the label: in ``form_row_render``, check
if ``block_prefixes`` contains ``checkbox``, and render
``<twig:Field orientation="horizontal">`` in that case.

.. _`tales-from-a-dev/flowbite-bundle`: https://github.com/tales-from-a-dev/flowbite-bundle
.. _`tales-from-a-dev/shadcn-bundle`: https://github.com/tales-from-a-dev/shadcn-bundle
.. _`How to Work with Form Themes`: https://symfony.com/doc/current/form/form_themes.html
