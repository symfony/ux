# File Input

File Input is an input field for uploading files.

```twig {"preview":true}
<twig:FileInput aria-label="Pick a file" />
```

## Installation

::: installation

## Usage

```twig
<twig:FileInput
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    variant="default | ghost"
    size="xs | sm | md | lg | xl"
    name="attachment"
    accept="image/*"
/>
```

## Examples

### Ghost

```twig {"preview":true}
<twig:FileInput variant="ghost" aria-label="Pick a file" />
```

### With Fieldset And Label

```twig {"preview":true}
<fieldset class="fieldset">
    <legend class="fieldset-legend">Pick a file</legend>
    <twig:FileInput />
    <label class="label">Max size 2MB</label>
</fieldset>
```

### Sizes

```twig {"preview":true}
<div class="flex flex-col items-center gap-4">
    <twig:FileInput size="xs" aria-label="Xsmall" />
    <twig:FileInput size="sm" aria-label="Small" />
    <twig:FileInput aria-label="Medium" />
    <twig:FileInput size="lg" aria-label="Large" />
    <twig:FileInput size="xl" aria-label="Xlarge" />
</div>
```

### Colors

```twig {"preview":true}
<div class="flex flex-col items-center gap-4">
    <twig:FileInput color="primary" aria-label="Primary" />
    <twig:FileInput color="secondary" aria-label="Secondary" />
    <twig:FileInput color="accent" aria-label="Accent" />
    <twig:FileInput color="neutral" aria-label="Neutral" />
    <twig:FileInput color="info" aria-label="Info" />
    <twig:FileInput color="success" aria-label="Success" />
    <twig:FileInput color="warning" aria-label="Warning" />
    <twig:FileInput color="error" aria-label="Error" />
</div>
```

### Disabled

```twig {"preview":true}
<twig:FileInput disabled aria-label="Disabled" />
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <fieldset class="fieldset" dir="rtl">
        <legend class="fieldset-legend">اختر ملفاً</legend>
        <twig:FileInput color="primary" />
        <label class="label">الحجم الأقصى 2 ميغابايت</label>
    </fieldset>
    <fieldset class="fieldset" dir="rtl">
        <legend class="fieldset-legend">בחר קובץ</legend>
        <twig:FileInput color="primary" />
        <label class="label">גודל מרבי 2MB</label>
    </fieldset>
</div>
```

## API Reference

::: api-reference
