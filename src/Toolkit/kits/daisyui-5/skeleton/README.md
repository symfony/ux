# Skeleton

Skeleton is a component that can be used to show a loading state of a component.

```twig {"preview":true}
<twig:Skeleton class="h-32 w-32" />
```

## Installation

::: installation

## Usage

A skeleton has no size of its own: give it one with classes such as `h-4` and `w-28`.

```twig
<twig:Skeleton
    text="false | true"
    as="div | span"
    class="h-4 w-28"
/>
```

## Examples

### Circle With Content

```twig {"preview":true}
<div class="flex w-52 flex-col gap-4">
    <div class="flex items-center gap-4">
        <twig:Skeleton class="h-16 w-16 shrink-0 rounded-full" />
        <div class="flex flex-col gap-4">
            <twig:Skeleton class="h-4 w-20" />
            <twig:Skeleton class="h-4 w-28" />
        </div>
    </div>
    <twig:Skeleton class="h-32 w-full" />
</div>
```

### Rectangle With Content

```twig {"preview":true}
<div class="flex w-52 flex-col gap-4">
    <twig:Skeleton class="h-32 w-full" />
    <twig:Skeleton class="h-4 w-28" />
    <twig:Skeleton class="h-4 w-full" />
    <twig:Skeleton class="h-4 w-full" />
</div>
```

### Animated Gradient Text

With `text`, the skeleton animates the color of its text instead of its background.

```twig {"preview":true}
<twig:Skeleton as="span" text>AI is thinking harder...</twig:Skeleton>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex w-52 flex-col gap-4" dir="rtl">
        <div class="flex items-center gap-4">
            <twig:Skeleton class="h-16 w-16 shrink-0 rounded-full" />
            <div class="flex flex-col gap-4">
                <twig:Skeleton class="h-4 w-20" />
                <twig:Skeleton class="h-4 w-28" />
            </div>
        </div>
        <twig:Skeleton as="span" text>الذكاء الاصطناعي يفكر بعمق...</twig:Skeleton>
    </div>
    <div class="flex w-52 flex-col gap-4" dir="rtl">
        <div class="flex items-center gap-4">
            <twig:Skeleton class="h-16 w-16 shrink-0 rounded-full" />
            <div class="flex flex-col gap-4">
                <twig:Skeleton class="h-4 w-20" />
                <twig:Skeleton class="h-4 w-28" />
            </div>
        </div>
        <twig:Skeleton as="span" text>הבינה המלאכותית חושבת לעומק...</twig:Skeleton>
    </div>
</div>
```

## API Reference

::: api-reference
