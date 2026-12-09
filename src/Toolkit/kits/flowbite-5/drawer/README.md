# Drawer

The Drawer component can be used as a hidden off-canvas sidebar for navigation and to show other information based on multiple styles and placements.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="default">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show drawer</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content class="w-96">
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:info-circle-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    Drawer heading
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <p class="mb-3 text-sm text-body">Upgrade your Figma toolkit with a design system built on top <a href="#" class="font-medium text-heading underline hover:no-underline">Flowbite CSS</a> featuring variants, style guide and auto layout.</p>
            <p class="mb-5 text-sm text-body">Recommended for professional developers and companies building enterprise-level.</p>
            <div class="flex items-center gap-4">
                <twig:Button variant="secondary">Pricing &amp; FAQ</twig:Button>
                <twig:Button>
                    Get access
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="rtl:rotate-180 w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
                </twig:Button>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Drawer id="settings">
    <twig:Drawer:Trigger>
        <twig:Button {{ ...drawer_trigger_attrs }}>Open</twig:Button>
    </twig:Drawer:Trigger>
    <twig:Drawer:Content>
        <twig:Drawer:Header>
            <twig:Drawer:Title>Settings</twig:Drawer:Title>
            <twig:Drawer:Close>
                <button type="button" {{ html_attr(drawer_close_attrs) }} class="absolute top-2.5 end-2.5">Close</button>
            </twig:Drawer:Close>
        </twig:Drawer:Header>
        The drawer content.
    </twig:Drawer:Content>
</twig:Drawer>
```

## Examples

### Drawer Navigation

Use this example to show a navigational sidebar inside the drawer component.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="navigation">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show navigation</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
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
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="ms-3">Dashboard</span>
                        </a>
                    </li>
                    <twig:Collapse id="navigation-ecommerce" as="li">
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
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                            <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                            <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:users-group-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                        </a>
                    </li>
                </ul>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Contact Form

Use this example to show a contact form inside the drawer component.

```twig {"preview":true}
<div style="min-height: 840px">
    <twig:Drawer id="contact">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show contact form</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:blender-phone-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    Contact Us
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <form class="mb-6 space-y-4">
                <twig:Label for="contact-email" class="mb-2.5">Your Email<span class="ms-1 text-fg-danger">*</span></twig:Label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <twig:ux:icon name="flowbite:envelope-outline" class="w-4 h-4 text-body" aria-hidden="true" />
                    </div>
                    <twig:Input type="text" id="contact-email" class="ps-9 pe-3 py-2.5" placeholder="name@flowbite.com" required />
                </div>
                <twig:Label for="contact-subject" class="mb-2.5">Subject<span class="ms-1 text-fg-danger">*</span></twig:Label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <twig:ux:icon name="flowbite:envelope-outline" class="w-4 h-4 text-body" aria-hidden="true" />
                    </div>
                    <twig:Input type="text" id="contact-subject" class="ps-9 pe-3 py-2.5" placeholder="Let us know how we can help you" required />
                </div>
                <twig:Label for="contact-message" class="mb-2.5">Your message</twig:Label>
                <twig:Textarea id="contact-message" rows="4" placeholder="Write your thoughts here..." />
                <twig:Button type="submit" class="w-full">Send message</twig:Button>
            </form>
            <p class="mb-2 text-sm text-body">
                <a href="#" class="hover:underline">info@company.com</a>
            </p>
            <p class="text-sm text-body">
                <a href="#" class="hover:underline">212-456-7890</a>
            </p>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Form Elements

Use this example if you want to add form elements inside the drawer component. The date field is a plain date input.

```twig {"preview":true}
<div style="min-height: 840px">
    <twig:Drawer id="form">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show drawer form</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
            <twig:Drawer:Header>
                <twig:Drawer:Title class="block">New event</twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <form class="mb-6 space-y-4">
                <div>
                    <twig:Label for="event-title" class="mb-2.5">Title<span class="ms-1 text-fg-danger">*</span></twig:Label>
                    <twig:Input type="text" id="event-title" class="px-3 py-2.5" placeholder="Apple Keynote" required />
                </div>
                <twig:Label for="event-description" class="mb-2.5">Description</twig:Label>
                <twig:Textarea id="event-description" rows="4" placeholder="Write your description here..." />
                <div class="relative max-w-sm">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <twig:ux:icon name="flowbite:calendar-month-outline" class="w-4 h-4 text-body" aria-hidden="true" />
                    </div>
                    <twig:Input type="date" id="event-date" class="ps-9 pe-3 py-2.5" placeholder="Select date" />
                </div>
                <div class="mb-4">
                    <twig:Label for="event-guests" class="mb-2 sr-only">Invite guests</twig:Label>
                    <div class="relative">
                        <twig:Input type="search" id="event-guests" class="px-3 py-2.5" placeholder="Add guest email" required />
                        <button type="button" class="absolute flex items-center end-1.5 top-1/2 -translate-y-1/2 text-body bg-neutral-primary-strong border border-default-strong hover:bg-neutral-secondary-strong/70 hover:text-heading focus:ring-4 focus:ring-neutral-tertiary-soft font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">
                            <span class="flex items-center">
                                <twig:ux:icon name="flowbite:user-add-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                <span class="text-xs font-semibold">Add</span>
                            </span>
                        </button>
                    </div>
                </div>
                <div class="flex mb-4 -space-x-4">
                    <img class="w-8 h-8 border-2 border-buffer-medium rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="">
                    <img class="w-8 h-8 border-2 border-buffer-medium rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="">
                    <img class="w-8 h-8 border-2 border-buffer-medium rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="">
                    <img class="w-8 h-8 border-2 border-buffer-medium rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-4.jpg" alt="">
                </div>
                <twig:Button type="submit" class="w-full">
                    <twig:ux:icon name="flowbite:calendar-month-outline" class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true" />
                    Create event
                </twig:Button>
            </form>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Left Drawer

Use the `placement` prop to position the drawer on the left side of the page, which is the default. To span the full height of the page, keep the `h-screen` class of the drawer.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="left" placement="left">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show left drawer</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content class="w-96">
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:info-circle-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    Left drawer
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <p class="mb-3 text-sm text-body">Upgrade your Figma toolkit with a design system built on top <a href="#" class="font-medium text-heading underline hover:no-underline">Flowbite CSS</a> featuring variants, style guide and auto layout.</p>
            <p class="mb-5 text-sm text-body">Recommended for professional developers and companies building enterprise-level.</p>
            <div class="flex items-center gap-4">
                <twig:Button variant="secondary">Pricing &amp; FAQ</twig:Button>
                <twig:Button>
                    Get access
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="rtl:rotate-180 w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
                </twig:Button>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Right Drawer

Use this example to show the drawer on the right side of the page.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="right" placement="right">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show right drawer</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content class="w-96">
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:info-circle-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    Right drawer
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <p class="mb-3 text-sm text-body">Upgrade your Figma toolkit with a design system built on top <a href="#" class="font-medium text-heading underline hover:no-underline">Flowbite CSS</a> featuring variants, style guide and auto layout.</p>
            <p class="mb-5 text-sm text-body">Recommended for professional developers and companies building enterprise-level.</p>
            <div class="flex items-center gap-4">
                <twig:Button variant="secondary">Pricing &amp; FAQ</twig:Button>
                <twig:Button>
                    Get access
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="rtl:rotate-180 w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
                </twig:Button>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Top Drawer

Use this example to show the drawer on the top side of the page.

```twig {"preview":true}
<div style="min-height: 480px">
    <twig:Drawer id="top" placement="top">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show top drawer</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:info-circle-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    Top drawer
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <p class="mb-3 text-sm text-body max-w-xl">Upgrade your Figma toolkit with a design system built on top <a href="#" class="font-medium text-heading underline hover:no-underline">Flowbite CSS</a> featuring variants, style guide and auto layout.</p>
            <p class="mb-5 text-sm text-body max-w-xl">Recommended for professional developers and companies building enterprise-level.</p>
            <div class="flex items-center gap-4">
                <twig:Button variant="secondary">Pricing &amp; FAQ</twig:Button>
                <twig:Button>
                    Get access
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="rtl:rotate-180 w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
                </twig:Button>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Bottom Drawer

Use this example to show the drawer on the bottom side of the page.

```twig {"preview":true}
<div style="min-height: 480px">
    <twig:Drawer id="bottom" placement="bottom">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show bottom drawer</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:info-circle-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    Bottom drawer
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <p class="mb-3 text-sm text-body max-w-xl">Upgrade your Figma toolkit with a design system built on top <a href="#" class="font-medium text-heading underline hover:no-underline">Flowbite CSS</a> featuring variants, style guide and auto layout.</p>
            <p class="mb-5 text-sm text-body max-w-xl">Recommended for professional developers and companies building enterprise-level.</p>
            <div class="flex items-center gap-4">
                <twig:Button variant="secondary">Pricing &amp; FAQ</twig:Button>
                <twig:Button>
                    Get access
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="rtl:rotate-180 w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
                </twig:Button>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Body Scrolling Disabled

By default, the page cannot be scrolled while the drawer is open. Set the `bodyScrolling` prop to `false` to keep this behavior explicit.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="scroll-disabled" bodyScrolling="{{ false }}">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show body scrolling disabled</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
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
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="ms-3">Dashboard</span>
                        </a>
                    </li>
                    <twig:Collapse id="scroll-disabled-ecommerce" as="li">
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
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                            <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                            <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:users-group-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                        </a>
                    </li>
                </ul>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Body Scrolling Enabled

Use the `bodyScrolling` prop to let the page scroll even when the drawer is open.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="scroll-enabled" bodyScrolling="{{ true }}">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show body scrolling</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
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
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="ms-3">Dashboard</span>
                        </a>
                    </li>
                    <twig:Collapse id="scroll-enabled-ecommerce" as="li">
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
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                            <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                            <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:users-group-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                        </a>
                    </li>
                </ul>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Backdrop Enabled

The backdrop dims the page behind the drawer and closes it when clicked. It is enabled by default.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="backdrop" backdrop="{{ true }}">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show drawer with backdrop</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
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
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="ms-3">Dashboard</span>
                        </a>
                    </li>
                    <twig:Collapse id="backdrop-ecommerce" as="li">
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
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                            <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                            <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:users-group-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                        </a>
                    </li>
                </ul>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Backdrop Disabled

Use the `backdrop` prop set to `false` to disable the backdrop when the drawer is shown.

```twig {"preview":true}
<div style="min-height: 640px">
    <twig:Drawer id="no-backdrop" backdrop="{{ false }}">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show drawer without backdrop</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content>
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
                <ul class="space-y-2 font-medium">
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:chart-pie-outline" class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="ms-3">Dashboard</span>
                        </a>
                    </li>
                    <twig:Collapse id="no-backdrop-ecommerce" as="li">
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
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:column-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Kanban</span>
                            <span class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:inbox-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Inbox</span>
                            <span class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:users-group-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Users</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:shopping-bag-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                            <twig:ux:icon name="flowbite:arrow-left-to-bracket-outline" class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true" />
                            <span class="flex-1 ms-3 whitespace-nowrap">Sign In</span>
                        </a>
                    </li>
                </ul>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### Swipeable Edge

Use the `edge` prop with a bottom drawer to keep a small part of it visible when it is closed, and the `edgeOffset` prop to set its size with a Tailwind CSS class. Here a `Drawer:Trigger` with `action="toggle"` toggles the drawer from its visible edge.

```twig {"preview":true}
<div style="min-height: 480px">
    <twig:Drawer id="edge" placement="bottom" edge="{{ true }}" edgeOffset="bottom-[60px]">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Show swipeable drawer</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content class="p-0 rounded-t-base">
            <twig:Drawer:Trigger action="toggle">
                <div {{ html_attr(drawer_trigger_attrs) }} class="p-4 cursor-pointer hover:bg-neutral-secondary-soft">
                    <span class="absolute w-8 h-1 -translate-x-1/2 bg-neutral-quaternary rounded-lg top-3 left-1/2"></span>
                    <twig:Drawer:Title class="text-base">
                        <twig:ux:icon name="flowbite:grid-plus-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                        Add widget
                    </twig:Drawer:Title>
                </div>
            </twig:Drawer:Trigger>
            <div class="grid grid-cols-3 gap-4 p-4 lg:grid-cols-4">
                <div class="p-4 rounded-base cursor-pointer bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium">
                    <div class="flex justify-center items-center p-2 mx-auto mb-2 bg-neutral-primary-strong border border-default-strong rounded-full w-12 h-12">
                        <twig:ux:icon name="flowbite:chart-pie-outline" class="w-7 h-7 inline text-body" aria-hidden="true" />
                    </div>
                    <div class="font-medium text-center text-body">Chart</div>
                </div>
                <div class="p-4 rounded-base cursor-pointer bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium">
                    <div class="flex justify-center items-center p-2 mx-auto mb-2 bg-neutral-primary-strong border border-default-strong rounded-full w-12 h-12">
                        <twig:ux:icon name="flowbite:insert-table-outline" class="w-7 h-7 inline text-body" aria-hidden="true" />
                    </div>
                    <div class="font-medium text-center text-body">Table</div>
                </div>
                <div class="hidden p-4 rounded-base cursor-pointer bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium lg:block">
                    <div class="flex justify-center items-center p-2 mx-auto mb-2 bg-neutral-primary-strong border border-default-strong rounded-full w-12 h-12">
                        <twig:ux:icon name="flowbite:ticket-outline" class="w-7 h-7 inline text-body" aria-hidden="true" />
                    </div>
                    <div class="hidden font-medium text-center text-body">Ticket</div>
                </div>
                <div class="p-4 rounded-base cursor-pointer bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium">
                    <div class="flex justify-center items-center p-2 mx-auto mb-2 bg-neutral-primary-strong border border-default-strong rounded-full w-12 h-12">
                        <twig:ux:icon name="flowbite:ordered-list-outline" class="w-7 h-7 inline text-body" aria-hidden="true" />
                    </div>
                    <div class="font-medium text-center text-body">List</div>
                </div>
                <div class="p-4 rounded-base cursor-pointer bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium">
                    <div class="flex justify-center items-center p-2 mx-auto mb-2 bg-neutral-primary-strong border border-default-strong rounded-full w-12 h-12">
                        <twig:ux:icon name="flowbite:cash-outline" class="w-7 h-7 inline text-body" aria-hidden="true" />
                    </div>
                    <div class="font-medium text-center text-body">Price</div>
                </div>
                <div class="p-4 rounded-base cursor-pointer bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium">
                    <div class="flex justify-center items-center p-2 mx-auto mb-2 bg-neutral-primary-strong border border-default-strong rounded-full w-12 h-12">
                        <twig:ux:icon name="flowbite:users-group-outline" class="w-7 h-7 inline text-body" aria-hidden="true" />
                    </div>
                    <div class="font-medium text-center text-body">Users</div>
                </div>
                <div class="hidden p-4 rounded-base cursor-pointer bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium lg:block">
                    <div class="flex justify-center items-center p-2 mx-auto mb-2 bg-neutral-primary-strong border border-default-strong rounded-full w-12 h-12">
                        <twig:ux:icon name="flowbite:clipboard-list-outline" class="w-7 h-7 inline text-body" aria-hidden="true" />
                    </div>
                    <div class="font-medium text-center text-body">Task</div>
                </div>
                <div class="p-4 rounded-base cursor-pointer bg-neutral-secondary-medium border border-default-medium hover:bg-neutral-tertiary-medium">
                    <div class="flex justify-center items-center p-2 mx-auto mb-2 bg-neutral-primary-strong border border-default-strong rounded-full w-12 h-12">
                        <twig:ux:icon name="flowbite:adjustments-vertical-outline" class="w-7 h-7 inline text-body" aria-hidden="true" />
                    </div>
                    <div class="font-medium text-center text-body">Custom</div>
                </div>
            </div>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8" style="min-height: 640px">
    <twig:Drawer id="rtl-ar" placement="right" dir="rtl">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>عرض اللوحة</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content class="w-96">
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:info-circle-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    عنوان اللوحة
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <p class="mb-5 text-sm text-body">قم بترقية أدوات التصميم الخاصة بك بنظام تصميم متكامل يضم المتغيرات ودليل الأنماط.</p>
            <twig:Button>
                احصل على الوصول
                <twig:ux:icon name="flowbite:arrow-right-outline" class="rtl:rotate-180 w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
            </twig:Button>
        </twig:Drawer:Content>
    </twig:Drawer>

    <twig:Drawer id="rtl-he" placement="right" dir="rtl">
        <div class="text-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>הצגת הלוח</twig:Button>
            </twig:Drawer:Trigger>
        </div>

        <twig:Drawer:Content class="w-96">
            <twig:Drawer:Header>
                <twig:Drawer:Title>
                    <twig:ux:icon name="flowbite:info-circle-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                    כותרת הלוח
                </twig:Drawer:Title>
                <twig:Drawer:Close>
                    <button type="button" {{ html_attr(drawer_close_attrs) }} class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
                        <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Close menu</span>
                    </button>
                </twig:Drawer:Close>
            </twig:Drawer:Header>
            <p class="mb-5 text-sm text-body">שדרגו את ערכת העיצוב שלכם עם מערכת עיצוב מלאה הכוללת וריאנטים ומדריך סגנונות.</p>
            <twig:Button>
                קבלת גישה
                <twig:ux:icon name="flowbite:arrow-right-outline" class="rtl:rotate-180 w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
            </twig:Button>
        </twig:Drawer:Content>
    </twig:Drawer>
</div>
```

## API Reference

::: api-reference
