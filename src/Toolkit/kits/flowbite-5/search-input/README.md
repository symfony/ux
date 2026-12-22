# Search Input

The search input component can be used to let your users search through your website using string queries and it comes in multiple styles, variants, and sizes built with the utility classes from Tailwind CSS.

```twig {"preview":true}
<form class="max-w-md mx-auto">
    <twig:Label for="search" class="sr-only">Search</twig:Label>
    <twig:SearchInput id="search" placeholder="Search" class="p-3 ps-9" required>
        <twig:block name="trailing">
            <twig:Button type="button" size="xs" class="absolute end-1.5 bottom-1.5 rounded">Search</twig:Button>
        </twig:block>
    </twig:SearchInput>
</form>
```

## Installation

::: installation

## Usage

```twig
<twig:SearchInput id="string" placeholder="Search" {{ ...attributes }}>
    <twig:block name="trailing">
        <twig:Button type="button">Search</twig:Button>
    </twig:block>
</twig:SearchInput>
```

## Examples

### Search with Dropdown

Use this search component with a dropdown to let your users select a category in which they would like the search query to be targeted in.

```twig {"preview":true}
<div style="min-height: 290px">
    <form class="max-w-2xl mx-auto">
        <div class="flex shadow-xs rounded-base -space-x-px">
            <twig:Label for="search-dropdown" class="sr-only">Search</twig:Label>
            <twig:Dropdown id="search-categories" class="contents">
                <twig:Dropdown:Trigger>
                    <twig:Button {{ ...dropdown_trigger_attrs }} variant="secondary" class="shrink-0 focus:z-10 rounded-s-base rounded-e-none shadow-none">
                        <twig:ux:icon name="flowbite:grid-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                        All categories
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </twig:Button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="z-20 w-44">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#">Shopping</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">Images</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">News</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">Finance</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <twig:Input type="search" id="search-dropdown" placeholder="Search for products" class="min-w-0 focus:z-10 px-3 py-2.5 rounded-none shadow-none" required />
            <twig:Button type="button" class="rounded-s-none rounded-e-base">
                <twig:ux:icon name="flowbite:search-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                Search
            </twig:Button>
        </div>
    </form>
</div>
```

### Simple Search Input

Use the simplest form of a search input component with an icon and a search button next to the text field.

```twig {"preview":true}
<form class="flex items-center max-w-sm mx-auto space-x-2">
    <twig:Label for="simple-search" class="sr-only">Search</twig:Label>
    <twig:SearchInput id="simple-search" type="text" placeholder="Search branch name..." required />
    <twig:Button type="submit" size="icon" class="shrink-0">
        <twig:ux:icon name="flowbite:search-outline" class="w-5 h-5" aria-hidden="true" />
        <span class="sr-only">Icon description</span>
    </twig:Button>
</form>
```

### Location Search

Use this example where you can select a country in which you want to search for an address or city.

```twig {"preview":true}
<div style="min-height: 290px">
    <form class="max-w-lg mx-auto">
        <div class="flex shadow-xs rounded-base -space-x-px">
            <twig:Label for="search-dropdown-location" class="sr-only">Choose city</twig:Label>
            <twig:Dropdown id="search-countries" class="contents">
                <twig:Dropdown:Trigger>
                    <twig:Button {{ ...dropdown_trigger_attrs }} variant="secondary" class="shrink-0 focus:z-10 rounded-s-base rounded-e-none shadow-none">
                        <twig:ux:icon name="flowbite:map-pin-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                        USA
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </twig:Button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="z-20 w-44">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#">
                            <twig:ux:icon name="flowbite:map-pin-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                            Australia
                        </twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">
                            <twig:ux:icon name="flowbite:map-pin-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                            United Kingdom
                        </twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">
                            <twig:ux:icon name="flowbite:map-pin-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                            France
                        </twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">
                            <twig:ux:icon name="flowbite:map-pin-alt-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                            Canada
                        </twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <twig:Input type="search" id="search-dropdown-location" placeholder="Search for city or address" class="min-w-0 focus:z-10 px-3 py-2.5 rounded-none shadow-none" required />
            <twig:Button type="submit" class="rounded-s-none rounded-e-base">
                <twig:ux:icon name="flowbite:search-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                Search
            </twig:Button>
        </div>
    </form>
</div>
```

### Voice Search

Get started with this example if you would like to enable voice search for your website and users.

```twig {"preview":true}
<form class="flex items-center max-w-lg mx-auto space-x-2">
    <twig:Label for="voice-search" class="sr-only">Search</twig:Label>
    <twig:SearchInput id="voice-search" type="text" placeholder="Search Mockups, Logos, Templates..." class="pe-3" required>
        <twig:block name="trailing">
            <button type="button" class="absolute inset-y-0 end-0 flex items-center pe-3">
                <twig:ux:icon name="flowbite:microphone-outline" class="w-4 h-4 text-body hover:text-heading" aria-hidden="true" />
                <span class="sr-only">Voice search</span>
            </button>
        </twig:block>
    </twig:SearchInput>
    <twig:Button type="submit">
        <twig:ux:icon name="flowbite:search-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
        Search
    </twig:Button>
</form>
```

### Advanced Search Input

Use this example to show multiple dropdown selection elements next to the search field.

```twig {"preview":true}
<div style="min-height: 290px">
    <form class="max-w-2xl mx-auto">
        <div class="flex shadow-xs rounded-base -space-x-px">
            <twig:Label for="search-dropdown-advanced" class="sr-only">Search</twig:Label>
            <twig:Dropdown id="search-protocols" class="contents">
                <twig:Dropdown:Trigger>
                    <twig:Button {{ ...dropdown_trigger_attrs }} variant="secondary" class="shrink-0 focus:z-10 rounded-s-base rounded-e-none shadow-none">
                        http + https
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </twig:Button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="z-20 w-36">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#">http</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">https</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">http + https</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <twig:Input type="search" id="search-dropdown-advanced" placeholder="Search for domain or URL" class="min-w-0 focus:z-10 px-3 py-2.5 rounded-none shadow-none" required />
            <twig:Dropdown id="search-domains" class="contents">
                <twig:Dropdown:Trigger>
                    <twig:Button {{ ...dropdown_trigger_attrs }} variant="secondary" class="shrink-0 focus:z-10 rounded-none shadow-none">
                        Subdomain
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </twig:Button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="z-20 w-44">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#">Subdomain</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">Domain</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">Top-Level Domain</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">Root Domain</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <twig:Button type="submit" class="rounded-s-none rounded-e-base">
                <twig:ux:icon name="flowbite:search-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                Search
            </twig:Button>
        </div>
    </form>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="max-w-md mx-auto space-y-6">
    <form dir="rtl">
        <twig:Label for="search-ar" class="sr-only">بحث</twig:Label>
        <twig:SearchInput id="search-ar" placeholder="بحث" class="p-3 ps-9" required>
            <twig:block name="trailing">
                <twig:Button type="button" size="xs" class="absolute end-1.5 bottom-1.5 rounded">بحث</twig:Button>
            </twig:block>
        </twig:SearchInput>
    </form>

    <form dir="rtl">
        <twig:Label for="search-he" class="sr-only">חיפוש</twig:Label>
        <twig:SearchInput id="search-he" placeholder="חיפוש" class="p-3 ps-9" required>
            <twig:block name="trailing">
                <twig:Button type="button" size="xs" class="absolute end-1.5 bottom-1.5 rounded">חיפוש</twig:Button>
            </twig:block>
        </twig:SearchInput>
    </form>
</div>
```

## API Reference

::: api-reference
