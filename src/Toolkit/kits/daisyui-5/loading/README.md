# Loading

Loading shows an animation to indicate that something is loading.

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Loading size="xs" />
    <twig:Loading size="sm" />
    <twig:Loading />
    <twig:Loading size="lg" />
    <twig:Loading size="xl" />
</div>
```

## Installation

::: installation

## Usage

The loading indicator has `role="status"` and the accessible name `Loading`. Pass your own `aria-label` to translate it, or `aria-hidden="true"` when a text next to it already says that something is loading.

```twig
<twig:Loading
    variant="spinner | dots | ring | ball | bars | infinity"
    size="xs | sm | md | lg | xl"
    aria-label="Loading"
/>
```

## Examples

### Dots

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Loading variant="dots" size="xs" />
    <twig:Loading variant="dots" size="sm" />
    <twig:Loading variant="dots" />
    <twig:Loading variant="dots" size="lg" />
    <twig:Loading variant="dots" size="xl" />
</div>
```

### Ring

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Loading variant="ring" size="xs" />
    <twig:Loading variant="ring" size="sm" />
    <twig:Loading variant="ring" />
    <twig:Loading variant="ring" size="lg" />
    <twig:Loading variant="ring" size="xl" />
</div>
```

### Ball

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Loading variant="ball" size="xs" />
    <twig:Loading variant="ball" size="sm" />
    <twig:Loading variant="ball" />
    <twig:Loading variant="ball" size="lg" />
    <twig:Loading variant="ball" size="xl" />
</div>
```

### Bars

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Loading variant="bars" size="xs" />
    <twig:Loading variant="bars" size="sm" />
    <twig:Loading variant="bars" />
    <twig:Loading variant="bars" size="lg" />
    <twig:Loading variant="bars" size="xl" />
</div>
```

### Infinity

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Loading variant="infinity" size="xs" />
    <twig:Loading variant="infinity" size="sm" />
    <twig:Loading variant="infinity" />
    <twig:Loading variant="infinity" size="lg" />
    <twig:Loading variant="infinity" size="xl" />
</div>
```

### Colors

The loading indicator takes the text color, so a `text-*` class changes its color.

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Loading class="text-primary" />
    <twig:Loading class="text-secondary" />
    <twig:Loading class="text-accent" />
    <twig:Loading class="text-neutral" />
    <twig:Loading class="text-info" />
    <twig:Loading class="text-success" />
    <twig:Loading class="text-warning" />
    <twig:Loading class="text-error" />
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex items-center gap-2" dir="rtl">
        <twig:Loading aria-hidden="true" />
        <span>جارٍ تحميل الملفات</span>
    </div>
    <div class="flex items-center gap-2" dir="rtl">
        <twig:Loading aria-hidden="true" />
        <span>טוען את הקבצים</span>
    </div>
</div>
```

## API Reference

::: api-reference
