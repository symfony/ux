# Sidebar

Use the sidebar component to show a list of menu items and multi-level menu items on either side of the page to navigate on your website.

```twig {"preview":true}
<div class="w-full" style="min-height: 640px">
    <twig:Sidebar id="default-sidebar">
        <twig:Sidebar:Toggle>
            <button type="button" {{ html_attr(sidebar_toggle_attrs) }} class="text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
                <span class="sr-only">Open sidebar</span>
                <twig:ux:icon name="flowbite:bars-from-left-outline" class="w-6 h-6" aria-hidden="true" />
            </button>
        </twig:Sidebar:Toggle>

        <twig:Sidebar:Content>
            <twig:Sidebar:List>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="ms-3">Dashboard</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                    <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                    <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                </twig:Sidebar:Item>
            </twig:Sidebar:List>
        </twig:Sidebar:Content>

        <div class="p-4 sm:ml-64">
            <div class="p-4 border-1 border-default border-dashed rounded-base">
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-center h-48 rounded-base bg-neutral-secondary-soft mb-4">
                    <p class="text-fg-disabled">
                        <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </twig:Sidebar>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Sidebar id="app-sidebar">
    <twig:Sidebar:Toggle>
        <button type="button" {{ html_attr(sidebar_toggle_attrs) }} class="sm:hidden">Open sidebar</button>
    </twig:Sidebar:Toggle>

    <twig:Sidebar:Content>
        <twig:Sidebar:Brand href="/">Acme</twig:Sidebar:Brand>
        <twig:Sidebar:List>
            <twig:Sidebar:Item href="/dashboard">Dashboard</twig:Sidebar:Item>
            <twig:Sidebar:Group id="app-sidebar-shop">
                <twig:block name="label">E-commerce</twig:block>
                <twig:Sidebar:Item href="/products">Products</twig:Sidebar:Item>
            </twig:Sidebar:Group>
        </twig:Sidebar:List>
    </twig:Sidebar:Content>

    <div class="p-4 sm:ml-64">The page content.</div>
</twig:Sidebar>
```

## Examples

### Multi-level Menu

Use `Sidebar:Group` to create multi-level menu items and toggle the second-level menu item.

```twig {"preview":true}
<div class="w-full" style="min-height: 640px">
    <twig:Sidebar id="multi-level-sidebar">
        <twig:Sidebar:Toggle>
            <button type="button" {{ html_attr(sidebar_toggle_attrs) }} class="text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
                <span class="sr-only">Open sidebar</span>
                <twig:ux:icon name="flowbite:bars-from-left-outline" class="w-6 h-6" aria-hidden="true" />
            </button>
        </twig:Sidebar:Toggle>

        <twig:Sidebar:Content class="h-screen">
            <twig:Sidebar:List>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="ms-3">Dashboard</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Group id="multi-level-sidebar-ecommerce">
                    <twig:block name="label">
                        <twig:ux:icon name="flowbite:cart-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">E-commerce</span>
                    </twig:block>
                    <twig:Sidebar:Item href="#" class="pl-10">Products</twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#" class="pl-10">Billing</twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#" class="pl-10">Invoice</twig:Sidebar:Item>
                </twig:Sidebar:Group>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                    <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                    <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                </twig:Sidebar:Item>
            </twig:Sidebar:List>
        </twig:Sidebar:Content>

        <div class="p-4 sm:ml-64">
            <div class="p-4 border-1 border-default border-dashed rounded-base">
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-center h-48 rounded-base bg-neutral-secondary-soft mb-4">
                    <p class="text-fg-disabled">
                        <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </twig:Sidebar>
</div>
```

### Content Separator

Separate the content inside the sidebar component by applying a border separator between the two menus.

```twig {"preview":true}
<div class="w-full" style="min-height: 640px">
    <twig:Sidebar id="separator-sidebar">
        <twig:Sidebar:Toggle>
            <button type="button" {{ html_attr(sidebar_toggle_attrs) }} class="text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
                <span class="sr-only">Open sidebar</span>
                <twig:ux:icon name="flowbite:bars-from-left-outline" class="w-6 h-6" aria-hidden="true" />
            </button>
        </twig:Sidebar:Toggle>

        <twig:Sidebar:Content class="h-screen">
            <twig:Sidebar:List>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="ms-3">Dashboard</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Group id="separator-sidebar-ecommerce">
                    <twig:block name="label">
                        <twig:ux:icon name="flowbite:cart-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">E-commerce</span>
                    </twig:block>
                    <twig:Sidebar:Item href="#" class="pl-10">Products</twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#" class="pl-10">Billing</twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#" class="pl-10">Invoice</twig:Sidebar:Item>
                </twig:Sidebar:Group>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                    <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                    <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                </twig:Sidebar:Item>
            </twig:Sidebar:List>
            <twig:Sidebar:List class="border-t border-default pt-4 mt-4">
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:book-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Documentation</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:life-saver-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Support</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:rocket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">PRO version</span>
                </twig:Sidebar:Item>
            </twig:Sidebar:List>
        </twig:Sidebar:Content>

        <div class="p-4 sm:ml-64">
            <div class="p-4 border-1 border-default border-dashed rounded-base">
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-center h-48 rounded-base bg-neutral-secondary-soft mb-4">
                    <p class="text-fg-disabled">
                        <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </twig:Sidebar>
</div>
```

### CTA Button

Use this example to add a CTA button inside the sidebar component and encourage your users to visit the dedicated page.

```twig {"preview":true}
<div class="w-full" style="min-height: 640px">
    <twig:Sidebar id="cta-button-sidebar">
        <twig:Sidebar:Toggle>
            <button type="button" {{ html_attr(sidebar_toggle_attrs) }} class="text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
                <span class="sr-only">Open sidebar</span>
                <twig:ux:icon name="flowbite:bars-from-left-outline" class="w-6 h-6" aria-hidden="true" />
            </button>
        </twig:Sidebar:Toggle>

        <twig:Sidebar:Content class="h-screen">
            <twig:Sidebar:List>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="ms-3">Dashboard</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Group id="cta-button-sidebar-ecommerce">
                    <twig:block name="label">
                        <twig:ux:icon name="flowbite:cart-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">E-commerce</span>
                    </twig:block>
                    <twig:Sidebar:Item href="#" class="pl-10">Products</twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#" class="pl-10">Billing</twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#" class="pl-10">Invoice</twig:Sidebar:Item>
                </twig:Sidebar:Group>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                    <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                    <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                </twig:Sidebar:Item>
            </twig:Sidebar:List>
            <div class="p-4 mb-4 text-sm text-fg-brand-strong rounded-base bg-brand-softer border border-brand-subtle mt-4" role="alert" data-controller="alert" data-alert-target="alert">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <twig:ux:icon name="flowbite:info-circle-outline" class="w-4 h-4 shrink-0 me-2" aria-hidden="true" />
                        <span class="sr-only">Info</span>
                        <h3 class="font-medium">Beta version</h3>
                    </div>
                    <button type="button" data-action="click->alert#close" aria-label="Close" class="ms-auto -mx-1.5 -my-1.5 rounded focus:ring-2 focus:ring-brand-medium hover:bg-brand-soft inline-flex items-center justify-center h-8 w-8">
                        <span class="sr-only">Close</span>
                        <twig:ux:icon name="flowbite:close-outline" class="w-4 h-4" aria-hidden="true" />
                    </button>
                </div>
                <div class="mt-2 mb-4">
                    Preview the new Flowbite navigation! You can turn the new navigation off for a limited time in your profile.
                </div>
                <twig:Button size="xs">Turn off now</twig:Button>
            </div>
        </twig:Sidebar:Content>

        <div class="p-4 sm:ml-64">
            <div class="p-4 border-1 border-default border-dashed rounded-base">
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-center h-48 rounded-base bg-neutral-secondary-soft mb-4">
                    <p class="text-fg-disabled">
                        <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </twig:Sidebar>
</div>
```

### Logo Branding

Show the logo of your brand and link back to the homepage from the top part of the sidebar.

```twig {"preview":true}
<div class="w-full" style="min-height: 640px">
    <twig:Sidebar id="logo-sidebar">
        <twig:Sidebar:Toggle>
            <button type="button" {{ html_attr(sidebar_toggle_attrs) }} class="text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base ms-3 mt-3 text-sm p-2 focus:outline-none inline-flex sm:hidden">
                <span class="sr-only">Open sidebar</span>
                <twig:ux:icon name="flowbite:bars-from-left-outline" class="w-6 h-6" aria-hidden="true" />
            </button>
        </twig:Sidebar:Toggle>

        <twig:Sidebar:Content>
            <twig:Sidebar:Brand href="https://flowbite.com/">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-6 me-3" alt="Flowbite Logo" />
                <span class="self-center text-lg text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Sidebar:Brand>
            <twig:Sidebar:List>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="ms-3">Dashboard</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                    <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                    <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                </twig:Sidebar:Item>
            </twig:Sidebar:List>
        </twig:Sidebar:Content>

        <div class="p-4 sm:ml-64">
            <div class="p-4 border-1 border-default border-dashed rounded-base">
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-center h-48 rounded-base bg-neutral-secondary-soft mb-4">
                    <p class="text-fg-disabled">
                        <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </twig:Sidebar>
</div>
```

### Sidebar with Navbar

Use this example to show a navbar together with a sidebar layout for your web application.

```twig {"preview":true}
<div class="w-full" style="min-height: 640px">
    <twig:Sidebar id="top-bar-sidebar">
        <nav class="fixed top-0 start-0 z-50 w-full bg-neutral-primary-soft border-b border-default">
            <div class="px-3 py-3 lg:px-5 lg:pl-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center justify-start rtl:justify-end">
                        <twig:Sidebar:Toggle>
                            <button type="button" {{ html_attr(sidebar_toggle_attrs) }} class="sm:hidden text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base text-sm p-2 focus:outline-none">
                                <span class="sr-only">Open sidebar</span>
                                <twig:ux:icon name="flowbite:bars-from-left-outline" class="w-6 h-6" aria-hidden="true" />
                            </button>
                        </twig:Sidebar:Toggle>
                        <a href="https://flowbite.com" class="flex ms-2 md:me-24">
                            <img src="https://flowbite.com/docs/images/logo.svg" class="h-6 me-3" alt="FlowBite Logo" />
                            <span class="self-center text-lg font-semibold whitespace-nowrap dark:text-white">Flowbite</span>
                        </a>
                    </div>
                    <div class="flex items-center">
                        <twig:Dropdown id="top-bar-user" class="flex items-center ms-3">
                            <twig:Dropdown:Trigger>
                                <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600">
                                    <span class="sr-only">Open user menu</span>
                                    <img class="w-8 h-8 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="user photo">
                                </button>
                            </twig:Dropdown:Trigger>
                            <twig:Dropdown:Content class="z-50 w-44">
                                <div class="px-4 py-3" role="none">
                                    <p class="text-sm font-medium text-heading" role="none">Neil Sims</p>
                                    <p class="text-sm text-body truncate" role="none">neil.sims@flowbite.com</p>
                                </div>
                                <twig:Dropdown:Group>
                                    <twig:Dropdown:Item href="#">Dashboard</twig:Dropdown:Item>
                                    <twig:Dropdown:Item href="#">Settings</twig:Dropdown:Item>
                                    <twig:Dropdown:Item href="#">Earnings</twig:Dropdown:Item>
                                    <twig:Dropdown:Item href="#">Sign out</twig:Dropdown:Item>
                                </twig:Dropdown:Group>
                            </twig:Dropdown:Content>
                        </twig:Dropdown>
                    </div>
                </div>
            </div>
        </nav>

        <twig:Sidebar:Content>
            <twig:Sidebar:Brand href="https://flowbite.com/">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-6 me-3" alt="Flowbite Logo" />
                <span class="self-center text-lg text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Sidebar:Brand>
            <twig:Sidebar:List>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="ms-3">Dashboard</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                    <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                    <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                </twig:Sidebar:Item>
                <twig:Sidebar:Item href="#">
                    <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                    <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                </twig:Sidebar:Item>
            </twig:Sidebar:List>
        </twig:Sidebar:Content>

        <div class="p-4 sm:ml-64 mt-14">
            <div class="p-4 border-1 border-default border-dashed rounded-base">
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-center h-48 rounded-base bg-neutral-secondary-soft mb-4">
                    <p class="text-fg-disabled">
                        <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                    <div class="flex items-center justify-center h-24 rounded-base bg-neutral-secondary-soft">
                        <p class="text-fg-disabled">
                            <twig:ux:icon name="flowbite:plus-outline" class="w-5 h-5" aria-hidden="true" />
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </twig:Sidebar>
</div>
```

### Off-canvas Sidebar

Use this example to show the navigation as an off-canvas drawer component when clicking on an element.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="navigation">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show navigation</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content class="w-64">
            <twig:Drawer:Header class="mb-0">
                <a href="https://flowbite.com/" class="flex items-center space-x-2">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-6 w-6" alt="Flowbite Logo" />
                    <span class="self-center text-lg font-semibold whitespace-nowrap text-heading">Flowbite</span>
                </a>
                <twig:Drawer:Title class="sr-only">Navigation</twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <div class="py-5 overflow-y-auto">
                <twig:Sidebar:List>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="ms-3">Dashboard</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Group id="navigation-ecommerce">
                        <twig:block name="label">
                            <twig:ux:icon name="flowbite:cart-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">E-commerce</span>
                        </twig:block>
                        <twig:Sidebar:Item href="#" class="pl-10">Products</twig:Sidebar:Item>
                        <twig:Sidebar:Item href="#" class="pl-10">Billing</twig:Sidebar:Item>
                        <twig:Sidebar:Item href="#" class="pl-10">Invoice</twig:Sidebar:Item>
                    </twig:Sidebar:Group>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                        <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                        <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                    </twig:Sidebar:Item>
                </twig:Sidebar:List>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <div class="relative h-96" style="transform: translateZ(0)">
        <twig:Sidebar id="sidebar-ar" dir="rtl">
            <twig:Sidebar:Content>
                <twig:Sidebar:List>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="ms-3">لوحة التحكم</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Group id="sidebar-ar-shop">
                        <twig:block name="label">
                            <twig:ux:icon name="flowbite:cart-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">المتجر</span>
                        </twig:block>
                        <twig:Sidebar:Item href="#" class="ps-10">المنتجات</twig:Sidebar:Item>
                        <twig:Sidebar:Item href="#" class="ps-10">الفواتير</twig:Sidebar:Item>
                    </twig:Sidebar:Group>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">صندوق الوارد</span>
                        <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">المستخدمون</span>
                    </twig:Sidebar:Item>
                </twig:Sidebar:List>
            </twig:Sidebar:Content>

            <div class="p-4 sm:ml-64">
                <p class="text-body">تعرض الشريط الجانبي من اليمين إلى اليسار.</p>
            </div>
        </twig:Sidebar>
    </div>
    <div class="relative h-96" style="transform: translateZ(0)">
        <twig:Sidebar id="sidebar-he" dir="rtl">
            <twig:Sidebar:Content>
                <twig:Sidebar:List>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="ms-3">לוח בקרה</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Group id="sidebar-he-shop">
                        <twig:block name="label">
                            <twig:ux:icon name="flowbite:cart-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap">חנות</span>
                        </twig:block>
                        <twig:Sidebar:Item href="#" class="ps-10">מוצרים</twig:Sidebar:Item>
                        <twig:Sidebar:Item href="#" class="ps-10">חשבוניות</twig:Sidebar:Item>
                    </twig:Sidebar:Group>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">תיבת דואר</span>
                        <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                    </twig:Sidebar:Item>
                    <twig:Sidebar:Item href="#">
                        <twig:ux:icon name="flowbite:users-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                        <span class="flex-1 ms-3 whitespace-nowrap">משתמשים</span>
                    </twig:Sidebar:Item>
                </twig:Sidebar:List>
            </twig:Sidebar:Content>

            <div class="p-4 sm:ml-64">
                <p class="text-body">הסרגל הצדי מוצג מימין לשמאל.</p>
            </div>
        </twig:Sidebar>
    </div>
</div>
```

## API Reference

::: api-reference
