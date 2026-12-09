# Carousel

Use the carousel component to slide through multiple elements and images using custom controls, indicators, intervals, and options.

```twig {"preview":true}
<twig:Carousel id="default-carousel" mode="slide">
    <twig:Carousel:Content>
        <twig:Carousel:Item active>
            <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-2.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-3.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-4.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-5.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
    </twig:Carousel:Content>
    <twig:Carousel:Indicators count="5" active="0" />
    <twig:Carousel:Previous />
    <twig:Carousel:Next />
</twig:Carousel>
```

## Installation

::: installation

## Usage

```twig
<twig:Carousel id="gallery" mode="static | slide" interval="3000">
    <twig:Carousel:Content>
        <twig:Carousel:Item active>
            <img src="/images/slide-1.jpg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="First slide">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="/images/slide-2.jpg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="Second slide">
        </twig:Carousel:Item>
    </twig:Carousel:Content>
    <twig:Carousel:Indicators count="2" />
    <twig:Carousel:Previous />
    <twig:Carousel:Next />
</twig:Carousel>
```

## Examples

### Controls

Add the `Carousel:Previous` and `Carousel:Next` components to slide in each direction. The `active` attribute of an item sets the one displayed first.

```twig {"preview":true}
<twig:Carousel id="controls-carousel" mode="static">
    <twig:Carousel:Content>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item active>
            <img src="https://flowbite.com/docs/images/carousel/carousel-2.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-3.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-4.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-5.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
    </twig:Carousel:Content>
    <twig:Carousel:Previous />
    <twig:Carousel:Next />
</twig:Carousel>
```

### Indicators

Add the `Carousel:Indicators` component, with the number of items, to show one indicator per item.

```twig {"preview":true}
<twig:Carousel id="indicators-carousel" mode="static">
    <twig:Carousel:Content>
        <twig:Carousel:Item active>
            <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-2.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-3.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-4.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/carousel/carousel-5.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
    </twig:Carousel:Content>
    <twig:Carousel:Indicators count="5" active="0" />
    <twig:Carousel:Previous />
    <twig:Carousel:Next />
</twig:Carousel>
```

### Animation

Customize the duration and the animation style of the carousel by using the `duration-*` and `ease-*` utility classes from Tailwind CSS on the items.

```twig {"preview":true}
<twig:Carousel id="animation-carousel" mode="static">
    <twig:Carousel:Content>
        <twig:Carousel:Item class="duration-200 ease-linear">
            <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item class="duration-200 ease-linear">
            <img src="https://flowbite.com/docs/images/carousel/carousel-2.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item active class="duration-200 ease-linear">
            <img src="https://flowbite.com/docs/images/carousel/carousel-3.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item class="duration-200 ease-linear">
            <img src="https://flowbite.com/docs/images/carousel/carousel-4.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
        <twig:Carousel:Item class="duration-200 ease-linear">
            <img src="https://flowbite.com/docs/images/carousel/carousel-5.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
        </twig:Carousel:Item>
    </twig:Carousel:Content>
    <twig:Carousel:Previous />
    <twig:Carousel:Next />
</twig:Carousel>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Carousel id="carousel-ar" dir="rtl">
        <twig:Carousel:Content>
            <twig:Carousel:Item active>
                <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="شريحة 1">
            </twig:Carousel:Item>
            <twig:Carousel:Item>
                <img src="https://flowbite.com/docs/images/carousel/carousel-2.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="شريحة 2">
            </twig:Carousel:Item>
            <twig:Carousel:Item>
                <img src="https://flowbite.com/docs/images/carousel/carousel-3.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="شريحة 3">
            </twig:Carousel:Item>
        </twig:Carousel:Content>
        <twig:Carousel:Indicators count="3" />
        <twig:Carousel:Previous label="السابق" />
        <twig:Carousel:Next label="التالي" />
    </twig:Carousel>
    <twig:Carousel id="carousel-he" dir="rtl">
        <twig:Carousel:Content>
            <twig:Carousel:Item active>
                <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="שקופית 1">
            </twig:Carousel:Item>
            <twig:Carousel:Item>
                <img src="https://flowbite.com/docs/images/carousel/carousel-2.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="שקופית 2">
            </twig:Carousel:Item>
            <twig:Carousel:Item>
                <img src="https://flowbite.com/docs/images/carousel/carousel-3.svg" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="שקופית 3">
            </twig:Carousel:Item>
        </twig:Carousel:Content>
        <twig:Carousel:Indicators count="3" />
        <twig:Carousel:Previous label="הקודם" />
        <twig:Carousel:Next label="הבא" />
    </twig:Carousel>
</div>
```

## API Reference

::: api-reference
