# Join

Join is a container for grouping multiple items, it can be used to group buttons, inputs, etc. Join applies border radius to the first and last item. Join can be used to create a horizontal or vertical list of items.

```twig {"preview":true}
<twig:Join>
    <twig:Button class="join-item">Button</twig:Button>
    <twig:Button class="join-item">Button</twig:Button>
    <twig:Button class="join-item">Button</twig:Button>
</twig:Join>
```

## Installation

::: installation

## Usage

Give each item of the group the `join-item` class.

```twig
<twig:Join direction="default | horizontal | vertical">
    <twig:Button class="join-item">Previous</twig:Button>
    <twig:Button class="join-item">Next</twig:Button>
</twig:Join>
```

## Examples

### Group Items Vertically

```twig {"preview":true}
<twig:Join direction="vertical">
    <twig:Button class="join-item">Button</twig:Button>
    <twig:Button class="join-item">Button</twig:Button>
    <twig:Button class="join-item">Button</twig:Button>
</twig:Join>
```

### Responsive

The items are vertical on small screens and horizontal from the `lg` breakpoint.

```twig {"preview":true}
<twig:Join direction="vertical" class="lg:join-horizontal">
    <twig:Button class="join-item">Button</twig:Button>
    <twig:Button class="join-item">Button</twig:Button>
    <twig:Button class="join-item">Button</twig:Button>
</twig:Join>
```

### With Extra Elements In The Group

Even if `join-item` is not a direct child of the group, it still gets the style.

```twig {"preview":true}
<twig:Join>
    <div>
        <div>
            <input class="input join-item" placeholder="Search" aria-label="Search" />
        </div>
    </div>
    <select class="select join-item" aria-label="Filter">
        <option disabled selected>Filter</option>
        <option>Sci-fi</option>
        <option>Drama</option>
        <option>Action</option>
    </select>
    <div class="indicator">
        <twig:Badge color="secondary" class="indicator-item">new</twig:Badge>
        <twig:Button class="join-item">Search</twig:Button>
    </div>
</twig:Join>
```

### Custom Border Radius

```twig {"preview":true}
<twig:Join>
    <input class="input join-item" placeholder="Email" aria-label="Email" />
    <twig:Button class="join-item rounded-r-full">Subscribe</twig:Button>
</twig:Join>
```

### Join Radio Inputs With Button Style

```twig {"preview":true}
<twig:Join>
    <input class="join-item btn" type="radio" name="join-options" aria-label="Radio 1" />
    <input class="join-item btn" type="radio" name="join-options" aria-label="Radio 2" />
    <input class="join-item btn" type="radio" name="join-options" aria-label="Radio 3" />
</twig:Join>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Join dir="rtl">
        <input class="input join-item" placeholder="البريد الإلكتروني" aria-label="البريد الإلكتروني" />
        <twig:Button class="join-item rounded-e-full">اشترك</twig:Button>
    </twig:Join>
    <twig:Join dir="rtl">
        <input class="input join-item" placeholder="אימייל" aria-label="אימייל" />
        <twig:Button class="join-item rounded-e-full">הרשמה</twig:Button>
    </twig:Join>
</div>
```

## API Reference

::: api-reference
