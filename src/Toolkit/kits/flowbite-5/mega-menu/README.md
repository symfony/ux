# Mega Menu

The mega menu component is a full-width dropdown that can be triggered by clicking on the menu item and it shows a list of links that you can use to navigate through the pages on a website.

```twig {"preview":true}
<div style="min-height: 320px">
    <twig:Navbar class="border-default">
        <twig:Navbar:Container id="mega-menu">
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl font-semibold whitespace-nowrap text-heading">Flowbite</span>
            </twig:Navbar:Brand>
            <div class="flex items-center md:order-2 space-x-1 md:space-x-2">
                <twig:Button as="a" href="#" variant="ghost" size="sm" class="bg-neutral-primary focus:ring-neutral-tertiary-soft">Login</twig:Button>
                <twig:Button as="a" href="#" size="sm">Sign Up</twig:Button>
                <twig:Navbar:Toggle class="focus:ring-default" />
            </div>
            <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                <twig:Navbar:List variant="plain">
                    <twig:Navbar:Item href="#" active variant="bordered" class="text-fg-brand">Home</twig:Navbar:Item>
                    <li>
                        <twig:Dropdown id="mega-menu-dropdown">
                            <twig:Dropdown:Trigger>
                                <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 font-medium text-heading border-b border-light md:w-auto hover:bg-neutral-secondary-soft md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    Company
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:Dropdown:Trigger>
                            <twig:Dropdown:Content class="absolute w-auto text-sm bg-neutral-primary-soft border-default shadow divide-y-0">
                                <div class="grid grid-cols-2 md:grid-cols-3">
                                    <div class="p-4 pb-0 text-heading md:pb-4">
                                        <ul class="space-y-3" aria-labelledby="dropdown-mega-menu-dropdown-trigger">
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    About Us
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Library
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Resources
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Pro Version
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="p-4 pb-0 md:pb-4">
                                        <ul class="space-y-3">
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Blog
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Newsletter
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Playground
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    License
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="p-4">
                                        <ul class="space-y-3">
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Contact Us
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Support Center
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="text-body hover:text-fg-brand">
                                                    Terms
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </twig:Dropdown:Content>
                        </twig:Dropdown>
                    </li>
                    <twig:Navbar:Item href="#" variant="bordered">Team</twig:Navbar:Item>
                    <twig:Navbar:Item href="#" variant="bordered">Contact</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:MegaMenu id="mega-menu-panel" open="true | false">
    <twig:Navbar>
        <twig:Navbar:Container id="navbar-menu">
            <twig:Navbar:Brand href="/">Brand</twig:Navbar:Brand>
            <twig:Navbar:Toggle />
            <twig:Navbar:Menu>
                <twig:Navbar:List variant="plain">
                    <li>
                        <twig:MegaMenu:Trigger>
                            <button type="button" {{ html_attr(mega_menu_trigger_attrs) }}>Company</button>
                        </twig:MegaMenu:Trigger>
                    </li>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
        <twig:MegaMenu:Content>
            <div class="grid max-w-screen-xl px-4 py-5 mx-auto md:grid-cols-3">
                ...
            </div>
        </twig:MegaMenu:Content>
    </twig:Navbar>
</twig:MegaMenu>
```

## Examples

### Mega Menu With Icons

This example of a mega menu dropdown can be used to also show an icon near the text of the link.

```twig {"preview":true}
<div style="min-height: 320px">
    <twig:Navbar class="border-default">
        <twig:Navbar:Container id="mega-menu-icons">
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl font-semibold whitespace-nowrap text-heading">Flowbite</span>
            </twig:Navbar:Brand>
            <div class="flex items-center md:order-2 space-x-1 md:space-x-2">
                <twig:Button as="a" href="#" variant="ghost" size="sm" class="bg-neutral-primary focus:ring-neutral-tertiary-soft">Login</twig:Button>
                <twig:Button as="a" href="#" size="sm">Sign Up</twig:Button>
                <twig:Navbar:Toggle class="focus:ring-default" />
            </div>
            <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                <twig:Navbar:List variant="plain">
                    <twig:Navbar:Item href="#" active variant="bordered" class="text-fg-brand">Home</twig:Navbar:Item>
                    <li>
                        <twig:Dropdown id="mega-menu-icons-dropdown">
                            <twig:Dropdown:Trigger>
                                <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 font-medium text-heading border-b border-light md:w-auto hover:bg-neutral-secondary-soft md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    Company
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:Dropdown:Trigger>
                            <twig:Dropdown:Content class="absolute w-auto text-sm bg-neutral-primary-soft border-default shadow divide-y-0">
                                <div class="grid grid-cols-2 md:grid-cols-3">
                                    <div class="p-4 pb-0 text-heading md:pb-4">
                                        <ul class="space-y-3 font-normal" aria-labelledby="dropdown-mega-menu-icons-dropdown-trigger">
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:info-circle-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    About Us
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:book-open-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Library
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:folder-duplicate-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Resources
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:rocket-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Pro Version
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="p-4 pb-0 md:pb-4">
                                        <ul class="space-y-3 font-normal">
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:file-lines-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Blog
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:mail-box-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Newsletter
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:shapes-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Playground
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:scale-balanced-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    License
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="p-4">
                                        <ul class="space-y-3 font-normal">
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:phone-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Contact Us
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:question-circle-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Support Center
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" class="inline-flex items-center text-body hover:text-fg-brand">
                                                    <twig:ux:icon name="flowbite:file-invoice-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                                    Terms
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </twig:Dropdown:Content>
                        </twig:Dropdown>
                    </li>
                    <twig:Navbar:Item href="#" variant="bordered">Team</twig:Navbar:Item>
                    <twig:Navbar:Item href="#" variant="bordered">Contact</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
</div>
```

### Full Width Dropdown

Use this example to show a mega menu dropdown that spans the entire width of the document page.

```twig {"preview":true}
<div style="min-height: 440px">
    <twig:MegaMenu id="mega-menu-full-dropdown">
        <twig:Navbar class="bg-neutral-primary-soft border-default">
            <twig:Navbar:Container id="mega-menu-full">
                <twig:Navbar:Brand href="#">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                    <span class="self-center text-xl font-semibold whitespace-nowrap text-heading">Flowbite</span>
                </twig:Navbar:Brand>
                <twig:Navbar:Toggle class="focus:ring-default" />
                <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                    <twig:Navbar:List variant="plain">
                        <twig:Navbar:Item href="#" active variant="bordered">Home</twig:Navbar:Item>
                        <li>
                            <twig:MegaMenu:Trigger>
                                <button type="button" id="mega-menu-full-dropdown-button" {{ html_attr(mega_menu_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 font-medium text-heading border-b border-light md:w-auto hover:bg-neutral-secondary-soft md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    Company
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:MegaMenu:Trigger>
                        </li>
                        <twig:Navbar:Item href="#" variant="bordered">Marketplace</twig:Navbar:Item>
                        <twig:Navbar:Item href="#" variant="bordered">Resources</twig:Navbar:Item>
                        <twig:Navbar:Item href="#" variant="bordered">Contact</twig:Navbar:Item>
                    </twig:Navbar:List>
                </twig:Navbar:Menu>
            </twig:Navbar:Container>
            <twig:MegaMenu:Content>
                <div class="grid max-w-screen-xl px-4 py-5 mx-auto text-heading sm:grid-cols-2 md:grid-cols-3 md:px-6">
                    <ul aria-labelledby="mega-menu-full-dropdown-button">
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Online Stores</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Segmentation</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Marketing CRM</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                    </ul>
                    <ul>
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Online Stores</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Segmentation</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Marketing CRM</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                    </ul>
                    <ul class="hidden md:block">
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Audience Management</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Creative Tools</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="block p-3 rounded-lg hover:bg-neutral-secondary-medium">
                                <div class="font-semibold">Marketing Automation</div>
                                <span class="text-sm text-body">Connect with third-party tools that you're already using.</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </twig:MegaMenu:Content>
        </twig:Navbar>
    </twig:MegaMenu>
</div>
```

### Full Width With CTA

This example can be used to also show a CTA button or link next to the menu items inside the dropdown.

```twig {"preview":true}
<div style="min-height: 400px">
    <twig:MegaMenu id="mega-menu-full-cta-dropdown">
        <twig:Navbar class="bg-neutral-primary-soft border-default">
            <twig:Navbar:Container id="mega-menu-full-cta">
                <twig:Navbar:Brand href="#">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                    <span class="self-center text-xl font-semibold whitespace-nowrap text-heading">Flowbite</span>
                </twig:Navbar:Brand>
                <twig:Navbar:Toggle class="focus:ring-default" />
                <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                    <twig:Navbar:List variant="plain">
                        <twig:Navbar:Item href="#" active variant="bordered">Home</twig:Navbar:Item>
                        <li>
                            <twig:MegaMenu:Trigger>
                                <button type="button" id="mega-menu-full-cta-dropdown-button" {{ html_attr(mega_menu_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 font-medium text-heading border-b border-light md:w-auto hover:bg-neutral-secondary-soft hover:text-fg-brand md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    Company
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:MegaMenu:Trigger>
                        </li>
                        <twig:Navbar:Item href="#" variant="bordered">Marketplace</twig:Navbar:Item>
                        <twig:Navbar:Item href="#" variant="bordered">Resources</twig:Navbar:Item>
                        <twig:Navbar:Item href="#" variant="bordered">Contact</twig:Navbar:Item>
                    </twig:Navbar:List>
                </twig:Navbar:Menu>
            </twig:Navbar:Container>
            <twig:MegaMenu:Content>
                <div class="grid max-w-screen-xl px-4 py-5 mx-auto text-sm text-body md:grid-cols-3 md:px-6">
                    <ul class="space-y-3 sm:mb-4 md:mb-0" aria-labelledby="mega-menu-full-cta-dropdown-button">
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Online Stores
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Segmentation
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Marketing CRM
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Online Stores
                            </a>
                        </li>
                    </ul>
                    <ul class="hidden mb-4 space-y-3 md:mb-0 sm:block">
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Our Blog
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Terms &amp; Conditions
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                License
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Resources
                            </a>
                        </li>
                    </ul>
                    <div class="mt-4 md:mt-0">
                        <h2 class="mb-2.5 font-semibold text-heading">Our brands</h2>
                        <p class="mb-2.5 text-body">At Flowbite, we have a portfolio of brands that cater to a variety of preferences.</p>
                        <a href="#" class="inline-flex items-center text-sm font-medium text-fg-brand hover:underline">
                            Explore our brands
                            <span class="sr-only">Explore our brands</span>
                            <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 rtl:rotate-180" aria-hidden="true" />
                        </a>
                    </div>
                </div>
            </twig:MegaMenu:Content>
        </twig:Navbar>
    </twig:MegaMenu>
</div>
```

### Full Width With Image

This example can be used to also show a CTA with a background image inside the dropdown next to the other menu items and links.

```twig {"preview":true}
<div style="min-height: 400px">
    <twig:MegaMenu id="mega-menu-full-image-dropdown">
        <twig:Navbar class="bg-neutral-primary-soft border-default">
            <twig:Navbar:Container id="mega-menu-full-image">
                <twig:Navbar:Brand href="#">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                    <span class="self-center text-xl font-semibold whitespace-nowrap text-heading">Flowbite</span>
                </twig:Navbar:Brand>
                <twig:Navbar:Toggle class="focus:ring-default" />
                <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                    <twig:Navbar:List variant="plain">
                        <twig:Navbar:Item href="#" active variant="bordered">Home</twig:Navbar:Item>
                        <li>
                            <twig:MegaMenu:Trigger>
                                <button type="button" id="mega-menu-full-image-dropdown-button" {{ html_attr(mega_menu_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 font-medium text-heading border-b border-light md:w-auto hover:bg-neutral-secondary-soft hover:text-fg-brand md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    Company
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:MegaMenu:Trigger>
                        </li>
                        <twig:Navbar:Item href="#" variant="bordered">Marketplace</twig:Navbar:Item>
                        <twig:Navbar:Item href="#" variant="bordered">Resources</twig:Navbar:Item>
                        <twig:Navbar:Item href="#" variant="bordered">Contact</twig:Navbar:Item>
                    </twig:Navbar:List>
                </twig:Navbar:Menu>
            </twig:Navbar:Container>
            <twig:MegaMenu:Content>
                <div class="grid max-w-screen-xl px-4 py-5 mx-auto text-sm text-body md:grid-cols-3 md:px-6">
                    <ul class="hidden mb-4 space-y-4 md:mb-0 md:block" aria-labelledby="mega-menu-full-image-dropdown-button">
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Online Stores
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Segmentation
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Marketing CRM
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Online Stores
                            </a>
                        </li>
                    </ul>
                    <ul class="mb-4 space-y-4 md:mb-0">
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Our Blog
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Terms &amp; Conditions
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                License
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                Resources
                            </a>
                        </li>
                    </ul>
                    <a href="#" class="p-8 bg-local bg-dark bg-center bg-no-repeat bg-cover rounded-lg bg-blend-multiply" style="background-image: url(https://flowbite.com/docs/images/dashboard-overview.png)">
                        <p class="max-w-xl mb-5 font-medium leading-tight tracking-tight text-white">Preview the new Flowbite dashboard navigation.</p>
                        <span class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-center text-white border border-white rounded-lg hover:bg-white hover:text-dark focus:ring-4 focus:outline-none">
                            Get started
                            <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 -me-0.5 rtl:rotate-180" aria-hidden="true" />
                        </span>
                    </a>
                </div>
            </twig:MegaMenu:Content>
        </twig:Navbar>
    </twig:MegaMenu>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:MegaMenu id="mega-menu-rtl-ar-panel">
        <twig:Navbar dir="rtl" class="bg-neutral-primary-soft border-b border-default">
            <twig:Navbar:Container id="mega-menu-rtl-ar">
                <twig:Navbar:Brand href="#">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                    <span class="self-center text-xl font-semibold whitespace-nowrap text-heading">Flowbite</span>
                </twig:Navbar:Brand>
                <twig:Navbar:Toggle label="فتح القائمة الرئيسية" class="focus:ring-default" />
                <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                    <twig:Navbar:List variant="plain">
                        <twig:Navbar:Item href="#" active variant="bordered">الرئيسية</twig:Navbar:Item>
                        <li>
                            <twig:MegaMenu:Trigger>
                                <button type="button" id="mega-menu-rtl-ar-button" {{ html_attr(mega_menu_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 font-medium text-heading border-b border-light md:w-auto hover:bg-neutral-secondary-soft md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    الشركة
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:MegaMenu:Trigger>
                        </li>
                        <twig:Navbar:Item href="#" variant="bordered">السوق</twig:Navbar:Item>
                        <twig:Navbar:Item href="#" variant="bordered">اتصل بنا</twig:Navbar:Item>
                    </twig:Navbar:List>
                </twig:Navbar:Menu>
            </twig:Navbar:Container>
            <twig:MegaMenu:Content>
                <div class="grid max-w-screen-xl px-4 py-5 mx-auto text-sm text-body md:grid-cols-3 md:px-6">
                    <ul class="space-y-3" aria-labelledby="mega-menu-rtl-ar-button">
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                المتاجر الإلكترونية
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                التقسيم
                            </a>
                        </li>
                    </ul>
                </div>
            </twig:MegaMenu:Content>
        </twig:Navbar>
    </twig:MegaMenu>
    <twig:MegaMenu id="mega-menu-rtl-he-panel">
        <twig:Navbar dir="rtl" class="bg-neutral-primary-soft border-b border-default">
            <twig:Navbar:Container id="mega-menu-rtl-he">
                <twig:Navbar:Brand href="#">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                    <span class="self-center text-xl font-semibold whitespace-nowrap text-heading">Flowbite</span>
                </twig:Navbar:Brand>
                <twig:Navbar:Toggle label="פתיחת התפריט הראשי" class="focus:ring-default" />
                <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                    <twig:Navbar:List variant="plain">
                        <twig:Navbar:Item href="#" active variant="bordered">בית</twig:Navbar:Item>
                        <li>
                            <twig:MegaMenu:Trigger>
                                <button type="button" id="mega-menu-rtl-he-button" {{ html_attr(mega_menu_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 font-medium text-heading border-b border-light md:w-auto hover:bg-neutral-secondary-soft md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    החברה
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:MegaMenu:Trigger>
                        </li>
                        <twig:Navbar:Item href="#" variant="bordered">שוק</twig:Navbar:Item>
                        <twig:Navbar:Item href="#" variant="bordered">צור קשר</twig:Navbar:Item>
                    </twig:Navbar:List>
                </twig:Navbar:Menu>
            </twig:Navbar:Container>
            <twig:MegaMenu:Content>
                <div class="grid max-w-screen-xl px-4 py-5 mx-auto text-sm text-body md:grid-cols-3 md:px-6">
                    <ul class="space-y-3" aria-labelledby="mega-menu-rtl-he-button">
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                חנויות מקוונות
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline hover:text-fg-brand">
                                פילוח
                            </a>
                        </li>
                    </ul>
                </div>
            </twig:MegaMenu:Content>
        </twig:Navbar>
    </twig:MegaMenu>
</div>
```

## API Reference

::: api-reference
