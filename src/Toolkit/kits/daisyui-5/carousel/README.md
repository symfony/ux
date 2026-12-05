# Carousel

Carousel show images or content in a scrollable area.

```twig {"preview":true}
<twig:Carousel class="rounded-box">
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1559703248-dcaaec9fab78.webp" alt="Burger" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp" alt="Burger" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" alt="Burger" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1494253109108-2e30c049369b.webp" alt="Burger" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1550258987-190a2d41a8ba.webp" alt="Burger" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" alt="Burger" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1601004890684-d8cbf643f5f2.webp" alt="Burger" />
    </twig:Carousel:Item>
</twig:Carousel>
```

## Installation

::: installation

## Usage

The carousel is a scroll container that snaps to its items. A link to the `id` of an item, inside or outside the carousel, scrolls the carousel to that item. Without JavaScript the link still works, as a regular anchor link.

```twig
<twig:Carousel
    snap="start | center | end"
    direction="horizontal | vertical"
>
    <twig:Carousel:Item id="item1">
        <img src="/images/photo-1.webp" alt="Photo 1" />
    </twig:Carousel:Item>
    <twig:Carousel:Item id="item2">
        <img src="/images/photo-2.webp" alt="Photo 2" />
    </twig:Carousel:Item>
</twig:Carousel>
<a href="#item1">1</a>
<a href="#item2">2</a>
```

## Examples

### Snap To Center

```twig {"preview":true}
<twig:Carousel snap="center" class="rounded-box">
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1559703248-dcaaec9fab78.webp" alt="Pizza" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp" alt="Pizza" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" alt="Pizza" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1494253109108-2e30c049369b.webp" alt="Pizza" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1550258987-190a2d41a8ba.webp" alt="Pizza" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" alt="Pizza" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1601004890684-d8cbf643f5f2.webp" alt="Pizza" />
    </twig:Carousel:Item>
</twig:Carousel>
```

### Snap To End

```twig {"preview":true}
<twig:Carousel snap="end" class="rounded-box">
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1559703248-dcaaec9fab78.webp" alt="Drink" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp" alt="Drink" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" alt="Drink" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1494253109108-2e30c049369b.webp" alt="Drink" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1550258987-190a2d41a8ba.webp" alt="Drink" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" alt="Drink" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1601004890684-d8cbf643f5f2.webp" alt="Drink" />
    </twig:Carousel:Item>
</twig:Carousel>
```

### Full Width Items

```twig {"preview":true}
<twig:Carousel class="w-64 rounded-box">
    <twig:Carousel:Item class="w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1559703248-dcaaec9fab78.webp" class="w-full" alt="Tailwind CSS Carousel component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp" class="w-full" alt="Tailwind CSS Carousel component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" class="w-full" alt="Tailwind CSS Carousel component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1494253109108-2e30c049369b.webp" class="w-full" alt="Tailwind CSS Carousel component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1550258987-190a2d41a8ba.webp" class="w-full" alt="Tailwind CSS Carousel component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" class="w-full" alt="Tailwind CSS Carousel component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1601004890684-d8cbf643f5f2.webp" class="w-full" alt="Tailwind CSS Carousel component" />
    </twig:Carousel:Item>
</twig:Carousel>
```

### Vertical

```twig {"preview":true}
<twig:Carousel direction="vertical" class="h-96 rounded-box">
    <twig:Carousel:Item class="h-full">
        <img src="https://img.daisyui.com/images/stock/photo-1559703248-dcaaec9fab78.webp" alt="Free Tailwind CSS Slider" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="h-full">
        <img src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp" alt="Free Tailwind CSS Slider" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="h-full">
        <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" alt="Free Tailwind CSS Slider" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="h-full">
        <img src="https://img.daisyui.com/images/stock/photo-1494253109108-2e30c049369b.webp" alt="Free Tailwind CSS Slider" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="h-full">
        <img src="https://img.daisyui.com/images/stock/photo-1550258987-190a2d41a8ba.webp" alt="Free Tailwind CSS Slider" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="h-full">
        <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" alt="Free Tailwind CSS Slider" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="h-full">
        <img src="https://img.daisyui.com/images/stock/photo-1601004890684-d8cbf643f5f2.webp" alt="Free Tailwind CSS Slider" />
    </twig:Carousel:Item>
</twig:Carousel>
```

### Half Width Items

```twig {"preview":true}
<twig:Carousel class="w-96 rounded-box">
    <twig:Carousel:Item class="w-1/2">
        <img src="https://img.daisyui.com/images/stock/photo-1559703248-dcaaec9fab78.webp" class="w-full" alt="Tailwind CSS slide plugin" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-1/2">
        <img src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp" class="w-full" alt="Tailwind CSS slide plugin" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-1/2">
        <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" class="w-full" alt="Tailwind CSS slide plugin" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-1/2">
        <img src="https://img.daisyui.com/images/stock/photo-1494253109108-2e30c049369b.webp" class="w-full" alt="Tailwind CSS slide plugin" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-1/2">
        <img src="https://img.daisyui.com/images/stock/photo-1550258987-190a2d41a8ba.webp" class="w-full" alt="Tailwind CSS slide plugin" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-1/2">
        <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" class="w-full" alt="Tailwind CSS slide plugin" />
    </twig:Carousel:Item>
    <twig:Carousel:Item class="w-1/2">
        <img src="https://img.daisyui.com/images/stock/photo-1601004890684-d8cbf643f5f2.webp" class="w-full" alt="Tailwind CSS slide plugin" />
    </twig:Carousel:Item>
</twig:Carousel>
```

### Full Bleed

```twig {"preview":true}
<twig:Carousel snap="center" class="max-w-md space-x-4 rounded-box bg-neutral p-4">
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1559703248-dcaaec9fab78.webp" class="rounded-box" alt="Tailwind CSS component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp" class="rounded-box" alt="Tailwind CSS component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" class="rounded-box" alt="Tailwind CSS component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1494253109108-2e30c049369b.webp" class="rounded-box" alt="Tailwind CSS component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1550258987-190a2d41a8ba.webp" class="rounded-box" alt="Tailwind CSS component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" class="rounded-box" alt="Tailwind CSS component" />
    </twig:Carousel:Item>
    <twig:Carousel:Item>
        <img src="https://img.daisyui.com/images/stock/photo-1601004890684-d8cbf643f5f2.webp" class="rounded-box" alt="Tailwind CSS component" />
    </twig:Carousel:Item>
</twig:Carousel>
```

### With Indicator Buttons

The buttons are links to the items: a click scrolls the carousel to the item, and the page stays where it is.

```twig {"preview":true}
<div class="w-96">
    <twig:Carousel class="w-full">
        <twig:Carousel:Item id="item1" class="w-full">
            <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.webp" class="w-full" alt="Tailwind CSS gallery" />
        </twig:Carousel:Item>
        <twig:Carousel:Item id="item2" class="w-full">
            <img src="https://img.daisyui.com/images/stock/photo-1609621838510-5ad474b7d25d.webp" class="w-full" alt="Tailwind CSS gallery" />
        </twig:Carousel:Item>
        <twig:Carousel:Item id="item3" class="w-full">
            <img src="https://img.daisyui.com/images/stock/photo-1414694762283-acccc27bca85.webp" class="w-full" alt="Tailwind CSS gallery" />
        </twig:Carousel:Item>
        <twig:Carousel:Item id="item4" class="w-full">
            <img src="https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.webp" class="w-full" alt="Tailwind CSS gallery" />
        </twig:Carousel:Item>
    </twig:Carousel>
    <div class="flex w-full justify-center gap-2 py-2">
        <twig:Button as="a" href="#item1" size="xs" aria-label="Slide 1">1</twig:Button>
        <twig:Button as="a" href="#item2" size="xs" aria-label="Slide 2">2</twig:Button>
        <twig:Button as="a" href="#item3" size="xs" aria-label="Slide 3">3</twig:Button>
        <twig:Button as="a" href="#item4" size="xs" aria-label="Slide 4">4</twig:Button>
    </div>
</div>
```

### With Next And Previous Buttons

The buttons are links to the previous and the next item: a click scrolls the carousel to the item, and the page stays where it is.

```twig {"preview":true,"collapseClass":true}
<twig:Carousel class="w-96">
    <twig:Carousel:Item id="slide1" class="relative w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1625726411847-8cbb60cc71e6.webp" class="w-full" alt="Tailwind CSS slide example" />
        <div class="absolute top-1/2 right-5 left-5 flex -translate-y-1/2 transform justify-between">
            <twig:Button as="a" href="#slide4" shape="circle" aria-label="Previous slide">❮</twig:Button>
            <twig:Button as="a" href="#slide2" shape="circle" aria-label="Next slide">❯</twig:Button>
        </div>
    </twig:Carousel:Item>
    <twig:Carousel:Item id="slide2" class="relative w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1609621838510-5ad474b7d25d.webp" class="w-full" alt="Tailwind CSS slide example" />
        <div class="absolute top-1/2 right-5 left-5 flex -translate-y-1/2 transform justify-between">
            <twig:Button as="a" href="#slide1" shape="circle" aria-label="Previous slide">❮</twig:Button>
            <twig:Button as="a" href="#slide3" shape="circle" aria-label="Next slide">❯</twig:Button>
        </div>
    </twig:Carousel:Item>
    <twig:Carousel:Item id="slide3" class="relative w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1414694762283-acccc27bca85.webp" class="w-full" alt="Tailwind CSS slide example" />
        <div class="absolute top-1/2 right-5 left-5 flex -translate-y-1/2 transform justify-between">
            <twig:Button as="a" href="#slide2" shape="circle" aria-label="Previous slide">❮</twig:Button>
            <twig:Button as="a" href="#slide4" shape="circle" aria-label="Next slide">❯</twig:Button>
        </div>
    </twig:Carousel:Item>
    <twig:Carousel:Item id="slide4" class="relative w-full">
        <img src="https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.webp" class="w-full" alt="Tailwind CSS slide example" />
        <div class="absolute top-1/2 right-5 left-5 flex -translate-y-1/2 transform justify-between">
            <twig:Button as="a" href="#slide3" shape="circle" aria-label="Previous slide">❮</twig:Button>
            <twig:Button as="a" href="#slide1" shape="circle" aria-label="Next slide">❯</twig:Button>
        </div>
    </twig:Carousel:Item>
</twig:Carousel>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true,"collapseClass":true}
<div class="flex flex-col gap-8">
    <div class="w-64" dir="rtl">
        <twig:Carousel class="w-full rounded-box">
            <twig:Carousel:Item id="ar-slide1" class="h-32 w-full items-center justify-center bg-base-300 text-xl">
                الشريحة 1
            </twig:Carousel:Item>
            <twig:Carousel:Item id="ar-slide2" class="h-32 w-full items-center justify-center bg-base-300 text-xl">
                الشريحة 2
            </twig:Carousel:Item>
            <twig:Carousel:Item id="ar-slide3" class="h-32 w-full items-center justify-center bg-base-300 text-xl">
                الشريحة 3
            </twig:Carousel:Item>
        </twig:Carousel>
        <div class="flex w-full justify-center gap-2 py-2">
            <twig:Button as="a" href="#ar-slide1" size="xs" aria-label="الشريحة 1">1</twig:Button>
            <twig:Button as="a" href="#ar-slide2" size="xs" aria-label="الشريحة 2">2</twig:Button>
            <twig:Button as="a" href="#ar-slide3" size="xs" aria-label="الشريحة 3">3</twig:Button>
        </div>
    </div>
    <div class="w-64" dir="rtl">
        <twig:Carousel class="w-full rounded-box">
            <twig:Carousel:Item id="he-slide1" class="h-32 w-full items-center justify-center bg-base-300 text-xl">
                שקופית 1
            </twig:Carousel:Item>
            <twig:Carousel:Item id="he-slide2" class="h-32 w-full items-center justify-center bg-base-300 text-xl">
                שקופית 2
            </twig:Carousel:Item>
            <twig:Carousel:Item id="he-slide3" class="h-32 w-full items-center justify-center bg-base-300 text-xl">
                שקופית 3
            </twig:Carousel:Item>
        </twig:Carousel>
        <div class="flex w-full justify-center gap-2 py-2">
            <twig:Button as="a" href="#he-slide1" size="xs" aria-label="שקופית 1">1</twig:Button>
            <twig:Button as="a" href="#he-slide2" size="xs" aria-label="שקופית 2">2</twig:Button>
            <twig:Button as="a" href="#he-slide3" size="xs" aria-label="שקופית 3">3</twig:Button>
        </div>
    </div>
</div>
```

## API Reference

::: api-reference
