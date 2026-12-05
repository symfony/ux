# Indicator

Indicators are used to place an element on the corner of another element.

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item class="status status-success" aria-label="status" />
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

## Installation

::: installation

## Usage

```twig
<twig:Indicator as="div | a">
    <twig:Indicator:Item
        horizontal="start | center | end"
        vertical="top | middle | bottom"
    >
        <twig:Badge color="primary">New</twig:Badge>
    </twig:Indicator:Item>
    <twig:Button>Inbox</twig:Button>
</twig:Indicator>
```

## Examples

### Badge As Indicator

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item>
        <twig:Badge color="primary">New</twig:Badge>
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### For Button

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item>
        <twig:Badge color="secondary">12</twig:Badge>
    </twig:Indicator:Item>
    <twig:Button>inbox</twig:Button>
</twig:Indicator>
```

### For Tab

```twig {"preview":true}
<div class="tabs tabs-lift">
    <a class="tab">Messages</a>
    <twig:Indicator as="a" class="tab tab-active">
        Notifications
        <twig:Indicator:Item>
            <twig:Badge>8</twig:Badge>
        </twig:Indicator:Item>
    </twig:Indicator>
    <a class="tab">Requests</a>
</div>
```

### For Avatar

```twig {"preview":true}
<twig:Indicator class="avatar">
    <twig:Indicator:Item>
        <twig:Badge color="secondary">Justice</twig:Badge>
    </twig:Indicator:Item>
    <div class="h-20 w-20 rounded-lg">
        <img alt="Tailwind CSS examples" src="https://img.daisyui.com/images/profile/demo/batperson@192.webp" />
    </div>
</twig:Indicator>
```

### For An Input

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item>
        <twig:Badge>Required</twig:Badge>
    </twig:Indicator:Item>
    <input type="text" placeholder="Your email address" class="input" aria-label="Your email address" />
</twig:Indicator>
```

### A Button As An Indicator For A Card

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item vertical="bottom">
        <twig:Button color="primary">Apply</twig:Button>
    </twig:Indicator:Item>
    <div class="card border border-base-300 shadow-sm">
        <div class="card-body">
            <h2 class="card-title">Job Title</h2>
            <p>Rerum reiciendis beatae tenetur excepturi</p>
        </div>
    </div>
</twig:Indicator>
```

### In Center Of An Image

```twig {"preview":true}
<twig:Indicator class="max-w-xs">
    <twig:Indicator:Item horizontal="center" vertical="middle">
        Only available for Pro users
    </twig:Indicator:Item>
    <img alt="Tailwind CSS examples" src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp" />
</twig:Indicator>
```

### Top Start

The item is at the top by default.

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item horizontal="start">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Top Center

The item is at the top by default.

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item horizontal="center">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Top End

The item is at the top and at the end by default.

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item>
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Middle Start

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item horizontal="start" vertical="middle">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Middle Center

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item horizontal="center" vertical="middle">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Middle End

The item is at the end by default.

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item vertical="middle">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Bottom Start

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item horizontal="start" vertical="bottom">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Bottom Center

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item horizontal="center" vertical="bottom">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Bottom End

The item is at the end by default.

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item vertical="bottom">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### Multiple Indicators

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item horizontal="start" vertical="top">
        <twig:Badge>↖︎</twig:Badge>
    </twig:Indicator:Item>
    <twig:Indicator:Item horizontal="center" vertical="top">
        <twig:Badge>↑</twig:Badge>
    </twig:Indicator:Item>
    <twig:Indicator:Item horizontal="end" vertical="top">
        <twig:Badge>↗︎</twig:Badge>
    </twig:Indicator:Item>
    <twig:Indicator:Item horizontal="start" vertical="middle">
        <twig:Badge>←</twig:Badge>
    </twig:Indicator:Item>
    <twig:Indicator:Item horizontal="center" vertical="middle">
        <twig:Badge>●</twig:Badge>
    </twig:Indicator:Item>
    <twig:Indicator:Item horizontal="end" vertical="middle">
        <twig:Badge>→</twig:Badge>
    </twig:Indicator:Item>
    <twig:Indicator:Item horizontal="start" vertical="bottom">
        <twig:Badge>↙︎</twig:Badge>
    </twig:Indicator:Item>
    <twig:Indicator:Item horizontal="center" vertical="bottom">
        <twig:Badge>↓</twig:Badge>
    </twig:Indicator:Item>
    <twig:Indicator:Item horizontal="end" vertical="bottom">
        <twig:Badge>↘︎</twig:Badge>
    </twig:Indicator:Item>
    <div class="grid h-32 w-60 place-items-center bg-base-300">Box</div>
</twig:Indicator>
```

### Responsive

The item changes position based on the screen size.

```twig {"preview":true}
<twig:Indicator>
    <twig:Indicator:Item horizontal="start" class="sm:indicator-middle md:indicator-bottom lg:indicator-center xl:indicator-end">
        <twig:Badge color="secondary" />
    </twig:Indicator:Item>
    <div class="grid h-32 w-32 place-items-center bg-base-300">content</div>
</twig:Indicator>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Indicator dir="rtl">
        <twig:Indicator:Item>
            <twig:Badge color="secondary">١٢</twig:Badge>
        </twig:Indicator:Item>
        <twig:Button>صندوق الوارد</twig:Button>
    </twig:Indicator>
    <twig:Indicator dir="rtl">
        <twig:Indicator:Item>
            <twig:Badge color="secondary">חדש</twig:Badge>
        </twig:Indicator:Item>
        <twig:Button>תיבת הדואר</twig:Button>
    </twig:Indicator>
</div>
```

## API Reference

::: api-reference
