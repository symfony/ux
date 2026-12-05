# Navbar

Navbar is used to show a navigation bar on the top of the page.

```twig {"preview":true}
<twig:Navbar class="bg-base-100 shadow-sm">
    <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
</twig:Navbar>
```

## Installation

::: installation

## Usage

The navbar is a flex container: split it in `Navbar:Start`, `Navbar:Center` and `Navbar:End`, or give its children flex classes such as `flex-1` and `flex-none`.

```twig
<twig:Navbar as="div | nav">
    <twig:Navbar:Start>
        <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
    </twig:Navbar:Start>
    <twig:Navbar:Center>
        <ul class="menu menu-horizontal">
            <li><a href="#">Item 1</a></li>
        </ul>
    </twig:Navbar:Center>
    <twig:Navbar:End>
        <twig:Button>Button</twig:Button>
    </twig:Navbar:End>
</twig:Navbar>
```

## Examples

### Title And Icon

```twig {"preview":true}
<twig:Navbar class="bg-base-100 shadow-sm">
    <div class="flex-1">
        <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
    </div>
    <div class="flex-none">
        <twig:Button variant="ghost" shape="square" aria-label="More">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-5 w-5 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
        </twig:Button>
    </div>
</twig:Navbar>
```

### Icon At Start And End

```twig {"preview":true}
<twig:Navbar class="bg-base-100 shadow-sm">
    <div class="flex-none">
        <twig:Button variant="ghost" shape="square" aria-label="Menu">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-5 w-5 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </twig:Button>
    </div>
    <div class="flex-1">
        <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
    </div>
    <div class="flex-none">
        <twig:Button variant="ghost" shape="square" aria-label="More">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-5 w-5 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
        </twig:Button>
    </div>
</twig:Navbar>
```

### Menu And Submenu

```twig {"preview":true}
<div class="w-full" style="min-height: 200px">
    <twig:Navbar class="bg-base-100 shadow-sm">
        <div class="flex-1">
            <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
        </div>
        <div class="flex-none">
            <ul class="menu menu-horizontal px-1">
                <li><a href="#">Link</a></li>
                <li>
                    <details>
                        <summary>Parent</summary>
                        <ul class="rounded-t-none bg-base-100 p-2">
                            <li><a href="#">Link 1</a></li>
                            <li><a href="#">Link 2</a></li>
                        </ul>
                    </details>
                </li>
            </ul>
        </div>
    </twig:Navbar>
</div>
```

### Search Input And Dropdown

```twig {"preview":true,"collapseClass":true}
<div class="w-full" style="min-height: 240px">
    <twig:Navbar class="bg-base-100 shadow-sm">
        <div class="flex-1">
            <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
        </div>
        <div class="flex gap-2">
            <input type="text" placeholder="Search" aria-label="Search" class="input w-24 md:w-auto" />
            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn avatar btn-circle btn-ghost">
                    <div class="w-10 rounded-full">
                        <img alt="Tailwind CSS Navbar component" src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
                    </div>
                </div>
                <ul tabindex="-1" class="menu dropdown-content menu-sm z-1 mt-3 w-52 rounded-box bg-base-100 p-2 shadow">
                    <li>
                        <a href="#" class="justify-between">
                            Profile
                            <twig:Badge>New</twig:Badge>
                        </a>
                    </li>
                    <li><a href="#">Settings</a></li>
                    <li><a href="#">Logout</a></li>
                </ul>
            </div>
        </div>
    </twig:Navbar>
</div>
```

### Icon Indicator And Dropdown

```twig {"preview":true,"collapseClass":true}
<div class="w-full" style="min-height: 240px">
    <twig:Navbar class="bg-base-100 shadow-sm">
        <div class="flex-1">
            <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
        </div>
        <div class="flex-none">
            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" aria-label="Cart" class="btn btn-circle btn-ghost">
                    <div class="indicator">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        <twig:Badge size="sm" class="indicator-item">8</twig:Badge>
                    </div>
                </div>
                <div tabindex="0" class="card dropdown-content card-sm z-1 mt-3 w-52 bg-base-100 shadow">
                    <div class="card-body">
                        <span class="text-lg font-bold">8 Items</span>
                        <span class="text-info">Subtotal: $999</span>
                        <div class="card-actions">
                            <twig:Button color="primary" block>View cart</twig:Button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn avatar btn-circle btn-ghost">
                    <div class="w-10 rounded-full">
                        <img alt="Tailwind CSS Navbar component" src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
                    </div>
                </div>
                <ul tabindex="-1" class="menu dropdown-content menu-sm z-1 mt-3 w-52 rounded-box bg-base-100 p-2 shadow">
                    <li>
                        <a href="#" class="justify-between">
                            Profile
                            <twig:Badge>New</twig:Badge>
                        </a>
                    </li>
                    <li><a href="#">Settings</a></li>
                    <li><a href="#">Logout</a></li>
                </ul>
            </div>
        </div>
    </twig:Navbar>
</div>
```

### Dropdown Center Logo And Icon

```twig {"preview":true,"collapseClass":true}
<div class="w-full" style="min-height: 240px">
    <twig:Navbar class="bg-base-100 shadow-sm">
        <twig:Navbar:Start>
            <div class="dropdown">
                <div tabindex="0" role="button" aria-label="Menu" class="btn btn-circle btn-ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
                </div>
                <ul tabindex="-1" class="menu dropdown-content menu-sm z-1 mt-3 w-52 rounded-box bg-base-100 p-2 shadow">
                    <li><a href="#">Homepage</a></li>
                    <li><a href="#">Portfolio</a></li>
                    <li><a href="#">About</a></li>
                </ul>
            </div>
        </twig:Navbar:Start>
        <twig:Navbar:Center>
            <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
        </twig:Navbar:Center>
        <twig:Navbar:End>
            <twig:Button variant="ghost" shape="circle" aria-label="Search">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </twig:Button>
            <twig:Button variant="ghost" shape="circle" aria-label="Notifications">
                <div class="indicator">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                    <twig:Badge color="primary" size="xs" class="indicator-item"></twig:Badge>
                </div>
            </twig:Button>
        </twig:Navbar:End>
    </twig:Navbar>
</div>
```

### Responsive Dropdown Menu

On small screens the menu is in a dropdown, on large screens it is in the center of the navbar. Resize the screen to see the changes.

```twig {"preview":true,"collapseClass":true}
<div class="w-full" style="min-height: 300px">
    <twig:Navbar class="bg-base-100 shadow-sm">
        <twig:Navbar:Start>
            <div class="dropdown">
                <div tabindex="0" role="button" aria-label="Menu" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" /></svg>
                </div>
                <ul tabindex="-1" class="menu dropdown-content menu-sm z-1 mt-3 w-52 rounded-box bg-base-100 p-2 shadow">
                    <li><a href="#">Item 1</a></li>
                    <li>
                        <a href="#">Parent</a>
                        <ul class="p-2">
                            <li><a href="#">Submenu 1</a></li>
                            <li><a href="#">Submenu 2</a></li>
                        </ul>
                    </li>
                    <li><a href="#">Item 3</a></li>
                </ul>
            </div>
            <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
        </twig:Navbar:Start>
        <twig:Navbar:Center class="hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li><a href="#">Item 1</a></li>
                <li>
                    <details>
                        <summary>Parent</summary>
                        <ul class="z-1 w-40 bg-base-100 p-2">
                            <li><a href="#">Submenu 1</a></li>
                            <li><a href="#">Submenu 2</a></li>
                        </ul>
                    </details>
                </li>
                <li><a href="#">Item 3</a></li>
            </ul>
        </twig:Navbar:Center>
        <twig:Navbar:End>
            <twig:Button as="a" href="#">Button</twig:Button>
        </twig:Navbar:End>
    </twig:Navbar>
</div>
```

### Responsive Collapse

On small screens the menu collapses under the navbar, on large screens the navbar shows its full content. Resize the screen to see the changes.

```twig {"preview":true,"collapseClass":true}
<div class="w-full" style="min-height: 300px">
    <div class="w-full rounded-md bg-base-200 shadow-sm max-lg:collapse lg:mb-48">
        <input id="navbar-collapse-toggle" class="peer hidden" type="checkbox" />
        <label for="navbar-collapse-toggle" class="fixed inset-0 hidden max-lg:peer-checked:block"></label>
        <twig:Navbar class="collapse-title">
            <twig:Navbar:Start>
                <label for="navbar-collapse-toggle" aria-label="Menu" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" /></svg>
                </label>
                <twig:Button variant="ghost" class="text-xl">daisyUI</twig:Button>
            </twig:Navbar:Start>
            <twig:Navbar:Center class="hidden lg:flex">
                <ul class="menu menu-horizontal px-1">
                    <li><button>Item 1</button></li>
                    <li>
                        <details>
                            <summary>Parent</summary>
                            <ul class="z-1 w-40 bg-base-100 p-2">
                                <li><button>Submenu 1</button></li>
                                <li><button>Submenu 2</button></li>
                            </ul>
                        </details>
                    </li>
                    <li><button>Item 3</button></li>
                </ul>
            </twig:Navbar:Center>
            <twig:Navbar:End>
                <input type="text" placeholder="Search" aria-label="Search" class="input w-64 lg:w-auto" />
            </twig:Navbar:End>
        </twig:Navbar>
        <div class="collapse-content z-1 lg:hidden">
            <ul class="menu">
                <li><button>Item 1</button></li>
                <li>
                    <button>Parent</button>
                    <ul>
                        <li><button>Submenu 1</button></li>
                        <li><button>Submenu 2</button></li>
                    </ul>
                </li>
                <li><button>Item 3</button></li>
            </ul>
        </div>
    </div>
</div>
```

### Colors

```twig {"preview":true}
<div class="flex w-full flex-col gap-4">
    <twig:Navbar class="bg-neutral text-neutral-content">
        <twig:Button variant="ghost" class="text-xl">daisyUI</twig:Button>
    </twig:Navbar>
    <twig:Navbar class="bg-base-300">
        <twig:Button variant="ghost" class="text-xl">daisyUI</twig:Button>
    </twig:Navbar>
    <twig:Navbar class="bg-primary text-primary-content">
        <twig:Button variant="ghost" class="text-xl">daisyUI</twig:Button>
    </twig:Navbar>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Navbar class="bg-base-100 shadow-sm" dir="rtl">
        <twig:Navbar:Start>
            <twig:Button variant="ghost" shape="circle" aria-label="القائمة">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
            </twig:Button>
        </twig:Navbar:Start>
        <twig:Navbar:Center>
            <twig:Button as="a" href="#" variant="ghost" class="text-xl">متجري</twig:Button>
        </twig:Navbar:Center>
        <twig:Navbar:End>
            <twig:Button>تسجيل الدخول</twig:Button>
        </twig:Navbar:End>
    </twig:Navbar>
    <twig:Navbar class="bg-base-100 shadow-sm" dir="rtl">
        <twig:Navbar:Start>
            <twig:Button variant="ghost" shape="circle" aria-label="תפריט">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
            </twig:Button>
        </twig:Navbar:Start>
        <twig:Navbar:Center>
            <twig:Button as="a" href="#" variant="ghost" class="text-xl">החנות שלי</twig:Button>
        </twig:Navbar:Center>
        <twig:Navbar:End>
            <twig:Button>התחברות</twig:Button>
        </twig:Navbar:End>
    </twig:Navbar>
</div>
```

## API Reference

::: api-reference
