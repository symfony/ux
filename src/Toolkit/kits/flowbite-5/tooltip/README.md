# Tooltip

Use the following Tailwind CSS powered tooltips to show extra content when hovering or focusing on an element.

```twig {"preview":true}
<div class="flex justify-center pt-8">
    <twig:Tooltip id="default">
        <twig:Tooltip:Trigger>
            <twig:Button {{ ...tooltip_trigger_attrs }}>Default tooltip</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip content</twig:Tooltip:Content>
    </twig:Tooltip>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Tooltip id="save" placement="top | right | bottom | left" triggerType="hover | click | none" variant="dark | light">
    <twig:Tooltip:Trigger>
        <twig:Button {{ ...tooltip_trigger_attrs }}>Save</twig:Button>
    </twig:Tooltip:Trigger>
    <twig:Tooltip:Content>Save your changes</twig:Tooltip:Content>
</twig:Tooltip>
```

## Examples

### Tooltip Styles

Choose between the dark and the light style of the tooltip with the `variant` prop.

```twig {"preview":true}
<div class="flex justify-center pt-8">
    <twig:Tooltip id="tooltip-styles-light" variant="light">
        <twig:Tooltip:Trigger>
            <twig:Button {{ ...tooltip_trigger_attrs }}>Light tooltip</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip content</twig:Tooltip:Content>
    </twig:Tooltip>

    <twig:Tooltip id="tooltip-styles-dark" variant="dark">
        <twig:Tooltip:Trigger>
            <twig:Button class="ms-3" {{ ...tooltip_trigger_attrs }}>Dark tooltip</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip content</twig:Tooltip:Content>
    </twig:Tooltip>
</div>
```

### Placement

Set the position of the tooltip relative to its trigger with the `placement` prop, choosing between `top`, `right`, `bottom` and `left`.

```twig {"preview":true}
<div class="flex flex-wrap justify-center py-8">
    <twig:Tooltip id="tooltip-placement-top" placement="top">
        <twig:Tooltip:Trigger>
            <twig:Button class="mb-2 md:mb-0" {{ ...tooltip_trigger_attrs }}>Tooltip top</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip on top</twig:Tooltip:Content>
    </twig:Tooltip>

    <twig:Tooltip id="tooltip-placement-right" placement="right">
        <twig:Tooltip:Trigger>
            <twig:Button class="ms-3 mb-2 md:mb-0" {{ ...tooltip_trigger_attrs }}>Tooltip right</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip on right</twig:Tooltip:Content>
    </twig:Tooltip>

    <twig:Tooltip id="tooltip-placement-bottom" placement="bottom">
        <twig:Tooltip:Trigger>
            <twig:Button class="ms-3 mb-2 md:mb-0" {{ ...tooltip_trigger_attrs }}>Tooltip bottom</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip on bottom</twig:Tooltip:Content>
    </twig:Tooltip>

    <twig:Tooltip id="tooltip-placement-left" placement="left">
        <twig:Tooltip:Trigger>
            <twig:Button class="ms-3 mb-2 md:mb-0" {{ ...tooltip_trigger_attrs }}>Tooltip left</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip on left</twig:Tooltip:Content>
    </twig:Tooltip>
</div>
```

### Triggering

Choose whether the tooltip shows when hovering or clicking the trigger with the `triggerType` prop. It is set to `hover` by default.

```twig {"preview":true}
<div class="flex justify-center pt-8">
    <twig:Tooltip id="tooltip-triggering-hover" triggerType="hover">
        <twig:Tooltip:Trigger>
            <twig:Button {{ ...tooltip_trigger_attrs }}>Tooltip hover</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip content</twig:Tooltip:Content>
    </twig:Tooltip>

    <twig:Tooltip id="tooltip-triggering-click" triggerType="click">
        <twig:Tooltip:Trigger>
            <twig:Button class="ms-3" {{ ...tooltip_trigger_attrs }}>Tooltip click</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>Tooltip content</twig:Tooltip:Content>
    </twig:Tooltip>
</div>
```

### Animation

Set the animation of the tooltip with the transition utility classes from Tailwind CSS, passed to `Tooltip:Content`. The tooltip uses `transition-opacity` and `duration-300` by default.

```twig {"preview":true}
<div class="flex justify-center pt-8">
    <twig:Tooltip id="tooltip-animation">
        <twig:Tooltip:Trigger>
            <twig:Button {{ ...tooltip_trigger_attrs }}>Animated tooltip</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content class="duration-500">Tooltip content</twig:Tooltip:Content>
    </twig:Tooltip>
</div>
```

### Disable Arrow

Disable the arrow of the tooltip by setting the `arrow` prop of `Tooltip:Content` to `false`.

```twig {"preview":true}
<div class="flex justify-center pt-8">
    <twig:Tooltip id="tooltip-no-arrow">
        <twig:Tooltip:Trigger>
            <twig:Button {{ ...tooltip_trigger_attrs }}>Default tooltip</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content arrow="{{ false }}">Tooltip content</twig:Tooltip:Content>
    </twig:Tooltip>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col items-center gap-8 pt-8">
    <twig:Tooltip id="tooltip-rtl-ar" dir="rtl">
        <twig:Tooltip:Trigger>
            <twig:Button {{ ...tooltip_trigger_attrs }}>تلميح افتراضي</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>محتوى التلميح</twig:Tooltip:Content>
    </twig:Tooltip>

    <twig:Tooltip id="tooltip-rtl-he" dir="rtl">
        <twig:Tooltip:Trigger>
            <twig:Button {{ ...tooltip_trigger_attrs }}>טיפ ברירת מחדל</twig:Button>
        </twig:Tooltip:Trigger>
        <twig:Tooltip:Content>תוכן הטיפ</twig:Tooltip:Content>
    </twig:Tooltip>
</div>
```

## API Reference

::: api-reference
