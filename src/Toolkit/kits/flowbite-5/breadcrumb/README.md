# Breadcrumb

The breadcrumb component can be used to show the current location of a page in a hierarchical structure of pages.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Breadcrumb>
        <twig:Breadcrumb:List>
            <twig:Breadcrumb:Item href="#" first>
                <twig:ux:icon name="flowbite:home-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                Home
            </twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item href="#">Projects</twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item current>Flowbite</twig:Breadcrumb:Item>
        </twig:Breadcrumb:List>
    </twig:Breadcrumb>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Breadcrumb variant="default | solid">
    <twig:Breadcrumb:List>
        <twig:Breadcrumb:Item href="/" first>Home</twig:Breadcrumb:Item>
        <twig:Breadcrumb:Item href="/projects">Projects</twig:Breadcrumb:Item>
        <twig:Breadcrumb:Item current>Flowbite</twig:Breadcrumb:Item>
    </twig:Breadcrumb:List>
</twig:Breadcrumb>
```

## Examples

### Solid Background

You can alternatively also use the breadcrumb components with a solid background.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Breadcrumb variant="solid">
        <twig:Breadcrumb:List>
            <twig:Breadcrumb:Item href="#" first>
                <twig:ux:icon name="flowbite:home-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                Home
            </twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item href="#">Projects</twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item current>Flowbite</twig:Breadcrumb:Item>
        </twig:Breadcrumb:List>
    </twig:Breadcrumb>
</div>
```

### Header Breadcrumb

Use this example to show a list of items such as the branches from GitHub and a dropdown component.

```twig {"preview":true}
<div class="flex justify-center py-40">
    <twig:Breadcrumb class="block md:flex justify-between">
        <twig:Breadcrumb:List class="mb-3 space-x-2.5 md:space-x-2 sm:mb-0">
            <twig:Breadcrumb:Item href="#" first>flowbite.com</twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item href="#">
                <twig:block name="separator">
                    <twig:ux:icon name="flowbite:angle-right-outline" class="w-3.5 h-3.5 rtl:rotate-180 text-body me-1" aria-hidden="true" />
                </twig:block>
                develop
            </twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item current>
                <twig:block name="separator">
                    <twig:ux:icon name="flowbite:angle-right-outline" class="w-3.5 h-3.5 rtl:rotate-180 text-body me-1" aria-hidden="true" />
                </twig:block>
                Issue #312
                <twig:Badge border="bordered" as="span" class="rounded-sm ms-2.5">docs</twig:Badge>
            </twig:Breadcrumb:Item>
        </twig:Breadcrumb:List>
        <twig:Dropdown id="breadcrumb-header">
            <twig:Dropdown:Trigger>
                <twig:Button variant="secondary" size="sm" {{ ...dropdown_trigger_attrs }}>
                    <twig:ux:icon name="flowbite:code-branch-outline" class="w-3.5 h-3.5 me-1.5" aria-hidden="true" />
                    Fix #6597
                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-3.5 h-3.5 ms-1.5" aria-hidden="true" />
                </twig:Button>
            </twig:Dropdown:Trigger>
            <twig:Dropdown:Content class="w-32 min-w-0">
                <twig:Dropdown:Group>
                    <twig:Dropdown:Item href="#">New branch</twig:Dropdown:Item>
                    <twig:Dropdown:Item href="#">Rename</twig:Dropdown:Item>
                    <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
                </twig:Dropdown:Group>
            </twig:Dropdown:Content>
        </twig:Dropdown>
    </twig:Breadcrumb>
</div>
```

### Breadcrumb With Dropdown

Use this example to show dropdown components inside the breadcrumbs.

```twig {"preview":true}
<div class="flex justify-center py-40">
    <twig:Breadcrumb class="justify-between">
        <twig:Breadcrumb:List class="mb-3 sm:mb-0 space-x-0 md:space-x-0">
            <twig:Breadcrumb:Item first>
                <twig:Dropdown id="breadcrumb-project" class="flex items-center">
                    <twig:Dropdown:Trigger>
                        <twig:Button variant="ghost" size="sm" class="text-heading bg-neutral-primary hover:bg-neutral-secondary-medium shadow-none" {{ ...dropdown_trigger_attrs }}>
                            <twig:ux:icon name="flowbite:code-branch-outline" class="w-3.5 h-3.5 me-1.5" aria-hidden="true" />
                            flowbite.com
                            <twig:ux:icon name="flowbite:angle-down-outline" class="w-3.5 h-3.5 ms-1.5" aria-hidden="true" />
                        </twig:Button>
                    </twig:Dropdown:Trigger>
                    <twig:Dropdown:Content class="w-44">
                        <twig:Dropdown:Group>
                            <twig:Dropdown:Item href="#">themesberg.com</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">ui.glass</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">iconscale</twig:Dropdown:Item>
                        </twig:Dropdown:Group>
                    </twig:Dropdown:Content>
                </twig:Dropdown>
            </twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item>
                <twig:block name="separator">
                    <span class="mx-2 text-gray-400">/</span>
                </twig:block>
                <twig:Dropdown id="breadcrumb-database" class="flex items-center">
                    <twig:Dropdown:Trigger>
                        <twig:Button variant="ghost" size="sm" aria-current="page" class="text-heading bg-neutral-primary hover:bg-neutral-secondary-medium shadow-none" {{ ...dropdown_trigger_attrs }}>
                            <twig:ux:icon name="flowbite:database-outline" class="w-3.5 h-3.5 me-1.5" aria-hidden="true" />
                            databaseName
                            <twig:ux:icon name="flowbite:angle-down-outline" class="w-3.5 h-3.5 ms-1.5" aria-hidden="true" />
                        </twig:Button>
                    </twig:Dropdown:Trigger>
                    <twig:Dropdown:Content class="w-44">
                        <twig:Dropdown:Group>
                            <twig:Dropdown:Item href="#">databaseProd</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">databaseStaging</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">flowbiteProd</twig:Dropdown:Item>
                        </twig:Dropdown:Group>
                    </twig:Dropdown:Content>
                </twig:Dropdown>
            </twig:Breadcrumb:Item>
        </twig:Breadcrumb:List>
    </twig:Breadcrumb>
</div>
```

### Breadcrumb With Button

Use a button with dropdown as the current page in a breadcrumb component.

```twig {"preview":true}
<div class="flex justify-center py-40">
    <twig:Breadcrumb>
        <twig:Breadcrumb:List>
            <twig:Breadcrumb:Item href="#" first>
                <twig:ux:icon name="flowbite:home-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                Home
            </twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item href="#">Projects</twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item current>Database</twig:Breadcrumb:Item>
        </twig:Breadcrumb:List>
        <twig:Dropdown id="breadcrumb-button" class="ms-2.5">
            <twig:Dropdown:Trigger>
                <twig:Button variant="secondary" size="sm" {{ ...dropdown_trigger_attrs }}>
                    <twig:ux:icon name="flowbite:database-outline" class="w-3.5 h-3.5 me-1.5" aria-hidden="true" />
                    Flowbite
                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-3.5 h-3.5 ms-1.5" aria-hidden="true" />
                </twig:Button>
            </twig:Dropdown:Trigger>
            <twig:Dropdown:Content class="w-32 min-w-0">
                <twig:Dropdown:Group>
                    <twig:Dropdown:Item href="#">Themesberg</twig:Dropdown:Item>
                    <twig:Dropdown:Item href="#">Flowbite AI</twig:Dropdown:Item>
                    <twig:Dropdown:Item href="#">Flowbite</twig:Dropdown:Item>
                </twig:Dropdown:Group>
            </twig:Dropdown:Content>
        </twig:Dropdown>
    </twig:Breadcrumb>
</div>
```

### Breadcrumb With Navigation

Use this example to navigate between pages with a button group component next to the breadcrumbs.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Breadcrumb>
        <twig:ButtonGroup class="me-2.5">
            <twig:Button variant="secondary" size="icon-xs" aria-label="Previous">
                <twig:ux:icon name="flowbite:angle-left-outline" class="w-4 h-4 rtl:rotate-180" aria-hidden="true" />
            </twig:Button>
            <twig:Button variant="secondary" size="icon-xs" aria-label="Next">
                <twig:ux:icon name="flowbite:angle-right-outline" class="w-4 h-4 rtl:rotate-180" aria-hidden="true" />
            </twig:Button>
        </twig:ButtonGroup>
        <twig:Breadcrumb:List>
            <twig:Breadcrumb:Item href="#" first>
                <twig:ux:icon name="flowbite:home-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                Home
            </twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item href="#">Projects</twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item current>Flowbite</twig:Breadcrumb:Item>
        </twig:Breadcrumb:List>
    </twig:Breadcrumb>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Breadcrumb dir="rtl">
        <twig:Breadcrumb:List>
            <twig:Breadcrumb:Item href="#" first>
                <twig:ux:icon name="flowbite:home-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                الرئيسية
            </twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item href="#">المشاريع</twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item current>فلوبايت</twig:Breadcrumb:Item>
        </twig:Breadcrumb:List>
    </twig:Breadcrumb>
    <twig:Breadcrumb dir="rtl">
        <twig:Breadcrumb:List>
            <twig:Breadcrumb:Item href="#" first>
                <twig:ux:icon name="flowbite:home-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                דף הבית
            </twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item href="#">פרויקטים</twig:Breadcrumb:Item>
            <twig:Breadcrumb:Item current>פלואובייט</twig:Breadcrumb:Item>
        </twig:Breadcrumb:List>
    </twig:Breadcrumb>
</div>
```

## API Reference

::: api-reference
