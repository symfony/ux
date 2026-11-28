# Filter

Filter is a group of radio buttons. Choosing one of the options will hide the others and shows a reset button next to the chosen option.

```twig {"preview":true}
<twig:Filter>
    <twig:Filter:Reset />
    <input class="btn" type="radio" name="frameworks" aria-label="Svelte" />
    <input class="btn" type="radio" name="frameworks" aria-label="Vue" />
    <input class="btn" type="radio" name="frameworks" aria-label="React" />
</twig:Filter>
```

## Installation

::: installation

## Usage

Give each option the `btn` class and an `aria-label`: daisyUI shows the `aria-label` as the text of the button. In a `<form>`, `Filter:Reset` renders a reset button that unchecks the options. In a `<div>`, it renders a radio input of the group, so it needs the same `name` as the options: set it once with the `group` prop of the filter.

```twig
<twig:Filter as="form | div" group="frameworks">
    <twig:Filter:Reset />
    <input class="btn" type="radio" name="frameworks" aria-label="Svelte" />
    <input class="btn" type="radio" name="frameworks" aria-label="Vue" />
</twig:Filter>
```

## Examples

### Without HTML Form

Use this if you can't use a HTML form for some reason.

```twig {"preview":true}
<twig:Filter as="div" group="metaframeworks">
    <twig:Filter:Reset aria-label="All" />
    <input class="btn" type="radio" name="metaframeworks" aria-label="Sveltekit" />
    <input class="btn" type="radio" name="metaframeworks" aria-label="Nuxt" />
    <input class="btn" type="radio" name="metaframeworks" aria-label="Next.js" />
</twig:Filter>
```

### With Checkboxes

For having multiple choices, use checkboxes.

```twig {"preview":true}
<twig:Filter>
    <input class="btn" type="checkbox" name="frameworks-multiple" aria-label="Svelte" />
    <input class="btn" type="checkbox" name="frameworks-multiple" aria-label="Vue" />
    <input class="btn" type="checkbox" name="frameworks-multiple" aria-label="React" />
    <twig:Filter:Reset />
</twig:Filter>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Filter dir="rtl">
        <twig:Filter:Reset aria-label="إعادة تعيين" />
        <input class="btn" type="radio" name="fruits-ar" aria-label="تفاح" />
        <input class="btn" type="radio" name="fruits-ar" aria-label="موز" />
        <input class="btn" type="radio" name="fruits-ar" aria-label="برتقال" />
    </twig:Filter>
    <twig:Filter dir="rtl">
        <twig:Filter:Reset aria-label="איפוס" />
        <input class="btn" type="radio" name="fruits-he" aria-label="תפוח" />
        <input class="btn" type="radio" name="fruits-he" aria-label="בננה" />
        <input class="btn" type="radio" name="fruits-he" aria-label="תפוז" />
    </twig:Filter>
</div>
```

## API Reference

::: api-reference
