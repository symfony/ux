# Speed Dial

The speed dial component can be used as a quick way to show a list of action buttons to a user when hovering or clicking on the main trigger element.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="default" class="absolute end-6 bottom-6">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:SpeedDial id="actions" triggerType="hover | click | none" class="end-6 bottom-6">
    <twig:SpeedDial:Trigger>
        <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="...">
            <span class="sr-only">Open actions menu</span>
        </button>
    </twig:SpeedDial:Trigger>
    <twig:SpeedDial:Content variant="vertical | horizontal | menu" class="mb-4">
        <twig:SpeedDial:Action variant="icon | text-inside | text-outside" tooltip="Share" tooltipPlacement="top | right | bottom | left">
            <span class="sr-only">Share</span>
        </twig:SpeedDial:Action>
    </twig:SpeedDial:Content>
</twig:SpeedDial>
```

The root is `fixed` by default and takes its position from your own classes. The previews below use `absolute` inside a `relative` container to keep the speed dial inside the example.

## Examples

### Square Speed Dial

Use this example to make the trigger button's style square instead of a full circle using the `rounded-base` utility class.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="square" class="absolute end-6 bottom-6">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-base w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Text Inside Button

This example can be used to show the descriptive text inside the button instead of a tooltip.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="text-inside" class="absolute bottom-6 end-24">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action variant="text-inside">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="block mb-px text-xs font-medium">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-inside">
                <twig:ux:icon name="flowbite:printer-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="block mb-px text-xs font-medium">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-inside">
                <twig:ux:icon name="flowbite:floppy-disk-alt-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="block mb-px text-xs font-medium">Save</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-inside">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="block mb-px text-xs font-medium">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>

    <twig:SpeedDial id="text-inside-square" class="absolute end-6 bottom-6">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action variant="text-inside" class="rounded-base">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="block mb-px text-xs font-medium">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-inside" class="rounded-base">
                <twig:ux:icon name="flowbite:printer-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="block mb-px text-xs font-medium">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-inside" class="rounded-base">
                <twig:ux:icon name="flowbite:floppy-disk-alt-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="block mb-px text-xs font-medium">Save</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-inside" class="rounded-base">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="block mb-px text-xs font-medium">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-base w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Text Outside Button

Use this example to show the text of each button outside of the speed dial as an alternative style.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="text-outside" class="absolute end-6 bottom-6">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action variant="text-outside" class="rounded-base">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-4 h-4 mx-auto" aria-hidden="true" />
                <span class="absolute block mb-px text-sm font-medium -translate-y-1/2 -start-12 top-1/2">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-outside" class="rounded-base">
                <twig:ux:icon name="flowbite:printer-outline" class="w-4 h-4 mx-auto" aria-hidden="true" />
                <span class="absolute block mb-px text-sm font-medium -translate-y-1/2 -start-12 top-1/2">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-outside" class="rounded-base">
                <twig:ux:icon name="flowbite:floppy-disk-alt-outline" class="w-4 h-4 mx-auto" aria-hidden="true" />
                <span class="absolute block mb-px text-sm font-medium -translate-y-1/2 -start-12 top-1/2">Save</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-outside" class="rounded-base">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="absolute block mb-px text-sm font-medium -translate-y-1/2 -start-12 top-1/2">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-base w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>

    <twig:SpeedDial id="text-outside-square" class="absolute bottom-6 end-24">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action variant="text-outside">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-4 h-4 mx-auto" aria-hidden="true" />
                <span class="absolute block mb-px text-sm font-medium -translate-y-1/2 -start-12 top-1/2">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-outside">
                <twig:ux:icon name="flowbite:printer-outline" class="w-4 h-4 mx-auto" aria-hidden="true" />
                <span class="absolute block mb-px text-sm font-medium -translate-y-1/2 -start-12 top-1/2">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-outside">
                <twig:ux:icon name="flowbite:floppy-disk-alt-outline" class="w-4 h-4 mx-auto" aria-hidden="true" />
                <span class="absolute block mb-px text-sm font-medium -translate-y-1/2 -start-12 top-1/2">Save</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action variant="text-outside">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-4 h-4 mx-auto mb-0.5" aria-hidden="true" />
                <span class="absolute block mb-px text-sm font-medium -translate-y-1/2 -start-12 top-1/2">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Dropdown Menu

This example can be used to show a list of menu items instead of buttons when activating the speed dial.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="dropdown" class="absolute bottom-6 right-24">
        <twig:SpeedDial:Content variant="menu" class="w-32 mb-4">
            <ul class="p-2 text-sm text-body font-medium">
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:share-nodes-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Share</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:printer-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Print</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:floppy-disk-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Save</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Copy</span>
                </twig:SpeedDial:Item>
            </ul>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex ml-auto items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>

    <twig:SpeedDial id="dropdown-square" class="absolute right-6 bottom-6">
        <twig:SpeedDial:Content variant="menu" class="w-32 mb-4">
            <ul class="p-2 text-sm text-body font-medium">
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:share-nodes-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Share</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:printer-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Print</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:floppy-disk-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Save</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Copy</span>
                </twig:SpeedDial:Item>
            </ul>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center ml-auto text-white bg-brand rounded-base w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:adjustments-horizontal-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Alternative Menu

This example can be used to show an alternative style when showing a list of menu items.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="alternative" class="absolute bottom-6 right-24">
        <twig:SpeedDial:Content variant="menu" class="w-44 mb-4">
            <ul class="p-2 text-sm text-body font-medium">
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:pen-nib-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">New post</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:file-pen-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">New topic</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:messages-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Add comment</span>
                </twig:SpeedDial:Item>
            </ul>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center ml-auto text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:pen-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>

    <twig:SpeedDial id="alternative-square" class="absolute right-6 bottom-6">
        <twig:SpeedDial:Content variant="menu" class="w-44 mb-4">
            <ul class="p-2 text-sm text-body font-medium">
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:pen-nib-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">New post</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:file-pen-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">New topic</span>
                </twig:SpeedDial:Item>
                <twig:SpeedDial:Item href="#">
                    <twig:ux:icon name="flowbite:messages-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    <span class="text-sm font-medium">Add comment</span>
                </twig:SpeedDial:Item>
            </ul>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center ml-auto text-white bg-brand rounded-base w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:pen-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Top Right

Use the `top-{*}` and `end-{*}` utility classes to set the position of the speed dial component to the top right side of the container.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="top-right" class="absolute top-6 end-6">
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
        <twig:SpeedDial:Content class="mt-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
    </twig:SpeedDial>
</div>
```

### Bottom Right

Use the `bottom-{*}` and `end-{*}` utility classes to set the position of the speed dial component to the bottom right side of the container.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="bottom-right" class="absolute end-6 bottom-6">
        <twig:SpeedDial:Content class="mt-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Bottom Left

Use the `bottom-{*}` and `start-{*}` utility classes to set the position of the speed dial component to the bottom left side of the container.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="bottom-left" class="absolute bottom-6 start-6">
        <twig:SpeedDial:Content class="mt-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Top Left

Use the `top-{*}` and `start-{*}` utility classes to set the position of the speed dial component to the top left side of the container.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="top-left" class="absolute top-6 start-6">
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
        <twig:SpeedDial:Content class="mt-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
    </twig:SpeedDial>
</div>
```

### Vertical

The default alignment of the menu items of the speed dial is vertical using the `vertical` variant of the content.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="vertical" class="absolute end-6 bottom-6">
        <twig:SpeedDial:Content class="mt-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Horizontal

Horizontally align the speed dial menu items by using the `horizontal` variant of the content.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="horizontal" class="absolute flex end-6 bottom-6">
        <twig:SpeedDial:Content variant="horizontal" class="me-4">
            <twig:SpeedDial:Action tooltip="Share" tooltipPlacement="top">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print" tooltipPlacement="top">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download" tooltipPlacement="top">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy" tooltipPlacement="top">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Hover

The default trigger type is hover for each speed dial component.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="hover" class="absolute end-6 bottom-6">
        <twig:SpeedDial:Content class="mt-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### Click

If you want the speed dial component to activate when clicking instead of hovering over the trigger element then set the `triggerType` prop of the root to `click`.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="click" class="absolute end-6 bottom-6" triggerType="click">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action tooltip="Share">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Share</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Print">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Print</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Download">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Download</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="Copy">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Copy</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">Open actions menu</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="relative h-96">
    <twig:SpeedDial id="rtl-ar" class="absolute end-6 bottom-6" dir="rtl">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action tooltip="مشاركة">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">مشاركة</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="طباعة">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">طباعة</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="تنزيل">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">تنزيل</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="نسخ">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">نسخ</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">فتح قائمة الإجراءات</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>

    <twig:SpeedDial id="rtl-he" class="absolute end-24 bottom-6" dir="rtl">
        <twig:SpeedDial:Content class="mb-4">
            <twig:SpeedDial:Action tooltip="שיתוף">
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">שיתוף</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="הדפסה">
                <twig:ux:icon name="flowbite:printer-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">הדפסה</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="הורדה">
                <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">הורדה</span>
            </twig:SpeedDial:Action>
            <twig:SpeedDial:Action tooltip="העתקה">
                <twig:ux:icon name="flowbite:file-copy-alt-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">העתקה</span>
            </twig:SpeedDial:Action>
        </twig:SpeedDial:Content>
        <twig:SpeedDial:Trigger>
            <button type="button" {{ html_attr(speed_dial_trigger_attrs) }} class="flex items-center justify-center text-white bg-brand rounded-full w-14 h-14 hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium focus:outline-none">
                <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5 transition-transform group-hover:rotate-45" aria-hidden="true" />
                <span class="sr-only">פתיחת תפריט הפעולות</span>
            </button>
        </twig:SpeedDial:Trigger>
    </twig:SpeedDial>
</div>
```

## API Reference

::: api-reference
