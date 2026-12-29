# Form Theme

A form theme that renders your Symfony forms with the components of this kit.

## Installation

::: installation

Then enable the theme for all your forms:

```yaml
# config/packages/twig.yaml
twig:
    form_themes: ['form/flowbite_4_layout.html.twig']
```

To use it in a single template instead, see [How to Work with Form Themes](https://symfony.com/doc/current/form/form_themes.html).

## Usage

Render your forms as usual. The fields use the components installed in your application:

```twig
{{ form_start(form) }}
    {{ form_row(form.email) }}
    {{ form_row(form.password) }}
    {{ form_row(form.submit) }}
{{ form_end(form) }}
```

## Examples

### Button Variant

The `attr` option of a field is passed to its component, so you can also use it to set the props of this component. A submit button uses the `brand` variant of `Button`, and the other buttons use `secondary`:

```php
$builder->add('delete', SubmitType::class, [
    'attr' => ['variant' => 'danger'],
]);
```

### Customizing a Field

The theme extends `form_div_layout.html.twig`, the default theme of Symfony. Once installed, the file is yours. For example, add a `checkbox_row` block to render every `CheckboxType` with the `toggle` recipe:

```twig
{%- block checkbox_row -%}
    {%- set content -%}{{ block('form_label_content') }}{%- endset -%}
    <twig:Toggle
        id="{{ id }}"
        name="{{ full_name }}"
        value="{{ value ?? false }}"
        checked="{{ checked }}"
        required="{{ required }}"
        disabled="{{ disabled }}"
        {{ ...attr }}
    >{{ content }}</twig:Toggle>
    {{- form_errors(form) -}}
{%- endblock checkbox_row -%}
```

`block()` does not find the blocks of the theme between the tags of a component. This is why the label is rendered into a variable first.

## Accessibility

- The help and the errors of a field are linked to it with `aria-describedby`, and an invalid field has `aria-invalid="true"`.
- A group of fields, like expanded choices or a nested form, is a `<fieldset>` with its label as `<legend>`.
