# Tooltip

Tooltip can be used to show a message when hovering over an element.

```twig {"preview":true}
<twig:Tooltip id="tooltip-1" data-tip="hello">
    <twig:Button {{ ...tooltip_trigger_attrs }}>Hover me</twig:Button>
</twig:Tooltip>
```

## Installation

::: installation

## Usage

The tooltip shows on hover and when the element inside gets the keyboard focus. Give the tooltip an `id` and spread `tooltip_trigger_attrs` on the element: it links the element to the text of the tooltip with `aria-describedby`, so assistive technologies read it.

```twig
<twig:Tooltip
    id="save-tooltip"
    color="default | primary | secondary | accent | info | success | warning | error"
    placement="top | bottom | left | right"
    align="start | center | end"
    open="false | true"
    data-tip="Save the document"
>
    <twig:Button {{ ...tooltip_trigger_attrs }}>Save</twig:Button>
</twig:Tooltip>
```

## Examples

### Tooltip With Tooltip Content

`Tooltip:Content` replaces the `data-tip` text with any content.

```twig {"preview":true}
<div class="pt-12">
    <twig:Tooltip id="tooltip-2">
        <twig:Tooltip:Content>
            <div class="animate-bounce text-orange-400 -rotate-10 text-2xl font-black">Wow!</div>
        </twig:Tooltip:Content>
        <twig:Button {{ ...tooltip_trigger_attrs }}>Hover me</twig:Button>
    </twig:Tooltip>
</div>
```

### Force Open

```twig {"preview":true}
<div class="py-8">
    <twig:Tooltip id="tooltip-3" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Force open</twig:Button>
    </twig:Tooltip>
</div>
```

### Top

```twig {"preview":true}
<div class="flex flex-wrap gap-6 py-8">
    <twig:Tooltip id="tooltip-4-1" align="start" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Top start</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-4-2" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Top</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-4-3" align="end" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Top end</twig:Button>
    </twig:Tooltip>
</div>
```

### Bottom

```twig {"preview":true}
<div class="flex flex-wrap gap-6 py-8">
    <twig:Tooltip id="tooltip-5-1" placement="bottom" align="start" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Bottom start</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-5-2" placement="bottom" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Bottom</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-5-3" placement="bottom" align="end" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Bottom end</twig:Button>
    </twig:Tooltip>
</div>
```

### Left

```twig {"preview":true}
<div class="flex flex-col gap-6 ps-24">
    <twig:Tooltip id="tooltip-6-1" placement="left" align="start" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Left start</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-6-2" placement="left" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Left</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-6-3" placement="left" align="end" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Left end</twig:Button>
    </twig:Tooltip>
</div>
```

### Right

```twig {"preview":true}
<div class="flex flex-col items-end gap-6 pe-24">
    <twig:Tooltip id="tooltip-7-1" placement="right" align="start" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Right start</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-7-2" placement="right" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Right</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-7-3" placement="right" align="end" open data-tip="hello">
        <twig:Button {{ ...tooltip_trigger_attrs }}>Right end</twig:Button>
    </twig:Tooltip>
</div>
```

### Primary Color

```twig {"preview":true}
<div class="py-8">
    <twig:Tooltip id="tooltip-8" color="primary" open data-tip="primary">
        <twig:Button color="primary" {{ ...tooltip_trigger_attrs }}>primary</twig:Button>
    </twig:Tooltip>
</div>
```

### Secondary Color

```twig {"preview":true}
<div class="py-8">
    <twig:Tooltip id="tooltip-9" color="secondary" open data-tip="secondary">
        <twig:Button color="secondary" {{ ...tooltip_trigger_attrs }}>secondary</twig:Button>
    </twig:Tooltip>
</div>
```

### Accent Color

```twig {"preview":true}
<div class="py-8">
    <twig:Tooltip id="tooltip-10" color="accent" open data-tip="accent">
        <twig:Button color="accent" {{ ...tooltip_trigger_attrs }}>accent</twig:Button>
    </twig:Tooltip>
</div>
```

### Info Color

```twig {"preview":true}
<div class="py-8">
    <twig:Tooltip id="tooltip-11" color="info" open data-tip="info">
        <twig:Button color="info" {{ ...tooltip_trigger_attrs }}>info</twig:Button>
    </twig:Tooltip>
</div>
```

### Success Color

```twig {"preview":true}
<div class="py-8">
    <twig:Tooltip id="tooltip-12" color="success" open data-tip="success">
        <twig:Button color="success" {{ ...tooltip_trigger_attrs }}>success</twig:Button>
    </twig:Tooltip>
</div>
```

### Warning Color

```twig {"preview":true}
<div class="py-8">
    <twig:Tooltip id="tooltip-13" color="warning" open data-tip="warning">
        <twig:Button color="warning" {{ ...tooltip_trigger_attrs }}>warning</twig:Button>
    </twig:Tooltip>
</div>
```

### Error Color

```twig {"preview":true}
<div class="py-8">
    <twig:Tooltip id="tooltip-14" color="error" open data-tip="error">
        <twig:Button color="error" {{ ...tooltip_trigger_attrs }}>error</twig:Button>
    </twig:Tooltip>
</div>
```

### Responsive Tooltip

The tooltip only shows on large screens. The `Tooltip` component always renders the `tooltip` class, so this example writes the `lg:tooltip` class on a plain `<div>`.

```twig {"preview":true}
<div class="lg:tooltip" data-tip="hello">
    <twig:Button>Hover me</twig:Button>
</div>
```

### Responsive Tooltip Position

```twig {"preview":true}
<twig:Tooltip id="tooltip-16" align="start" class="md:tooltip-right md:tooltip-center" data-tip="hello">
    <twig:Button {{ ...tooltip_trigger_attrs }}>Hover me</twig:Button>
</twig:Tooltip>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8 py-8">
    <twig:Tooltip id="tooltip-ar" align="start" open dir="rtl" data-tip="احفظ المستند">
        <twig:Button {{ ...tooltip_trigger_attrs }}>حفظ التغييرات</twig:Button>
    </twig:Tooltip>
    <twig:Tooltip id="tooltip-he" align="start" open dir="rtl" data-tip="שמור את המסמך">
        <twig:Button {{ ...tooltip_trigger_attrs }}>שמירת השינויים</twig:Button>
    </twig:Tooltip>
</div>
```

## API Reference

::: api-reference
