# Device Mockup

Use the device mockup component to add content and screenshot previews of your application inside phone and tablet frames coded with Tailwind CSS and Flowbite.

```twig {"preview":true}
<twig:DeviceMockup device="phone">
    <img src="https://flowbite.com/docs/images/blocks/marketing-ui/hero/mockup-1-light.png" class="dark:hidden w-[272px] h-[572px]" alt="">
    <img src="https://flowbite.com/docs/images/blocks/marketing-ui/hero/mockup-1-dark.png" class="hidden dark:block w-[272px] h-[572px]" alt="">
</twig:DeviceMockup>
```

## Installation

::: installation

## Usage

```twig
<twig:DeviceMockup device="phone | iphone | android | tablet | laptop | desktop | smartwatch" color="neutral | brand">
    <img src="/screenshots/light.png" class="dark:hidden" alt="">
    <img src="/screenshots/dark.png" class="hidden dark:block" alt="">
</twig:DeviceMockup>
```

## Examples

### iPhone 12 (iOS)

Use the `iphone` device to clearly show that the preview of your application is being used on an iPhone with iOS.

```twig {"preview":true}
<twig:DeviceMockup device="iphone">
    <img src="https://flowbite.com/docs/images/blocks/marketing-ui/hero/mockup-2-light.png" class="dark:hidden w-[272px] h-[572px]" alt="">
    <img src="https://flowbite.com/docs/images/blocks/marketing-ui/hero/mockup-2-dark.png" class="hidden dark:block w-[272px] h-[572px]" alt="">
</twig:DeviceMockup>
```

### Google Pixel (Android)

Use the `android` device if you want to feature previews for Android gadgets.

```twig {"preview":true}
<twig:DeviceMockup device="android">
    <img src="https://flowbite.com/docs/images/blocks/marketing-ui/hero/mockup-1-light.png" class="dark:hidden w-[272px] h-[572px]" alt="">
    <img src="https://flowbite.com/docs/images/blocks/marketing-ui/hero/mockup-1-dark.png" class="hidden dark:block w-[272px] h-[572px]" alt="">
</twig:DeviceMockup>
```

### Tablet

Use the `tablet` device to show an application preview inside of a responsive tablet mockup.

```twig {"preview":true}
<twig:DeviceMockup device="tablet">
    <img src="https://flowbite.com/docs/images/device-mockups/tablet-mockup-image.png" class="dark:hidden h-[426px] md:h-[654px]" alt="">
    <img src="https://flowbite.com/docs/images/device-mockups/tablet-mockup-image-dark.png" class="hidden dark:block h-[426px] md:h-[654px]" alt="">
</twig:DeviceMockup>
```

### Laptop

Use the `laptop` device to show a screenshot of your application inside a laptop mockup.

```twig {"preview":true}
<twig:DeviceMockup device="laptop">
    <img src="https://flowbite.com/docs/images/device-mockups/laptop-screen.png" class="dark:hidden h-[156px] md:h-[278px] w-full rounded-lg" alt="">
    <img src="https://flowbite.com/docs/images/device-mockups/laptop-screen-dark.png" class="hidden dark:block h-[156px] md:h-[278px] w-full rounded-lg" alt="">
</twig:DeviceMockup>
```

### Desktop

Use the `desktop` device to show a preview of your application inside a desktop device such as an iMac.

```twig {"preview":true}
<twig:DeviceMockup device="desktop">
    <img src="https://flowbite.com/docs/images/device-mockups/screen-image-imac.png" class="dark:hidden h-[140px] md:h-[262px] w-full rounded-base" alt="">
    <img src="https://flowbite.com/docs/images/device-mockups/screen-image-imac-dark.png" class="hidden dark:block h-[140px] md:h-[262px] w-full rounded-base" alt="">
</twig:DeviceMockup>
```

### Smartwatch

Use the `smartwatch` device to showcase applications built for smartwatches.

```twig {"preview":true}
<twig:DeviceMockup device="smartwatch">
    <img src="https://flowbite.com/docs/images/device-mockups/watch-screen-image.png" class="dark:hidden h-[193px] w-[188px]" alt="">
    <img src="https://flowbite.com/docs/images/device-mockups/watch-screen-image-dark.png" class="hidden dark:block h-[193px] w-[188px]" alt="">
</twig:DeviceMockup>
```

### Mockup Colors

Use the `color` prop to apply the brand color from the selected Flowbite theme to the frame and buttons.

```twig {"preview":true}
<twig:DeviceMockup device="phone" color="brand">
    <img src="https://flowbite.com/docs/images/blocks/marketing-ui/hero/mockup-1-light.png" class="dark:hidden w-[272px] h-[572px]" alt="">
    <img src="https://flowbite.com/docs/images/blocks/marketing-ui/hero/mockup-1-dark.png" class="hidden dark:block w-[272px] h-[572px]" alt="">
</twig:DeviceMockup>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:DeviceMockup device="phone" dir="rtl">
        <div class="p-6 text-heading">
            <h3 class="mb-2 text-lg font-semibold">مرحبًا بك</h3>
            <p class="text-sm text-body">معاينة تطبيقك داخل إطار الهاتف.</p>
        </div>
    </twig:DeviceMockup>
    <twig:DeviceMockup device="phone" dir="rtl">
        <div class="p-6 text-heading">
            <h3 class="mb-2 text-lg font-semibold">ברוכים הבאים</h3>
            <p class="text-sm text-body">תצוגה מקדימה של היישום שלכם בתוך מסגרת הטלפון.</p>
        </div>
    </twig:DeviceMockup>
</div>
```

## API Reference

::: api-reference
