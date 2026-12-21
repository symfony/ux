# Number Input

The number input component from Flowbite can be used to introduce numeric values inside a form such as for a quantity field, a ZIP code, a phone number, your credit card number, and more.

```twig {"preview":true}
<form class="max-w-sm mx-auto">
    <twig:Label for="number-input">Select a number:</twig:Label>
    <twig:Input type="number" id="number-input" class="px-3 py-2.5" placeholder="90210" required />
</form>
```

## Installation

::: installation

## Usage

```twig
<twig:Label for="quantity">Choose quantity:</twig:Label>
<twig:NumberInput variant="default | rounded" min="1" max="50" class="max-w-[9rem]">
    <twig:NumberInput:Decrement />
    <twig:NumberInput:Input id="quantity" value="5" />
    <twig:NumberInput:Increment />
</twig:NumberInput>
```

## Examples

### ZIP Code Input

Use this example with an icon and helper text to set a ZIP code value inside a form field by also applying the `pattern` attribute to validate the input using a regular expression for a 5 digit number.

```twig {"preview":true}
<form class="max-w-sm mx-auto">
    <twig:Label for="zip-input">ZIP code:</twig:Label>
    <div class="relative">
        <div class="absolute inset-y-0 start-0 top-0 flex items-center ps-3.5 pointer-events-none">
            <twig:ux:icon name="flowbite:map-pin-alt-outline" class="w-4 h-4 text-body" aria-hidden="true" />
        </div>
        <twig:Input type="text" id="zip-input" aria-describedby="helper-text-zip" class="ps-9 pe-3 py-2.5" placeholder="12345 or 12345-6789" pattern="^[0-9]{5}(-[0-9]{4})?$" required />
    </div>
    <p id="helper-text-zip" class="mt-2.5 text-sm text-body">Please select a 5 digit number from 0 to 9.</p>
</form>
```

### Phone Number

Use this example to set a phone number inside a form field based on the `type="tel"` attribute and a dropdown menu to select the country code.

```twig {"preview":true}
<div style="min-height: 360px">
    <form class="max-w-sm mx-auto">
        <div class="flex items-center -space-x-px shadow-xs rounded-base">
            <twig:Dropdown id="phone" class="contents">
                <twig:Dropdown:Trigger>
                    <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-fg-brand focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 focus:outline-none -me-px">
                        +1
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-54 min-w-0">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#" class="rounded-md">United States (+1)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Australia (+61)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">United Kingdom (+4)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">France (+33)</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">Canada (+1)</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <twig:Label for="phone-input" class="mb-2.5 sr-only">Phone number:</twig:Label>
            <div class="relative w-full focus-within:z-20">
                <input type="tel" id="phone-input" class="w-full z-20 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-e-base focus:outline-none focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 placeholder:text-body" pattern="[0-9]{3}-[0-9]{3}-[0-9]{4}" placeholder="123-456-7890" required />
            </div>
        </div>
    </form>
</div>
```

### Control Buttons

Use this example with control buttons to increment and decrement the value inside the input field. The `min` and `max` props of `NumberInput` enforce the limits when the user clicks on a button or types a value.

```twig {"preview":true}
<form class="max-w-xs mx-auto">
    <twig:Label for="quantity-input">Choose quantity:</twig:Label>
    <twig:NumberInput class="max-w-[9rem] shadow-xs rounded-base">
        <twig:NumberInput:Decrement />
        <twig:NumberInput:Input id="quantity-input" aria-describedby="helper-text-quantity" placeholder="999" required />
        <twig:NumberInput:Increment />
    </twig:NumberInput>
    <p id="helper-text-quantity" class="mt-2.5 text-sm text-body shrink-0">Please select a 5 digit number from 0 to 9.</p>
</form>
```

### Control Buttons With Icon

Use this example to also add an icon inside the input field to improve the user experience.

```twig {"preview":true}
<form class="max-w-xs mx-auto">
    <twig:Label for="bedrooms-input">Choose quantity:</twig:Label>
    <twig:NumberInput min="1" max="5" class="max-w-[11rem] shadow-xs rounded-base">
        <twig:NumberInput:Decrement />
        <twig:NumberInput:Input id="bedrooms-input" aria-describedby="helper-text-bedrooms" class="text-heading block pb-6 text-xs" value="3" required />
        <div class="absolute bottom-1 start-1/2 -translate-x-1/2 rtl:translate-x-1/2 flex items-center text-xs text-body-subtle space-x-1">
            <twig:ux:icon name="flowbite:bed-outline" class="w-3 h-3" aria-hidden="true" />
            <span>Bedrooms</span>
        </div>
        <twig:NumberInput:Increment />
    </twig:NumberInput>
    <p id="helper-text-bedrooms" class="mt-2.5 text-sm text-body">Please select the number of bedrooms.</p>
</form>
```

### Counter Input

Use this example as an alternative style to the control buttons example above.

```twig {"preview":true}
<form class="max-w-xs mx-auto">
    <twig:Label for="counter-input" class="mb-1.5">Choose quantity:</twig:Label>
    <twig:NumberInput variant="rounded">
        <twig:NumberInput:Decrement />
        <twig:NumberInput:Input id="counter-input" value="12" required />
        <twig:NumberInput:Increment />
    </twig:NumberInput>
</form>
```

### Currency Input

This component can be used to set a currency value inside a form field when you need to set a price.

```twig {"preview":true}
<div style="min-height: 290px">
    <form class="max-w-[18rem] mx-auto flex shadow-xs rounded-base -space-x-px">
        <twig:Label for="currency-input" class="mb-2.5 sr-only">Amount</twig:Label>
        <div class="relative w-full focus-within:z-20">
            <div class="absolute inset-y-0 start-0 top-0 flex items-center ps-3.5 pointer-events-none">
                <twig:ux:icon name="flowbite:cash-outline" class="w-4 h-4 text-body" aria-hidden="true" />
            </div>
            <input type="number" id="currency-input" class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-s-base focus:ring-4 focus:ring-brand-medium placeholder:text-body" placeholder="Enter amount" required />
        </div>
        <twig:Dropdown id="currency" class="contents">
            <twig:Dropdown:Trigger>
                <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-fg-brand focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-e-base text-sm px-4 py-2.5 focus:outline-none">
                    USD
                    <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                </button>
            </twig:Dropdown:Trigger>
            <twig:Dropdown:Content class="w-32 min-w-0">
                <twig:Dropdown:Group>
                    <twig:Dropdown:Item href="#" class="rounded-md">USD</twig:Dropdown:Item>
                    <twig:Dropdown:Item href="#" class="rounded-md">GBP</twig:Dropdown:Item>
                    <twig:Dropdown:Item href="#" class="rounded-md">EUR</twig:Dropdown:Item>
                    <twig:Dropdown:Item href="#" class="rounded-md">CAD</twig:Dropdown:Item>
                </twig:Dropdown:Group>
            </twig:Dropdown:Content>
        </twig:Dropdown>
    </form>
</div>
```

### Credit Card Input

Use this component to set the information needed when making an online transaction with a credit card by adding the card number, expiration date, and security code.

```twig {"preview":true}
<form class="max-w-sm mx-auto">
    <twig:Label for="card-number-input" class="sr-only">Card number:</twig:Label>
    <div class="relative">
        <twig:Input type="text" id="card-number-input" class="px-3 py-2.5 pe-9" placeholder="4242 4242 4242 4242" pattern="^4[0-9]{12}(?:[0-9]{3})?$" required />
        <div class="absolute inset-y-0 end-0 top-0 flex items-center pe-3.5 pointer-events-none">
            <twig:ux:icon name="flowbite:visa-solid" class="w-6 h-6 text-[#1434CB] dark:text-white" aria-hidden="true" />
        </div>
    </div>
    <div class="grid grid-cols-3 gap-4 my-4">
        <div class="relative max-w-sm col-span-2">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                <twig:ux:icon name="flowbite:calendar-month-outline" class="w-4 h-4 text-body" aria-hidden="true" />
            </div>
            <twig:Label for="card-expiration-input" class="sr-only">Card expiration date:</twig:Label>
            <twig:Input type="text" id="card-expiration-input" class="ps-9 pe-3 py-2.5" placeholder="12/23" required />
        </div>
        <div class="col-span-1">
            <twig:Label for="cvv-input" class="sr-only">Card CVV code:</twig:Label>
            <twig:Input type="number" id="cvv-input" class="px-3 py-2.5" placeholder="CVV" required />
        </div>
    </div>
    <twig:Button type="submit">Pay now</twig:Button>
</form>
```

### Pin Code Input

Use this example of a pin code input to set a 6 digit code. This can be used when setting up a new account or when making a payment and the code is sent via phone or email.

```twig {"preview":true}
<form class="max-w-sm mx-auto">
    <twig:NumberInput:Code class="mb-2">
        <twig:NumberInput:Digit id="code-1" label="First code" required />
        <twig:NumberInput:Digit id="code-2" label="Second code" required />
        <twig:NumberInput:Digit id="code-3" label="Third code" required />
        <twig:NumberInput:Digit id="code-4" label="Fourth code" required />
        <twig:NumberInput:Digit id="code-5" label="Fifth code" required />
        <twig:NumberInput:Digit id="code-6" label="Sixth code" required />
    </twig:NumberInput:Code>
    <p id="helper-text-code" class="mt-2.5 text-sm text-body">Please introduce the 6 digit code we sent via email.</p>
</form>
```

### Number Input With Slider

This example can be used to set the value of a number input field by sliding the range slider component or by typing the value in the input field.

```twig {"preview":true}
<div style="min-height: 290px">
    <form class="max-w-[24rem] mx-auto" data-controller="number-input-range">
        <div class="flex shadow-xs rounded-base -space-x-px mb-4">
            <twig:Label for="slider-currency-input" class="mb-2.5 sr-only">Amount</twig:Label>
            <twig:Dropdown id="slider-currency" class="contents">
                <twig:Dropdown:Trigger>
                    <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-fg-brand focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-s-base text-sm px-4 py-2.5 focus:outline-none -me-px">
                        USD
                        <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                    </button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-32 min-w-0">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#" class="rounded-md">USD</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">GBP</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">EUR</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#" class="rounded-md">CAD</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
            <div class="relative w-full focus-within:z-20">
                <div class="absolute inset-y-0 start-0 top-0 flex items-center ps-3.5 pointer-events-none">
                    <twig:ux:icon name="flowbite:dollar-outline" class="w-4 h-4 text-heading" aria-hidden="true" />
                </div>
                <input type="number" id="slider-currency-input" data-number-input-range-target="input" class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-e-base focus:ring-4 focus:ring-brand-medium placeholder:text-body" placeholder="Enter amount" value="1000" required />
            </div>
        </div>
        <div class="relative">
            <label for="price-range-input" class="sr-only">Default range</label>
            <input id="price-range-input" type="range" value="1000" min="100" max="1500" data-number-input-range-target="range" data-action="input->number-input-range#sync" class="w-full h-2 bg-neutral-quaternary rounded-lg appearance-none cursor-pointer">
            <span class="text-sm text-body absolute start-0 -bottom-6">Min ($100)</span>
            <span class="text-sm text-body absolute start-1/3 -translate-x-1/2 rtl:translate-x-1/2 -bottom-6">$500</span>
            <span class="text-sm text-body absolute start-2/3 -translate-x-1/2 rtl:translate-x-1/2 -bottom-6">$1000</span>
            <span class="text-sm text-body absolute end-0 -bottom-6">Max ($1500)</span>
        </div>
    </form>
</div>
```

### Convert Currency

Use this example of two number input fields and dropdowns to convert currency and even from fiat to crypto.

```twig {"preview":true}
<div style="min-height: 290px">
    <form class="max-w-xl mx-auto">
        <div class="space-x-0 space-y-4 sm:space-y-0 sm:space-x-4 flex items-center flex-col sm:flex-row mb-4">
            <div class="flex -space-x-px">
                <twig:Label for="fiat-currency-input" class="mb-2.5 sr-only">Fiat amount</twig:Label>
                <div class="relative w-full focus-within:z-20">
                    <input type="number" id="fiat-currency-input" class="block w-full bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-s-base focus:ring-4 focus:ring-brand-medium px-3 py-2.5 placeholder:text-body" placeholder="421 USD" required />
                </div>
                <twig:Dropdown id="fiat-currency" class="contents">
                    <twig:Dropdown:Trigger>
                        <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-fg-brand focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-e-base text-sm px-4 py-2.5 focus:outline-none">
                            USD
                            <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                        </button>
                    </twig:Dropdown:Trigger>
                    <twig:Dropdown:Content class="w-32 min-w-0">
                        <twig:Dropdown:Group>
                            <twig:Dropdown:Item href="#" class="rounded-md">USD</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#" class="rounded-md">GBP</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#" class="rounded-md">EUR</twig:Dropdown:Item>
                            <twig:Dropdown:Item href="#" class="rounded-md">CAD</twig:Dropdown:Item>
                        </twig:Dropdown:Group>
                    </twig:Dropdown:Content>
                </twig:Dropdown>
            </div>
            <twig:ux:icon name="flowbite:arrows-repeat-outline" class="w-4 h-4 text-body" aria-hidden="true" />
            <div class="flex -space-x-px">
                <twig:Label for="crypto-input" class="mb-2.5 sr-only">Crypto amount</twig:Label>
                <div class="relative w-full focus-within:z-20">
                    <input type="number" id="crypto-input" class="block w-full bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-s-base focus:ring-4 focus:ring-brand-medium px-3 py-2.5 placeholder:text-body" placeholder="0.323 BTC" required />
                </div>
                <twig:Dropdown id="crypto" class="contents">
                    <twig:Dropdown:Trigger>
                        <button type="button" {{ html_attr(dropdown_trigger_attrs) }} class="inline-flex items-center shrink-0 z-10 text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-fg-brand focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-e-base text-sm px-4 py-2.5 focus:outline-none">
                            BTC
                            <twig:ux:icon name="flowbite:angle-down-outline" class="w-4 h-4 ms-1.5" aria-hidden="true" />
                        </button>
                    </twig:Dropdown:Trigger>
                    <twig:Dropdown:Content class="w-32 min-w-0">
                        <twig:Dropdown:Group>
                            <twig:Dropdown:Item as="button" class="rounded-md">BTC</twig:Dropdown:Item>
                            <twig:Dropdown:Item as="button" class="rounded-md">ETH</twig:Dropdown:Item>
                            <twig:Dropdown:Item as="button" class="rounded-md">DOGE</twig:Dropdown:Item>
                            <twig:Dropdown:Item as="button" class="rounded-md">SOL</twig:Dropdown:Item>
                        </twig:Dropdown:Group>
                    </twig:Dropdown:Content>
                </twig:Dropdown>
            </div>
        </div>
        <div class="flex justify-between items-center flex-col sm:flex-row space-y-2 sm:space-y-0">
            <p class="text-sm text-body">Last update: 20:45 AM, November 20, 2023</p>
            <button type="reset" class="text-sm text-fg-brand inline-flex items-center font-medium hover:underline">
                Refresh
                <twig:ux:icon name="flowbite:refresh-outline" class="w-3 h-3 ms-1.5" aria-hidden="true" />
            </button>
        </div>
    </form>
</div>
```

### Advanced Control Buttons

This example can be used to add multiple number input fields with quantity selectors and control buttons to use for E-commerce UI similar to projects like AirBnb or Booking.

```twig {"preview":true}
<form class="max-w-xs mx-auto">
    <twig:Label for="advanced-bedrooms-input" class="sr-only">Choose bedrooms number:</twig:Label>
    <twig:NumberInput min="1" max="5" class="mb-2">
        <twig:NumberInput:Decrement />
        <twig:NumberInput:Input id="advanced-bedrooms-input" class="text-heading block pb-6 text-xs" value="2" required />
        <div class="absolute bottom-1 start-1/2 -translate-x-1/2 rtl:translate-x-1/2 flex items-center text-xs text-body space-x-1">
            <twig:ux:icon name="flowbite:bed-outline" class="w-3 h-3 text-body-subtle" aria-hidden="true" />
            <span>Bedrooms</span>
        </div>
        <twig:NumberInput:Increment />
    </twig:NumberInput>
    <twig:Label for="advanced-nights-input" class="sr-only">Choose number of nights:</twig:Label>
    <twig:NumberInput min="1" max="30" class="mb-2">
        <twig:NumberInput:Decrement />
        <twig:NumberInput:Input id="advanced-nights-input" class="text-heading block pb-6 text-xs" value="7" required />
        <div class="absolute bottom-1 start-1/2 -translate-x-1/2 rtl:translate-x-1/2 flex items-center text-xs text-body space-x-1">
            <twig:ux:icon name="flowbite:calendar-month-outline" class="w-3 h-3 text-body-subtle" aria-hidden="true" />
            <span>Night stays</span>
        </div>
        <twig:NumberInput:Increment />
    </twig:NumberInput>
    <twig:Label for="advanced-guests-input" class="sr-only">Choose guests:</twig:Label>
    <twig:NumberInput min="1" max="5">
        <twig:NumberInput:Decrement />
        <twig:NumberInput:Input id="advanced-guests-input" class="text-heading block pb-6 text-xs" value="3" required />
        <div class="absolute bottom-1 start-1/2 -translate-x-1/2 rtl:translate-x-1/2 flex items-center text-xs text-body space-x-1">
            <twig:ux:icon name="flowbite:users-group-outline" class="w-3 h-3 text-body-subtle" aria-hidden="true" />
            <span>Guests</span>
        </div>
        <twig:NumberInput:Increment />
    </twig:NumberInput>
</form>
```

### Min And Max Values

Use the `min` and `max` props of `NumberInput` to set the minimum and maximum values of the counter. These values are enforced whenever the user clicks on one of the buttons or types a value manually.

```twig {"preview":true}
<form class="max-w-xs mx-auto">
    <twig:Label for="limits-input">Choose quantity:</twig:Label>
    <twig:NumberInput min="1" max="50" class="max-w-[8rem]">
        <twig:NumberInput:Decrement />
        <twig:NumberInput:Input id="limits-input" aria-describedby="helper-text-limits" placeholder="999" value="5" required />
        <twig:NumberInput:Increment />
    </twig:NumberInput>
    <p id="helper-text-limits" class="mt-2.5 text-sm text-body">Please select a 5 digit number from 0 to 9.</p>
</form>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <form class="max-w-xs mx-auto w-full" dir="rtl">
        <twig:Label for="rtl-ar-input">اختر الكمية:</twig:Label>
        <twig:NumberInput min="1" max="50" class="max-w-[9rem] shadow-xs rounded-base">
            <twig:NumberInput:Decrement aria-label="إنقاص" />
            <twig:NumberInput:Input id="rtl-ar-input" value="5" required />
            <twig:NumberInput:Increment aria-label="زيادة" />
        </twig:NumberInput>
    </form>
    <form class="max-w-xs mx-auto w-full" dir="rtl">
        <twig:Label for="rtl-he-input">בחרו כמות:</twig:Label>
        <twig:NumberInput min="1" max="50" class="max-w-[9rem] shadow-xs rounded-base">
            <twig:NumberInput:Decrement aria-label="הפחתה" />
            <twig:NumberInput:Input id="rtl-he-input" value="5" required />
            <twig:NumberInput:Increment aria-label="הוספה" />
        </twig:NumberInput>
    </form>
</div>
```

## API Reference

::: api-reference
