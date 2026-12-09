# Navbar

The navbar component can be used to show a list of navigation links positioned on the top side of your page based on multiple layouts, sizes, and dropdowns.

```twig {"preview":true}
<twig:Navbar class="fixed w-full z-20 top-0 start-0 border-b border-default">
    <twig:Navbar:Container id="navbar-default">
        <twig:Navbar:Brand href="#">
            <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
            <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
        </twig:Navbar:Brand>
        <twig:Navbar:Toggle />
        <twig:Navbar:Menu>
            <twig:Navbar:List>
                <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                <twig:Navbar:Item href="#">About</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Pricing</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
            </twig:Navbar:List>
        </twig:Navbar:Menu>
    </twig:Navbar:Container>
</twig:Navbar>
```

## Installation

::: installation

## Usage

```twig
<twig:Navbar>
    <twig:Navbar:Container id="navbar-menu" alwaysCollapsed="false">
        <twig:Navbar:Brand href="/">
            <img src="/logo.svg" class="h-7" alt="Logo" />
            <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Brand</span>
        </twig:Navbar:Brand>
        <twig:Navbar:Toggle label="Open main menu" />
        <twig:Navbar:Menu>
            <twig:Navbar:List variant="default | plain">
                <twig:Navbar:Item href="/" active="true | false" variant="default | bordered">Home</twig:Navbar:Item>
            </twig:Navbar:List>
        </twig:Navbar:Menu>
    </twig:Navbar:Container>
</twig:Navbar>
```

## Examples

### Navbar With Dropdown

This example can be used to show a secondary dropdown menu when clicking on one of the navigation links.

```twig {"preview":true}
<div style="min-height: 320px">
    <twig:Navbar class="fixed w-full z-20 top-0 start-0 border-default">
        <twig:Navbar:Container id="navbar-dropdown">
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Navbar:Brand>
            <twig:Navbar:Toggle />
            <twig:Navbar:Menu>
                <twig:Navbar:List>
                    <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                    <li>
                        <twig:Dropdown id="navbar-dropdown-menu">
                            <twig:Dropdown:Trigger>
                                <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 rounded font-medium text-heading md:w-auto hover:bg-neutral-tertiary md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    Dropdown
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:Dropdown:Trigger>
                            <twig:Dropdown:Content class="w-44 divide-y-0">
                                <twig:Dropdown:Group>
                                    <twig:Dropdown:Item href="#">Dashboard</twig:Dropdown:Item>
                                    <twig:Dropdown:Item href="#">Settings</twig:Dropdown:Item>
                                    <twig:Dropdown:Item href="#">Earnings</twig:Dropdown:Item>
                                    <twig:Dropdown:Item href="#">Sign out</twig:Dropdown:Item>
                                </twig:Dropdown:Group>
                            </twig:Dropdown:Content>
                        </twig:Dropdown>
                    </li>
                    <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Pricing</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
</div>
```

### Multi-Level Dropdown

Use this example to show multiple layers of dropdown menu by stacking them inside of each other.

```twig {"preview":true}
<div style="min-height: 400px">
    <twig:Navbar class="fixed w-full z-20 top-0 start-0 border-b border-default">
        <twig:Navbar:Container id="navbar-multi-level-dropdown">
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Navbar:Brand>
            <twig:Navbar:Toggle />
            <twig:Navbar:Menu>
                <twig:Navbar:List>
                    <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                    <li>
                        <twig:Dropdown id="navbar-multi-dropdown">
                            <twig:Dropdown:Trigger>
                                <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="flex items-center justify-between w-full py-2 px-3 rounded font-medium text-heading md:w-auto hover:bg-neutral-tertiary md:hover:bg-transparent md:border-0 md:hover:text-fg-brand md:p-0">
                                    Dropdown
                                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                                </button>
                            </twig:Dropdown:Trigger>
                            <twig:Dropdown:Content class="w-44 divide-y-0">
                                <twig:Dropdown:Group>
                                    <twig:Dropdown:Item href="#">Dashboard</twig:Dropdown:Item>
                                    <twig:Dropdown:Sub id="navbar-double-dropdown">
                                        <twig:Dropdown:SubTrigger>Dropdown</twig:Dropdown:SubTrigger>
                                        <twig:Dropdown:Content class="w-44 divide-y-0">
                                            <twig:Dropdown:Group>
                                                <twig:Dropdown:Item href="#">Overview</twig:Dropdown:Item>
                                                <twig:Dropdown:Item href="#">My downloads</twig:Dropdown:Item>
                                                <twig:Dropdown:Item href="#">Billing</twig:Dropdown:Item>
                                                <twig:Dropdown:Item href="#">Rewards</twig:Dropdown:Item>
                                            </twig:Dropdown:Group>
                                        </twig:Dropdown:Content>
                                    </twig:Dropdown:Sub>
                                    <twig:Dropdown:Item href="#">Earnings</twig:Dropdown:Item>
                                    <twig:Dropdown:Item href="#">Sign out</twig:Dropdown:Item>
                                </twig:Dropdown:Group>
                            </twig:Dropdown:Content>
                        </twig:Dropdown>
                    </li>
                    <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Pricing</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
</div>
```

### Sticky Navbar

Use this example to keep the navbar positioned fixed to the top side as you scroll down the document page.

```twig {"preview":true}
<twig:Navbar class="fixed w-full z-20 top-0 start-0 border-b border-default">
    <twig:Navbar:Container id="navbar-sticky">
        <twig:Navbar:Brand href="#">
            <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
            <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
        </twig:Navbar:Brand>
        <div class="flex md:order-2 space-x-3 md:space-x-0">
            <twig:Button size="sm">Get started</twig:Button>
            <twig:Navbar:Toggle />
        </div>
        <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
            <twig:Navbar:List>
                <twig:Navbar:Item href="#" active class="rounded-sm">Home</twig:Navbar:Item>
                <twig:Navbar:Item href="#">About</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
            </twig:Navbar:List>
        </twig:Navbar:Menu>
    </twig:Navbar:Container>
</twig:Navbar>
```

### Navbar With Submenu

Use this example to show another subnav below the main navbar element.

```twig {"preview":true}
<header class="fixed w-full z-20 top-0 start-0">
    <twig:Navbar>
        <twig:Navbar:Container>
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Navbar:Brand>
            <div class="flex items-center space-x-6">
                <a href="tel:5541251234" class="text-sm text-body hover:underline">(555) 412-1234</a>
                <a href="#" class="text-sm font-medium text-fg-brand hover:underline">Login</a>
            </div>
        </twig:Navbar:Container>
    </twig:Navbar>
    <twig:Navbar class="bg-neutral-secondary-soft border-y border-default">
        <div class="max-w-screen-xl px-4 py-3 mx-auto">
            <div class="flex items-center">
                <ul class="flex flex-row font-medium mt-0 space-x-8 text-sm">
                    <li>
                        <a href="#" class="text-heading hover:underline" aria-current="page">Home</a>
                    </li>
                    <li>
                        <a href="#" class="text-heading hover:underline">Company</a>
                    </li>
                    <li>
                        <a href="#" class="text-heading hover:underline">Team</a>
                    </li>
                    <li>
                        <a href="#" class="text-heading hover:underline">Features</a>
                    </li>
                </ul>
            </div>
        </div>
    </twig:Navbar>
</header>
```

### Navbar With Search

Use this example of a navbar element to also show a search input element that you can integrate for a site-wide search.

```twig {"preview":true}
<twig:Navbar class="fixed w-full z-20 top-0 start-0 border-b border-default">
    <twig:Navbar:Container id="navbar-search">
        <twig:Navbar:Brand href="#">
            <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
            <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
        </twig:Navbar:Brand>
        <div class="flex items-center md:order-2">
            <button type="button" data-action="navbar#toggleMenu" aria-controls="navbar-search" class="flex items-center justify-center md:hidden text-body hover:text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-2 focus:ring-neutral-tertiary font-medium leading-5 rounded-base text-sm w-10 h-10 focus:outline-none">
                <twig:ux:icon name="flowbite:search-outline" class="w-6 h-6" aria-hidden="true" />
                <span class="sr-only">Search</span>
            </button>
            <label for="navbar-search-input" class="sr-only">Search</label>
            <div class="relative hidden md:block">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <twig:ux:icon name="flowbite:search-outline" class="w-4 h-4 text-body" aria-hidden="true" />
                </div>
                <twig:Input type="text" id="navbar-search-input" class="ps-9 pe-3 py-2.5" placeholder="Search" />
            </div>
            <twig:Navbar:Toggle />
        </div>
        <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
            <div class="relative mt-3 md:hidden">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <twig:ux:icon name="flowbite:search-outline" class="w-4 h-4 text-body" aria-hidden="true" />
                </div>
                <twig:Input type="text" id="navbar-search-input-mobile" class="ps-9 pe-3 py-2.5" placeholder="Search" aria-label="Search" />
            </div>
            <twig:Navbar:List>
                <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                <twig:Navbar:Item href="#">About</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
            </twig:Navbar:List>
        </twig:Navbar:Menu>
    </twig:Navbar:Container>
</twig:Navbar>
```

### Navbar With CTA Button

Use the following navbar element to show a call to action button alongside the logo and page links.

```twig {"preview":true}
<twig:Navbar class="fixed w-full z-20 top-0 start-0 border-b border-default">
    <twig:Navbar:Container id="navbar-cta">
        <twig:Navbar:Brand href="#">
            <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
            <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
        </twig:Navbar:Brand>
        <div class="inline-flex md:order-2 space-x-3 md:space-x-0">
            <twig:Button size="sm">Get started</twig:Button>
            <twig:Navbar:Toggle class="w-9 h-9" />
        </div>
        <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
            <twig:Navbar:List>
                <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                <twig:Navbar:Item href="#">About</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
            </twig:Navbar:List>
        </twig:Navbar:Menu>
    </twig:Navbar:Container>
</twig:Navbar>
```

### Language Dropdown

Get started with this example to show a language dropdown selector in the navbar component.

```twig {"preview":true}
<div style="min-height: 340px">
    <twig:Navbar class="fixed w-full z-20 top-0 start-0 border-b border-default">
        <twig:Navbar:Container id="navbar-language">
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Navbar:Brand>
            <div class="flex items-center md:order-2 space-x-1 md:space-x-0">
                <twig:Dropdown id="navbar-language-dropdown">
                    <twig:Dropdown:Trigger>
                        <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="flex items-center text-heading bg-transparent box-border border border-transparent hover:bg-neutral-secondary-medium focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-base text-sm px-3 py-2 focus:outline-none">
                            <twig:ux:icon name="flowbite:globe-outline" class="h-4 w-4 me-1.5" aria-hidden="true" />
                            English (US)
                        </button>
                    </twig:Dropdown:Trigger>
                    <twig:Dropdown:Content class="z-50 w-44 divide-y-0">
                        <twig:Dropdown:Group>
                            <twig:Dropdown:Item href="#">
                                <div class="inline-flex items-center">
                                    <twig:ux:icon name="flowbite:globe-outline" class="h-4 w-4 me-1.5" aria-hidden="true" />
                                    English (US)
                                </div>
                            </twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">
                                <div class="inline-flex items-center">
                                    <twig:ux:icon name="flowbite:globe-outline" class="h-4 w-4 me-1.5" aria-hidden="true" />
                                    Deutsch
                                </div>
                            </twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">
                                <div class="inline-flex items-center">
                                    <twig:ux:icon name="flowbite:globe-outline" class="h-4 w-4 me-1.5" aria-hidden="true" />
                                    Italiano
                                </div>
                            </twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">
                                <div class="inline-flex items-center">
                                    <twig:ux:icon name="flowbite:globe-outline" class="h-4 w-4 me-1.5" aria-hidden="true" />
                                    中文 (繁體)
                                </div>
                            </twig:Dropdown:Item>
                        </twig:Dropdown:Group>
                    </twig:Dropdown:Content>
                </twig:Dropdown>
                <twig:Navbar:Toggle />
            </div>
            <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                <twig:Navbar:List>
                    <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">About</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Pricing</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
</div>
```

### User Menu Dropdown

Use this example to create a navigation bar with a user profile or button to toggle a dropdown menu.

```twig {"preview":true}
<div style="min-height: 340px">
    <twig:Navbar class="fixed w-full z-20 top-0 start-0 border-b border-default">
        <twig:Navbar:Container id="navbar-user">
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Navbar:Brand>
            <div class="flex items-center md:order-2 space-x-3 md:space-x-0">
                <twig:Dropdown id="navbar-user-dropdown">
                    <twig:Dropdown:Trigger>
                        <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="flex text-sm bg-neutral-primary rounded-full md:me-0 focus:ring-4 focus:ring-neutral-tertiary">
                            <span class="sr-only">Open user menu</span>
                            <img class="w-8 h-8 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="user photo">
                        </button>
                    </twig:Dropdown:Trigger>
                    <twig:Dropdown:Content class="z-50 w-44 divide-y-0">
                        <div class="px-4 py-3 text-sm border-b border-default">
                            <span class="block text-heading font-medium">Joseph McFall</span>
                            <span class="block text-body truncate">name@flowbite.com</span>
                        </div>
                        <twig:Dropdown:Group>
                            <twig:Dropdown:Item href="#">Dashboard</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">Settings</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">Earnings</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#">Sign out</twig:Dropdown:Item>
                        </twig:Dropdown:Group>
                    </twig:Dropdown:Content>
                </twig:Dropdown>
                <twig:Navbar:Toggle />
            </div>
            <twig:Navbar:Menu class="items-center justify-between md:flex md:order-1">
                <twig:Navbar:List>
                    <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">About</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Pricing</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
</div>
```

### Mega Menu Navbar

You can also use the dropdown element inside a navigation bar and add a second level of navigation hierarchy, but make sure to use a `button` element. This example relies on the `mega-menu` recipe.

```twig {"preview":true}
<div style="min-height: 340px">
    <twig:MegaMenu id="mega-menu-full-dropdown">
        <twig:Navbar class="fixed w-full z-20 top-0 start-0 border-b border-default">
            <twig:Navbar:Container id="navbar-mega-menu">
                <twig:Navbar:Brand href="#">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                    <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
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

### Solid Background

Use this example to show a solid background for the navbar component instead of being transparent.

```twig {"preview":true}
<twig:Navbar class="bg-neutral-secondary-soft fixed w-full z-20 top-0 start-0 border-b border-default">
    <twig:Navbar:Container id="navbar-solid">
        <twig:Navbar:Brand href="#">
            <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
            <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
        </twig:Navbar:Brand>
        <twig:Navbar:Toggle />
        <twig:Navbar:Menu>
            <twig:Navbar:List class="md:bg-neutral-secondary-soft">
                <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                <twig:Navbar:Item href="#">About</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Pricing</twig:Navbar:Item>
                <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
            </twig:Navbar:List>
        </twig:Navbar:Menu>
    </twig:Navbar:Container>
</twig:Navbar>
```

### Hamburger Menu

All of the navbar components from this page have a responsive hamburger menu included which by default appears when the screen goes below 768px in width based on the `md` utility class from Tailwind CSS. Use the `alwaysCollapsed` prop of the container to show the hamburger icon and the menu on all screen sizes.

```twig {"preview":true}
<div style="min-height: 320px">
    <twig:Navbar class="bg-neutral-secondary-soft fixed w-full z-20 top-0 start-0 border-b border-default">
        <twig:Navbar:Container id="navbar-hamburger" alwaysCollapsed>
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Navbar:Brand>
            <twig:Navbar:Toggle class="hover:bg-neutral-tertiary" />
            <twig:Navbar:Menu>
                <twig:Navbar:List>
                    <twig:Navbar:Item href="#" active>Home</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Services</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Pricing</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">Contact</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Navbar dir="rtl" class="border-b border-default">
        <twig:Navbar:Container id="navbar-rtl-ar">
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Navbar:Brand>
            <twig:Navbar:Toggle label="فتح القائمة الرئيسية" />
            <twig:Navbar:Menu>
                <twig:Navbar:List>
                    <twig:Navbar:Item href="#" active>الرئيسية</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">من نحن</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">الخدمات</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">الأسعار</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">اتصل بنا</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
    <twig:Navbar dir="rtl" class="border-b border-default">
        <twig:Navbar:Container id="navbar-rtl-he">
            <twig:Navbar:Brand href="#">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
            </twig:Navbar:Brand>
            <twig:Navbar:Toggle label="פתיחת התפריט הראשי" />
            <twig:Navbar:Menu>
                <twig:Navbar:List>
                    <twig:Navbar:Item href="#" active>בית</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">אודות</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">שירותים</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">תמחור</twig:Navbar:Item>
                    <twig:Navbar:Item href="#">צור קשר</twig:Navbar:Item>
                </twig:Navbar:List>
            </twig:Navbar:Menu>
        </twig:Navbar:Container>
    </twig:Navbar>
</div>
```

## API Reference

::: api-reference
