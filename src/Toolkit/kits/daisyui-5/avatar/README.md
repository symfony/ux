# Avatar

Avatars are used to show a thumbnail representation of an individual or business in the interface.

```twig {"preview":true}
<twig:Avatar>
    <div class="w-24 rounded">
        <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/batperson@192.webp" />
    </div>
</twig:Avatar>
```

## Installation

::: installation

## Usage

```twig
<twig:Avatar
    presence="default | online | offline"
    placeholder="false | true"
>
    <div class="w-24 rounded-full">
        <img alt="Jane Doe" src="/images/jane.webp" />
    </div>
</twig:Avatar>

<twig:Avatar:Group class="-space-x-6">
    <twig:Avatar>...</twig:Avatar>
    <twig:Avatar>...</twig:Avatar>
</twig:Avatar:Group>
```

The inner `<div>` sets the size and the shape of the avatar.

## Examples

### Custom Sizes

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Avatar>
        <div class="w-32 rounded">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/superperson@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-20 rounded">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/superperson@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-16 rounded">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/superperson@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-8 rounded">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/superperson@192.webp" />
        </div>
    </twig:Avatar>
</div>
```

### Rounded

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Avatar>
        <div class="w-24 rounded-xl">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/yellingwoman@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-24 rounded-full">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/yellingcat@192.webp" />
        </div>
    </twig:Avatar>
</div>
```

### With Mask

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Avatar>
        <div class="mask mask-heart w-24">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/distracted3@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="mask mask-squircle w-24">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/distracted1@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="mask mask-hexagon-2 w-24">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/distracted2@192.webp" />
        </div>
    </twig:Avatar>
</div>
```

### Group

```twig {"preview":true}
<twig:Avatar:Group class="-space-x-6">
    <twig:Avatar>
        <div class="w-12">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/batperson@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-12">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/spiderperson@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-12">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/averagebulk@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-12">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/wonderperson@192.webp" />
        </div>
    </twig:Avatar>
</twig:Avatar:Group>
```

### Group With Counter

```twig {"preview":true}
<twig:Avatar:Group class="-space-x-6">
    <twig:Avatar>
        <div class="w-12">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/batperson@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-12">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/spiderperson@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar>
        <div class="w-12">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/averagebulk@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar placeholder>
        <div class="w-12 bg-neutral text-neutral-content">
            <span>+99</span>
        </div>
    </twig:Avatar>
</twig:Avatar:Group>
```

### With Ring

```twig {"preview":true,"collapseClass":true}
<twig:Avatar>
    <div class="w-24 rounded-full ring-2 ring-primary ring-offset-2 ring-offset-base-100">
        <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/spiderperson@192.webp" />
    </div>
</twig:Avatar>
```

### With Presence Indicator

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Avatar presence="online">
        <div class="w-24 rounded-full">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/gordon@192.webp" />
        </div>
    </twig:Avatar>
    <twig:Avatar presence="offline">
        <div class="w-24 rounded-full">
            <img alt="Tailwind-CSS-Avatar-component" src="https://img.daisyui.com/images/profile/demo/idiotsandwich@192.webp" />
        </div>
    </twig:Avatar>
</div>
```

### Placeholder

```twig {"preview":true}
<div class="flex flex-wrap items-center justify-center gap-2">
    <twig:Avatar placeholder>
        <div class="w-24 rounded-full bg-neutral text-neutral-content">
            <span class="text-3xl">D</span>
        </div>
    </twig:Avatar>
    <twig:Avatar presence="online" placeholder>
        <div class="w-16 rounded-full bg-neutral text-neutral-content">
            <span class="text-xl">AI</span>
        </div>
    </twig:Avatar>
    <twig:Avatar placeholder>
        <div class="w-12 rounded-full bg-neutral text-neutral-content">
            <span>SY</span>
        </div>
    </twig:Avatar>
    <twig:Avatar placeholder>
        <div class="w-8 rounded-full bg-neutral text-neutral-content">
            <span class="text-xs">UI</span>
        </div>
    </twig:Avatar>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex items-center gap-4" dir="rtl">
        <twig:Avatar presence="online" placeholder>
            <div class="w-16 rounded-full bg-neutral text-neutral-content">
                <span class="text-xl">س</span>
            </div>
        </twig:Avatar>
        <div>
            <p class="font-semibold">سارة أحمد</p>
            <p class="text-sm opacity-60">متصلة الآن</p>
        </div>
    </div>
    <div class="flex items-center gap-4" dir="rtl">
        <twig:Avatar presence="online" placeholder>
            <div class="w-16 rounded-full bg-neutral text-neutral-content">
                <span class="text-xl">ש</span>
            </div>
        </twig:Avatar>
        <div>
            <p class="font-semibold">שרה לוי</p>
            <p class="text-sm opacity-60">מחוברת עכשיו</p>
        </div>
    </div>
</div>
```

## API Reference

::: api-reference
