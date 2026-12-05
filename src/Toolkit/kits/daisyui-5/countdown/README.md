# Countdown

Countdown gives you a transition effect when you change a number between 0 to 999.

```twig {"preview":true}
<twig:Countdown>
    <twig:Countdown:Value value="59" />
</twig:Countdown>
```

## Installation

::: installation

## Usage

`value` sets the `--value` CSS variable and the `aria-label` of the number, from 0 to 999. `digits` sets the `--digits` CSS variable, the minimum number of digits shown. To animate the digits, change `--value` and the `aria-label` with your own JavaScript, for example every second. Your `style` is added after `--value`.

```twig
<twig:Countdown>
    <twig:Countdown:Value value="59" digits="1 | 2 | 3" />
</twig:Countdown>
```

## Examples

### Large Text With 2 Digits

```twig {"preview":true}
<twig:Countdown class="font-mono text-6xl">
    <twig:Countdown:Value value="59" digits="2" />
</twig:Countdown>
```

### Clock Countdown

```twig {"preview":true}
<twig:Countdown class="font-mono text-2xl">
    <twig:Countdown:Value value="10" />
    h
    <twig:Countdown:Value value="24" />
    m
    <twig:Countdown:Value value="59" />
    s
</twig:Countdown>
```

### Clock Countdown With Colons

```twig {"preview":true}
<twig:Countdown class="font-mono text-2xl">
    <twig:Countdown:Value value="10" />
    :
    <twig:Countdown:Value value="24" digits="2" />
    :
    <twig:Countdown:Value value="59" digits="2" />
</twig:Countdown>
```

### Large Text With Labels

```twig {"preview":true}
<div class="flex gap-5">
    <div>
        <twig:Countdown class="font-mono text-4xl">
            <twig:Countdown:Value value="15" />
        </twig:Countdown>
        days
    </div>
    <div>
        <twig:Countdown class="font-mono text-4xl">
            <twig:Countdown:Value value="10" />
        </twig:Countdown>
        hours
    </div>
    <div>
        <twig:Countdown class="font-mono text-4xl">
            <twig:Countdown:Value value="24" />
        </twig:Countdown>
        min
    </div>
    <div>
        <twig:Countdown class="font-mono text-4xl">
            <twig:Countdown:Value value="59" />
        </twig:Countdown>
        sec
    </div>
</div>
```

### Large Text With Labels Under

```twig {"preview":true}
<div class="grid auto-cols-max grid-flow-col gap-5 text-center">
    <div class="flex flex-col">
        <twig:Countdown class="font-mono text-5xl">
            <twig:Countdown:Value value="15" />
        </twig:Countdown>
        days
    </div>
    <div class="flex flex-col">
        <twig:Countdown class="font-mono text-5xl">
            <twig:Countdown:Value value="10" />
        </twig:Countdown>
        hours
    </div>
    <div class="flex flex-col">
        <twig:Countdown class="font-mono text-5xl">
            <twig:Countdown:Value value="24" />
        </twig:Countdown>
        min
    </div>
    <div class="flex flex-col">
        <twig:Countdown class="font-mono text-5xl">
            <twig:Countdown:Value value="59" />
        </twig:Countdown>
        sec
    </div>
</div>
```

### In Boxes

```twig {"preview":true}
<div class="grid auto-cols-max grid-flow-col gap-5 text-center">
    <div class="flex flex-col rounded-box bg-neutral p-2 text-neutral-content">
        <twig:Countdown class="font-mono text-5xl">
            <twig:Countdown:Value value="15" />
        </twig:Countdown>
        days
    </div>
    <div class="flex flex-col rounded-box bg-neutral p-2 text-neutral-content">
        <twig:Countdown class="font-mono text-5xl">
            <twig:Countdown:Value value="10" />
        </twig:Countdown>
        hours
    </div>
    <div class="flex flex-col rounded-box bg-neutral p-2 text-neutral-content">
        <twig:Countdown class="font-mono text-5xl">
            <twig:Countdown:Value value="24" />
        </twig:Countdown>
        min
    </div>
    <div class="flex flex-col rounded-box bg-neutral p-2 text-neutral-content">
        <twig:Countdown class="font-mono text-5xl">
            <twig:Countdown:Value value="59" />
        </twig:Countdown>
        sec
    </div>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="grid auto-cols-max grid-flow-col gap-5 text-center" dir="rtl">
        <div class="flex flex-col">
            <twig:Countdown class="font-mono text-5xl">
                <twig:Countdown:Value value="15" />
            </twig:Countdown>
            أيام
        </div>
        <div class="flex flex-col">
            <twig:Countdown class="font-mono text-5xl">
                <twig:Countdown:Value value="10" />
            </twig:Countdown>
            ساعات
        </div>
        <div class="flex flex-col">
            <twig:Countdown class="font-mono text-5xl">
                <twig:Countdown:Value value="24" />
            </twig:Countdown>
            دقائق
        </div>
        <div class="flex flex-col">
            <twig:Countdown class="font-mono text-5xl">
                <twig:Countdown:Value value="59" />
            </twig:Countdown>
            ثوانٍ
        </div>
    </div>
    <div class="grid auto-cols-max grid-flow-col gap-5 text-center" dir="rtl">
        <div class="flex flex-col">
            <twig:Countdown class="font-mono text-5xl">
                <twig:Countdown:Value value="15" />
            </twig:Countdown>
            ימים
        </div>
        <div class="flex flex-col">
            <twig:Countdown class="font-mono text-5xl">
                <twig:Countdown:Value value="10" />
            </twig:Countdown>
            שעות
        </div>
        <div class="flex flex-col">
            <twig:Countdown class="font-mono text-5xl">
                <twig:Countdown:Value value="24" />
            </twig:Countdown>
            דקות
        </div>
        <div class="flex flex-col">
            <twig:Countdown class="font-mono text-5xl">
                <twig:Countdown:Value value="59" />
            </twig:Countdown>
            שניות
        </div>
    </div>
</div>
```

## API Reference

::: api-reference
