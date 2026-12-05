# Status

Status is a really small icon to visually show the current status of an element, like online, offline, error, etc.

```twig {"preview":true}
<twig:Status />
```

## Installation

::: installation

## Usage

```twig
<twig:Status
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    size="xs | sm | md | lg | xl"
    aria-label="Online"
/>
```

## Examples

### Sizes

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Status size="xs" aria-label="status" />
    <twig:Status size="sm" aria-label="status" />
    <twig:Status aria-label="status" />
    <twig:Status size="lg" aria-label="status" />
    <twig:Status size="xl" aria-label="status" />
</div>
```

### Colors

```twig {"preview":true}
<div class="flex flex-col items-center gap-2">
    <div class="flex items-center gap-2">
        <twig:Status color="primary" aria-label="status" />
        <twig:Status color="secondary" aria-label="status" />
        <twig:Status color="accent" aria-label="status" />
        <twig:Status color="neutral" aria-label="status" />
    </div>
    <div class="flex items-center gap-2">
        <twig:Status color="info" aria-label="info" />
        <twig:Status color="success" aria-label="success" />
        <twig:Status color="warning" aria-label="warning" />
        <twig:Status color="error" aria-label="error" />
    </div>
</div>
```

### With Ping Animation

```twig {"preview":true}
<div class="flex items-center gap-2">
    <div class="inline-grid *:[grid-area:1/1]">
        <twig:Status color="error" class="animate-ping" />
        <twig:Status color="error" />
    </div>
    Server is down
</div>
```

### With Bounce Animation

```twig {"preview":true}
<div class="flex items-center gap-2">
    <twig:Status color="info" class="animate-bounce" />
    Unread messages
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex items-center gap-2" dir="rtl">
        <div class="inline-grid *:[grid-area:1/1]">
            <twig:Status color="error" class="animate-ping" />
            <twig:Status color="error" />
        </div>
        الخادم متوقف
    </div>
    <div class="flex items-center gap-2" dir="rtl">
        <div class="inline-grid *:[grid-area:1/1]">
            <twig:Status color="error" class="animate-ping" />
            <twig:Status color="error" />
        </div>
        השרת מושבת
    </div>
</div>
```

## API Reference

::: api-reference
