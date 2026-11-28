# Link

Link adds the missing underline style to links.

```twig {"preview":true}
<twig:Link href="#">Click me</twig:Link>
```

## Installation

::: installation

## Usage

```twig
<twig:Link
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    hover="false | true"
    as="a | button"
    href="/about"
>
    About us
</twig:Link>
```

## Examples

### In A Paragraph

```twig {"preview":true}
<p>
    Tailwind CSS resets the style of links by default.
    <br />
    Add "link" class to make it look like a
    <twig:Link href="#">normal link</twig:Link>
    again.
</p>
```

### Primary Color

```twig {"preview":true}
<twig:Link href="#" color="primary">Click me</twig:Link>
```

### Secondary Color

```twig {"preview":true}
<twig:Link href="#" color="secondary">Click me</twig:Link>
```

### Accent Color

```twig {"preview":true}
<twig:Link href="#" color="accent">Click me</twig:Link>
```

### Success Color

```twig {"preview":true}
<twig:Link href="#" color="success">Click me</twig:Link>
```

### Info Color

```twig {"preview":true}
<twig:Link href="#" color="info">Click me</twig:Link>
```

### Warning Color

```twig {"preview":true}
<twig:Link href="#" color="warning">Click me</twig:Link>
```

### Error Color

```twig {"preview":true}
<twig:Link href="#" color="error">Click me</twig:Link>
```

### Show Underline Only On Hover

```twig {"preview":true}
<twig:Link href="#" hover>Click me</twig:Link>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <p dir="rtl">
        اقرأ
        <twig:Link href="#" color="primary">شروط الاستخدام</twig:Link>
        قبل المتابعة.
    </p>
    <p dir="rtl">
        קראו את
        <twig:Link href="#" color="primary">תנאי השימוש</twig:Link>
        לפני שתמשיכו.
    </p>
</div>
```

## API Reference

::: api-reference
