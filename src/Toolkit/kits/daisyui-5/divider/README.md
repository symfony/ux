# Divider

Divider will be used to separate content vertically or horizontally.

```twig {"preview":true}
<div class="flex w-96 flex-col">
    <div class="card grid h-20 place-items-center rounded-box bg-base-300">content</div>
    <twig:Divider>OR</twig:Divider>
    <div class="card grid h-20 place-items-center rounded-box bg-base-300">content</div>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Divider
    color="default | neutral | primary | secondary | accent | info | success | warning | error"
    direction="default | vertical | horizontal"
    placement="default | start | end"
>
    OR
</twig:Divider>
```

## Examples

### Horizontal

```twig {"preview":true}
<div class="flex w-96">
    <div class="card grid h-20 grow place-items-center rounded-box bg-base-300">content</div>
    <twig:Divider direction="horizontal">OR</twig:Divider>
    <div class="card grid h-20 grow place-items-center rounded-box bg-base-300">content</div>
</div>
```

### With No Text

```twig {"preview":true}
<div class="flex w-96 flex-col">
    <div class="card grid h-20 place-items-center rounded-box bg-base-300">content</div>
    <twig:Divider />
    <div class="card grid h-20 place-items-center rounded-box bg-base-300">content</div>
</div>
```

### Responsive

The divider is horizontal from the `lg` breakpoint.

```twig {"preview":true}
<div class="flex w-96 flex-col lg:flex-row">
    <div class="card grid h-32 grow place-items-center rounded-box bg-base-300">content</div>
    <twig:Divider class="lg:divider-horizontal">OR</twig:Divider>
    <div class="card grid h-32 grow place-items-center rounded-box bg-base-300">content</div>
</div>
```

### Colors

```twig {"preview":true}
<div class="flex w-96 flex-col">
    <twig:Divider>Default</twig:Divider>
    <twig:Divider color="neutral">Neutral</twig:Divider>
    <twig:Divider color="primary">Primary</twig:Divider>
    <twig:Divider color="secondary">Secondary</twig:Divider>
    <twig:Divider color="accent">Accent</twig:Divider>
    <twig:Divider color="success">Success</twig:Divider>
    <twig:Divider color="warning">Warning</twig:Divider>
    <twig:Divider color="info">Info</twig:Divider>
    <twig:Divider color="error">Error</twig:Divider>
</div>
```

### Different Positions

```twig {"preview":true}
<div class="flex w-96 flex-col">
    <twig:Divider placement="start">Start</twig:Divider>
    <twig:Divider>Default</twig:Divider>
    <twig:Divider placement="end">End</twig:Divider>
</div>
```

### Different Positions Horizontal

```twig {"preview":true}
<div class="flex h-52 w-96 justify-center">
    <twig:Divider direction="horizontal" placement="start">Start</twig:Divider>
    <twig:Divider direction="horizontal">Default</twig:Divider>
    <twig:Divider direction="horizontal" placement="end">End</twig:Divider>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex w-96 flex-col" dir="rtl">
        <twig:Divider placement="start">البداية</twig:Divider>
        <twig:Divider>أو</twig:Divider>
        <twig:Divider placement="end">النهاية</twig:Divider>
    </div>
    <div class="flex w-96 flex-col" dir="rtl">
        <twig:Divider placement="start">התחלה</twig:Divider>
        <twig:Divider>או</twig:Divider>
        <twig:Divider placement="end">סוף</twig:Divider>
    </div>
</div>
```

## API Reference

::: api-reference
