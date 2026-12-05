# Progress

Progress bar can be used to show the progress of a task or to show the passing of time.

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress class="w-56" value="0" max="100" />
    <twig:Progress class="w-56" value="10" max="100" />
    <twig:Progress class="w-56" value="40" max="100" />
    <twig:Progress class="w-56" value="70" max="100" />
    <twig:Progress class="w-56" value="100" max="100" />
</div>
```

## Installation

::: installation

## Usage

`value` and `max` are the attributes of the `<progress>` element. Without `value`, the progress bar is indeterminate.

```twig
<twig:Progress
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    value="40"
    max="100"
    aria-label="Upload"
/>
```

## Examples

### Primary Color

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress color="primary" class="w-56" value="0" max="100" />
    <twig:Progress color="primary" class="w-56" value="10" max="100" />
    <twig:Progress color="primary" class="w-56" value="40" max="100" />
    <twig:Progress color="primary" class="w-56" value="70" max="100" />
    <twig:Progress color="primary" class="w-56" value="100" max="100" />
</div>
```

### Secondary Color

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress color="secondary" class="w-56" value="0" max="100" />
    <twig:Progress color="secondary" class="w-56" value="10" max="100" />
    <twig:Progress color="secondary" class="w-56" value="40" max="100" />
    <twig:Progress color="secondary" class="w-56" value="70" max="100" />
    <twig:Progress color="secondary" class="w-56" value="100" max="100" />
</div>
```

### Accent Color

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress color="accent" class="w-56" value="0" max="100" />
    <twig:Progress color="accent" class="w-56" value="10" max="100" />
    <twig:Progress color="accent" class="w-56" value="40" max="100" />
    <twig:Progress color="accent" class="w-56" value="70" max="100" />
    <twig:Progress color="accent" class="w-56" value="100" max="100" />
</div>
```

### Neutral Color

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress color="neutral" class="w-56" value="0" max="100" />
    <twig:Progress color="neutral" class="w-56" value="10" max="100" />
    <twig:Progress color="neutral" class="w-56" value="40" max="100" />
    <twig:Progress color="neutral" class="w-56" value="70" max="100" />
    <twig:Progress color="neutral" class="w-56" value="100" max="100" />
</div>
```

### Info Color

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress color="info" class="w-56" value="0" max="100" />
    <twig:Progress color="info" class="w-56" value="10" max="100" />
    <twig:Progress color="info" class="w-56" value="40" max="100" />
    <twig:Progress color="info" class="w-56" value="70" max="100" />
    <twig:Progress color="info" class="w-56" value="100" max="100" />
</div>
```

### Success Color

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress color="success" class="w-56" value="0" max="100" />
    <twig:Progress color="success" class="w-56" value="10" max="100" />
    <twig:Progress color="success" class="w-56" value="40" max="100" />
    <twig:Progress color="success" class="w-56" value="70" max="100" />
    <twig:Progress color="success" class="w-56" value="100" max="100" />
</div>
```

### Warning Color

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress color="warning" class="w-56" value="0" max="100" />
    <twig:Progress color="warning" class="w-56" value="10" max="100" />
    <twig:Progress color="warning" class="w-56" value="40" max="100" />
    <twig:Progress color="warning" class="w-56" value="70" max="100" />
    <twig:Progress color="warning" class="w-56" value="100" max="100" />
</div>
```

### Error Color

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Progress color="error" class="w-56" value="0" max="100" />
    <twig:Progress color="error" class="w-56" value="10" max="100" />
    <twig:Progress color="error" class="w-56" value="40" max="100" />
    <twig:Progress color="error" class="w-56" value="70" max="100" />
    <twig:Progress color="error" class="w-56" value="100" max="100" />
</div>
```

### Indeterminate

Without `value`, the progress bar shows an animation.

```twig {"preview":true}
<twig:Progress class="w-56" />
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex w-56 flex-col gap-2" dir="rtl">
        <span id="progress-upload-ar">جارٍ رفع الملف</span>
        <twig:Progress color="primary" value="40" max="100" aria-labelledby="progress-upload-ar" />
    </div>
    <div class="flex w-56 flex-col gap-2" dir="rtl">
        <span id="progress-upload-he">מעלה את הקובץ</span>
        <twig:Progress color="primary" value="40" max="100" aria-labelledby="progress-upload-he" />
    </div>
</div>
```

## API Reference

::: api-reference
