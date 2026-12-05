# Toast

Toast is a wrapper to stack elements, positioned on the corner of page.

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast class="absolute">
        <twig:Alert color="info">
            <span>New message arrived.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

## Installation

::: installation

## Usage

The toast is fixed to a corner of the page. The examples add the `absolute` class to keep it inside their box.

```twig
<twig:Toast
    horizontal="start | center | end"
    vertical="top | middle | bottom"
>
    <twig:Alert color="info">
        <span>New message arrived.</span>
    </twig:Alert>
</twig:Toast>
```

## Examples

### Top Start

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast horizontal="start" vertical="top" class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### Top Center

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast horizontal="center" vertical="top" class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### Top End

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast vertical="top" class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### Middle Start

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast horizontal="start" vertical="middle" class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### Middle Center

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast horizontal="center" vertical="middle" class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### Middle End

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast vertical="middle" class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### Bottom Start

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast horizontal="start" class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### Bottom Center

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast horizontal="center" class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### Bottom End

```twig {"preview":true}
<div class="relative h-64 w-96">
    <twig:Toast class="absolute">
        <twig:Alert color="info">
            <span>New mail arrived.</span>
        </twig:Alert>
        <twig:Alert color="success">
            <span>Message sent successfully.</span>
        </twig:Alert>
    </twig:Toast>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="relative h-48 w-96" dir="rtl">
        <twig:Toast horizontal="start" class="absolute">
            <twig:Alert color="info">
                <span>وصل بريد جديد.</span>
            </twig:Alert>
            <twig:Alert color="success">
                <span>تم إرسال الرسالة بنجاح.</span>
            </twig:Alert>
        </twig:Toast>
    </div>
    <div class="relative h-48 w-96" dir="rtl">
        <twig:Toast horizontal="start" class="absolute">
            <twig:Alert color="info">
                <span>הגיע דואר חדש.</span>
            </twig:Alert>
            <twig:Alert color="success">
                <span>ההודעה נשלחה בהצלחה.</span>
            </twig:Alert>
        </twig:Toast>
    </div>
</div>
```

## API Reference

::: api-reference
