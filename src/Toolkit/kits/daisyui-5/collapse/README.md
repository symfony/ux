# Collapse

Collapse is used for showing and hiding content.

```twig {"preview":true}
<twig:Collapse class="w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

## Installation

::: installation

## Usage

The collapse renders a `<details>` element: the `open` attribute opens it, and the collapses that share a `name` open one at a time.

```twig
<twig:Collapse icon="default | arrow | plus" open>
    <twig:Collapse:Title>How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content>Click the "Sign Up" button and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

## Examples

### Toggle On Click

The collapse stays open until its title is clicked again. daisyUI builds this one with a hidden checkbox, the `<details>` element does the same on its own.

```twig {"preview":true}
<twig:Collapse class="w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### Close On Click Outside

An alternative where you can also click outside to close it: the title holds an overlay that covers the page while the collapse is open.

```twig {"preview":true}
<twig:Collapse class="group w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold">
        How do I create an account?
        <span class="fixed inset-0 hidden group-open:block"></span>
    </twig:Collapse:Title>
    <twig:Collapse:Content class="relative z-1 text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### Using Details And Summary

The collapse renders a `<details>` and a `<summary>`, so the browser search finds the text of a closed collapse.

```twig {"preview":true}
<twig:Collapse class="w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### Without Border And Background Color

```twig {"preview":true}
<twig:Collapse class="w-96">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### With Arrow Icon

```twig {"preview":true}
<twig:Collapse icon="arrow" class="w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### With Plus Minus Icon

```twig {"preview":true}
<twig:Collapse icon="plus" class="w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### Moving Collapse Icon To The Start

We can move the icon using utility classes like `after:start-5 after:end-auto` and we can customize the padding like `pe-4 ps-12`.

```twig {"preview":true}
<twig:Collapse icon="arrow" class="w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold after:start-5 after:end-auto pe-4 ps-12">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### Force Open

The `open` attribute renders the collapse open.

```twig {"preview":true}
<twig:Collapse open class="w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### Force Close

The `collapse-open` and `collapse-close` classes of daisyUI have no effect on a `<details>` element. Add or remove its `open` attribute instead: without it, the collapse renders closed.

```twig {"preview":true}
<twig:Collapse class="w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### Custom Colors When Open

Use the Tailwind CSS `open` variant to apply a style when the collapse is open.

```twig {"preview":true,"collapseClass":true}
<twig:Collapse class="w-96 bg-primary text-primary-content open:bg-secondary open:text-secondary-content">
    <twig:Collapse:Title class="font-semibold">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### Custom Colors For Title And Content

Use the Tailwind CSS `group` and `group-open` utilities to style the title and the content when the collapse is open.

```twig {"preview":true,"collapseClass":true}
<twig:Collapse class="group w-96 border border-base-300 bg-base-100">
    <twig:Collapse:Title class="bg-primary text-primary-content group-open:bg-secondary group-open:text-secondary-content">How do I create an account?</twig:Collapse:Title>
    <twig:Collapse:Content class="bg-primary text-primary-content group-open:bg-secondary group-open:text-secondary-content">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Collapse:Content>
</twig:Collapse>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Collapse icon="arrow" open class="w-96 border border-base-300 bg-base-100" dir="rtl">
        <twig:Collapse:Title class="font-semibold">كيف أنشئ حسابًا؟</twig:Collapse:Title>
        <twig:Collapse:Content class="text-sm">انقر على زر «التسجيل» في الزاوية العلوية وتابع خطوات التسجيل.</twig:Collapse:Content>
    </twig:Collapse>
    <twig:Collapse icon="arrow" open class="w-96 border border-base-300 bg-base-100" dir="rtl">
        <twig:Collapse:Title class="font-semibold">איך יוצרים חשבון?</twig:Collapse:Title>
        <twig:Collapse:Content class="text-sm">לחצו על הכפתור «הרשמה» בפינה העליונה ופעלו לפי שלבי ההרשמה.</twig:Collapse:Content>
    </twig:Collapse>
</div>
```

## API Reference

::: api-reference
