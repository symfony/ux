# Diff

Diff component shows a side-by-side comparison of two items.

```twig {"preview":true}
<twig:Diff class="aspect-16/9">
    <twig:Diff:Item1 aria-label="Daisy">
        <img alt="daisy" src="https://img.daisyui.com/images/stock/photo-1560717789-0ac7c58ac90a.webp" />
    </twig:Diff:Item1>
    <twig:Diff:Item2 aria-label="Blurred daisy">
        <img alt="daisy" src="https://img.daisyui.com/images/stock/photo-1560717789-0ac7c58ac90a-blur.webp" />
    </twig:Diff:Item2>
    <twig:Diff:Resizer />
</twig:Diff>
```

## Installation

::: installation

## Usage

The user drags the `Diff:Resizer` to compare the two items: it uses the CSS `resize` property, no JavaScript is needed. Each item has the `img` role, so give it an `aria-label`.

```twig
<twig:Diff class="aspect-16/9">
    <twig:Diff:Item1 aria-label="Original">
        <img alt="" src="/images/original.webp" />
    </twig:Diff:Item1>
    <twig:Diff:Item2 aria-label="Edited">
        <img alt="" src="/images/edited.webp" />
    </twig:Diff:Item2>
    <twig:Diff:Resizer />
</twig:Diff>
```

## Examples

### Diff Text

```twig {"preview":true}
<twig:Diff class="aspect-16/9">
    <twig:Diff:Item1 aria-label="DAISY">
        <div class="grid place-content-center bg-primary text-9xl font-black text-primary-content">DAISY</div>
    </twig:Diff:Item1>
    <twig:Diff:Item2 aria-label="DAISY">
        <div class="grid place-content-center bg-base-200 text-9xl font-black">DAISY</div>
    </twig:Diff:Item2>
    <twig:Diff:Resizer />
</twig:Diff>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Diff class="aspect-16/9" dir="rtl">
        <twig:Diff:Item1 aria-label="أقحوان">
            <div class="grid place-content-center bg-primary text-7xl font-black text-primary-content">أقحوان</div>
        </twig:Diff:Item1>
        <twig:Diff:Item2 aria-label="أقحوان">
            <div class="grid place-content-center bg-base-200 text-7xl font-black">أقحوان</div>
        </twig:Diff:Item2>
        <twig:Diff:Resizer />
    </twig:Diff>
    <twig:Diff class="aspect-16/9" dir="rtl">
        <twig:Diff:Item1 aria-label="חיננית">
            <div class="grid place-content-center bg-primary text-7xl font-black text-primary-content">חיננית</div>
        </twig:Diff:Item1>
        <twig:Diff:Item2 aria-label="חיננית">
            <div class="grid place-content-center bg-base-200 text-7xl font-black">חיננית</div>
        </twig:Diff:Item2>
        <twig:Diff:Resizer />
    </twig:Diff>
</div>
```

## API Reference

::: api-reference
