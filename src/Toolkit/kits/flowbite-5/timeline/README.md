# Timeline

The timeline component can be used to show series of data in a chronological order for use cases such as activity feeds, user actions, application updates, and more.

```twig {"preview":true}
<twig:Timeline>
    <twig:Timeline:Item class="ms-4">
        <twig:Timeline:Point />
        <twig:Timeline:Time>February 2022</twig:Timeline:Time>
        <twig:Timeline:Title>Application UI code in Tailwind CSS</twig:Timeline:Title>
        <twig:Timeline:Body class="mb-4">Get access to over 20+ pages including a dashboard layout, charts, kanban board, calendar, and pre-order E-commerce &amp; Marketing pages.</twig:Timeline:Body>
        <twig:Button as="a" href="#" variant="secondary">
            Learn more
            <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
        </twig:Button>
    </twig:Timeline:Item>
    <twig:Timeline:Item class="ms-4">
        <twig:Timeline:Point />
        <twig:Timeline:Time>March 2022</twig:Timeline:Time>
        <twig:Timeline:Title>Marketing UI design in Figma</twig:Timeline:Title>
        <twig:Timeline:Body>All of the pages and components are first designed in Figma and we keep a parity between the two versions even as we update the project.</twig:Timeline:Body>
    </twig:Timeline:Item>
    <twig:Timeline:Item class="ms-4">
        <twig:Timeline:Point />
        <twig:Timeline:Time>April 2022</twig:Timeline:Time>
        <twig:Timeline:Title>E-Commerce UI code in Tailwind CSS</twig:Timeline:Title>
        <twig:Timeline:Body>Get started with dozens of web components and interactive elements built on top of Tailwind CSS.</twig:Timeline:Body>
    </twig:Timeline:Item>
</twig:Timeline>
```

## Installation

::: installation

## Usage

```twig
<twig:Timeline orientation="vertical">
    <twig:Timeline:Item>
        <twig:Timeline:Point variant="dot | icon | avatar" />
        <twig:Timeline:Time variant="default | gray | brand">February 2022</twig:Timeline:Time>
        <twig:Timeline:Title>Title</twig:Timeline:Title>
        <twig:Timeline:Body>Description</twig:Timeline:Body>
    </twig:Timeline:Item>
</twig:Timeline>
```

## Examples

### Vertical Timeline

Use this vertical timeline component with icons and badges to show a more advanced set of data.

```twig {"preview":true}
<twig:Timeline>
    <twig:Timeline:Item>
        <twig:Timeline:Point variant="icon">
            <twig:ux:icon name="flowbite:calendar-month-outline" class="w-3 h-3 text-fg-brand-strong" aria-hidden="true" />
        </twig:Timeline:Point>
        <twig:Timeline:Time variant="gray">March 13th, 2025</twig:Timeline:Time>
        <twig:Timeline:Title class="flex items-center mb-1">
            Flowbite Application UI v2.0.0
            <twig:Badge as="span" variant="brand" border="bordered" class="ms-2">Latest</twig:Badge>
        </twig:Timeline:Title>
        <twig:Timeline:Body class="mb-4">Get access to over 20+ pages including a dashboard layout, charts, kanban board, calendar, and pre-order E-commerce &amp; Marketing pages.</twig:Timeline:Body>
        <twig:Button as="a" href="#" variant="secondary">
            <twig:ux:icon name="flowbite:file-zip-outline" class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true" />
            Download ZIP
        </twig:Button>
    </twig:Timeline:Item>
    <twig:Timeline:Item>
        <twig:Timeline:Point variant="icon">
            <twig:ux:icon name="flowbite:calendar-month-outline" class="w-3 h-3 text-fg-brand-strong" aria-hidden="true" />
        </twig:Timeline:Point>
        <twig:Timeline:Time variant="gray">January 09th, 2025</twig:Timeline:Time>
        <twig:Timeline:Title>Flowbite Figma v1.3.0</twig:Timeline:Title>
        <twig:Timeline:Body>All of the pages and components are first designed in Figma and we keep a parity between the two versions even as we update the project.</twig:Timeline:Body>
    </twig:Timeline:Item>
    <twig:Timeline:Item>
        <twig:Timeline:Point variant="icon">
            <twig:ux:icon name="flowbite:calendar-month-outline" class="w-3 h-3 text-fg-brand-strong" aria-hidden="true" />
        </twig:Timeline:Point>
        <twig:Timeline:Time variant="gray">October 14th, 2024</twig:Timeline:Time>
        <twig:Timeline:Title>Flowbite Library v1.2.2</twig:Timeline:Title>
        <twig:Timeline:Body>Get started with dozens of web components and interactive elements built on top of Tailwind CSS.</twig:Timeline:Body>
    </twig:Timeline:Item>
</twig:Timeline>
```

### Stepper Timeline

Use this horizontally aligned timeline component to show a series of data in a chronological order.

```twig {"preview":true}
<twig:Timeline orientation="horizontal">
    <twig:Timeline:Item>
        <twig:Timeline:Point>
            <twig:ux:icon name="flowbite:calendar-month-outline" class="w-3 h-3 text-fg-brand-strong" aria-hidden="true" />
        </twig:Timeline:Point>
        <div class="mt-3 sm:pe-8">
            <twig:Timeline:Time variant="gray">January 09th, 2025</twig:Timeline:Time>
            <twig:Timeline:Title>Flowbite Library v1.0.0</twig:Timeline:Title>
            <twig:Timeline:Body class="mb-4">Get started with dozens of web components and interactive elements.</twig:Timeline:Body>
            <twig:Button variant="secondary" size="sm">Read more</twig:Button>
        </div>
    </twig:Timeline:Item>
    <twig:Timeline:Item>
        <twig:Timeline:Point>
            <twig:ux:icon name="flowbite:calendar-month-outline" class="w-3 h-3 text-fg-brand-strong" aria-hidden="true" />
        </twig:Timeline:Point>
        <div class="mt-3 sm:pe-8">
            <twig:Timeline:Time variant="gray">March 14th, 2025</twig:Timeline:Time>
            <twig:Timeline:Title>Flowbite Library v1.2.0</twig:Timeline:Title>
            <twig:Timeline:Body class="mb-4">Get started with dozens of web components and interactive elements.</twig:Timeline:Body>
            <twig:Button variant="secondary" size="sm">Read more</twig:Button>
        </div>
    </twig:Timeline:Item>
    <twig:Timeline:Item>
        <twig:Timeline:Point>
            <twig:ux:icon name="flowbite:calendar-month-outline" class="w-3 h-3 text-fg-brand-strong" aria-hidden="true" />
        </twig:Timeline:Point>
        <div class="mt-3 sm:pe-8">
            <twig:Timeline:Time variant="gray">September 26th, 2025</twig:Timeline:Time>
            <twig:Timeline:Title>Flowbite Library v1.3.0</twig:Timeline:Title>
            <twig:Timeline:Body class="mb-4">Get started with dozens of web components and interactive elements.</twig:Timeline:Body>
            <twig:Button variant="secondary" size="sm">Read more</twig:Button>
        </div>
    </twig:Timeline:Item>
</twig:Timeline>
```

### Activity Log

This component can be used to show the timeline of a user's activity history inside your application by using an avatar, datetime, description, and links to specific pages.

```twig {"preview":true}
<twig:Timeline>
    <twig:Timeline:Item>
        <twig:Timeline:Point variant="avatar">
            <img class="rounded-full shadow-lg" src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie image">
        </twig:Timeline:Point>
        <div class="items-center justify-between p-4 bg-neutral-primary-soft border border-default rounded-base shadow-xs sm:flex">
            <twig:Timeline:Time variant="brand" class="sm:order-last mb-1 sm:mb-0">just now</twig:Timeline:Time>
            <div class="text-body"><a href="#" class="font-medium text-heading hover:underline">Bonnie Green</a> moved <a href="#" class="font-medium text-heading hover:underline">Jese Leos</a> to <twig:Badge as="span" variant="gray" border="bordered">Funny Group</twig:Badge></div>
        </div>
    </twig:Timeline:Item>
    <twig:Timeline:Item>
        <twig:Timeline:Point variant="avatar">
            <img class="rounded-full shadow-lg" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="Thomas Lean image">
        </twig:Timeline:Point>
        <div class="p-4 bg-neutral-primary-soft border border-default rounded-base shadow-xs">
            <div class="items-center justify-between mb-3 sm:flex">
                <twig:Timeline:Time variant="brand" class="sm:order-last mb-1 sm:mb-0">2 hours ago</twig:Timeline:Time>
                <div class="text-body">Thomas Lean commented on <a href="#" class="font-medium text-heading hover:underline">Flowbite Pro</a></div>
            </div>
            <div class="p-3 text-xs italic font-normal text-body border border-default-medium rounded-base bg-neutral-secondary-medium">Hi ya'll! I wanted to share a webinar zeroheight is having regarding how to best measure your design system! This is the second session of our new webinar series on #DesignSystems discussions where we'll be speaking about Measurement.</div>
            <div class="flex items-center space-x-3 mt-4">
                <twig:Button variant="secondary" size="sm">View comment</twig:Button>
                <twig:Button size="sm">
                    <twig:ux:icon name="flowbite:reply-outline" class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true" />
                    Reply
                </twig:Button>
            </div>
        </div>
    </twig:Timeline:Item>
    <twig:Timeline:Item>
        <twig:Timeline:Point variant="avatar">
            <img class="rounded-full shadow-lg" src="https://flowbite.com/docs/images/people/profile-picture-1.jpg" alt="Jese Leos image">
        </twig:Timeline:Point>
        <div class="items-center justify-between p-4 bg-neutral-primary-soft border border-default rounded-base shadow-xs sm:flex">
            <twig:Timeline:Time variant="brand" class="sm:order-last mb-1 sm:mb-0">3 hours ago</twig:Timeline:Time>
            <div class="text-body"><a href="#" class="font-medium text-heading hover:underline">Bonnie Green</a> moved <a href="#" class="font-medium text-heading hover:underline">Jese Leos</a> to <twig:Badge as="span" variant="gray" border="bordered">Funny Group</twig:Badge></div>
        </div>
    </twig:Timeline:Item>
</twig:Timeline>
```

### Grouped Timeline

Use this component to group multiple data entries inside a single date and show elements like the avatar, title, description, tag and link to a relevant page.

```twig {"preview":true}
<div class="p-5 bg-neutral-secondary-soft border border-default rounded-base mb-4">
    <twig:Timeline:Time class="text-lg font-semibold text-heading leading-normal">January 15th, 2025</twig:Timeline:Time>
    <ol class="mt-3 divide-y divide-default">
        <li>
            <a href="#" class="items-center block p-3 sm:flex hover:bg-neutral-tertiary">
                <img class="w-12 h-12 mb-3 me-3 rounded-full sm:mb-0" src="https://flowbite.com/docs/images/people/profile-picture-4.jpg" alt="Laura Romeros image">
                <div class="text-body">
                    <div class="text-base font-normal mb-1"><span class="font-medium text-heading">Laura Romeros</span> likes <span class="font-medium text-heading">Bonnie Green's</span> post in <span class="font-medium text-heading">How to start with Flowbite library</span></div>
                    <div class="text-sm font-normal mb-2">"I wanted to share a webinar zeroheight."</div>
                    <twig:Badge as="span" variant="gray" border="bordered" class="bg-neutral-primary-medium">
                        <twig:ux:icon name="flowbite:eye-slash-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Private
                    </twig:Badge>
                </div>
            </a>
        </li>
        <li>
            <a href="#" class="items-center block p-3 sm:flex hover:bg-neutral-tertiary">
                <img class="w-12 h-12 mb-3 me-3 rounded-full sm:mb-0" src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="Mike Willi image">
                <div>
                    <div class="text-base font-normal text-body mb-2"><span class="font-medium text-heading">Mike Willi</span> react to <span class="font-medium text-heading">Thomas Lean's</span> comment</div>
                    <twig:Badge as="span" variant="gray" border="bordered" class="bg-neutral-primary-medium">
                        <twig:ux:icon name="flowbite:eye-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Public
                    </twig:Badge>
                </div>
            </a>
        </li>
        <li>
            <a href="#" class="items-center block p-3 sm:flex hover:bg-neutral-tertiary">
                <img class="w-12 h-12 mb-3 me-3 rounded-full sm:mb-0" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="Jese Leos image">
                <div class="text-body">
                    <div class="text-base font-normal mb-1"><span class="font-medium text-heading">Jese Leos</span> likes <span class="font-medium text-heading">Bonnie Green's</span> post in <span class="font-medium text-heading">How to start with Flowbite library</span></div>
                    <div class="text-sm font-normal mb-2">"I wanted to share a webinar zeroheight."</div>
                    <twig:Badge as="span" variant="gray" border="bordered" class="bg-neutral-primary-medium">
                        <twig:ux:icon name="flowbite:eye-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Public
                    </twig:Badge>
                </div>
            </a>
        </li>
        <li>
            <a href="#" class="items-center block p-3 sm:flex hover:bg-neutral-tertiary">
                <img class="w-12 h-12 mb-3 me-3 rounded-full sm:mb-0" src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image">
                <div class="text-body">
                    <div class="text-base font-normal mb-1"><span class="font-medium text-heading">Bonnie Green</span> likes <span class="font-medium text-heading">Bonnie Green's</span> post in <span class="font-medium text-heading">Top figma designs</span></div>
                    <div class="text-sm font-normal mb-2">"I wanted to share a webinar zeroheight."</div>
                    <twig:Badge as="span" variant="gray" border="bordered" class="bg-neutral-primary-medium">
                        <twig:ux:icon name="flowbite:eye-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Public
                    </twig:Badge>
                </div>
            </a>
        </li>
    </ol>
</div>
<div class="p-5 bg-neutral-secondary-soft border border-default rounded-base mb-4">
    <twig:Timeline:Time class="text-lg font-semibold text-heading leading-normal">January 13th, 2025</twig:Timeline:Time>
    <ol class="mt-3 divide-y divide-default">
        <li>
            <a href="#" class="items-center block p-3 sm:flex hover:bg-neutral-tertiary">
                <img class="w-12 h-12 mb-3 me-3 rounded-full sm:mb-0" src="https://flowbite.com/docs/images/people/profile-picture-4.jpg" alt="Laura Romeros image">
                <div class="text-body">
                    <div class="text-base font-normal mb-1"><span class="font-medium text-heading">Laura Romeros</span> likes <span class="font-medium text-heading">Bonnie Green's</span> post in <span class="font-medium text-heading">How to start with Flowbite library</span></div>
                    <div class="text-sm font-normal mb-2">"I wanted to share a webinar zeroheight."</div>
                    <twig:Badge as="span" variant="gray" border="bordered" class="bg-neutral-primary-medium">
                        <twig:ux:icon name="flowbite:eye-slash-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Private
                    </twig:Badge>
                </div>
            </a>
        </li>
        <li>
            <a href="#" class="items-center block p-3 sm:flex hover:bg-neutral-tertiary">
                <img class="w-12 h-12 mb-3 me-3 rounded-full sm:mb-0" src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="Mike Willi image">
                <div>
                    <div class="text-base font-normal text-body mb-2"><span class="font-medium text-heading">Mike Willi</span> react to <span class="font-medium text-heading">Thomas Lean's</span> comment</div>
                    <twig:Badge as="span" variant="gray" border="bordered" class="bg-neutral-primary-medium">
                        <twig:ux:icon name="flowbite:eye-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Public
                    </twig:Badge>
                </div>
            </a>
        </li>
        <li>
            <a href="#" class="items-center block p-3 sm:flex hover:bg-neutral-tertiary">
                <img class="w-12 h-12 mb-3 me-3 rounded-full sm:mb-0" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="Jese Leos image">
                <div class="text-body">
                    <div class="text-base font-normal mb-1"><span class="font-medium text-heading">Jese Leos</span> likes <span class="font-medium text-heading">Bonnie Green's</span> post in <span class="font-medium text-heading">How to start with Flowbite library</span></div>
                    <div class="text-sm font-normal mb-2">"I wanted to share a webinar zeroheight."</div>
                    <twig:Badge as="span" variant="gray" border="bordered" class="bg-neutral-primary-medium">
                        <twig:ux:icon name="flowbite:eye-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Public
                    </twig:Badge>
                </div>
            </a>
        </li>
        <li>
            <a href="#" class="items-center block p-3 sm:flex hover:bg-neutral-tertiary">
                <img class="w-12 h-12 mb-3 me-3 rounded-full sm:mb-0" src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image">
                <div class="text-body">
                    <div class="text-base font-normal mb-1"><span class="font-medium text-heading">Bonnie Green</span> likes <span class="font-medium text-heading">Bonnie Green's</span> post in <span class="font-medium text-heading">Top figma designs</span></div>
                    <div class="text-sm font-normal mb-2">"I wanted to share a webinar zeroheight."</div>
                    <twig:Badge as="span" variant="gray" border="bordered" class="bg-neutral-primary-medium">
                        <twig:ux:icon name="flowbite:eye-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Public
                    </twig:Badge>
                </div>
            </a>
        </li>
    </ol>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Timeline dir="rtl">
        <twig:Timeline:Item class="ms-4">
            <twig:Timeline:Point />
            <twig:Timeline:Time>فبراير 2022</twig:Timeline:Time>
            <twig:Timeline:Title>إطلاق النسخة الأولى</twig:Timeline:Title>
            <twig:Timeline:Body>تم إطلاق النسخة الأولى من المنتج مع مجموعة من المكونات الجاهزة.</twig:Timeline:Body>
        </twig:Timeline:Item>
        <twig:Timeline:Item class="ms-4">
            <twig:Timeline:Point />
            <twig:Timeline:Time>مارس 2022</twig:Timeline:Time>
            <twig:Timeline:Title>تصميم الواجهة</twig:Timeline:Title>
            <twig:Timeline:Body>تم تصميم جميع الصفحات والمكونات أولاً في أداة التصميم.</twig:Timeline:Body>
        </twig:Timeline:Item>
    </twig:Timeline>
    <twig:Timeline dir="rtl">
        <twig:Timeline:Item class="ms-4">
            <twig:Timeline:Point />
            <twig:Timeline:Time>פברואר 2022</twig:Timeline:Time>
            <twig:Timeline:Title>השקת הגרסה הראשונה</twig:Timeline:Title>
            <twig:Timeline:Body>הגרסה הראשונה של המוצר הושקה עם מגוון רכיבים מוכנים.</twig:Timeline:Body>
        </twig:Timeline:Item>
        <twig:Timeline:Item class="ms-4">
            <twig:Timeline:Point />
            <twig:Timeline:Time>מרץ 2022</twig:Timeline:Time>
            <twig:Timeline:Title>עיצוב הממשק</twig:Timeline:Title>
            <twig:Timeline:Body>כל הדפים והרכיבים עוצבו קודם כול בכלי העיצוב.</twig:Timeline:Body>
        </twig:Timeline:Item>
    </twig:Timeline>
</div>
```

## API Reference

::: api-reference
