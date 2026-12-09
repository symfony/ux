# Progress

Use the progress bar component to show the completion rate of a data indicator or use it as a loader element.

```twig {"preview":true}
<twig:Progress value="45" aria-label="Progress" />
```

## Installation

::: installation

## Usage

```twig
<twig:Progress value="45" size="default" color="brand" aria-label="Progress" />
```

## Examples

### Sizes

You can also use different sizes with the `size` prop.

```twig {"preview":true}
<div class="space-y-4">
    <div id="progress-sm-label" class="mb-1 text-sm font-medium text-heading">Small</div>
    <twig:Progress value="45" size="sm" aria-labelledby="progress-sm-label" />
    <div id="progress-default-label" class="mb-1 text-sm font-medium text-heading">Default</div>
    <twig:Progress value="45" aria-labelledby="progress-default-label" />
    <div id="progress-lg-label" class="mb-1 text-base font-medium text-heading">Large</div>
    <twig:Progress value="45" size="lg" aria-labelledby="progress-lg-label" />
</div>
```

### With Label Inside

Set `labelInside` to write the completion rate inside the bar.

```twig {"preview":true}
<twig:Progress value="45" labelInside aria-label="Progress" />
```

### With Label Outside

Place the label next to the bar with plain markup and link it with `aria-labelledby`.

```twig {"preview":true}
<div class="flex justify-between mb-1">
    <span id="progress-outside-label" class="text-sm font-medium text-body">Flowbite</span>
    <span class="text-sm font-medium text-body">45%</span>
</div>
<twig:Progress value="45" aria-labelledby="progress-outside-label" />
```

### Colors

Use the `color` prop to change the color of the indicator.

```twig {"preview":true}
<div class="space-y-4">
    <div id="progress-dark-label" class="mb-1 text-sm font-medium text-heading">Dark</div>
    <twig:Progress value="45" color="dark" aria-labelledby="progress-dark-label" />
    <div id="progress-brand-label" class="mb-1 text-sm font-medium text-fg-brand">Brand</div>
    <twig:Progress value="45" color="brand" aria-labelledby="progress-brand-label" />
    <div id="progress-success-label" class="mb-1 text-sm font-medium text-fg-success">Success</div>
    <twig:Progress value="45" color="success" aria-labelledby="progress-success-label" />
    <div id="progress-danger-label" class="mb-1 text-sm font-medium text-fg-danger">Danger</div>
    <twig:Progress value="45" color="danger" aria-labelledby="progress-danger-label" />
    <div id="progress-warning-label" class="mb-1 text-sm font-medium text-fg-warning">Warning</div>
    <twig:Progress value="45" color="warning" aria-labelledby="progress-warning-label" />
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <div dir="rtl">
        <div class="flex justify-between mb-1">
            <span id="progress-ar-label" class="text-sm font-medium text-body">جارٍ التحميل</span>
            <span class="text-sm font-medium text-body">45%</span>
        </div>
        <twig:Progress value="45" aria-labelledby="progress-ar-label" />
    </div>
    <div dir="rtl">
        <div class="flex justify-between mb-1">
            <span id="progress-he-label" class="text-sm font-medium text-body">בטעינה</span>
            <span class="text-sm font-medium text-body">45%</span>
        </div>
        <twig:Progress value="45" aria-labelledby="progress-he-label" />
    </div>
</div>
```

## API Reference

::: api-reference
