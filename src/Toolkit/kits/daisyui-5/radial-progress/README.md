# Radial Progress

Radial progress can be used to show the progress of a task or to show the passing of time.

```twig {"preview":true}
<twig:RadialProgress value="70">70%</twig:RadialProgress>
```

## Installation

::: installation

## Usage

`value` sets the `--value` CSS variable and `aria-valuenow`. To change the size, set the `--size` CSS variable, `5rem` by default. To change the thickness, set the `--thickness` CSS variable, 10% of the size by default. Your `style` is added after `--value`.

```twig
<twig:RadialProgress
    value="70"
    style="--size:12rem; --thickness:2px;"
    aria-label="Upload"
>
    70%
</twig:RadialProgress>
```

## Examples

### Different Values

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:RadialProgress value="0">0%</twig:RadialProgress>
    <twig:RadialProgress value="20">20%</twig:RadialProgress>
    <twig:RadialProgress value="60">60%</twig:RadialProgress>
    <twig:RadialProgress value="80">80%</twig:RadialProgress>
    <twig:RadialProgress value="100">100%</twig:RadialProgress>
</div>
```

### Custom Color

```twig {"preview":true}
<twig:RadialProgress value="70" class="text-primary">70%</twig:RadialProgress>
```

### With Background Color And Border

```twig {"preview":true}
<twig:RadialProgress value="70" class="border-4 border-primary bg-primary text-primary-content">70%</twig:RadialProgress>
```

### Custom Size And Custom Thickness

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:RadialProgress value="70" style="--size:12rem; --thickness: 2px;">70%</twig:RadialProgress>
    <twig:RadialProgress value="70" style="--size:12rem; --thickness: 2rem;">70%</twig:RadialProgress>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex items-center gap-4" dir="rtl">
        <twig:RadialProgress value="70" aria-labelledby="radial-progress-ar">٧٠٪</twig:RadialProgress>
        <span id="radial-progress-ar">اكتمل رفع الملفات تقريبًا</span>
    </div>
    <div class="flex items-center gap-4" dir="rtl">
        <twig:RadialProgress value="70" aria-labelledby="radial-progress-he">70%</twig:RadialProgress>
        <span id="radial-progress-he">העלאת הקבצים כמעט הושלמה</span>
    </div>
</div>
```

## API Reference

::: api-reference
