# Floating Label

Use the floating label style for the input field elements to replicate the Material UI design system from Google, and choose from multiple styles and sizes.

```twig {"preview":true}
<div class="grid items-end w-full gap-6 md:grid-cols-3">
    <twig:FloatingLabel id="floating_filled" variant="filled">Floating filled</twig:FloatingLabel>
    <twig:FloatingLabel id="floating_outlined" variant="outlined">Floating outlined</twig:FloatingLabel>
    <twig:FloatingLabel id="floating_standard" variant="standard">Floating standard</twig:FloatingLabel>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:FloatingLabel id="email" name="email" type="email" variant="filled | outlined | standard" size="default | sm" state="default | success | error">
    Email address
</twig:FloatingLabel>
```

## Examples

### With Icons

Use these examples of floating label input fields with a descriptive icon in the label.

```twig {"preview":true}
<div class="grid items-end w-full gap-6 md:grid-cols-3">
    <twig:FloatingLabel id="icon_filled" variant="filled">
        <twig:ux:icon name="flowbite:envelope-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
        Floating filled
    </twig:FloatingLabel>
    <twig:FloatingLabel id="icon_outlined" variant="outlined">
        <twig:ux:icon name="flowbite:envelope-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
        Floating outlined
    </twig:FloatingLabel>
    <twig:FloatingLabel id="icon_standard" variant="standard">
        <twig:ux:icon name="flowbite:envelope-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
        Floating standard
    </twig:FloatingLabel>
</div>
```

### Disabled State

Apply the `disabled` attribute to the input fields to disallow the user from changing the content.

```twig {"preview":true}
<div class="grid items-end w-full gap-6 md:grid-cols-3">
    <twig:FloatingLabel id="disabled_filled" variant="filled" disabled>Disabled filled</twig:FloatingLabel>
    <twig:FloatingLabel id="disabled_outlined" variant="outlined" disabled>Disabled outlined</twig:FloatingLabel>
    <twig:FloatingLabel id="disabled_standard" variant="standard" disabled>Disabled standard</twig:FloatingLabel>
</div>
```

### Validation

Use the `state` prop for the success and error styles, and apply the validation text below the input field using the green or red color classes from Tailwind CSS.

```twig {"preview":true}
<div class="w-full">
    <div class="grid items-end gap-6 mb-6 md:grid-cols-3">
        <div>
            <twig:FloatingLabel id="filled_success" variant="filled" state="success" aria-describedby="filled_success_help">Filled success</twig:FloatingLabel>
            <p id="filled_success_help" class="mt-2 text-xs text-fg-success-strong"><span class="font-medium">Well done!</span> Some success message.</p>
        </div>
        <div>
            <twig:FloatingLabel id="outlined_success" variant="outlined" state="success" aria-describedby="outlined_success_help">Outlined success</twig:FloatingLabel>
            <p id="outlined_success_help" class="mt-2 text-xs text-fg-success-strong"><span class="font-medium">Well done!</span> Some success message.</p>
        </div>
        <div>
            <twig:FloatingLabel id="standard_success" variant="standard" state="success" aria-describedby="standard_success_help">Standard success</twig:FloatingLabel>
            <p id="standard_success_help" class="mt-2 text-xs text-fg-success-strong"><span class="font-medium">Well done!</span> Some success message.</p>
        </div>
    </div>
    <div class="grid items-end gap-6 md:grid-cols-3">
        <div>
            <twig:FloatingLabel id="filled_error" variant="filled" state="error" aria-describedby="filled_error_help">Filled error</twig:FloatingLabel>
            <p id="filled_error_help" class="mt-2 text-xs text-fg-danger-strong"><span class="font-medium">Oh, snapp!</span> Some error message.</p>
        </div>
        <div>
            <twig:FloatingLabel id="outlined_error" variant="outlined" state="error" aria-describedby="outlined_error_help">Outlined error</twig:FloatingLabel>
            <p id="outlined_error_help" class="mt-2 text-xs text-fg-danger-strong"><span class="font-medium">Oh, snapp!</span> Some error message.</p>
        </div>
        <div>
            <twig:FloatingLabel id="standard_error" variant="standard" state="error" aria-describedby="standard_error_help">Standard error</twig:FloatingLabel>
            <p id="standard_error_help" class="mt-2 text-xs text-fg-danger-strong"><span class="font-medium">Oh, snapp!</span> Some error message.</p>
        </div>
    </div>
</div>
```

### Sizes

Use the `size` prop to choose between the small and default sizes of the floating label input fields.

```twig {"preview":true}
<div class="w-full">
    <div class="grid items-end gap-6 mb-6 md:grid-cols-3">
        <twig:FloatingLabel id="small_filled" variant="filled" size="sm">Small filled</twig:FloatingLabel>
        <twig:FloatingLabel id="small_outlined" variant="outlined" size="sm">Small outlined</twig:FloatingLabel>
        <twig:FloatingLabel id="small_standard" variant="standard" size="sm">Small standard</twig:FloatingLabel>
    </div>
    <div class="grid items-end gap-6 md:grid-cols-3">
        <twig:FloatingLabel id="default_filled" variant="filled">Default filled</twig:FloatingLabel>
        <twig:FloatingLabel id="default_outlined" variant="outlined">Default outlined</twig:FloatingLabel>
        <twig:FloatingLabel id="default_standard" variant="standard">Default standard</twig:FloatingLabel>
    </div>
</div>
```

### Helper Text

Add a helper text in addition to the label if you want to show more information below the input field.

```twig {"preview":true}
<div class="w-full">
    <twig:FloatingLabel id="floating_helper" variant="filled" aria-describedby="floating_helper_text">Floating helper</twig:FloatingLabel>
    <p id="floating_helper_text" class="mt-2.5 text-xs text-body">Remember, contributions to this topic should follow our <a href="#" class="text-fg-brand hover:underline">Community Guidelines</a>.</p>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <div dir="rtl">
        <twig:FloatingLabel id="floating_ar" variant="filled">البريد الإلكتروني</twig:FloatingLabel>
    </div>
    <div dir="rtl">
        <twig:FloatingLabel id="floating_he" variant="filled">כתובת דוא״ל</twig:FloatingLabel>
    </div>
</div>
```

## API Reference

::: api-reference
