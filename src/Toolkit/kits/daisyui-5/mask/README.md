# Mask

Mask crops the content of the element to common shapes.

```twig {"preview":true}
<twig:Mask shape="squircle" class="size-40" alt="Squircle CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

## Installation

::: installation

## Usage

```twig
<twig:Mask
    shape="squircle | heart | hexagon | hexagon-2 | decagon | pentagon | diamond | circle | star | star-2 | triangle | triangle-2 | triangle-3 | triangle-4"
    half="default | first | second"
    src="/images/photo.webp"
    alt="Photo"
/>
```

## Examples

### Heart

```twig {"preview":true}
<twig:Mask shape="heart" class="size-40" alt="Heart CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Hexagon

```twig {"preview":true}
<twig:Mask shape="hexagon" class="size-40" alt="Hexagon CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Horizontal Hexagon

The `hexagon-2` shape is a horizontal hexagon.

```twig {"preview":true}
<twig:Mask shape="hexagon-2" class="size-40" alt="Hexagon-2 CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Decagon

```twig {"preview":true}
<twig:Mask shape="decagon" class="size-40" alt="Decagon CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Pentagon

```twig {"preview":true}
<twig:Mask shape="pentagon" class="size-40" alt="Pentagon CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Diamond

```twig {"preview":true}
<twig:Mask shape="diamond" class="size-40" alt="Diamond CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Circle

```twig {"preview":true}
<twig:Mask shape="circle" class="size-40" alt="Circle CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Star

```twig {"preview":true}
<twig:Mask shape="star" class="size-40" alt="Star CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Bold Star

The `star-2` shape is a bold star.

```twig {"preview":true}
<twig:Mask shape="star-2" class="size-40" alt="Star-2 CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Triangle Pointing Top

```twig {"preview":true}
<twig:Mask shape="triangle" class="size-40" alt="Triangle CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Triangle Pointing Down

```twig {"preview":true}
<twig:Mask shape="triangle-2" class="size-40" alt="Triangle-2 CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Triangle Pointing Left

```twig {"preview":true}
<twig:Mask shape="triangle-3" class="size-40" alt="Triangle-3 CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### Triangle Pointing Right

```twig {"preview":true}
<twig:Mask shape="triangle-4" class="size-40" alt="Triangle-4 CSS mask" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <figure class="flex flex-col items-center gap-2" dir="rtl">
        <twig:Mask shape="heart" half="first" class="size-40" alt="قناع على شكل قلب" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
        <figcaption>نصف قلب</figcaption>
    </figure>
    <figure class="flex flex-col items-center gap-2" dir="rtl">
        <twig:Mask shape="heart" half="first" class="size-40" alt="מסכה בצורת לב" src="https://img.daisyui.com/images/stock/photo-1567653418876-5bb0e566e1c2.webp" />
        <figcaption>חצי לב</figcaption>
    </figure>
</div>
```

## API Reference

::: api-reference
