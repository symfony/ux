# Rating

Rating is a set of radio buttons that allow the user to rate something.

```twig {"preview":true}
<twig:Rating>
    <twig:Rating:Item name="rating-1" aria-label="1 star" />
    <twig:Rating:Item name="rating-1" aria-label="2 star" checked />
    <twig:Rating:Item name="rating-1" aria-label="3 star" />
    <twig:Rating:Item name="rating-1" aria-label="4 star" />
    <twig:Rating:Item name="rating-1" aria-label="5 star" />
</twig:Rating>
```

## Installation

::: installation

## Usage

The items of each rating need their own `name`, so they do not conflict with the other ratings of the page.

```twig
<twig:Rating
    size="xs | sm | md | lg | xl"
    half="false | true"
>
    <twig:Rating:Hidden name="rating" />
    <twig:Rating:Item
        shape="squircle | heart | hexagon | hexagon-2 | decagon | pentagon | diamond | circle | star | star-2 | triangle | triangle-2 | triangle-3 | triangle-4"
        half="default | first | second"
        as="input | div"
        name="rating"
        value="1"
        aria-label="1 star"
    />
</twig:Rating>
```

## Examples

### Read Only Rating

The items render as `<div>` elements, and `aria-current` marks the current value. The rating gets `role="img"` and an `aria-label`, so assistive technologies read the value.

```twig {"preview":true}
<twig:Rating role="img" aria-label="3 out of 5 stars">
    <twig:Rating:Item as="div" aria-label="1 star" />
    <twig:Rating:Item as="div" aria-label="2 star" />
    <twig:Rating:Item as="div" aria-label="3 star" aria-current="true" />
    <twig:Rating:Item as="div" aria-label="4 star" />
    <twig:Rating:Item as="div" aria-label="5 star" />
</twig:Rating>
```

### Star 2 With Warning Color

```twig {"preview":true}
<twig:Rating>
    <twig:Rating:Item shape="star-2" name="rating-2" class="bg-orange-400" aria-label="1 star" />
    <twig:Rating:Item shape="star-2" name="rating-2" class="bg-orange-400" aria-label="2 star" checked />
    <twig:Rating:Item shape="star-2" name="rating-2" class="bg-orange-400" aria-label="3 star" />
    <twig:Rating:Item shape="star-2" name="rating-2" class="bg-orange-400" aria-label="4 star" />
    <twig:Rating:Item shape="star-2" name="rating-2" class="bg-orange-400" aria-label="5 star" />
</twig:Rating>
```

### Heart With Multiple Colors

```twig {"preview":true}
<twig:Rating class="gap-1">
    <twig:Rating:Item shape="heart" name="rating-3" class="bg-red-400" aria-label="1 star" />
    <twig:Rating:Item shape="heart" name="rating-3" class="bg-orange-400" aria-label="2 star" checked />
    <twig:Rating:Item shape="heart" name="rating-3" class="bg-yellow-400" aria-label="3 star" />
    <twig:Rating:Item shape="heart" name="rating-3" class="bg-lime-400" aria-label="4 star" />
    <twig:Rating:Item shape="heart" name="rating-3" class="bg-green-400" aria-label="5 star" />
</twig:Rating>
```

### Star 2 With Green Color

```twig {"preview":true}
<twig:Rating>
    <twig:Rating:Item shape="star-2" name="rating-4" class="bg-green-500" aria-label="1 star" />
    <twig:Rating:Item shape="star-2" name="rating-4" class="bg-green-500" aria-label="2 star" checked />
    <twig:Rating:Item shape="star-2" name="rating-4" class="bg-green-500" aria-label="3 star" />
    <twig:Rating:Item shape="star-2" name="rating-4" class="bg-green-500" aria-label="4 star" />
    <twig:Rating:Item shape="star-2" name="rating-4" class="bg-green-500" aria-label="5 star" />
</twig:Rating>
```

### Sizes

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <twig:Rating size="xs">
        <twig:Rating:Item shape="star-2" name="rating-5" class="bg-orange-400" aria-label="1 star" />
        <twig:Rating:Item shape="star-2" name="rating-5" class="bg-orange-400" aria-label="2 star" checked />
        <twig:Rating:Item shape="star-2" name="rating-5" class="bg-orange-400" aria-label="3 star" />
        <twig:Rating:Item shape="star-2" name="rating-5" class="bg-orange-400" aria-label="4 star" />
        <twig:Rating:Item shape="star-2" name="rating-5" class="bg-orange-400" aria-label="5 star" />
    </twig:Rating>
    <twig:Rating size="sm">
        <twig:Rating:Item shape="star-2" name="rating-6" class="bg-orange-400" aria-label="1 star" />
        <twig:Rating:Item shape="star-2" name="rating-6" class="bg-orange-400" aria-label="2 star" checked />
        <twig:Rating:Item shape="star-2" name="rating-6" class="bg-orange-400" aria-label="3 star" />
        <twig:Rating:Item shape="star-2" name="rating-6" class="bg-orange-400" aria-label="4 star" />
        <twig:Rating:Item shape="star-2" name="rating-6" class="bg-orange-400" aria-label="5 star" />
    </twig:Rating>
    <twig:Rating>
        <twig:Rating:Item shape="star-2" name="rating-7" class="bg-orange-400" aria-label="1 star" />
        <twig:Rating:Item shape="star-2" name="rating-7" class="bg-orange-400" aria-label="2 star" checked />
        <twig:Rating:Item shape="star-2" name="rating-7" class="bg-orange-400" aria-label="3 star" />
        <twig:Rating:Item shape="star-2" name="rating-7" class="bg-orange-400" aria-label="4 star" />
        <twig:Rating:Item shape="star-2" name="rating-7" class="bg-orange-400" aria-label="5 star" />
    </twig:Rating>
    <twig:Rating size="lg">
        <twig:Rating:Item shape="star-2" name="rating-8" class="bg-orange-400" aria-label="1 star" />
        <twig:Rating:Item shape="star-2" name="rating-8" class="bg-orange-400" aria-label="2 star" checked />
        <twig:Rating:Item shape="star-2" name="rating-8" class="bg-orange-400" aria-label="3 star" />
        <twig:Rating:Item shape="star-2" name="rating-8" class="bg-orange-400" aria-label="4 star" />
        <twig:Rating:Item shape="star-2" name="rating-8" class="bg-orange-400" aria-label="5 star" />
    </twig:Rating>
    <twig:Rating size="xl">
        <twig:Rating:Item shape="star-2" name="rating-9" class="bg-orange-400" aria-label="1 star" />
        <twig:Rating:Item shape="star-2" name="rating-9" class="bg-orange-400" aria-label="2 star" checked />
        <twig:Rating:Item shape="star-2" name="rating-9" class="bg-orange-400" aria-label="3 star" />
        <twig:Rating:Item shape="star-2" name="rating-9" class="bg-orange-400" aria-label="4 star" />
        <twig:Rating:Item shape="star-2" name="rating-9" class="bg-orange-400" aria-label="5 star" />
    </twig:Rating>
</div>
```

### With Rating Hidden

`Rating:Hidden` is a hidden radio at the start to allow users to remove their rating.

```twig {"preview":true}
<twig:Rating size="lg">
    <twig:Rating:Hidden name="rating-10" />
    <twig:Rating:Item shape="star-2" name="rating-10" aria-label="1 star" />
    <twig:Rating:Item shape="star-2" name="rating-10" aria-label="2 star" checked />
    <twig:Rating:Item shape="star-2" name="rating-10" aria-label="3 star" />
    <twig:Rating:Item shape="star-2" name="rating-10" aria-label="4 star" />
    <twig:Rating:Item shape="star-2" name="rating-10" aria-label="5 star" />
</twig:Rating>
```

### Half Stars

```twig {"preview":true}
<twig:Rating size="lg" half>
    <twig:Rating:Hidden name="rating-11" />
    <twig:Rating:Item shape="star-2" half="first" name="rating-11" class="bg-green-500" aria-label="0.5 star" />
    <twig:Rating:Item shape="star-2" half="second" name="rating-11" class="bg-green-500" aria-label="1 star" />
    <twig:Rating:Item shape="star-2" half="first" name="rating-11" class="bg-green-500" aria-label="1.5 star" checked />
    <twig:Rating:Item shape="star-2" half="second" name="rating-11" class="bg-green-500" aria-label="2 star" />
    <twig:Rating:Item shape="star-2" half="first" name="rating-11" class="bg-green-500" aria-label="2.5 star" />
    <twig:Rating:Item shape="star-2" half="second" name="rating-11" class="bg-green-500" aria-label="3 star" />
    <twig:Rating:Item shape="star-2" half="first" name="rating-11" class="bg-green-500" aria-label="3.5 star" />
    <twig:Rating:Item shape="star-2" half="second" name="rating-11" class="bg-green-500" aria-label="4 star" />
    <twig:Rating:Item shape="star-2" half="first" name="rating-11" class="bg-green-500" aria-label="4.5 star" />
    <twig:Rating:Item shape="star-2" half="second" name="rating-11" class="bg-green-500" aria-label="5 star" />
</twig:Rating>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Fieldset dir="rtl">
        <twig:Fieldset:Legend>قيّم هذا المنتج</twig:Fieldset:Legend>
        <twig:Rating size="lg" half>
            <twig:Rating:Hidden name="rating-ar" aria-label="مسح" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-ar" class="bg-orange-400" aria-label="نصف نجمة" />
            <twig:Rating:Item shape="star-2" half="second" name="rating-ar" class="bg-orange-400" aria-label="نجمة واحدة" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-ar" class="bg-orange-400" aria-label="نجمة ونصف" />
            <twig:Rating:Item shape="star-2" half="second" name="rating-ar" class="bg-orange-400" aria-label="نجمتان" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-ar" class="bg-orange-400" aria-label="نجمتان ونصف" />
            <twig:Rating:Item shape="star-2" half="second" name="rating-ar" class="bg-orange-400" aria-label="ثلاث نجوم" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-ar" class="bg-orange-400" aria-label="ثلاث نجوم ونصف" checked />
            <twig:Rating:Item shape="star-2" half="second" name="rating-ar" class="bg-orange-400" aria-label="أربع نجوم" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-ar" class="bg-orange-400" aria-label="أربع نجوم ونصف" />
            <twig:Rating:Item shape="star-2" half="second" name="rating-ar" class="bg-orange-400" aria-label="خمس نجوم" />
        </twig:Rating>
    </twig:Fieldset>
    <twig:Fieldset dir="rtl">
        <twig:Fieldset:Legend>דרגו את המוצר</twig:Fieldset:Legend>
        <twig:Rating size="lg" half>
            <twig:Rating:Hidden name="rating-he" aria-label="ניקוי" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-he" class="bg-orange-400" aria-label="חצי כוכב" />
            <twig:Rating:Item shape="star-2" half="second" name="rating-he" class="bg-orange-400" aria-label="כוכב אחד" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-he" class="bg-orange-400" aria-label="כוכב וחצי" />
            <twig:Rating:Item shape="star-2" half="second" name="rating-he" class="bg-orange-400" aria-label="שני כוכבים" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-he" class="bg-orange-400" aria-label="שני כוכבים וחצי" />
            <twig:Rating:Item shape="star-2" half="second" name="rating-he" class="bg-orange-400" aria-label="שלושה כוכבים" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-he" class="bg-orange-400" aria-label="שלושה כוכבים וחצי" checked />
            <twig:Rating:Item shape="star-2" half="second" name="rating-he" class="bg-orange-400" aria-label="ארבעה כוכבים" />
            <twig:Rating:Item shape="star-2" half="first" name="rating-he" class="bg-orange-400" aria-label="ארבעה כוכבים וחצי" />
            <twig:Rating:Item shape="star-2" half="second" name="rating-he" class="bg-orange-400" aria-label="חמישה כוכבים" />
        </twig:Rating>
    </twig:Fieldset>
</div>
```

## API Reference

::: api-reference
