# Gallery

Use the image gallery component based on a masonry grid layout using flex and grid classes from Tailwind CSS to show multiple pictures based on various styles.

```twig {"preview":true}
<twig:Gallery class="grid-cols-2 md:grid-cols-3">
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-1.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-2.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-3.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-4.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-5.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-6.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-7.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-8.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-9.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-10.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-11.jpg" />
</twig:Gallery>
```

## Installation

::: installation

## Usage

```twig
<twig:Gallery class="grid-cols-2 md:grid-cols-3">
    <twig:Gallery:Image src="/images/photo-1.jpg" alt="First photo" />
    <twig:Gallery:Image src="/images/photo-2.jpg" alt="Second photo" />
    <twig:Gallery:Image src="/images/photo-3.jpg" alt="Third photo" />
</twig:Gallery>
```

## Examples

### Masonry Grid

Show the images inside a masonry grid layout with four columns by nesting galleries.

```twig {"preview":true}
<twig:Gallery class="grid-cols-2 md:grid-cols-4">
    <twig:Gallery>
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-1.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-2.jpg" />
    </twig:Gallery>
    <twig:Gallery>
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-3.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-4.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-5.jpg" />
    </twig:Gallery>
    <twig:Gallery>
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-6.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-7.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-8.jpg" />
    </twig:Gallery>
    <twig:Gallery>
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-9.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-10.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/masonry/image-11.jpg" />
    </twig:Gallery>
</twig:Gallery>
```

### Featured Image

Feature the most important image and show a row of five pictures below.

```twig {"preview":true}
<twig:Gallery>
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/featured/image.jpg" />
    <twig:Gallery class="grid-cols-5">
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-1.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-2.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-3.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-4.jpg" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-5.jpg" />
    </twig:Gallery>
</twig:Gallery>
```

### Quad Gallery

Show four larger images with two items on a row.

```twig {"preview":true}
<twig:Gallery class="grid-cols-2 gap-2">
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-1.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-2.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-3.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-4.jpg" />
</twig:Gallery>
```

### Gallery With Slider

Use the carousel component to show multiple images inside a slider gallery.

```twig {"preview":true}
<twig:Carousel id="gallery-slider" mode="slide">
    <twig:Carousel:Content class="rounded-lg">
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/gallery/square/image-1.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
        <twig:Carousel:Item active>
            <img src="https://flowbite.com/docs/images/gallery/square/image-2.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/gallery/square/image-3.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/gallery/square/image-4.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/gallery/square/image-5.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
    </twig:Carousel:Content>
    <twig:Carousel:Previous shape="pill" />
    <twig:Carousel:Next shape="pill" />
</twig:Carousel>
```

### Custom Slider Controls

Use the `inline` variant of the carousel controls to place them below the images.

```twig {"preview":true}
<twig:Carousel id="custom-controls-gallery" mode="slide">
    <twig:Carousel:Content class="rounded-lg">
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/gallery/square/image-1.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
        <twig:Carousel:Item active>
            <img src="https://flowbite.com/docs/images/gallery/square/image-2.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/gallery/square/image-3.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/gallery/square/image-4.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
        <twig:Carousel:Item>
            <img src="https://flowbite.com/docs/images/gallery/square/image-5.jpg" class="absolute block max-w-full h-auto -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="">
        </twig:Carousel:Item>
    </twig:Carousel:Content>
    <div class="flex justify-center items-center pt-4">
        <twig:Carousel:Previous variant="inline" />
        <twig:Carousel:Next variant="inline" />
    </div>
</twig:Carousel>
```

### Gallery With Tag Filters

Show a list of tags above the images.

```twig {"preview":true}
<div class="flex items-center justify-center py-4 md:py-8 flex-wrap">
    <button type="button" class="text-fg-brand border border-brand bg-neutral-primary focus:ring-4 focus:outline-none focus:ring-neutral-tertiary rounded-base text-base font-medium px-5 py-2.5 text-center me-3 mb-3">All categories</button>
    <button type="button" class="text-heading border border-buffer hover:border-default bg-neutral-primary focus:ring-4 focus:outline-none focus:ring-neutral-tertiary rounded-base text-base font-medium px-5 py-2.5 text-center me-3 mb-3">Shoes</button>
    <button type="button" class="text-heading border border-buffer hover:border-default bg-neutral-primary focus:ring-4 focus:outline-none focus:ring-neutral-tertiary rounded-base text-base font-medium px-5 py-2.5 text-center me-3 mb-3">Bags</button>
    <button type="button" class="text-heading border border-buffer hover:border-default bg-neutral-primary focus:ring-4 focus:outline-none focus:ring-neutral-tertiary rounded-base text-base font-medium px-5 py-2.5 text-center me-3 mb-3">Electronics</button>
    <button type="button" class="text-heading border border-buffer hover:border-default bg-neutral-primary focus:ring-4 focus:outline-none focus:ring-neutral-tertiary rounded-base text-base font-medium px-5 py-2.5 text-center me-3 mb-3">Gaming</button>
</div>
<twig:Gallery class="grid-cols-2 md:grid-cols-3">
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-1.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-2.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-3.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-4.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-5.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-6.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-7.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-8.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-9.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-10.jpg" />
    <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-11.jpg" />
</twig:Gallery>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Gallery dir="rtl" class="grid-cols-3">
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-1.jpg" alt="صورة 1" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-2.jpg" alt="صورة 2" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-3.jpg" alt="صورة 3" />
    </twig:Gallery>
    <twig:Gallery dir="rtl" class="grid-cols-3">
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-1.jpg" alt="תמונה 1" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-2.jpg" alt="תמונה 2" />
        <twig:Gallery:Image src="https://flowbite.com/docs/images/gallery/square/image-3.jpg" alt="תמונה 3" />
    </twig:Gallery>
</div>
```

## API Reference

::: api-reference
