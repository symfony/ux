# Banner

Use the banner component to show marketing messages and CTA buttons at the top or bottom side of your website based on the utility classes from Tailwind CSS.

```twig {"preview":true}
<div style="min-height: 288px">
    <twig:Banner>
        <div class="flex items-center mx-auto">
            <p class="flex items-center text-sm font-normal text-body">
                <span class="inline-flex items-center justify-center w-6 h-6 shrink-0 me-2.5 bg-neutral-tertiary rounded-full">
                    <twig:ux:icon name="flowbite:bullhorn-outline" class="w-3.5 h-3.5 text-body" aria-hidden="true" />
                    <span class="sr-only">Bullhorn</span>
                </span>
                <span>New brand identity has been launched for the <a href="https://flowbite.com" class="inline font-medium text-fg-brand underline hover:no-underline">Flowbite Library</a></span>
            </p>
        </div>
        <div class="flex items-center">
            <twig:Banner:Close />
        </div>
    </twig:Banner>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Banner position="top | bottom">
    <p class="text-sm text-body">New brand identity has been launched.</p>
    <twig:Banner:Close />
</twig:Banner>
```

## Examples

### Bottom Banner Position

This example can be used to position the sticky banner to the bottom side of the page instead of the top side.

```twig {"preview":true}
<div style="min-height: 288px">
    <twig:Banner position="bottom">
        <div class="flex items-center mx-auto">
            <p class="flex items-center text-sm font-normal text-body">
                <span class="inline-flex items-center justify-center w-6 h-6 shrink-0 me-2.5 bg-neutral-tertiary rounded-full">
                    <twig:ux:icon name="flowbite:sale-percent-outline" class="w-3.5 h-3.5 text-body" aria-hidden="true" />
                    <span class="sr-only">Discount</span>
                </span>
                <span>Get 5% commission per sale <a href="https://flowbite.com" class="flex items-center ms-0 text-sm font-medium text-fg-brand md:ms-1 md:inline-flex hover:underline">Become a partner
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1" aria-hidden="true" />
                    </a>
                </span>
            </p>
        </div>
        <div class="flex items-center">
            <twig:Banner:Close />
        </div>
    </twig:Banner>
</div>
```

### Marketing CTA Banner

Use this example to show a text message for announcement with a CTA link, an icon element and a close button to dismiss the banner. Set a different width by using the `max-w-{*}` utility classes from Tailwind CSS.

```twig {"preview":true}
<div style="min-height: 288px">
    <twig:Banner class="top-6 start-auto left-1/2 flex-col md:flex-row w-[calc(100%-2rem)] -translate-x-1/2 border rounded-base shadow-xs lg:max-w-7xl">
        <div class="flex flex-col items-start mb-3 me-4 md:items-center md:flex-row md:mb-0">
            <a href="https://flowbite.com/" class="flex items-center mb-2 border-default md:pe-4 md:me-4 md:border-e md:mb-0">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-6 me-2" alt="Flowbite Logo">
                <span class="text-heading self-center text-lg font-semibold whitespace-nowrap">Flowbite</span>
            </a>
            <p class="flex items-center text-sm font-normal text-body">Build websites even faster with components on top of Tailwind</p>
        </div>
        <div class="flex items-center shrink-0">
            <twig:Button size="xs" class="me-2">Sign Up</twig:Button>
            <twig:Banner:Close class="hidden md:inline-flex" />
            <twig:Button variant="tertiary" size="xs" class="md:hidden" data-action="click->banner#close">Close</twig:Button>
        </div>
    </twig:Banner>
</div>
```

### Newsletter Sign-up Banner

This example can be used to encourage your website visitors to sign up to your email newsletter by showing an inline form inside the sticky banner on the top side of your page.

```twig {"preview":true}
<div style="min-height: 288px">
    <twig:Banner>
        <div class="flex items-center shrink-0 w-full mx-auto sm:w-auto">
            <form class="flex flex-col items-center w-full md:flex-row md:space-x-4 space-y-4 md:space-y-0">
                <twig:Label for="newsletter-banner-email" class="shrink-0 mb-4 me-auto md:mb-0 md:me-4 md:m-0">Sign up now</twig:Label>
                <twig:Input type="email" id="newsletter-banner-email" class="md:w-64 px-3 py-2.5" placeholder="Enter your email" required />
                <twig:Button type="submit" class="w-full md:w-auto">Subscribe</twig:Button>
            </form>
        </div>
        <div class="flex items-center absolute top-2.5 end-2.5 md:relative md:top-auto md:end-auto">
            <twig:Banner:Close />
        </div>
    </twig:Banner>
</div>
```

### Informational Banner

This example can be used to share important information with your website visitors by showing a heading and a paragraph inside the sticky banner and two CTA buttons with links.

```twig {"preview":true}
<div style="min-height: 288px">
    <twig:Banner class="flex-col md:flex-row bg-neutral-secondary-soft">
        <div class="mb-4 md:mb-0 md:me-4">
            <h2 class="mb-1 text-base font-semibold text-heading">Integration is the key</h2>
            <p class="flex items-center text-sm font-normal text-body">You can integrate Flowbite with many tools to make your work even more efficient and lightning fast based on Tailwind.</p>
        </div>
        <div class="flex items-center shrink-0 space-x-2">
            <twig:Button size="xs">Sign Up</twig:Button>
            <twig:Banner:Close />
        </div>
    </twig:Banner>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div style="min-height: 288px">
    <twig:Banner dir="rtl">
        <div class="flex items-center mx-auto">
            <p class="flex items-center text-sm font-normal text-body">
                <span class="inline-flex items-center justify-center w-6 h-6 shrink-0 me-2.5 bg-neutral-tertiary rounded-full">
                    <twig:ux:icon name="flowbite:bullhorn-outline" class="w-3.5 h-3.5 text-body" aria-hidden="true" />
                    <span class="sr-only">مكبر الصوت</span>
                </span>
                <span>تم إطلاق هوية جديدة للعلامة التجارية لـ <a href="https://flowbite.com" class="inline font-medium text-fg-brand underline hover:no-underline">مكتبة Flowbite</a></span>
            </p>
        </div>
        <div class="flex items-center">
            <twig:Banner:Close />
        </div>
    </twig:Banner>
    <twig:Banner dir="rtl" position="bottom">
        <div class="flex items-center mx-auto">
            <p class="flex items-center text-sm font-normal text-body">
                <span class="inline-flex items-center justify-center w-6 h-6 shrink-0 me-2.5 bg-neutral-tertiary rounded-full">
                    <twig:ux:icon name="flowbite:bullhorn-outline" class="w-3.5 h-3.5 text-body" aria-hidden="true" />
                    <span class="sr-only">רמקול</span>
                </span>
                <span>זהות מותג חדשה הושקה עבור <a href="https://flowbite.com" class="inline font-medium text-fg-brand underline hover:no-underline">ספריית Flowbite</a></span>
            </p>
        </div>
        <div class="flex items-center">
            <twig:Banner:Close />
        </div>
    </twig:Banner>
</div>
```

## API Reference

::: api-reference
