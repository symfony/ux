# Phone Input

Use the phone number input component from Flowbite to set a phone number inside a form field and use a dropdown menu to select the country code based on various styles, sizes and colors.

```twig {"preview":true}
<form class="max-w-sm mx-auto">
    <twig:Label for="phone-input" class="mb-2.5">Phone number:</twig:Label>
    <twig:PhoneInput id="phone-input" aria-describedby="helper-text-explanation" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
    <p id="helper-text-explanation" class="mt-2.5 text-sm text-body">Select a phone number that matches the format.</p>
</form>
```

## Installation

::: installation

## Usage

```twig
<twig:Label for="phone">Phone number:</twig:Label>
<twig:PhoneInput id="phone" name="phone" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
```

## Examples

### Phone Input Country Code

Select the country code from a dropdown menu, set the phone number inside an input field and use the `pattern` attribute to validate the phone number.

```twig {"preview":true}
<div style="min-height: 360px">
    <form class="max-w-sm mx-auto">
        <div class="flex items-center -space-x-px shadow-xs rounded-base">
            <twig:Dropdown id="phone-country-code" class="contents">
                <twig:Dropdown:Trigger>
                    <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 focus:outline-none -me-px">
                        +1
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-54 min-w-0">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#" class="rounded-md">United States (+1)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Australia (+61)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">United Kingdom (+44)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">France (+33)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Canada (+1)</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <twig:Label for="phone-input-country-code" class="mb-2.5 sr-only">Phone number:</twig:Label>
            <div class="relative w-full focus-within:z-20">
                <input type="tel" id="phone-input-country-code" class="w-full z-20 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-e-base focus:outline-none focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 placeholder:text-body" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
            </div>
        </div>
    </form>
</div>
```

### Floating Label Input

Set a phone number inside an input field with a floating label inspired by Material UI from Google.

```twig {"preview":true}
<form class="max-w-xs mx-auto">
    <div class="relative">
        <span class="absolute start-0 bottom-3 text-body">
            <twig:ux:icon name="flowbite:phone-outline" class="w-4 h-4 rtl:rotate-[270deg]" aria-hidden="true" />
        </span>
        <input type="tel" id="floating-phone-number" class="block py-2.5 ps-6 pe-0 w-full text-sm text-heading bg-transparent border-0 border-b-2 border-default-medium appearance-none focus:outline-none focus:ring-0 focus:shadow-[0_4px_0_var(--color-brand-medium)] peer" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder=" " />
        <label for="floating-phone-number" class="absolute text-sm text-body duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-placeholder-shown:start-6 peer-focus:start-0 peer-focus:text-fg-brand peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto">Phone number</label>
    </div>
</form>
```

### Verification Code Input

Use this example to send a verification code to the user's phone number for authentication.

```twig {"preview":true}
<div style="min-height: 360px">
    <form class="max-w-sm mx-auto">
        <div class="flex items-center -space-x-px shadow-xs rounded-base">
            <twig:Dropdown id="phone-verification" class="contents">
                <twig:Dropdown:Trigger>
                    <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 focus:outline-none -me-px">
                        +1
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-54 min-w-0">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#" class="rounded-md">United States (+1)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Australia (+61)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">United Kingdom (+44)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">France (+33)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Canada (+1)</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <twig:Label for="phone-input-verification" class="mb-2.5 sr-only">Phone number:</twig:Label>
            <div class="relative w-full focus-within:z-20">
                <input type="tel" id="phone-input-verification" class="w-full z-20 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-e-base focus:outline-none focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 placeholder:text-body" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
            </div>
        </div>
        <p id="helper-text-verification" class="mt-2.5 mb-4 text-sm text-body">We will send you an SMS with a verification code.</p>
        <twig:Button type="submit" class="w-full">Send verification code</twig:Button>
    </form>
</div>
```

### Phone Number Select

Use this example to select one of your saved phone numbers from an application with a copy-paste feature.

```twig {"preview":true}
<div style="min-height: 200px">
    <form class="max-w-sm mx-auto">
        <div class="mb-2.5 flex justify-between items-center">
            <twig:Label for="phone-numbers">Primary phone number:</twig:Label>
            <a href="#" class="text-fg-brand text-xs font-medium hover:underline">Manage numbers</a>
        </div>
        <twig:Clipboard id="phone-numbers" class="flex items-center shadow-xs rounded-base">
            <div class="relative w-full focus-within:z-20">
                <twig:Clipboard:Target>
                    <select {{ html_attr(clipboard_target_attrs) }} aria-describedby="helper-text-phone-numbers" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-s-base border-e-0 focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 placeholder:text-body">
                        <option selected value="+1 234 456 7890">+1 234 456 7890</option>
                        <option value="+1 456 234 7890">+1 456 234 7890</option>
                        <option value="+1 432 621 3163">+1 432 621 3163</option>
                    </select>
                </twig:Clipboard:Target>
            </div>
            <twig:Tooltip id="phone-numbers">
                <twig:Tooltip:Trigger>
                    <twig:Clipboard:Trigger>
                        <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="shrink-0 z-10 flex items-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-e-base text-sm px-4 h-[42px] focus:outline-none">
                            <twig:Clipboard:Default>
                                <twig:ux:icon name="flowbite:clipboard-list-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copy number</span>
                            </twig:Clipboard:Default>
                            <twig:Clipboard:Success>
                                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copied!</span>
                            </twig:Clipboard:Success>
                        </button>
                    </twig:Clipboard:Trigger>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>
                    <twig:Clipboard:Default>Copy number</twig:Clipboard:Default>
                    <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                </twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:Clipboard>
        <p id="helper-text-phone-numbers" class="mt-2.5 text-sm text-body">Please set your primary phone number.</p>
    </form>
</div>
```

### Authentication Form

Use this example to authenticate users with a login form using a phone number instead of an email address.

```twig {"preview":true}
<div style="min-height: 390px">
    <form class="max-w-sm mx-auto">
        <twig:Label for="phone-input-auth" class="mb-2.5">Phone number</twig:Label>
        <div class="flex items-center -space-x-px shadow-xs rounded-base">
            <twig:Dropdown id="phone-auth" class="contents">
                <twig:Dropdown:Trigger>
                    <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 focus:outline-none -me-px">
                        +1
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-54 min-w-0">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#" class="rounded-md">United States (+1)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Australia (+61)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">United Kingdom (+44)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">France (+33)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Canada (+1)</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <div class="relative w-full focus-within:z-20">
                <input type="tel" id="phone-input-auth" class="w-full z-20 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-e-base focus:outline-none focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 placeholder:text-body" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
            </div>
        </div>
        <div class="mt-4">
            <twig:Label for="password" class="mb-2.5">Your password</twig:Label>
            <twig:Input type="password" name="password" id="password" placeholder="••••••••" class="px-3 py-2.5" required />
        </div>
        <div class="flex items-center mt-4 mb-4">
            <twig:Checkbox id="terms" required />
            <label for="terms" class="text-body ms-2 text-sm">I accept the <a class="font-medium text-fg-brand hover:underline" href="#">Terms and Conditions</a></label>
        </div>
        <twig:Button type="submit" class="w-full">Sign Up</twig:Button>
    </form>
</div>
```

### Advanced Phone Verification

Use this example to verify a phone number via SMS or phone call using a dropdown component.

```twig {"preview":true}
<div style="min-height: 360px">
    <form class="max-w-sm mx-auto">
        <div class="flex items-center mt-2 shadow-xs rounded-base">
            <twig:Dropdown id="phone-advanced" class="contents">
                <twig:Dropdown:Trigger>
                    <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 focus:outline-none -me-px">
                        +1
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-54 min-w-0">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#" class="rounded-md">United States (+1)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Australia (+61)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">United Kingdom (+44)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">France (+33)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Canada (+1)</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <twig:Label for="phone-input-advanced" class="sr-only">Phone number:</twig:Label>
            <div class="relative w-full focus-within:z-20">
                <input type="tel" id="phone-input-advanced" aria-describedby="helper-text-advanced" class="bg-neutral-secondary-medium border border-s-0 border-e-0 border-default-medium text-heading text-sm focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 placeholder:text-body" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
            </div>
            <twig:Dropdown id="phone-advanced-option" class="contents">
                <twig:Dropdown:Trigger>
                    <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-e-base text-sm px-4 py-2.5 focus:outline-none">
                        Send SMS
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-36 min-w-0">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item as="button" class="rounded-md">Send SMS</twig:Dropdown:Item>
                        <twig:Dropdown:Item as="button" class="rounded-md">Call</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
        </div>
        <twig:Button type="submit" class="mt-4 w-full">Activate account</twig:Button>
    </form>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <form class="max-w-sm mx-auto w-full" dir="rtl">
        <twig:Label for="phone-input-ar" class="mb-2.5">رقم الهاتف:</twig:Label>
        <twig:PhoneInput id="phone-input-ar" aria-describedby="helper-text-ar" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
        <p id="helper-text-ar" class="mt-2.5 text-sm text-body">اختر رقم هاتف يطابق الصيغة.</p>
    </form>
    <form class="max-w-sm mx-auto w-full" dir="rtl">
        <twig:Label for="phone-input-he" class="mb-2.5">מספר טלפון:</twig:Label>
        <twig:PhoneInput id="phone-input-he" aria-describedby="helper-text-he" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
        <p id="helper-text-he" class="mt-2.5 text-sm text-body">בחרו מספר טלפון התואם לפורמט.</p>
    </form>
</div>
```

## API Reference

::: api-reference
