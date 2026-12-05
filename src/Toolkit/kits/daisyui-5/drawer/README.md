# Drawer

Drawer is a grid layout that can show/hide a sidebar on the left or right side of the page.

```twig {"preview":true}
<div class="flex w-full" style="min-height: 320px">
    <twig:Drawer id="drawer-1">
        <twig:Drawer:Content class="flex flex-col items-center justify-center">
            <twig:Drawer:Trigger>
                <twig:Button {{ ...drawer_trigger_attrs }}>Open drawer</twig:Button>
            </twig:Drawer:Trigger>
        </twig:Drawer:Content>
        <twig:Drawer:Side>
            <twig:Drawer:Overlay />
            <ul class="menu min-h-full w-80 bg-base-200 p-4">
                <li><button>Sidebar Item 1</button></li>
                <li><button>Sidebar Item 2</button></li>
            </ul>
        </twig:Drawer:Side>
    </twig:Drawer>
</div>
```

## Installation

::: installation

## Usage

The drawer must be the parent of the page content and of the sidebar. The sidebar is hidden by default: add a responsive `drawer-open` class, such as `lg:drawer-open`, to keep it visible on large screens.

```twig
<twig:Drawer
    id="drawer"
    placement="start | end"
    open="false | true"
    forceOpen="false | true"
>
    <twig:Drawer:Content>
        <twig:Drawer:Trigger>
            <twig:Button {{ ...drawer_trigger_attrs }}>Open drawer</twig:Button>
        </twig:Drawer:Trigger>
    </twig:Drawer:Content>
    <twig:Drawer:Side>
        <twig:Drawer:Overlay />
        <ul class="menu min-h-full w-80 bg-base-200 p-4">
            <li><button>Sidebar Item 1</button></li>
        </ul>
    </twig:Drawer:Side>
</twig:Drawer>
```

The drawer keeps its state in a hidden checkbox, which the daisyUI classes read. A click on the overlay closes the sidebar, and so does the Escape key. When the sidebar covers the page, it takes the focus when it opens, and gives it back to the trigger when it closes.

## Examples

### Navbar Menu For Desktop And Drawer For Mobile

Change the screen size to show or hide the menu.

```twig {"preview":true,"collapseClass":true}
<div class="flex w-full" style="min-height: 320px">
    <twig:Drawer id="drawer-2">
        <twig:Drawer:Content class="flex flex-col">
            <div class="navbar w-full bg-base-300">
                <div class="flex-none lg:hidden">
                    <twig:Drawer:Trigger>
                        <twig:Button variant="ghost" shape="square" aria-label="open sidebar" {{ ...drawer_trigger_attrs }}>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-6 w-6 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </twig:Button>
                    </twig:Drawer:Trigger>
                </div>
                <div class="mx-2 flex-1 px-2">Navbar Title</div>
                <div class="hidden flex-none lg:block">
                    <ul class="menu menu-horizontal">
                        <li><button>Navbar Item 1</button></li>
                        <li><button>Navbar Item 2</button></li>
                    </ul>
                </div>
            </div>
            <div class="flex grow items-center justify-center">Content</div>
        </twig:Drawer:Content>
        <twig:Drawer:Side>
            <twig:Drawer:Overlay />
            <ul class="menu min-h-full w-80 bg-base-200 p-4">
                <li><button>Sidebar Item 1</button></li>
                <li><button>Sidebar Item 2</button></li>
            </ul>
        </twig:Drawer:Side>
    </twig:Drawer>
</div>
```

### Responsive

The sidebar is always visible on large screens because of the `lg:drawer-open` class, and can be toggled on small screens.

```twig {"preview":true}
<div class="flex w-full" style="min-height: 320px">
    <twig:Drawer id="drawer-3" class="lg:drawer-open">
        <twig:Drawer:Content class="flex flex-col items-center justify-center">
            <twig:Drawer:Trigger>
                <twig:Button class="lg:hidden" {{ ...drawer_trigger_attrs }}>Open drawer</twig:Button>
            </twig:Drawer:Trigger>
        </twig:Drawer:Content>
        <twig:Drawer:Side>
            <twig:Drawer:Overlay />
            <ul class="menu min-h-full w-80 bg-base-200 p-4">
                <li><button>Sidebar Item 1</button></li>
                <li><button>Sidebar Item 2</button></li>
            </ul>
        </twig:Drawer:Side>
    </twig:Drawer>
</div>
```

### Collapsible Icon-Only Sidebar

Instead of hiding the sidebar, this drawer only shows its icons when it is closed on large screens. The `is-drawer-open:` and `is-drawer-close:` variants style the sidebar from the state of the drawer, for example `is-drawer-close:hidden` or `is-drawer-open:w-64`. The items show a tooltip when the drawer is closed.

```twig {"preview":true,"collapseClass":true}
<div class="flex w-full" style="min-height: 320px">
    <twig:Drawer id="drawer-4" class="lg:drawer-open">
        <twig:Drawer:Content>
            <nav class="navbar w-full bg-base-300">
                <twig:Drawer:Trigger>
                    <twig:Button variant="ghost" shape="square" aria-label="open sidebar" {{ ...drawer_trigger_attrs }}>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4"><path d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"></path><path d="M9 4v16"></path><path d="M14 10l2 2l-2 2"></path></svg>
                    </twig:Button>
                </twig:Drawer:Trigger>
                <div class="px-4">Navbar Title</div>
            </nav>
            <div class="p-4">Page Content</div>
        </twig:Drawer:Content>
        <twig:Drawer:Side class="is-drawer-close:overflow-visible">
            <twig:Drawer:Overlay />
            <div class="flex min-h-full flex-col items-start bg-base-200 is-drawer-close:w-14 is-drawer-open:w-64">
                <ul class="menu w-full grow">
                    <li>
                        <button class="is-drawer-close:tooltip is-drawer-close:tooltip-right" data-tip="Homepage">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"></path><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                            <span class="is-drawer-close:hidden">Homepage</span>
                        </button>
                    </li>
                    <li>
                        <button class="is-drawer-close:tooltip is-drawer-close:tooltip-right" data-tip="Settings">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" fill="none" stroke="currentColor" class="my-1.5 inline-block size-4"><path d="M20 7h-9"></path><path d="M14 17H5"></path><circle cx="17" cy="17" r="3"></circle><circle cx="7" cy="7" r="3"></circle></svg>
                            <span class="is-drawer-close:hidden">Settings</span>
                        </button>
                    </li>
                </ul>
            </div>
        </twig:Drawer:Side>
    </twig:Drawer>
</div>
```

### Opens From The Right

```twig {"preview":true}
<div class="flex w-full" style="min-height: 320px">
    <twig:Drawer id="drawer-5" placement="end">
        <twig:Drawer:Content class="flex flex-col items-center justify-center">
            <twig:Drawer:Trigger>
                <twig:Button color="primary" {{ ...drawer_trigger_attrs }}>Open drawer</twig:Button>
            </twig:Drawer:Trigger>
        </twig:Drawer:Content>
        <twig:Drawer:Side>
            <twig:Drawer:Overlay />
            <ul class="menu min-h-full w-80 bg-base-200 p-4">
                <li><button>Sidebar Item 1</button></li>
                <li><button>Sidebar Item 2</button></li>
            </ul>
        </twig:Drawer:Side>
    </twig:Drawer>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <div class="flex" style="min-height: 144px">
        <twig:Drawer id="drawer-ar" dir="rtl">
            <twig:Drawer:Content class="flex flex-col items-center justify-center">
                <twig:Drawer:Trigger>
                    <twig:Button {{ ...drawer_trigger_attrs }}>فتح القائمة</twig:Button>
                </twig:Drawer:Trigger>
            </twig:Drawer:Content>
            <twig:Drawer:Side>
                <twig:Drawer:Overlay aria-label="إغلاق القائمة" />
                <ul class="menu min-h-full w-80 bg-base-200 p-4">
                    <li><button>العنصر الأول</button></li>
                    <li><button>العنصر الثاني</button></li>
                </ul>
            </twig:Drawer:Side>
        </twig:Drawer>
    </div>
    <div class="flex" style="min-height: 144px">
        <twig:Drawer id="drawer-he" dir="rtl">
            <twig:Drawer:Content class="flex flex-col items-center justify-center">
                <twig:Drawer:Trigger>
                    <twig:Button {{ ...drawer_trigger_attrs }}>פתח תפריט</twig:Button>
                </twig:Drawer:Trigger>
            </twig:Drawer:Content>
            <twig:Drawer:Side>
                <twig:Drawer:Overlay aria-label="סגור תפריט" />
                <ul class="menu min-h-full w-80 bg-base-200 p-4">
                    <li><button>פריט ראשון</button></li>
                    <li><button>פריט שני</button></li>
                </ul>
            </twig:Drawer:Side>
        </twig:Drawer>
    </div>
</div>
```

## API Reference

::: api-reference
