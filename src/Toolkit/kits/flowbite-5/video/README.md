# Video

Use the video component to configure an embedded video player using native HTML 5 functionality based on the utility classes from Tailwind CSS.

```twig {"preview":true}
<twig:Video controls>
    <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
    Your browser does not support the video tag.
</twig:Video>
```

## Installation

::: installation

## Usage

```twig
<twig:Video controls autoplay muted class="w-full">
    <source src="/videos/intro.mp4" type="video/mp4">
    Your browser does not support the video tag.
</twig:Video>
```

## Examples

### Autoplay

Use the `autoplay` attribute on the video component to automatically start the video when the page has been loaded.

```twig {"preview":true}
<twig:Video autoplay controls>
    <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
    Your browser does not support the video tag.
</twig:Video>
```

### Muted

Use the `muted` attribute together with the `autoplay` option to start the video while the sound is muted.

```twig {"preview":true}
<twig:Video autoplay muted controls>
    <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
    Your browser does not support the video tag.
</twig:Video>
```

### Width

Use the `w-{size}` class to set the width of the video component.

```twig {"preview":true}
<twig:Video class="w-96" controls>
    <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
    Your browser does not support the video tag.
</twig:Video>
```

### Height

Use the `h-{size}` class to set the height of the video player.

```twig {"preview":true}
<twig:Video class="h-80 w-auto" controls>
    <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
    Your browser does not support the video tag.
</twig:Video>
```

### Responsive

Use the following example to make the video responsive across all devices and viewports.

```twig {"preview":true}
<twig:Video class="w-full h-auto max-w-full" controls>
    <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
    Your browser does not support the video tag.
</twig:Video>
```

### Custom Styles

Customize the video player appearance using the utility classes from Tailwind CSS such as `rounded-{size}` or `border` to set rounded corners and border.

```twig {"preview":true}
<twig:Video class="w-full h-auto max-w-full border border-default" controls>
    <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
    Your browser does not support the video tag.
</twig:Video>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Video dir="rtl" controls>
        <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
        المتصفح الذي تستخدمه لا يدعم وسم الفيديو.
    </twig:Video>
    <twig:Video dir="rtl" controls>
        <source src="https://flowbite.com/docs/videos/flowbite.mp4" type="video/mp4">
        הדפדפן שלכם אינו תומך בתג הווידאו.
    </twig:Video>
</div>
```

## API Reference

::: api-reference
