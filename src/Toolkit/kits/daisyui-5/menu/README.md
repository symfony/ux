# Menu

Menu is used to display a list of links vertically or horizontally.

```twig {"preview":true}
<twig:Menu class="w-56 rounded-box bg-base-200">
    <li><button>Item 1</button></li>
    <li><button>Item 2</button></li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

## Installation

::: installation

## Usage

Each item is a `<li>` holding a link or a button. Add the `menu-active` class to the element of the active item, `menu-focus` to make it look focused, and `menu-disabled` to its `<li>` to make it look disabled. A `<details>` element in an item makes a collapsible submenu.

```twig
<twig:Menu
    size="xs | sm | md | lg | xl"
    direction="default | vertical | horizontal"
    paged="false | true"
>
    <twig:Menu:Title as="li | h2">Title</twig:Menu:Title>
    <li><a href="#">Item</a></li>
    <li><a href="#" class="menu-active">Active item</a></li>
    <li>
        <twig:Menu:DropdownToggle open="false | true">Parent</twig:Menu:DropdownToggle>
        <twig:Menu:Dropdown open="false | true">
            <li><a href="#">Submenu</a></li>
        </twig:Menu:Dropdown>
    </li>
</twig:Menu>
```

## Examples

### Responsive

Vertical on small screens, horizontal on large screens.

```twig {"preview":true}
<twig:Menu direction="vertical" class="rounded-box bg-base-200 lg:menu-horizontal">
    <li><button>Item 1</button></li>
    <li><button>Item 2</button></li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### Paged Menu With Nested Submenus

With `paged`, the menu shows one level at a time and the open `<summary>` becomes a back button.

```twig {"preview":true}
<twig:Menu paged direction="vertical" class="w-56 rounded-box bg-base-200 lg:w-auto">
    <li><button>Home</button></li>
    <li><button>About</button></li>
    <li>
        <details>
            <summary>Products</summary>
            <ul>
                <li><button>All products</button></li>
                <li><button>Electronics</button></li>
                <li><button>Clothing</button></li>
            </ul>
        </details>
    </li>
</twig:Menu>
```

### Icon Only

```twig {"preview":true}
<twig:Menu class="rounded-box bg-base-200">
    <li>
        <button>
            <svg aria-label="Home" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </button>
    </li>
    <li>
        <button>
            <svg aria-label="Details" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </button>
    </li>
    <li>
        <button>
            <svg aria-label="Stats" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </button>
    </li>
</twig:Menu>
```

### Icon Only Horizontal

```twig {"preview":true}
<twig:Menu direction="horizontal" class="rounded-box bg-base-200">
    <li>
        <button>
            <svg aria-label="Home" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </button>
    </li>
    <li>
        <button>
            <svg aria-label="Details" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </button>
    </li>
    <li>
        <button>
            <svg aria-label="Stats" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </button>
    </li>
</twig:Menu>
```

### Icon Only With Tooltip

```twig {"preview":true}
<twig:Menu class="rounded-box bg-base-200">
    <li>
        <button class="tooltip tooltip-right" data-tip="Home">
            <svg aria-label="Home" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </button>
    </li>
    <li>
        <button class="tooltip tooltip-right" data-tip="Details">
            <svg aria-label="Details" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </button>
    </li>
    <li>
        <button class="tooltip tooltip-right" data-tip="Stats">
            <svg aria-label="Stats" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </button>
    </li>
</twig:Menu>
```

### Icon Only Horizontal With Tooltip

```twig {"preview":true}
<twig:Menu direction="horizontal" class="mt-6 rounded-box bg-base-200">
    <li>
        <button class="tooltip" data-tip="Home">
            <svg aria-label="Home" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </button>
    </li>
    <li>
        <button class="tooltip" data-tip="Details">
            <svg aria-label="Details" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </button>
    </li>
    <li>
        <button class="tooltip" data-tip="Stats">
            <svg aria-label="Stats" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
        </button>
    </li>
</twig:Menu>
```

### Sizes

```twig {"preview":true}
<div class="flex flex-col items-center gap-4">
    <twig:Menu size="xs" class="w-56 rounded-box bg-base-200">
        <li><button>Xsmall 1</button></li>
        <li><button>Xsmall 2</button></li>
    </twig:Menu>
    <twig:Menu size="sm" class="w-56 rounded-box bg-base-200">
        <li><button>Small 1</button></li>
        <li><button>Small 2</button></li>
    </twig:Menu>
    <twig:Menu class="w-56 rounded-box bg-base-200">
        <li><button>Medium 1</button></li>
        <li><button>Medium 2</button></li>
    </twig:Menu>
    <twig:Menu size="lg" class="w-56 rounded-box bg-base-200">
        <li><button>Large 1</button></li>
        <li><button>Large 2</button></li>
    </twig:Menu>
    <twig:Menu size="xl" class="w-56 rounded-box bg-base-200">
        <li><button>Xlarge 1</button></li>
        <li><button>Xlarge 2</button></li>
    </twig:Menu>
</div>
```

### Disabled Items

```twig {"preview":true}
<twig:Menu class="w-56 rounded-box bg-base-200">
    <li><button>Enabled item</button></li>
    <li class="menu-disabled"><button disabled>disabled item</button></li>
    <li class="menu-disabled"><a role="link" aria-disabled="true">disabled item</a></li>
</twig:Menu>
```

### With Icons

```twig {"preview":true}
<twig:Menu class="w-56 rounded-box bg-base-200">
    <li>
        <button>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Item 2
        </button>
    </li>
    <li>
        <button>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Item 1
        </button>
    </li>
    <li>
        <button>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            Item 3
        </button>
    </li>
</twig:Menu>
```

### With Icons And Badge

Vertical on small screens, horizontal on large screens.

```twig {"preview":true}
<twig:Menu class="rounded-box bg-base-200 lg:menu-horizontal">
    <li>
        <button>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            Inbox
            <twig:Badge size="xs">99+</twig:Badge>
        </button>
    </li>
    <li>
        <button>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Updates
            <twig:Badge size="xs" color="warning">NEW</twig:Badge>
        </button>
    </li>
    <li>
        <button>
            Stats
            <twig:Badge size="xs" color="info"></twig:Badge>
        </button>
    </li>
</twig:Menu>
```

### Without Padding And Border Radius

```twig {"preview":true,"collapseClass":true}
<twig:Menu class="w-56 bg-base-200 p-0 [&_li>*]:rounded-none">
    <li><button>Item 1</button></li>
    <li><button>Item 2</button></li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### With Title

```twig {"preview":true}
<twig:Menu class="w-56 rounded-box bg-base-200">
    <twig:Menu:Title>Title</twig:Menu:Title>
    <li><button>Item 1</button></li>
    <li><button>Item 2</button></li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### Title As A Parent

```twig {"preview":true}
<twig:Menu class="w-56 rounded-box bg-base-200">
    <li>
        <twig:Menu:Title as="h2">Title</twig:Menu:Title>
        <ul>
            <li><button>Item 1</button></li>
            <li><button>Item 2</button></li>
            <li><button>Item 3</button></li>
        </ul>
    </li>
</twig:Menu>
```

### Submenu

```twig {"preview":true}
<twig:Menu class="w-56 rounded-box bg-base-200">
    <li><button>Item 1</button></li>
    <li>
        <button>Parent</button>
        <ul>
            <li><button>Submenu 1</button></li>
            <li><button>Submenu 2</button></li>
            <li>
                <button>Parent</button>
                <ul>
                    <li><button>Submenu 1</button></li>
                    <li><button>Submenu 2</button></li>
                </ul>
            </li>
        </ul>
    </li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### Collapsible Submenu

A `<details>` element opens and closes the submenu, without JavaScript.

```twig {"preview":true}
<twig:Menu class="w-56 rounded-box bg-base-200">
    <li><button>Item 1</button></li>
    <li>
        <details open>
            <summary>Parent</summary>
            <ul>
                <li><button>Submenu 1</button></li>
                <li><button>Submenu 2</button></li>
                <li>
                    <details open>
                        <summary>Parent</summary>
                        <ul>
                            <li><button>Submenu 1</button></li>
                            <li><button>Submenu 2</button></li>
                        </ul>
                    </details>
                </li>
            </ul>
        </details>
    </li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### Collapsible Submenu With Class Names

`Menu:DropdownToggle` and `Menu:Dropdown` show the submenu with the `menu-dropdown-show` class instead of a `<details>` element: a click on the toggle opens or closes it. Set `open` on both to render the submenu open.

```twig {"preview":true}
<div class="flex flex-wrap items-start justify-center gap-4">
    <twig:Menu class="w-56 rounded-box bg-base-200">
        <li><button>Item 1</button></li>
        <li>
            <twig:Menu:DropdownToggle>Parent</twig:Menu:DropdownToggle>
            <twig:Menu:Dropdown>
                <li><button>Submenu 1</button></li>
                <li><button>Submenu 2</button></li>
            </twig:Menu:Dropdown>
        </li>
    </twig:Menu>
    <twig:Menu class="w-56 rounded-box bg-base-200">
        <li><button>Item 1</button></li>
        <li>
            <twig:Menu:DropdownToggle open>Parent</twig:Menu:DropdownToggle>
            <twig:Menu:Dropdown open>
                <li><button>Submenu 1</button></li>
                <li><button>Submenu 2</button></li>
            </twig:Menu:Dropdown>
        </li>
    </twig:Menu>
</div>
```

### File Tree

```twig {"preview":true}
<twig:Menu size="xs" class="w-full max-w-xs rounded-box bg-base-200">
    <li>
        <button>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
            resume.pdf
        </button>
    </li>
    <li>
        <details open>
            <summary>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                </svg>
                My Files
            </summary>
            <ul>
                <li>
                    <button>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        Project-final.psd
                    </button>
                </li>
                <li>
                    <button>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        Project-final-2.psd
                    </button>
                </li>
                <li>
                    <details open>
                        <summary>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                            </svg>
                            Images
                        </summary>
                        <ul>
                            <li>
                                <button>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                    Screenshot1.png
                                </button>
                            </li>
                            <li>
                                <button>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                    Screenshot2.png
                                </button>
                            </li>
                            <li>
                                <details open>
                                    <summary>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                        </svg>
                                        Others
                                    </summary>
                                    <ul>
                                        <li>
                                            <button>
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                                </svg>
                                                Screenshot3.png
                                            </button>
                                        </li>
                                    </ul>
                                </details>
                            </li>
                        </ul>
                    </details>
                </li>
            </ul>
        </details>
    </li>
    <li>
        <button>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
            reports-final-2.pdf
        </button>
    </li>
</twig:Menu>
```

### Active Item

```twig {"preview":true}
<twig:Menu class="w-56 bg-base-200">
    <li><button>Item 1</button></li>
    <li><button class="menu-active">Item 2</button></li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### Horizontal

```twig {"preview":true}
<twig:Menu direction="horizontal" class="bg-base-200">
    <li><button>Item 1</button></li>
    <li><button>Item 2</button></li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### Horizontal Submenu

```twig {"preview":true}
<twig:Menu direction="horizontal" class="rounded-box bg-base-200">
    <li><button>Item 1</button></li>
    <li>
        <button>Parent</button>
        <ul>
            <li><button>Submenu 1</button></li>
            <li><button>Submenu 2</button></li>
        </ul>
    </li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### Mega Menu With Submenu

Vertical on small screens, horizontal on extra large screens.

```twig {"preview":true}
<twig:Menu class="rounded-box bg-base-200 lg:min-w-max xl:menu-horizontal">
    <li>
        <button>Solutions</button>
        <ul>
            <li><button>Design</button></li>
            <li><button>Development</button></li>
            <li><button>Hosting</button></li>
            <li><button>Domain register</button></li>
        </ul>
    </li>
    <li>
        <button>Enterprise</button>
        <ul>
            <li><button>CRM software</button></li>
            <li><button>Marketing management</button></li>
            <li><button>Security</button></li>
            <li><button>Consulting</button></li>
        </ul>
    </li>
    <li>
        <button>Products</button>
        <ul>
            <li><button>UI Kit</button></li>
            <li><button>WordPress themes</button></li>
            <li><button>WordPress plugins</button></li>
            <li>
                <button>Open source</button>
                <ul>
                    <li><button>Auth management system</button></li>
                    <li><button>VScode theme</button></li>
                    <li><button>Color picker app</button></li>
                </ul>
            </li>
        </ul>
    </li>
    <li>
        <button>Company</button>
        <ul>
            <li><button>About us</button></li>
            <li><button>Contact us</button></li>
            <li><button>Privacy policy</button></li>
            <li><button>Press kit</button></li>
        </ul>
    </li>
</twig:Menu>
```

### Collapsible With Submenu

Vertical on small screens, horizontal on large screens.

```twig {"preview":true}
<twig:Menu class="rounded-box bg-base-200 lg:menu-horizontal lg:mb-64">
    <li><button>Item 1</button></li>
    <li>
        <details open>
            <summary>Parent item</summary>
            <ul>
                <li><button>Submenu 1</button></li>
                <li><button>Submenu 2</button></li>
                <li>
                    <details open>
                        <summary>Parent</summary>
                        <ul>
                            <li><button>item 1</button></li>
                            <li><button>item 2</button></li>
                        </ul>
                    </details>
                </li>
            </ul>
        </details>
    </li>
    <li><button>Item 3</button></li>
</twig:Menu>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Menu class="w-56 rounded-box bg-base-200" dir="rtl">
        <twig:Menu:Title>الحساب</twig:Menu:Title>
        <li><button>الملف الشخصي</button></li>
        <li><button>الرسائل</button></li>
        <li>
            <details open>
                <summary>الإعدادات</summary>
                <ul>
                    <li><button>الخصوصية</button></li>
                    <li><button>الإشعارات</button></li>
                </ul>
            </details>
        </li>
    </twig:Menu>
    <twig:Menu class="w-56 rounded-box bg-base-200" dir="rtl">
        <twig:Menu:Title>החשבון</twig:Menu:Title>
        <li><button>הפרופיל</button></li>
        <li><button>הודעות</button></li>
        <li>
            <details open>
                <summary>הגדרות</summary>
                <ul>
                    <li><button>פרטיות</button></li>
                    <li><button>התראות</button></li>
                </ul>
            </details>
        </li>
    </twig:Menu>
</div>
```

## API Reference

::: api-reference
