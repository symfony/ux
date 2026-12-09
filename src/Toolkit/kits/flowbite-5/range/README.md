# Range

The range component can be used as an input field to get a number from the user based on your custom selection (ie. from 1 to 100) by using a sliding animation.

```twig {"preview":true}
<div class="max-w-sm">
    <twig:Label for="default-range" class="mb-2.5">Default range</twig:Label>
    <twig:Range id="default-range" value="50" />
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Range
    id="string"
    size="sm | default | lg"
    min="0"
    max="100"
    step="1"
    value="50"
/>
```

## Examples

### Disabled State

Add the `disabled` attribute to disallow the users from further selecting values.

```twig {"preview":true}
<div class="max-w-sm">
    <twig:Label for="disabled-range" class="mb-2.5">Default range</twig:Label>
    <twig:Range id="disabled-range" value="50" disabled />
</div>
```

### Min and Max

Use the min and max attributes on the range component to set the limits of the range values.

```twig {"preview":true}
<div class="max-w-sm">
    <twig:Label for="minmax-range" class="mb-2.5">Min-max range</twig:Label>
    <twig:Range id="minmax-range" min="0" max="10" value="5" />
</div>
```

### Steps

Use the step attribute on the range component to set the increment with which the values will change.

```twig {"preview":true}
<div class="max-w-sm">
    <twig:Label for="steps-range" class="mb-2.5">Range steps</twig:Label>
    <twig:Range id="steps-range" min="0" max="5" value="2.5" step="0.5" />
</div>
```

### Sizes

Apply the small, default, and large sizes for the range component with the `size` prop.

```twig {"preview":true}
<div class="max-w-sm">
    <twig:Label for="small-range" class="mb-2.5">Small range</twig:Label>
    <twig:Range id="small-range" size="sm" value="50" class="mb-6" />

    <twig:Label for="medium-range" class="mb-2.5">Default range</twig:Label>
    <twig:Range id="medium-range" value="50" class="mb-6" />

    <twig:Label for="large-range" class="mb-2.5">Large range</twig:Label>
    <twig:Range id="large-range" size="lg" value="50" />
</div>
```

### Labels

Use the following example to add labels to each value milestone of the range slider component.

```twig {"preview":true}
<div class="relative mb-6 max-w-sm">
    <twig:Label for="labels-range-input" class="sr-only">Labels range</twig:Label>
    <twig:Range id="labels-range-input" value="1000" min="100" max="1500" />
    <span class="text-sm text-body absolute start-0 -bottom-6">Min ($100)</span>
    <span class="text-sm text-body absolute start-1/3 -translate-x-1/2 rtl:translate-x-1/2 -bottom-6">$500</span>
    <span class="text-sm text-body absolute start-2/3 -translate-x-1/2 rtl:translate-x-1/2 -bottom-6">$1000</span>
    <span class="text-sm text-body absolute end-0 -bottom-6">Max ($1500)</span>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="max-w-sm space-y-8">
    <div dir="rtl">
        <twig:Label for="range-ar" class="mb-2.5">النطاق الافتراضي</twig:Label>
        <twig:Range id="range-ar" value="50" />
    </div>

    <div dir="rtl">
        <twig:Label for="range-he" class="mb-2.5">טווח ברירת מחדל</twig:Label>
        <twig:Range id="range-he" value="50" />
    </div>
</div>
```

## API Reference

::: api-reference
