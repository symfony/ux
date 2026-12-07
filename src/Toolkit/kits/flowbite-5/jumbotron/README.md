# Jumbotron

Use the jumbotron component to show a marketing message to your users based on a headline and image inside of a card box based on Tailwind CSS.

```twig {"preview":true}
<twig:Jumbotron>
    <twig:Jumbotron:Container class="max-w-screen-2xl text-center">
        <twig:Jumbotron:Title>We invest in the world’s potential</twig:Jumbotron:Title>
        <twig:Jumbotron:Description>Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value and drive economic growth.</twig:Jumbotron:Description>
        <twig:Jumbotron:Actions class="sm:justify-center">
            <twig:Button size="lg">
                Getting started
                <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
            </twig:Button>
            <twig:Button variant="secondary" size="lg">Learn more</twig:Button>
        </twig:Jumbotron:Actions>
    </twig:Jumbotron:Container>
</twig:Jumbotron>
```

## Installation

::: installation

## Usage

```twig
<twig:Jumbotron>
    <twig:Jumbotron:Container>
        <twig:Jumbotron:Title>We invest in the world’s potential</twig:Jumbotron:Title>
        <twig:Jumbotron:Description>Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value.</twig:Jumbotron:Description>
        <twig:Jumbotron:Actions>
            <twig:Button size="lg">Getting started</twig:Button>
        </twig:Jumbotron:Actions>
    </twig:Jumbotron:Container>
</twig:Jumbotron>
```

## Examples

### Background Image

Use this jumbotron to apply a background image with a darkening opacity effect to improve readability.

```twig {"preview":true}
<twig:Jumbotron class="bg-center bg-no-repeat bg-[url('https://flowbite.com/docs/images/jumbotron/conference.jpg')] bg-dark bg-blend-multiply">
    <twig:Jumbotron:Container class="text-center py-24 lg:py-56">
        <twig:Jumbotron:Title class="text-white">We invest in the world’s potential</twig:Jumbotron:Title>
        <twig:Jumbotron:Description class="text-white sm:px-16 lg:px-48">Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value and drive economic growth.</twig:Jumbotron:Description>
        <twig:Jumbotron:Actions class="sm:justify-center">
            <twig:Button size="lg">
                Getting started
                <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
            </twig:Button>
            <twig:Button variant="secondary" size="lg">Learn more</twig:Button>
        </twig:Jumbotron:Actions>
    </twig:Jumbotron:Container>
</twig:Jumbotron>
```

### Featured Video

This component can be used to feature a video together with a heading title, description, and CTA buttons.

```twig {"preview":true}
<twig:Jumbotron>
    <twig:Jumbotron:Container class="grid lg:grid-cols-2 gap-8 lg:gap-16">
        <div class="flex flex-col justify-center">
            <twig:Jumbotron:Title>We invest in the world’s potential</twig:Jumbotron:Title>
            <twig:Jumbotron:Description>Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value and drive economic growth.</twig:Jumbotron:Description>
            <twig:Jumbotron:Actions>
                <twig:Button size="lg">
                    Getting started
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
                </twig:Button>
                <twig:Button variant="secondary" size="lg">Learn more</twig:Button>
            </twig:Jumbotron:Actions>
        </div>
        <div>
            <iframe class="mx-auto w-full lg:max-w-xl h-64 rounded-base sm:h-96 shadow-xl" src="https://www.youtube.com/embed/KaLxCiilHns" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </twig:Jumbotron:Container>
</twig:Jumbotron>
```

### Authentication Form

Use this component to show a sign in or register form as the first section of your website.

```twig {"preview":true}
<twig:Jumbotron>
    <twig:Jumbotron:Container class="grid lg:grid-cols-2 gap-8 lg:gap-16">
        <div class="flex flex-col justify-center">
            <twig:Jumbotron:Title>We invest in the world’s potential</twig:Jumbotron:Title>
            <twig:Jumbotron:Description>Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value and drive economic growth.</twig:Jumbotron:Description>
            <a href="#" class="text-fg-brand hover:underline font-medium text-lg inline-flex items-center">
                Read more about our app
                <twig:ux:icon name="flowbite:arrow-right-outline" class="w-6 h-6 rtl:rotate-180 ms-1.5" aria-hidden="true" />
            </a>
        </div>
        <div>
            <div class="w-full bg-neutral-primary-soft p-6 border border-default rounded-base shadow-xs">
                <form action="#">
                    <h5 class="text-xl font-semibold text-heading mb-6">Sign in to our platform</h5>
                    <div class="mb-4">
                        <twig:Label for="email" class="mb-2.5">Your email</twig:Label>
                        <twig:Input type="email" id="email" class="px-3 py-2.5" placeholder="example@company.com" required />
                    </div>
                    <div>
                        <twig:Label for="password" class="mb-2.5">Your password</twig:Label>
                        <twig:Input type="password" id="password" class="px-3 py-2.5" placeholder="•••••••••" required />
                    </div>
                    <div class="flex items-start my-6">
                        <div class="flex items-center">
                            <twig:Checkbox id="checkbox-remember" value="" />
                            <twig:Label for="checkbox-remember" class="ms-2">Remember me</twig:Label>
                        </div>
                        <a href="#" class="ms-auto text-sm font-medium text-fg-brand hover:underline">Lost Password?</a>
                    </div>
                    <twig:Button type="submit" class="w-full mb-3">Login to your account</twig:Button>
                    <div class="text-sm font-medium text-body">Not registered? <a href="#" class="text-fg-brand hover:underline">Create account</a></div>
                </form>
            </div>
        </div>
    </twig:Jumbotron:Container>
</twig:Jumbotron>
```

### Gradient Background

Use this component to show a hero pattern with a linear gradient layout as an overlay for added effects.

```twig {"preview":true}
<twig:Jumbotron class="bg-[url('https://flowbite.com/docs/images/jumbotron/hero-pattern.svg')] dark:bg-[url('https://flowbite.com/docs/images/jumbotron/hero-pattern-dark.svg')]">
    <twig:Jumbotron:Container class="text-center z-10 relative">
        <div class="w-auto inline-flex items-center p-1 pe-2 mb-4 text-sm text-fg-brand-strong rounded-full bg-brand-softer border border-brand-subtle" role="alert">
            <span class="bg-brand-soft text-fg-brand-strong py-0.5 px-2 rounded-full">New</span>
            <div class="ms-2 text-sm">
                Great job! You've acknowledged this <a href="#" class="font-medium underline hover:no-underline">significant</a> alert message.
            </div>
            <twig:ux:icon name="flowbite:angle-right-outline" class="w-4 h-4 ms-1 rtl:rotate-180" aria-hidden="true" />
        </div>
        <twig:Jumbotron:Title>We invest in the world’s potential</twig:Jumbotron:Title>
        <twig:Jumbotron:Description>Here at Flowbite we focus on markets where technology, innovation, and capital can unlock long-term value and drive economic growth.</twig:Jumbotron:Description>
        <form class="max-w-md mx-auto">
            <twig:Label for="search" class="mb-2.5 sr-only">Search</twig:Label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <twig:ux:icon name="flowbite:search-outline" class="w-4 h-4 text-body" aria-hidden="true" />
                </div>
                <twig:Input type="search" id="search" class="p-3 ps-9" placeholder="Search" required />
                <twig:Button type="button" size="xs" class="absolute end-1.5 bottom-1.5">Search</twig:Button>
            </div>
        </form>
    </twig:Jumbotron:Container>
    <div class="bg-gradient-to-b from-blue-50 to-transparent dark:from-blue-900 w-full h-full absolute top-0 left-0 z-0"></div>
</twig:Jumbotron>
```

### Jumbotron With Cards

This example can be used to show cards with headings, descriptions, and CTA buttons inside a grid layout.

```twig {"preview":true}
<twig:Jumbotron>
    <twig:Jumbotron:Container>
        <div class="bg-neutral-secondary-soft border border-default rounded-base p-8 md:p-12 mb-8">
            <twig:Badge as="span" border="bordered" class="rounded-sm">
                <twig:ux:icon name="flowbite:video-camera-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                Tutorial
            </twig:Badge>
            <h1 class="text-heading tracking-tighter text-3xl md:text-5xl font-bold my-6">How to quickly deploy <br>a static website</h1>
            <p class="md:text-lg font-normal text-body mb-6">Static websites are now used to bootstrap lots of websites and are becoming the basis for a variety of tools that even influence web designers.</p>
            <twig:Button size="lg">
                Getting started
                <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" />
            </twig:Button>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-neutral-secondary-soft border border-default rounded-base p-8 md:p-12">
                <twig:Badge as="span" border="bordered" class="rounded-sm">
                    <twig:ux:icon name="flowbite:palette-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                    Design
                </twig:Badge>
                <h2 class="text-heading text-3xl font-semobild my-4">Start with Flowbite Design System</h2>
                <p class="font-normal text-body mb-4">Static websites are now used to bootstrap lots of websites and are becoming the basis for a variety of tools that even influence both web designers and developers.</p>
                <a href="#" class="text-fg-brand hover:underline font-medium text-lg inline-flex items-center">
                    Read more
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="w-6 h-6 rtl:rotate-180 ms-1.5" aria-hidden="true" />
                </a>
            </div>
            <div class="bg-neutral-secondary-soft border border-default rounded-base p-8 md:p-12">
                <twig:Badge as="span" border="bordered" class="rounded-sm">
                    <twig:ux:icon name="flowbite:code-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                    Code
                </twig:Badge>
                <h2 class="text-heading text-3xl font-semobild my-4">Best react libraries around the web</h2>
                <p class="font-normal text-body mb-4">Static websites are now used to bootstrap lots of websites and are becoming the basis for a variety of tools that even influence both web designers and developers.</p>
                <a href="#" class="text-fg-brand hover:underline font-medium text-lg inline-flex items-center">
                    Read more
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="w-6 h-6 rtl:rotate-180 ms-1.5" aria-hidden="true" />
                </a>
            </div>
        </div>
    </twig:Jumbotron:Container>
</twig:Jumbotron>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Jumbotron dir="rtl">
        <twig:Jumbotron:Container class="text-center">
            <twig:Jumbotron:Title>نستثمر في إمكانات العالم</twig:Jumbotron:Title>
            <twig:Jumbotron:Description>نركز في فلوبايت على الأسواق التي يمكن للتكنولوجيا والابتكار ورأس المال أن تفتح فيها قيمة طويلة الأجل وتدفع النمو الاقتصادي.</twig:Jumbotron:Description>
            <twig:Jumbotron:Actions class="sm:justify-center">
                <twig:Button size="lg">
                    ابدأ الآن
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 -me-0.5 rtl:rotate-180" aria-hidden="true" />
                </twig:Button>
                <twig:Button variant="secondary" size="lg">اعرف المزيد</twig:Button>
            </twig:Jumbotron:Actions>
        </twig:Jumbotron:Container>
    </twig:Jumbotron>
    <twig:Jumbotron dir="rtl">
        <twig:Jumbotron:Container class="text-center">
            <twig:Jumbotron:Title>אנחנו משקיעים בפוטנציאל של העולם</twig:Jumbotron:Title>
            <twig:Jumbotron:Description>בפלואובייט אנחנו מתמקדים בשווקים שבהם טכנולוגיה, חדשנות והון יכולים לפתוח ערך לטווח ארוך ולהניע צמיחה כלכלית.</twig:Jumbotron:Description>
            <twig:Jumbotron:Actions class="sm:justify-center">
                <twig:Button size="lg">
                    בואו נתחיל
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1.5 -me-0.5 rtl:rotate-180" aria-hidden="true" />
                </twig:Button>
                <twig:Button variant="secondary" size="lg">למידע נוסף</twig:Button>
            </twig:Jumbotron:Actions>
        </twig:Jumbotron:Container>
    </twig:Jumbotron>
</div>
```

## API Reference

::: api-reference
