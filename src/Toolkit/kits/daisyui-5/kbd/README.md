# Kbd

Kbd is used to display keyboard shortcuts.

```twig {"preview":true}
<twig:Kbd>K</twig:Kbd>
```

## Installation

::: installation

## Usage

```twig
<twig:Kbd size="xs | sm | md | lg | xl">K</twig:Kbd>
```

## Examples

### Sizes

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Kbd size="xs">Xsmall</twig:Kbd>
    <twig:Kbd size="sm">Small</twig:Kbd>
    <twig:Kbd>Medium</twig:Kbd>
    <twig:Kbd size="lg">Large</twig:Kbd>
    <twig:Kbd size="xl">Xlarge</twig:Kbd>
</div>
```

### In Text

```twig {"preview":true}
<p>
    Press
    <twig:Kbd size="sm">F</twig:Kbd>
    to pay respects.
</p>
```

### Key Combination

```twig {"preview":true}
<div>
    <twig:Kbd>ctrl</twig:Kbd>
    +
    <twig:Kbd>shift</twig:Kbd>
    +
    <twig:Kbd>del</twig:Kbd>
</div>
```

### Function Keys

```twig {"preview":true}
<div>
    <twig:Kbd>⌘</twig:Kbd>
    <twig:Kbd>⌥</twig:Kbd>
    <twig:Kbd>⇧</twig:Kbd>
    <twig:Kbd>⌃</twig:Kbd>
</div>
```

### A Full Keyboard

```twig {"preview":true}
<div class="overflow-x-auto">
    <div class="my-1 flex w-full justify-center gap-1">
        <twig:Kbd>q</twig:Kbd>
        <twig:Kbd>w</twig:Kbd>
        <twig:Kbd>e</twig:Kbd>
        <twig:Kbd>r</twig:Kbd>
        <twig:Kbd>t</twig:Kbd>
        <twig:Kbd>y</twig:Kbd>
        <twig:Kbd>u</twig:Kbd>
        <twig:Kbd>i</twig:Kbd>
        <twig:Kbd>o</twig:Kbd>
        <twig:Kbd>p</twig:Kbd>
    </div>
    <div class="my-1 flex w-full justify-center gap-1">
        <twig:Kbd>a</twig:Kbd>
        <twig:Kbd>s</twig:Kbd>
        <twig:Kbd>d</twig:Kbd>
        <twig:Kbd>f</twig:Kbd>
        <twig:Kbd>g</twig:Kbd>
        <twig:Kbd>h</twig:Kbd>
        <twig:Kbd>j</twig:Kbd>
        <twig:Kbd>k</twig:Kbd>
        <twig:Kbd>l</twig:Kbd>
    </div>
    <div class="my-1 flex w-full justify-center gap-1">
        <twig:Kbd>z</twig:Kbd>
        <twig:Kbd>x</twig:Kbd>
        <twig:Kbd>c</twig:Kbd>
        <twig:Kbd>v</twig:Kbd>
        <twig:Kbd>b</twig:Kbd>
        <twig:Kbd>n</twig:Kbd>
        <twig:Kbd>m</twig:Kbd>
        <twig:Kbd>/</twig:Kbd>
    </div>
</div>
```

### Arrow Keys

```twig {"preview":true}
<div>
    <div class="flex w-full justify-center">
        <twig:Kbd>▲</twig:Kbd>
    </div>
    <div class="flex w-full justify-center gap-12">
        <twig:Kbd>◀︎</twig:Kbd>
        <twig:Kbd>▶︎</twig:Kbd>
    </div>
    <div class="flex w-full justify-center">
        <twig:Kbd>▼</twig:Kbd>
    </div>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <p dir="rtl">
        اضغط على
        <twig:Kbd size="sm">ctrl</twig:Kbd>
        +
        <twig:Kbd size="sm">C</twig:Kbd>
        لنسخ النص.
    </p>
    <p dir="rtl">
        לחצו על
        <twig:Kbd size="sm">ctrl</twig:Kbd>
        +
        <twig:Kbd size="sm">C</twig:Kbd>
        כדי להעתיק את הטקסט.
    </p>
</div>
```

## API Reference

::: api-reference
