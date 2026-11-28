# Label

Label is used to provide a name or title for an input field. Label can be placed before or after the field.

```twig {"preview":true}
<label class="input">
    <twig:Label as="span">https://</twig:Label>
    <input type="text" placeholder="URL" />
</label>
```

## Installation

::: installation

## Usage

```twig
<twig:Label
    floating="false | true"
    as="label | span | p"
    for="email"
>
    Email
</twig:Label>
```

Inside a `<label>` that wraps a field, render the label as a `span`: a `<label>` cannot hold another `<label>`.

## Examples

### For Input At The End

```twig {"preview":true}
<label class="input">
    <input type="text" placeholder="domain name" />
    <twig:Label as="span">.com</twig:Label>
</label>
```

### For Select

```twig {"preview":true}
<label class="select">
    <twig:Label as="span">Type</twig:Label>
    <select>
        <option>Personal</option>
        <option>Business</option>
    </select>
</label>
```

### For Date Input

```twig {"preview":true}
<label class="input">
    <twig:Label as="span">Publish date</twig:Label>
    <input type="date" />
</label>
```

### Floating Label

```twig {"preview":true}
<twig:Label floating>
    <span>Your Email</span>
    <input type="text" placeholder="mail@site.com" class="input input-md" />
</twig:Label>
```

### Floating Label With Different Sizes

```twig {"preview":true}
<div class="flex flex-col gap-4">
    <twig:Label floating>
        <input type="text" placeholder="Extra Small" class="input input-xs" />
        <span>Extra Small</span>
    </twig:Label>
    <twig:Label floating>
        <input type="text" placeholder="Small" class="input input-sm" />
        <span>Small</span>
    </twig:Label>
    <twig:Label floating>
        <input type="text" placeholder="Medium" class="input input-md" />
        <span>Medium</span>
    </twig:Label>
    <twig:Label floating>
        <input type="text" placeholder="Large" class="input input-lg" />
        <span>Large</span>
    </twig:Label>
    <twig:Label floating>
        <input type="text" placeholder="Extra Large" class="input input-xl" />
        <span>Extra Large</span>
    </twig:Label>
</div>
```

### Responsive Size Floating Label

```twig {"preview":true,"collapseClass":true}
<div class="flex flex-col gap-4">
    <twig:Label floating>
        <input type="text" placeholder="Input" class="input input-xs sm:input-sm md:input-md lg:input-lg xl:input-xl" value="Placeholder" />
        <span>Input</span>
    </twig:Label>
    <twig:Label floating>
        <textarea placeholder="Textarea" class="textarea textarea-xs sm:textarea-sm md:textarea-md lg:textarea-lg xl:textarea-xl">Placeholder</textarea>
        <span>Textarea</span>
    </twig:Label>
    <twig:Label floating>
        <select class="select select-xs sm:select-sm md:select-md lg:select-lg xl:select-xl">
            <option disabled selected>Placeholder</option>
            <option>Option</option>
        </select>
        <span>Select</span>
    </twig:Label>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <div class="flex flex-col gap-4" dir="rtl">
        <label class="input">
            <twig:Label as="span">تاريخ النشر</twig:Label>
            <input type="date" />
        </label>
        <twig:Label floating>
            <span>اسمك</span>
            <input type="text" placeholder="اسمك" value="سارة" class="input input-md" />
        </twig:Label>
    </div>
    <div class="flex flex-col gap-4" dir="rtl">
        <label class="input">
            <twig:Label as="span">תאריך פרסום</twig:Label>
            <input type="date" />
        </label>
        <twig:Label floating>
            <span>השם שלך</span>
            <input type="text" placeholder="השם שלך" value="שרה" class="input input-md" />
        </twig:Label>
    </div>
</div>
```

## API Reference

::: api-reference
