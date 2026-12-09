# Datepicker

Start receiving date and time data from your users using this free datepicker element based on Tailwind utility-classes and vanilla JavaScript.

```twig {"preview":true}
<div class="flex justify-center" style="min-height: 480px">
    <twig:Datepicker id="default-datepicker">
        <twig:Datepicker:Input id="default-datepicker-input" placeholder="Select date" />
    </twig:Datepicker>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Datepicker id="booking" format="mm/dd/yyyy" autohide>
    <twig:Datepicker:Input name="date" placeholder="Select date" />
</twig:Datepicker>

<twig:Datepicker id="booking-inline" inline date="02/25/2024" />

<twig:Datepicker id="booking-range" range>
    <twig:Datepicker:Input name="start" placeholder="Select date start" />
    <span class="mx-4 text-body">to</span>
    <twig:Datepicker:Input name="end" placeholder="Select date end" />
</twig:Datepicker>
```

## Examples

### Inline Datepicker

Use the `inline` and `date` props to render a calendar that is always visible, and to set its default date.

```twig {"preview":true}
<div class="flex justify-center" style="min-height: 440px">
    <twig:Datepicker id="datepicker-inline" inline date="02/25/2024" />
</div>
```

### Date Range Picker

Use the `range` prop and two `Datepicker:Input` components to initialize two datepickers as a range.

```twig {"preview":true}
<div style="min-height: 480px">
    <twig:Datepicker id="date-range-picker" range>
        <twig:Datepicker:Input id="datepicker-range-start" name="start" placeholder="Select date start" />
        <span class="mx-4 text-body">to</span>
        <twig:Datepicker:Input id="datepicker-range-end" name="end" placeholder="Select date end" />
    </twig:Datepicker>
</div>
```

### Autohide

Use the `autohide` prop to make the datepicker disappear right after selecting a date.

```twig {"preview":true}
<div class="flex justify-center" style="min-height: 480px">
    <twig:Datepicker id="datepicker-autohide" autohide>
        <twig:Datepicker:Input id="datepicker-autohide-input" placeholder="Select date" />
    </twig:Datepicker>
</div>
```

### Action Buttons

By adding the `buttons` prop you will enable the `today` and `clear` buttons. Clicking on the `today` button will browse back to the current day, month and year, and clicking on the `clear` button will reset all selections. Add the `autoSelectToday` prop to make the `today` button also select today's date.

```twig {"preview":true}
<div class="flex justify-center" style="min-height: 530px">
    <twig:Datepicker id="datepicker-actions" buttons autoSelectToday>
        <twig:Datepicker:Input id="datepicker-actions-input" placeholder="Select date" />
    </twig:Datepicker>
</div>
```

### Date Format

If you want to use a custom format such as `mm-dd-yyyy` then you can use the `format` prop to change it.

```twig {"preview":true}
<div class="flex justify-center" style="min-height: 480px">
    <twig:Datepicker id="datepicker-format" format="mm-dd-yyyy">
        <twig:Datepicker:Input id="datepicker-format-input" placeholder="Select date" />
    </twig:Datepicker>
</div>
```

### Max And Min Dates

Use the `minDate` and `maxDate` props to set the minimum and maximum dates that can be selected inside the datepicker.

```twig {"preview":true}
<div class="flex justify-center" style="min-height: 480px">
    <twig:Datepicker id="datepicker-limits" minDate="06/04/2024" maxDate="05/05/2025">
        <twig:Datepicker:Input id="datepicker-limits-input" placeholder="Select date" />
    </twig:Datepicker>
</div>
```

### Orientation

You can override the default positioning algorithm by using the `orientation` prop, with `top`, `right`, `bottom` or `left`. You can even combine right with bottom or left with top.

```twig {"preview":true}
<div class="flex justify-center" style="min-height: 480px">
    <twig:Datepicker id="datepicker-orientation" orientation="bottom right">
        <twig:Datepicker:Input id="datepicker-orientation-input" placeholder="Select date" />
    </twig:Datepicker>
</div>
```

### Title

You can also add a title to the datepicker by using the `title` prop.

```twig {"preview":true}
<div class="flex justify-center" style="min-height: 530px">
    <twig:Datepicker id="datepicker-title" title="Flowbite datepicker">
        <twig:Datepicker:Input id="datepicker-title-input" placeholder="Select date" />
    </twig:Datepicker>
</div>
```

### Timepicker

Use the native browser timepicker input field to select a time alongside the datepicker.

```twig {"preview":true}
<form class="max-w-[8rem] mx-auto">
    <twig:Label for="time">Select time:</twig:Label>
    <div class="relative">
        <div class="absolute inset-y-0 end-0 top-0 flex items-center pe-3.5 pointer-events-none">
            <twig:ux:icon name="flowbite:clock-outline" class="w-4 h-4 text-body" aria-hidden="true" />
        </div>
        <twig:Input type="time" id="time" class="px-3 py-2.5" min="09:00" max="18:00" value="00:00" required />
    </div>
</form>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8" style="min-height: 560px">
    <twig:Datepicker id="datepicker-ar" dir="rtl">
        <twig:Datepicker:Input id="datepicker-ar-input" placeholder="اختر التاريخ" />
    </twig:Datepicker>
    <twig:Datepicker id="datepicker-he" dir="rtl">
        <twig:Datepicker:Input id="datepicker-he-input" placeholder="בחרו תאריך" />
    </twig:Datepicker>
</div>
```

## API Reference

::: api-reference
