# Collapse

Use the collapse component to show and hide an element, such as a navigation menu or a nested list, when a trigger element is clicked.

```twig {"preview":true}
<twig:Collapse id="collapse-default" class="w-full">
    <twig:Collapse:Trigger>
        <twig:Button {{ ...collapse_trigger_attrs }}>Toggle details</twig:Button>
    </twig:Collapse:Trigger>
    <twig:Collapse:Content class="mt-4 p-4 text-body bg-neutral-primary-soft border border-default rounded-base shadow-xs">
        Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.
    </twig:Collapse:Content>
</twig:Collapse>
```

## Installation

::: installation

## Usage

```twig
<twig:Collapse id="details">
    <twig:Collapse:Trigger>
        <twig:Button {{ ...collapse_trigger_attrs }}>Toggle details</twig:Button>
    </twig:Collapse:Trigger>
    <twig:Collapse:Content>
        The content shown once the trigger is clicked.
    </twig:Collapse:Content>
</twig:Collapse>
```

## Examples

### Open by Default

Use the `open` prop to show the content on the initial render.

```twig {"preview":true}
<twig:Collapse id="collapse-open" open class="w-full">
    <twig:Collapse:Trigger>
        <twig:Button variant="secondary" {{ ...collapse_trigger_attrs }}>Toggle details</twig:Button>
    </twig:Collapse:Trigger>
    <twig:Collapse:Content class="mt-4 p-4 text-body bg-neutral-primary-soft border border-default rounded-base shadow-xs">
        Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.
    </twig:Collapse:Content>
</twig:Collapse>
```

### Multi-level Menu

Use the `as` prop of the root and of the content to render the collapse inside a list and build a multi-level menu.

```twig {"preview":true}
<ul class="w-64 space-y-2 font-medium p-3 bg-neutral-primary-soft border border-default rounded-base">
    <li>
        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
            <twig:ux:icon name="flowbite:home-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
            <span class="ms-3">Dashboard</span>
        </a>
    </li>
    <twig:Collapse id="collapse-menu" as="li">
        <twig:Collapse:Trigger>
            <button type="button" {{ html_attr(collapse_trigger_attrs) }} class="flex items-center w-full justify-between px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                <twig:ux:icon name="flowbite:cart-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">E-commerce</span>
                <twig:ux:icon name="flowbite:angle-down-outline" class="w-5 h-5" aria-hidden="true" />
            </button>
        </twig:Collapse:Trigger>
        <twig:Collapse:Content as="ul" class="py-2 space-y-2">
            <li>
                <a href="#" class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Products</a>
            </li>
            <li>
                <a href="#" class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Billing</a>
            </li>
            <li>
                <a href="#" class="pl-10 flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">Invoice</a>
            </li>
        </twig:Collapse:Content>
    </twig:Collapse>
</ul>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Collapse id="collapse-ar" open dir="rtl">
        <twig:Collapse:Trigger>
            <twig:Button {{ ...collapse_trigger_attrs }}>عرض التفاصيل</twig:Button>
        </twig:Collapse:Trigger>
        <twig:Collapse:Content class="mt-4 p-4 text-body bg-neutral-primary-soft border border-default rounded-base shadow-xs">
            انقر على الزر لإظهار هذا المحتوى أو إخفائه.
        </twig:Collapse:Content>
    </twig:Collapse>
    <twig:Collapse id="collapse-he" open dir="rtl">
        <twig:Collapse:Trigger>
            <twig:Button {{ ...collapse_trigger_attrs }}>הצגת הפרטים</twig:Button>
        </twig:Collapse:Trigger>
        <twig:Collapse:Content class="mt-4 p-4 text-body bg-neutral-primary-soft border border-default rounded-base shadow-xs">
            לחצו על הכפתור כדי להציג או להסתיר את התוכן הזה.
        </twig:Collapse:Content>
    </twig:Collapse>
</div>
```

## API Reference

::: api-reference
