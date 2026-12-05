# Range

Range slider is used to select a value by sliding a handle.

```twig {"preview":true}
<twig:Range min="0" max="100" value="40" aria-label="Volume" />
```

## Installation

::: installation

## Usage

```twig
<twig:Range
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    size="xs | sm | md | lg | xl"
    vertical="false | true"
    name="volume"
    min="0"
    max="100"
    step="1"
    value="40"
/>
```

## Examples

### With Steps And Measure

```twig {"preview":true}
<div class="w-full max-w-xs">
    <twig:Range min="0" max="100" value="25" step="25" aria-label="Rating" />
    <div class="mt-2 flex justify-between px-2.5 text-xs">
        <span>|</span>
        <span>|</span>
        <span>|</span>
        <span>|</span>
        <span>|</span>
    </div>
    <div class="mt-2 flex justify-between px-2.5 text-xs">
        <span>1</span>
        <span>2</span>
        <span>3</span>
        <span>4</span>
        <span>5</span>
    </div>
</div>
```

### Neutral Color

```twig {"preview":true}
<twig:Range color="neutral" min="0" max="100" value="40" aria-label="Neutral" />
```

### Primary Color

```twig {"preview":true}
<twig:Range color="primary" min="0" max="100" value="40" aria-label="Primary" />
```

### Secondary Color

```twig {"preview":true}
<twig:Range color="secondary" min="0" max="100" value="40" aria-label="Secondary" />
```

### Accent Color

```twig {"preview":true}
<twig:Range color="accent" min="0" max="100" value="40" aria-label="Accent" />
```

### Success Color

```twig {"preview":true}
<twig:Range color="success" min="0" max="100" value="40" aria-label="Success" />
```

### Warning Color

```twig {"preview":true}
<twig:Range color="warning" min="0" max="100" value="40" aria-label="Warning" />
```

### Info Color

```twig {"preview":true}
<twig:Range color="info" min="0" max="100" value="40" aria-label="Info" />
```

### Error Color

```twig {"preview":true}
<twig:Range color="error" min="0" max="100" value="40" aria-label="Error" />
```

### Sizes

```twig {"preview":true}
<div class="flex w-full max-w-xs flex-col gap-4">
    <twig:Range size="xs" min="0" max="100" value="30" aria-label="Xsmall" />
    <twig:Range size="sm" min="0" max="100" value="40" aria-label="Small" />
    <twig:Range min="0" max="100" value="50" aria-label="Medium" />
    <twig:Range size="lg" min="0" max="100" value="60" aria-label="Large" />
    <twig:Range size="xl" min="0" max="100" value="70" aria-label="Xlarge" />
</div>
```

### Custom Color And No Fill

```twig {"preview":true}
<twig:Range min="0" max="100" value="40" aria-label="Custom color" class="text-blue-300 [--range-bg:orange] [--range-fill:0] [--range-thumb:blue]" />
```

### Vertical

```twig {"preview":true}
<twig:Range vertical min="0" max="100" value="40" aria-label="Vertical" />
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex w-xs flex-col gap-2" dir="rtl">
        <label class="text-sm" for="volume-ar">مستوى الصوت</label>
        <twig:Range id="volume-ar" color="primary" min="0" max="100" value="40" />
    </div>
    <div class="flex w-xs flex-col gap-2" dir="rtl">
        <label class="text-sm" for="volume-he">עוצמת קול</label>
        <twig:Range id="volume-he" color="primary" min="0" max="100" value="40" />
    </div>
</div>
```

## API Reference

::: api-reference
