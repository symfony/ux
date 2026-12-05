# Megamenu

A megamenu is a large, horizontal menu where each item opens a popover to show a large block of navigation links. Megamenu must be used once, on top of the page. Inside each popover, you can use a daisyUI menu, or any custom content. Megamenu fits better on large screens only, and for small screens, you can hide the megamenu and show the content in a dropdown or a drawer.

```twig {"preview":true}
<div class="w-full" style="min-height: 280px">
    <twig:Button class="sm:hidden" popovertarget="my-megamenu-1">Menu</twig:Button>

    <twig:Megamenu class="w-full border border-base-300 p-2 max-sm:megamenu-vertical" id="my-megamenu-1" popover>
        <twig:Megamenu:Active />

        <button popovertarget="a1">Services</button>
        <div id="a1" popover>
            <ul class="menu">
                <li><button>Enterprise</button></li>
                <li><button>CRM software</button></li>
                <li><button>Security</button></li>
                <li><button>Consulting</button></li>
            </ul>
        </div>

        <button popovertarget="a2">AI</button>
        <div id="a2" popover>
            <ul class="menu">
                <li><button>AI infrastructure</button></li>
                <li><button>Image generation</button></li>
                <li><button>MCP servers</button></li>
            </ul>
        </div>

        <button popovertarget="a3">Cloud Solutions</button>
        <div id="a3" popover>
            <ul class="menu">
                <li><button>Cloud computing</button></li>
                <li><button>Storage solutions</button></li>
                <li><button>Database services</button></li>
                <li><button>CDN performance</button></li>
            </ul>
        </div>
    </twig:Megamenu>
</div>
```

## Installation

::: installation

## Usage

The megamenu uses the Popover API and CSS anchor positioning, so it needs no JavaScript. Each item is a `<button popovertarget="...">` followed by the `<div popover>` it opens, with the same `id` as the `popovertarget` value: every `id` must be unique in the page, and a megamenu holds up to 10 popovers. Links and buttons without a popover are items too. Keep the items as direct children of the megamenu, right after `Megamenu:Active`, the indicator that moves to the active item.

On small screens, hide the megamenu: render it with the `popover` attribute, add the `max-sm:megamenu-vertical` class to make it vertical, and open it with a button hidden on larger screens.

```twig
<twig:Button class="sm:hidden" popovertarget="megamenu">Menu</twig:Button>
<twig:Megamenu
    id="megamenu"
    size="xs | sm | md | lg | xl"
    wide="false | true"
    full="false | true"
    vertical="false | true"
    class="max-sm:megamenu-vertical"
    popover
>
    <twig:Megamenu:Active />

    <button popovertarget="megamenu-services">Services</button>
    <div id="megamenu-services" popover>
        <ul class="menu">
            <li><a href="#">Enterprise</a></li>
            <li><a href="#">Security</a></li>
        </ul>
    </div>

    <a href="#">Pricing</a>
</twig:Megamenu>
```

## Examples

### Plain Links And Buttons

Links and buttons without a popover get the same style and the moving indicator. A button can open a modal or run any action.

```twig {"preview":true}
<div class="w-full" style="min-height: 280px">
    <twig:Button class="sm:hidden" popovertarget="my-megamenu-5">Menu</twig:Button>

    <twig:Megamenu class="w-full border border-base-300 p-2 max-sm:megamenu-vertical" id="my-megamenu-5" popover>
        <twig:Megamenu:Active />

        <button popovertarget="k1">Services</button>
        <div id="k1" popover>
            <ul class="menu">
                <li><button>Enterprise</button></li>
                <li><button>CRM software</button></li>
                <li><button>Security</button></li>
                <li><button>Consulting</button></li>
            </ul>
        </div>

        <button popovertarget="k2">Cloud Solutions</button>
        <div id="k2" popover>
            <ul class="menu">
                <li><button>Cloud computing</button></li>
                <li><button>Storage solutions</button></li>
                <li><button>Database services</button></li>
                <li><button>CDN performance</button></li>
            </ul>
        </div>

        <a href="#">Documentation</a>

        <a href="#">Pricing</a>

        <button>Login</button>
    </twig:Megamenu>
</div>
```

### Wide Popovers And Horizontal Menus

With `wide`, each popover is as wide as the megamenu.

```twig {"preview":true}
<div class="w-full" style="min-height: 200px">
    <twig:Button class="sm:hidden" popovertarget="my-megamenu-2">Menu</twig:Button>
    <twig:Megamenu wide class="w-full border border-base-300 p-2 max-sm:megamenu-vertical" id="my-megamenu-2" popover>
        <twig:Megamenu:Active />

        <button popovertarget="b1">One</button>
        <div id="b1" popover>
            <ul class="menu menu-horizontal">
                <li><button>Enterprise</button></li>
                <li><button>CRM software</button></li>
                <li><button>Security</button></li>
                <li><button>Consulting</button></li>
            </ul>
        </div>

        <button popovertarget="b2">Two</button>
        <div id="b2" popover>
            <ul class="menu menu-horizontal">
                <li><button>AI infrastructure</button></li>
                <li><button>Image generation</button></li>
                <li><button>MCP servers</button></li>
            </ul>
        </div>

        <button popovertarget="b3">Three</button>
        <div id="b3" popover>
            <ul class="menu menu-horizontal">
                <li><button>Cloud computing</button></li>
                <li><button>Storage solutions</button></li>
                <li><button>Database services</button></li>
                <li><button>CDN performance</button></li>
            </ul>
        </div>
    </twig:Megamenu>
</div>
```

### Menus And Lots Of Links

```twig {"preview":true,"collapseClass":true}
<div class="w-full" style="min-height: 520px">
    <twig:Button class="sm:hidden" popovertarget="my-megamenu-3">Menu</twig:Button>
    <twig:Megamenu wide class="w-full border border-base-300 p-2 max-sm:megamenu-vertical" id="my-megamenu-3" popover>
        <twig:Megamenu:Active />

        <button popovertarget="c1">One</button>
        <div id="c1" popover>
            <div class="flex items-start max-sm:flex-col">
                <ul class="menu w-full md:menu-horizontal">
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
                        <button>Company</button>
                        <ul>
                            <li><button>About us</button></li>
                            <li><button>Contact us</button></li>
                            <li><button>Privacy policy</button></li>
                            <li><button>Press kit</button></li>
                        </ul>
                    </li>
                </ul>
                <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" class="md:max-w-sm max-md:w-auto" alt="Tailwind CSS megamenu" />
            </div>
        </div>

        <button popovertarget="c2">Two</button>
        <div id="c2" popover>
            <div class="flex items-start max-sm:flex-col">
                <ul class="menu w-full md:menu-horizontal">
                    <li>
                        <button>Enterprise</button>
                        <ul>
                            <li><button>CRM software</button></li>
                            <li><button>Marketing management</button></li>
                            <li><button>Security</button></li>
                            <li><button>Consulting</button></li>
                            <li><button>Privacy policy</button></li>
                            <li><button>Press kit</button></li>
                        </ul>
                    </li>
                    <li>
                        <button>Products</button>
                        <ul>
                            <li><button>UI Kit</button></li>
                            <li><button>WordPress themes</button></li>
                            <li><button>WordPress plugins</button></li>
                            <li><button>Color picker app</button></li>
                            <li><button>About us</button></li>
                            <li><button>Contact us</button></li>
                        </ul>
                    </li>
                </ul>
                <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" class="md:max-w-sm max-md:w-auto" alt="Tailwind CSS megamenu component" />
            </div>
        </div>

        <button popovertarget="c3">Three</button>
        <div id="c3" popover>
            <div class="flex items-start max-sm:flex-col">
                <ul class="menu w-full md:menu-horizontal">
                    <li>
                        <ul>
                            <li class="menu-title">Solutions</li>
                            <li><button>Design</button></li>
                            <li><button>Development</button></li>
                            <li><button>Hosting</button></li>
                            <li><button>Domain register</button></li>
                        </ul>
                    </li>
                    <li>
                        <ul>
                            <li class="menu-title">Products</li>
                            <li><button>UI Kit</button></li>
                            <li><button>Cloud Platform</button></li>
                            <li><button>Open source</button></li>
                            <li>
                                <ul>
                                    <li><button>Auth management system</button></li>
                                    <li><button>VScode theme</button></li>
                                    <li><button>Color picker app</button></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <ul>
                            <li class="menu-title">Enterprise</li>
                            <li><button>CRM software</button></li>
                            <li><button>Marketing management</button></li>
                            <li><button>Security</button></li>
                            <li><button>Consulting</button></li>
                        </ul>
                    </li>
                    <li>
                        <ul>
                            <li class="menu-title">Company</li>
                            <li><button>About us</button></li>
                            <li><button>Contact us</button></li>
                            <li><button>Privacy policy</button></li>
                            <li><button>Press kit</button></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </twig:Megamenu>
</div>
```

### In A Navbar

With `full`, each popover fills the entire width of the page.

```twig {"preview":true,"collapseClass":true}
<div class="w-full" style="min-height: 520px">
    <div class="navbar bg-base-100 shadow-sm">
        <div class="navbar-start">
            <twig:Button as="a" href="#" variant="ghost" class="text-xl">daisyUI</twig:Button>
        </div>
        <div class="navbar-center">
            <twig:Megamenu full class="max-sm:megamenu-vertical" id="my-megamenu-4" popover>
                <twig:Megamenu:Active />
                <button popovertarget="d1">One</button>
                <div id="d1" popover>
                    <div class="flex items-start max-sm:flex-col">
                        <ul class="menu w-full md:menu-horizontal">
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
                                <button>Company</button>
                                <ul>
                                    <li><button>About us</button></li>
                                    <li><button>Contact us</button></li>
                                    <li><button>Privacy policy</button></li>
                                    <li><button>Press kit</button></li>
                                </ul>
                            </li>
                        </ul>
                        <img src="https://img.daisyui.com/images/stock/photo-1559181567-c3190ca9959b.webp" class="md:max-w-sm max-md:hidden" alt="Tailwind CSS megamenu" />
                    </div>
                </div>
                <button popovertarget="d2">Two</button>
                <div id="d2" popover>
                    <div class="flex items-start max-sm:flex-col">
                        <ul class="menu w-full md:menu-horizontal">
                            <li>
                                <button>Enterprise</button>
                                <ul>
                                    <li><button>CRM software</button></li>
                                    <li><button>Marketing management</button></li>
                                    <li><button>Security</button></li>
                                    <li><button>Consulting</button></li>
                                    <li><button>Privacy policy</button></li>
                                    <li><button>Press kit</button></li>
                                </ul>
                            </li>
                            <li>
                                <button>Products</button>
                                <ul>
                                    <li><button>UI Kit</button></li>
                                    <li><button>WordPress themes</button></li>
                                    <li><button>WordPress plugins</button></li>
                                    <li><button>Color picker app</button></li>
                                    <li><button>About us</button></li>
                                    <li><button>Contact us</button></li>
                                </ul>
                            </li>
                        </ul>
                        <img src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" class="md:max-w-sm max-md:hidden" alt="Tailwind CSS megamenu component" />
                    </div>
                </div>
                <button popovertarget="d3">Three</button>
                <div id="d3" popover>
                    <div class="flex items-start max-sm:flex-col">
                        <ul class="menu w-full md:menu-horizontal">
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
                                <button>Products</button>
                                <ul>
                                    <li><button>UI Kit</button></li>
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
                        </ul>
                    </div>
                </div>
            </twig:Megamenu>
        </div>
        <div class="navbar-end">
            <twig:Button as="a" href="#">Login</twig:Button>
            <twig:Button class="sm:hidden" popovertarget="my-megamenu-4">Menu</twig:Button>
        </div>
    </div>
</div>
```

### Without Arrows

```twig {"preview":true}
<div class="w-full" style="min-height: 200px">
    <twig:Megamenu class="w-full border border-base-300 p-2">
        <twig:Megamenu:Active />

        <button class="after:content-none" popovertarget="e1">One</button>
        <div id="e1" popover>
            <div class="p-4">Content for the first item</div>
        </div>

        <button class="after:content-none" popovertarget="e2">Two</button>
        <div id="e2" popover>
            <div class="p-4">Content for the second item</div>
        </div>
    </twig:Megamenu>
</div>
```

### Sizes

```twig {"preview":true}
<div class="flex w-full flex-col gap-4" style="min-height: 560px">
    <twig:Megamenu size="xs" class="w-full border border-base-300 p-2">
        <twig:Megamenu:Active />

        <button popovertarget="f1">One</button>
        <div id="f1" popover>
            <div class="p-4">Content for the first item</div>
        </div>

        <button popovertarget="f2">Two</button>
        <div id="f2" popover>
            <div class="p-4">Content for the second item</div>
        </div>

        <button popovertarget="f3">Three</button>
        <div id="f3" popover>
            <div class="p-4">Content for the third item</div>
        </div>
    </twig:Megamenu>
    <twig:Megamenu size="sm" class="w-full border border-base-300 p-2">
        <twig:Megamenu:Active />

        <button popovertarget="g1">One</button>
        <div id="g1" popover>
            <div class="p-4">Content for the first item</div>
        </div>

        <button popovertarget="g2">Two</button>
        <div id="g2" popover>
            <div class="p-4">Content for the second item</div>
        </div>

        <button popovertarget="g3">Three</button>
        <div id="g3" popover>
            <div class="p-4">Content for the third item</div>
        </div>
    </twig:Megamenu>
    <twig:Megamenu class="w-full border border-base-300 p-2">
        <twig:Megamenu:Active />

        <button popovertarget="h1">One</button>
        <div id="h1" popover>
            <div class="p-4">Content for the first item</div>
        </div>

        <button popovertarget="h2">Two</button>
        <div id="h2" popover>
            <div class="p-4">Content for the second item</div>
        </div>

        <button popovertarget="h3">Three</button>
        <div id="h3" popover>
            <div class="p-4">Content for the third item</div>
        </div>
    </twig:Megamenu>
    <twig:Megamenu size="lg" class="w-full border border-base-300 p-2">
        <twig:Megamenu:Active />

        <button popovertarget="i1">One</button>
        <div id="i1" popover>
            <div class="p-4">Content for the first item</div>
        </div>

        <button popovertarget="i2">Two</button>
        <div id="i2" popover>
            <div class="p-4">Content for the second item</div>
        </div>

        <button popovertarget="i3">Three</button>
        <div id="i3" popover>
            <div class="p-4">Content for the third item</div>
        </div>
    </twig:Megamenu>
    <twig:Megamenu size="xl" class="w-full border border-base-300 p-2">
        <twig:Megamenu:Active />

        <button popovertarget="j1">One</button>
        <div id="j1" popover>
            <div class="p-4">Content for the first item</div>
        </div>

        <button popovertarget="j2">Two</button>
        <div id="j2" popover>
            <div class="p-4">Content for the second item</div>
        </div>

        <button popovertarget="j3">Three</button>
        <div id="j3" popover>
            <div class="p-4">Content for the third item</div>
        </div>
    </twig:Megamenu>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8" style="min-height: 400px">
    <div class="w-full" dir="rtl">
        <twig:Button class="sm:hidden" popovertarget="megamenu-ar">القائمة</twig:Button>
        <twig:Megamenu id="megamenu-ar" class="w-full border border-base-300 p-2 max-sm:megamenu-vertical" popover>
            <twig:Megamenu:Active />

            <button popovertarget="megamenu-ar-1">الخدمات</button>
            <div id="megamenu-ar-1" popover>
                <ul class="menu">
                    <li><button>المؤسسات</button></li>
                    <li><button>الأمن</button></li>
                    <li><button>الاستشارات</button></li>
                </ul>
            </div>

            <button popovertarget="megamenu-ar-2">السحابة</button>
            <div id="megamenu-ar-2" popover>
                <ul class="menu">
                    <li><button>التخزين</button></li>
                    <li><button>قواعد البيانات</button></li>
                </ul>
            </div>
        </twig:Megamenu>
    </div>
    <div class="w-full" dir="rtl">
        <twig:Button class="sm:hidden" popovertarget="megamenu-he">תפריט</twig:Button>
        <twig:Megamenu id="megamenu-he" class="w-full border border-base-300 p-2 max-sm:megamenu-vertical" popover>
            <twig:Megamenu:Active />

            <button popovertarget="megamenu-he-1">שירותים</button>
            <div id="megamenu-he-1" popover>
                <ul class="menu">
                    <li><button>ארגונים</button></li>
                    <li><button>אבטחה</button></li>
                    <li><button>ייעוץ</button></li>
                </ul>
            </div>

            <button popovertarget="megamenu-he-2">ענן</button>
            <div id="megamenu-he-2" popover>
                <ul class="menu">
                    <li><button>אחסון</button></li>
                    <li><button>מסדי נתונים</button></li>
                </ul>
            </div>
        </twig:Megamenu>
    </div>
</div>
```

## API Reference

::: api-reference
