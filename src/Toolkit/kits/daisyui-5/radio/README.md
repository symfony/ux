# Radio

Radio buttons allow the user to select one option from a set.

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio name="radio-1" checked aria-label="First option" />
    <twig:Radio name="radio-1" aria-label="Second option" />
</div>
```

## Installation

::: installation

## Usage

Each set of radio buttons needs its own `name`, so it does not conflict with the other sets of the page.

```twig
<twig:Radio
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    size="xs | sm | md | lg | xl"
    name="plan"
    value="pro"
    checked
/>
```

## Examples

### Sizes

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio size="xs" name="radio-2" checked aria-label="Xsmall" />
    <twig:Radio size="sm" name="radio-2-1" checked aria-label="Small" />
    <twig:Radio name="radio-2-2" checked aria-label="Medium" />
    <twig:Radio size="lg" name="radio-2-3" checked aria-label="Large" />
    <twig:Radio size="xl" name="radio-2-4" checked aria-label="Xlarge" />
</div>
```

### Neutral Color

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio color="neutral" name="radio-3" checked aria-label="Neutral checked" />
    <twig:Radio color="neutral" name="radio-3" aria-label="Neutral" />
</div>
```

### Primary Color

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio color="primary" name="radio-4" checked aria-label="Primary checked" />
    <twig:Radio color="primary" name="radio-4" aria-label="Primary" />
</div>
```

### Secondary Color

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio color="secondary" name="radio-5" checked aria-label="Secondary checked" />
    <twig:Radio color="secondary" name="radio-5" aria-label="Secondary" />
</div>
```

### Accent Color

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio color="accent" name="radio-6" checked aria-label="Accent checked" />
    <twig:Radio color="accent" name="radio-6" aria-label="Accent" />
</div>
```

### Success Color

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio color="success" name="radio-7" checked aria-label="Success checked" />
    <twig:Radio color="success" name="radio-7" aria-label="Success" />
</div>
```

### Warning Color

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio color="warning" name="radio-8" checked aria-label="Warning checked" />
    <twig:Radio color="warning" name="radio-8" aria-label="Warning" />
</div>
```

### Info Color

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio color="info" name="radio-9" checked aria-label="Info checked" />
    <twig:Radio color="info" name="radio-9" aria-label="Info" />
</div>
```

### Error Color

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio color="error" name="radio-10" checked aria-label="Error checked" />
    <twig:Radio color="error" name="radio-10" aria-label="Error" />
</div>
```

### Disabled

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio name="radio-11" disabled checked aria-label="Disabled and checked" />
    <twig:Radio name="radio-11" disabled aria-label="Disabled" />
</div>
```

### Custom Colors

```twig {"preview":true,"collapseClass":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Radio name="radio-12" checked aria-label="Red" class="border-red-300 bg-red-100 checked:border-red-600 checked:bg-red-200 checked:text-red-600" />
    <twig:Radio name="radio-12-1" checked aria-label="Blue" class="border-blue-300 bg-blue-100 checked:border-blue-600 checked:bg-blue-200 checked:text-blue-600" />
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <fieldset class="fieldset w-64 rounded-box border border-base-300 bg-base-100 p-4" dir="rtl">
        <legend class="fieldset-legend">الخطة</legend>
        <label class="label">
            <twig:Radio name="plan-ar" value="free" checked />
            مجانية
        </label>
        <label class="label">
            <twig:Radio name="plan-ar" value="pro" color="primary" />
            احترافية
        </label>
    </fieldset>
    <fieldset class="fieldset w-64 rounded-box border border-base-300 bg-base-100 p-4" dir="rtl">
        <legend class="fieldset-legend">תוכנית</legend>
        <label class="label">
            <twig:Radio name="plan-he" value="free" checked />
            חינמית
        </label>
        <label class="label">
            <twig:Radio name="plan-he" value="pro" color="primary" />
            מקצועית
        </label>
    </fieldset>
</div>
```

## API Reference

::: api-reference
