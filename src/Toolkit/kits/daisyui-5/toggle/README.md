# Toggle

Toggle is a checkbox that is styled to look like a switch button.

```twig {"preview":true}
<twig:Toggle checked aria-label="Toggle" />
```

## Installation

::: installation

## Usage

```twig
<twig:Toggle
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    size="xs | sm | md | lg | xl"
    as="input | label"
    name="notifications"
    checked
/>
```

To put icons inside the toggle, render the component as a `label` that wraps a plain `<input type="checkbox">` and two icons. The props then style the `label`, and the attributes of the field go on the inner `<input>`:

```twig
<twig:Toggle as="label">
    <input type="checkbox" name="notifications" />
    <svg aria-label="enabled">...</svg>
    <svg aria-label="disabled">...</svg>
</twig:Toggle>
```

## Examples

### With Fieldset And Label

```twig {"preview":true}
<fieldset class="fieldset w-64 rounded-box border border-base-300 bg-base-100 p-4">
    <legend class="fieldset-legend">Login options</legend>
    <label class="label">
        <twig:Toggle checked />
        Remember me
    </label>
</fieldset>
```

### Sizes

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Toggle size="xs" checked aria-label="Xsmall" />
    <twig:Toggle size="sm" checked aria-label="Small" />
    <twig:Toggle checked aria-label="Medium" />
    <twig:Toggle size="lg" checked aria-label="Large" />
    <twig:Toggle size="xl" checked aria-label="Xlarge" />
</div>
```

### Colors

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Toggle color="primary" checked aria-label="Primary" />
    <twig:Toggle color="secondary" checked aria-label="Secondary" />
    <twig:Toggle color="accent" checked aria-label="Accent" />
    <twig:Toggle color="neutral" checked aria-label="Neutral" />
    <twig:Toggle color="info" checked aria-label="Info" />
    <twig:Toggle color="success" checked aria-label="Success" />
    <twig:Toggle color="warning" checked aria-label="Warning" />
    <twig:Toggle color="error" checked aria-label="Error" />
</div>
```

### Disabled

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Toggle disabled aria-label="Disabled" />
    <twig:Toggle disabled checked aria-label="Disabled and checked" />
</div>
```

### Indeterminate

A checkbox has no HTML attribute for the indeterminate state: set its `indeterminate` property from JavaScript.

```twig {"preview":true}
<twig:Toggle id="indeterminate-toggle" aria-label="Indeterminate" />

<script type="module">
    document.getElementById('indeterminate-toggle').indeterminate = true;
</script>
```

### With Icons Inside

Render the toggle as a `label`, and put a plain checkbox and two icons inside it.

```twig {"preview":true}
<twig:Toggle as="label" class="text-base-content">
    <input type="checkbox" aria-label="Toggle with icons" />
    <svg aria-label="enabled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><g stroke-linejoin="round" stroke-linecap="round" stroke-width="4" fill="none" stroke="currentColor"><path d="M20 6 9 17l-5-5"></path></g></svg>
    <svg aria-label="disabled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
</twig:Toggle>
```

### Custom Colors

```twig {"preview":true}
<twig:Toggle checked aria-label="Custom colors" class="border-indigo-600 bg-indigo-500 checked:border-orange-500 checked:bg-orange-400 checked:text-orange-800" />
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <fieldset class="fieldset w-64 rounded-box border border-base-300 bg-base-100 p-4" dir="rtl">
        <legend class="fieldset-legend">خيارات تسجيل الدخول</legend>
        <label class="label">
            <twig:Toggle checked />
            تذكرني
        </label>
        <label class="label">
            <twig:Toggle color="primary" />
            أبقني متصلاً
        </label>
    </fieldset>
    <fieldset class="fieldset w-64 rounded-box border border-base-300 bg-base-100 p-4" dir="rtl">
        <legend class="fieldset-legend">אפשרויות התחברות</legend>
        <label class="label">
            <twig:Toggle checked />
            זכור אותי
        </label>
        <label class="label">
            <twig:Toggle color="primary" />
            השאר אותי מחובר
        </label>
    </fieldset>
</div>
```

## API Reference

::: api-reference
