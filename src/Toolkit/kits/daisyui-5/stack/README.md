# Stack

Stack visually puts elements on top of each other.

```twig {"preview":true}
<twig:Stack class="h-20 w-32">
    <div class="grid place-content-center rounded-box bg-primary text-primary-content">1</div>
    <div class="grid place-content-center rounded-box bg-accent text-accent-content">2</div>
    <div class="grid place-content-center rounded-box bg-secondary text-secondary-content">3</div>
</twig:Stack>
```

## Installation

::: installation

## Usage

```twig
<twig:Stack direction="default | top | bottom | start | end">
    <div>1</div>
    <div>2</div>
    <div>3</div>
</twig:Stack>
```

## Examples

### Stacked Images

```twig {"preview":true}
<twig:Stack class="w-48">
    <img alt="Tailwind CSS example 1" src="https://img.daisyui.com/images/stock/photo-1572635148818-ef6fd45eb394.webp" class="rounded-box" />
    <img alt="Tailwind CSS example 2" src="https://img.daisyui.com/images/stock/photo-1565098772267-60af42b81ef2.webp" class="rounded-box" />
    <img alt="Tailwind CSS example 3" src="https://img.daisyui.com/images/stock/photo-1559703248-dcaaec9fab78.webp" class="rounded-box" />
</twig:Stack>
```

### Stacked Cards

```twig {"preview":true}
<twig:Stack class="size-28">
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">A</div>
    </div>
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">B</div>
    </div>
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">C</div>
    </div>
</twig:Stack>
```

### Stacked Cards To The Top

```twig {"preview":true}
<twig:Stack direction="top" class="size-28">
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">A</div>
    </div>
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">B</div>
    </div>
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">C</div>
    </div>
</twig:Stack>
```

### Stacked Cards To The Start

```twig {"preview":true}
<twig:Stack direction="start" class="size-28">
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">A</div>
    </div>
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">B</div>
    </div>
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">C</div>
    </div>
</twig:Stack>
```

### Stacked Cards To The End

```twig {"preview":true}
<twig:Stack direction="end" class="size-28">
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">A</div>
    </div>
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">B</div>
    </div>
    <div class="card border border-base-content bg-base-100 text-center">
        <div class="card-body">C</div>
    </div>
</twig:Stack>
```

### Stacked Cards With Shadow

```twig {"preview":true}
<twig:Stack>
    <div class="card bg-base-200 text-center shadow-md">
        <div class="card-body">A</div>
    </div>
    <div class="card bg-base-200 text-center shadow">
        <div class="card-body">B</div>
    </div>
    <div class="card bg-base-200 text-center shadow-sm">
        <div class="card-body">C</div>
    </div>
</twig:Stack>
```

### Stacked Notification Cards

```twig {"preview":true}
<twig:Stack>
    <div class="card bg-base-100 shadow-md">
        <div class="card-body">
            <h2 class="card-title">Notification 1</h2>
            <p>You have 3 unread messages. Tap here to see.</p>
        </div>
    </div>
    <div class="card bg-base-100 shadow-md">
        <div class="card-body">
            <h2 class="card-title">Notification 2</h2>
            <p>You have 3 unread messages. Tap here to see.</p>
        </div>
    </div>
    <div class="card bg-base-100 shadow-md">
        <div class="card-body">
            <h2 class="card-title">Notification 3</h2>
            <p>You have 3 unread messages. Tap here to see.</p>
        </div>
    </div>
</twig:Stack>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Stack dir="rtl">
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h2 class="card-title">الإشعار الأول</h2>
                <p>لديك ثلاث رسائل غير مقروءة. انقر هنا لعرضها.</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h2 class="card-title">الإشعار الثاني</h2>
                <p>لديك ثلاث رسائل غير مقروءة. انقر هنا لعرضها.</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h2 class="card-title">الإشعار الثالث</h2>
                <p>لديك ثلاث رسائل غير مقروءة. انقر هنا لعرضها.</p>
            </div>
        </div>
    </twig:Stack>
    <twig:Stack dir="rtl">
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h2 class="card-title">התראה ראשונה</h2>
                <p>יש לך שלוש הודעות שלא נקראו. הקש כאן כדי לראות.</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h2 class="card-title">התראה שנייה</h2>
                <p>יש לך שלוש הודעות שלא נקראו. הקש כאן כדי לראות.</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h2 class="card-title">התראה שלישית</h2>
                <p>יש לך שלוש הודעות שלא נקראו. הקש כאן כדי לראות.</p>
            </div>
        </div>
    </twig:Stack>
</div>
```

## API Reference

::: api-reference
