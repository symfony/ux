# Stepper

The stepper component can be used to show a numbered list of steps next to a form component to indicate the progress and number of steps that are required to complete and submit the form data.

```twig {"preview":true}
<twig:Stepper aria-label="Steps">
    <twig:Stepper:Item state="completed">
        <span class="flex items-center after:content-['/'] sm:after:hidden after:mx-2 after:text-fg-disabled">
            <twig:ux:icon name="flowbite:check-circle-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
            Personal <span class="hidden sm:inline-flex sm:ms-2">Info</span>
        </span>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <span class="flex items-center after:content-['/'] sm:after:hidden after:mx-2 after:text-fg-disabled">
            <span class="me-2">2</span>
            Account <span class="hidden sm:inline-flex sm:ms-2">Info</span>
        </span>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <span class="me-2">3</span>
        Confirmation
    </twig:Stepper:Item>
</twig:Stepper>
```

## Installation

::: installation

## Usage

```twig
<twig:Stepper variant="default | progress | detailed | vertical | breadcrumb | timeline" aria-label="Steps">
    <twig:Stepper:Item state="completed | current | upcoming">
        <twig:Stepper:Indicator>1</twig:Stepper:Indicator>
        Account
    </twig:Stepper:Item>
</twig:Stepper>
```

## Examples

### Progress Stepper

This example can be used to show the progress of the stepper component based only on icons and showing a checkmark when the step has been finished.

```twig {"preview":true}
<twig:Stepper variant="progress" aria-label="Steps">
    <twig:Stepper:Item state="completed">
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:check-outline" class="w-5 h-5" aria-label="Personal info" />
        </twig:Stepper:Indicator>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:profile-card-outline" class="w-5 h-5" aria-label="Account info" />
        </twig:Stepper:Indicator>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-5 h-5" aria-label="Confirmation" />
        </twig:Stepper:Indicator>
    </twig:Stepper:Item>
</twig:Stepper>
```

### Detailed Stepper

Use this example to show an extra subtitle next to the number and the title of the stepper component based on an ordered list element.

```twig {"preview":true}
<twig:Stepper variant="detailed" aria-label="Steps">
    <twig:Stepper:Item state="completed">
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:check-outline" class="w-5 h-5" aria-hidden="true" />
        </twig:Stepper:Indicator>
        <span>
            <h3 class="font-medium leading-tight">User info</h3>
            <p class="text-sm">Step details here</p>
        </span>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:profile-card-outline" class="w-5 h-5" aria-hidden="true" />
        </twig:Stepper:Indicator>
        <span>
            <h3 class="font-medium leading-tight">Company info</h3>
            <p class="text-sm">Step details here</p>
        </span>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:credit-card-outline" class="w-5 h-5" aria-hidden="true" />
        </twig:Stepper:Indicator>
        <span>
            <h3 class="font-medium leading-tight">Payment info</h3>
            <p class="text-sm">Step details here</p>
        </span>
    </twig:Stepper:Item>
</twig:Stepper>
```

### Vertical Stepper

This example can be used to show a list of steps aligned vertically where you can indicate the completed, currently active, and the unexplored steps.

```twig {"preview":true}
<twig:Stepper variant="vertical" aria-label="Steps">
    <twig:Stepper:Item state="completed">
        <div class="flex items-center justify-between">
            <h3 class="font-medium">1. User info</h3>
            <twig:ux:icon name="flowbite:check-outline" class="w-5 h-5" aria-hidden="true" />
        </div>
    </twig:Stepper:Item>
    <twig:Stepper:Item state="completed">
        <div class="flex items-center justify-between">
            <h3 class="font-medium">2. Account info</h3>
            <twig:ux:icon name="flowbite:check-outline" class="w-5 h-5" aria-hidden="true" />
        </div>
    </twig:Stepper:Item>
    <twig:Stepper:Item state="current">
        <div class="flex items-center justify-between">
            <h3 class="font-medium">3. Social accounts</h3>
            <twig:ux:icon name="flowbite:arrow-right-outline" class="w-5 h-5" aria-hidden="true" />
        </div>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <div class="flex items-center justify-between">
            <h3 class="font-medium">4. Review</h3>
            <twig:ux:icon name="flowbite:arrow-right-outline" class="w-5 h-5" aria-hidden="true" />
        </div>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <div class="flex items-center justify-between">
            <h3 class="font-medium">5. Confirmation</h3>
            <twig:ux:icon name="flowbite:arrow-right-outline" class="w-5 h-5" aria-hidden="true" />
        </div>
    </twig:Stepper:Item>
</twig:Stepper>
```

### Breadcrumb Stepper

This example can be used to show the number of steps similar to how a breadcrumb component looks like by using double chevron icons between the items.

```twig {"preview":true}
<twig:Stepper variant="breadcrumb" aria-label="Steps">
    <twig:Stepper:Item state="current">
        <twig:Stepper:Indicator>1</twig:Stepper:Indicator>
        Personal <span class="hidden sm:inline-flex ms-2">Info</span>
        <twig:ux:icon name="flowbite:chevron-double-right-outline" class="w-5 h-5 ms-2 rtl:rotate-180" aria-hidden="true" />
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <twig:Stepper:Indicator>2</twig:Stepper:Indicator>
        Account <span class="hidden sm:inline-flex ms-2">Info</span>
        <twig:ux:icon name="flowbite:chevron-double-right-outline" class="w-5 h-5 ms-2 rtl:rotate-180" aria-hidden="true" />
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <twig:Stepper:Indicator>3</twig:Stepper:Indicator>
        Review
    </twig:Stepper:Item>
</twig:Stepper>
```

### Timeline Stepper

Use this example to show the number of steps inside a timeline component using icons, title, and subtitle for each step.

```twig {"preview":true}
<div class="p-4">
    <twig:Stepper variant="timeline" aria-label="Steps">
        <twig:Stepper:Item state="completed">
            <twig:Stepper:Indicator>
                <twig:ux:icon name="flowbite:check-outline" class="w-5 h-5" aria-hidden="true" />
            </twig:Stepper:Indicator>
            <h3 class="font-medium leading-tight">Personal Info</h3>
            <p class="text-sm">Step details here</p>
        </twig:Stepper:Item>
        <twig:Stepper:Item>
            <twig:Stepper:Indicator>
                <twig:ux:icon name="flowbite:profile-card-outline" class="w-5 h-5" aria-hidden="true" />
            </twig:Stepper:Indicator>
            <h3 class="font-medium leading-tight">Account Info</h3>
            <p class="text-sm">Step details here</p>
        </twig:Stepper:Item>
        <twig:Stepper:Item>
            <twig:Stepper:Indicator>
                <twig:ux:icon name="flowbite:clipboard-list-outline" class="w-5 h-5" aria-hidden="true" />
            </twig:Stepper:Indicator>
            <h3 class="font-medium leading-tight">Review</h3>
            <p class="text-sm">Step details here</p>
        </twig:Stepper:Item>
        <twig:Stepper:Item>
            <twig:Stepper:Indicator>
                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-5 h-5" aria-hidden="true" />
            </twig:Stepper:Indicator>
            <h3 class="font-medium leading-tight">Confirmation</h3>
            <p class="text-sm">Step details here</p>
        </twig:Stepper:Item>
    </twig:Stepper>
</div>
```

### Stepper With Form

Use this example to show the stepper component next to a form layout and change the content based on which currently step your are completing.

```twig {"preview":true}
<twig:Stepper variant="progress" aria-label="Account setup steps" class="mb-8">
    <twig:Stepper:Item state="completed">
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:check-outline" class="w-5 h-5" aria-label="Sign in details" />
        </twig:Stepper:Indicator>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:profile-card-outline" class="w-5 h-5" aria-label="Account info" />
        </twig:Stepper:Indicator>
    </twig:Stepper:Item>
    <twig:Stepper:Item>
        <twig:Stepper:Indicator>
            <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-5 h-5" aria-label="Confirmation" />
        </twig:Stepper:Indicator>
    </twig:Stepper:Item>
</twig:Stepper>

<form class="max-w-sm">
    <h3 class="mb-6 text-lg font-medium leading-none text-heading">Sign In details</h3>
    <div class="mb-5">
        <twig:Label for="stepper-email" class="mb-2.5">Your email</twig:Label>
        <twig:Input type="email" id="stepper-email" class="px-3 py-2.5" placeholder="name@flowbite.com" required />
    </div>
    <div class="mb-5">
        <twig:Label for="stepper-password" class="mb-2.5">Your password</twig:Label>
        <twig:Input type="password" id="stepper-password" class="px-3 py-2.5" placeholder="••••••••" required />
    </div>
    <div class="flex items-start mb-5">
        <div class="flex items-center h-5">
            <twig:Checkbox id="stepper-remember" value="" required />
        </div>
        <twig:Label for="stepper-remember" class="ms-2 select-none">I agree with the <a href="#" class="text-fg-brand hover:underline">terms and conditions</a>.</twig:Label>
    </div>
    <twig:Button type="submit">Next Step: Payment Info</twig:Button>
</form>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Stepper variant="breadcrumb" dir="rtl" aria-label="خطوات">
        <twig:Stepper:Item state="current">
            <twig:Stepper:Indicator>1</twig:Stepper:Indicator>
            المعلومات الشخصية
            <twig:ux:icon name="flowbite:chevron-double-right-outline" class="w-5 h-5 ms-2 rtl:rotate-180" aria-hidden="true" />
        </twig:Stepper:Item>
        <twig:Stepper:Item>
            <twig:Stepper:Indicator>2</twig:Stepper:Indicator>
            معلومات الحساب
            <twig:ux:icon name="flowbite:chevron-double-right-outline" class="w-5 h-5 ms-2 rtl:rotate-180" aria-hidden="true" />
        </twig:Stepper:Item>
        <twig:Stepper:Item>
            <twig:Stepper:Indicator>3</twig:Stepper:Indicator>
            المراجعة
        </twig:Stepper:Item>
    </twig:Stepper>
    <twig:Stepper variant="breadcrumb" dir="rtl" aria-label="שלבים">
        <twig:Stepper:Item state="current">
            <twig:Stepper:Indicator>1</twig:Stepper:Indicator>
            פרטים אישיים
            <twig:ux:icon name="flowbite:chevron-double-right-outline" class="w-5 h-5 ms-2 rtl:rotate-180" aria-hidden="true" />
        </twig:Stepper:Item>
        <twig:Stepper:Item>
            <twig:Stepper:Indicator>2</twig:Stepper:Indicator>
            פרטי חשבון
            <twig:ux:icon name="flowbite:chevron-double-right-outline" class="w-5 h-5 ms-2 rtl:rotate-180" aria-hidden="true" />
        </twig:Stepper:Item>
        <twig:Stepper:Item>
            <twig:Stepper:Indicator>3</twig:Stepper:Indicator>
            סקירה
        </twig:Stepper:Item>
    </twig:Stepper>
</div>
```

## API Reference

::: api-reference
