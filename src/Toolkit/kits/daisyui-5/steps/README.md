# Steps

Steps can be used to show a list of steps in a process.

```twig {"preview":true}
<twig:Steps>
    <twig:Steps:Step color="primary">Register</twig:Steps:Step>
    <twig:Steps:Step color="primary">Choose plan</twig:Steps:Step>
    <twig:Steps:Step>Purchase</twig:Steps:Step>
    <twig:Steps:Step>Receive Product</twig:Steps:Step>
</twig:Steps>
```

## Installation

::: installation

## Usage

```twig
<twig:Steps direction="default | vertical | horizontal">
    <twig:Steps:Step color="default | neutral | primary | secondary | accent | info | success | warning | error">
        <twig:Steps:Icon>😃</twig:Steps:Icon>
        Register
    </twig:Steps:Step>
    <twig:Steps:Step data-content="✓">Purchase</twig:Steps:Step>
</twig:Steps>
```

## Examples

### Vertical

```twig {"preview":true}
<twig:Steps direction="vertical">
    <twig:Steps:Step color="primary">Register</twig:Steps:Step>
    <twig:Steps:Step color="primary">Choose plan</twig:Steps:Step>
    <twig:Steps:Step>Purchase</twig:Steps:Step>
    <twig:Steps:Step>Receive Product</twig:Steps:Step>
</twig:Steps>
```

### Responsive

These steps are vertical on small screens and horizontal from the `lg` breakpoint.

```twig {"preview":true}
<twig:Steps direction="vertical" class="lg:steps-horizontal">
    <twig:Steps:Step color="primary">Register</twig:Steps:Step>
    <twig:Steps:Step color="primary">Choose plan</twig:Steps:Step>
    <twig:Steps:Step>Purchase</twig:Steps:Step>
    <twig:Steps:Step>Receive Product</twig:Steps:Step>
</twig:Steps>
```

### With Custom Content In Step Icon

```twig {"preview":true}
<twig:Steps>
    <twig:Steps:Step color="neutral">
        <twig:Steps:Icon>😕</twig:Steps:Icon>Step 1
    </twig:Steps:Step>
    <twig:Steps:Step color="neutral">
        <twig:Steps:Icon>😃</twig:Steps:Icon>Step 2
    </twig:Steps:Step>
    <twig:Steps:Step>
        <twig:Steps:Icon>😍</twig:Steps:Icon>Step 3
    </twig:Steps:Step>
</twig:Steps>
```

### With Data Content

The `data-content` attribute replaces the step number with its value.

```twig {"preview":true}
<twig:Steps>
    <twig:Steps:Step color="neutral" data-content="?">Step 1</twig:Steps:Step>
    <twig:Steps:Step color="neutral" data-content="!">Step 2</twig:Steps:Step>
    <twig:Steps:Step color="neutral" data-content="✓">Step 3</twig:Steps:Step>
    <twig:Steps:Step color="neutral" data-content="✕">Step 4</twig:Steps:Step>
    <twig:Steps:Step color="neutral" data-content="★">Step 5</twig:Steps:Step>
    <twig:Steps:Step color="neutral" data-content="">Step 6</twig:Steps:Step>
    <twig:Steps:Step color="neutral" data-content="●">Step 7</twig:Steps:Step>
</twig:Steps>
```

### Custom Colors

```twig {"preview":true}
<twig:Steps>
    <twig:Steps:Step color="info">Fly to moon</twig:Steps:Step>
    <twig:Steps:Step color="info">Shrink the moon</twig:Steps:Step>
    <twig:Steps:Step color="info">Grab the moon</twig:Steps:Step>
    <twig:Steps:Step color="error" data-content="?">Sit on toilet</twig:Steps:Step>
</twig:Steps>
```

### With Scrollable Wrapper

```twig {"preview":true}
<div class="w-full overflow-x-auto">
    <twig:Steps>
        <twig:Steps:Step>start</twig:Steps:Step>
        <twig:Steps:Step color="secondary">2</twig:Steps:Step>
        <twig:Steps:Step color="secondary">3</twig:Steps:Step>
        <twig:Steps:Step color="secondary">4</twig:Steps:Step>
        <twig:Steps:Step>5</twig:Steps:Step>
        <twig:Steps:Step color="accent">6</twig:Steps:Step>
        <twig:Steps:Step color="accent">7</twig:Steps:Step>
        <twig:Steps:Step>8</twig:Steps:Step>
        <twig:Steps:Step color="error">9</twig:Steps:Step>
        <twig:Steps:Step color="error">10</twig:Steps:Step>
        <twig:Steps:Step>11</twig:Steps:Step>
        <twig:Steps:Step>12</twig:Steps:Step>
        <twig:Steps:Step color="warning">13</twig:Steps:Step>
        <twig:Steps:Step color="warning">14</twig:Steps:Step>
        <twig:Steps:Step>15</twig:Steps:Step>
        <twig:Steps:Step color="neutral">16</twig:Steps:Step>
        <twig:Steps:Step color="neutral">17</twig:Steps:Step>
        <twig:Steps:Step color="neutral">18</twig:Steps:Step>
        <twig:Steps:Step color="neutral">19</twig:Steps:Step>
        <twig:Steps:Step color="neutral">20</twig:Steps:Step>
        <twig:Steps:Step color="neutral">21</twig:Steps:Step>
        <twig:Steps:Step color="neutral">22</twig:Steps:Step>
        <twig:Steps:Step color="neutral">23</twig:Steps:Step>
        <twig:Steps:Step color="neutral">end</twig:Steps:Step>
    </twig:Steps>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Steps dir="rtl">
        <twig:Steps:Step color="primary">التسجيل</twig:Steps:Step>
        <twig:Steps:Step color="primary">اختيار الخطة</twig:Steps:Step>
        <twig:Steps:Step>الشراء</twig:Steps:Step>
        <twig:Steps:Step>استلام المنتج</twig:Steps:Step>
    </twig:Steps>
    <twig:Steps dir="rtl">
        <twig:Steps:Step color="primary">הרשמה</twig:Steps:Step>
        <twig:Steps:Step color="primary">בחירת תוכנית</twig:Steps:Step>
        <twig:Steps:Step>רכישה</twig:Steps:Step>
        <twig:Steps:Step>קבלת המוצר</twig:Steps:Step>
    </twig:Steps>
</div>
```

## API Reference

::: api-reference
