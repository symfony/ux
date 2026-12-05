# Hero

Hero is a component for displaying a large box or image with a title and description.

```twig {"preview":true}
<twig:Hero class="min-h-[30rem] w-full rounded bg-base-200">
    <twig:Hero:Content class="text-center">
        <div class="max-w-md">
            <h1 class="text-5xl font-bold">Hello there</h1>
            <p class="py-6">
                Provident cupiditate voluptatem et in. Quaerat fugiat ut assumenda excepturi exercitationem
                quasi. In deleniti eaque aut repudiandae et a id nisi.
            </p>
            <twig:Button color="primary">Get Started</twig:Button>
        </div>
    </twig:Hero:Content>
</twig:Hero>
```

## Installation

::: installation

## Usage

A hero often fills the screen with `min-h-screen`. A background image goes in the `style` attribute, with a `Hero:Overlay` before the content to darken it.

```twig
<twig:Hero class="min-h-screen" style="background-image: url(/background.webp);">
    <twig:Hero:Overlay />
    <twig:Hero:Content class="text-center">
        <h1 class="text-5xl font-bold">Hello there</h1>
    </twig:Hero:Content>
</twig:Hero>
```

## Examples

### Hero With Figure

```twig {"preview":true}
<twig:Hero class="min-h-[30rem] w-full rounded bg-base-200">
    <twig:Hero:Content class="flex-col lg:flex-row">
        <img
            alt="Tailwind CSS hero component"
            src="https://img.daisyui.com/images/stock/photo-1635805737707-575885ab0820.webp"
            class="max-w-sm rounded-lg shadow-2xl"
        />
        <div>
            <h1 class="text-5xl font-bold">Box Office News!</h1>
            <p class="py-6">
                Provident cupiditate voluptatem et in. Quaerat fugiat ut assumenda excepturi exercitationem
                quasi. In deleniti eaque aut repudiandae et a id nisi.
            </p>
            <twig:Button color="primary">Get Started</twig:Button>
        </div>
    </twig:Hero:Content>
</twig:Hero>
```

### Hero With Figure But Reverse Order

```twig {"preview":true}
<twig:Hero class="min-h-[30rem] w-full rounded bg-base-200">
    <twig:Hero:Content class="flex-col lg:flex-row-reverse">
        <img
            alt="Tailwind CSS hero component"
            src="https://img.daisyui.com/images/stock/photo-1635805737707-575885ab0820.webp"
            class="max-w-sm rounded-lg shadow-2xl"
        />
        <div>
            <h1 class="text-5xl font-bold">Box Office News!</h1>
            <p class="py-6">
                Provident cupiditate voluptatem et in. Quaerat fugiat ut assumenda excepturi exercitationem
                quasi. In deleniti eaque aut repudiandae et a id nisi.
            </p>
            <twig:Button color="primary">Get Started</twig:Button>
        </div>
    </twig:Hero:Content>
</twig:Hero>
```

### Hero With Form

Give each field an `id`, and point its label to it with the `for` attribute. The `id` must be unique on the page.

```twig {"preview":true}
<twig:Hero class="min-h-[30rem] w-full rounded bg-base-200">
    <twig:Hero:Content class="flex-col lg:flex-row-reverse">
        <div class="text-center lg:text-left">
            <h1 class="text-5xl font-bold">Login now!</h1>
            <p class="py-6">
                Provident cupiditate voluptatem et in. Quaerat fugiat ut assumenda excepturi exercitationem
                quasi. In deleniti eaque aut repudiandae et a id nisi.
            </p>
        </div>
        <div class="card w-full max-w-sm shrink-0 bg-base-100 shadow-2xl">
            <div class="card-body">
                <twig:Fieldset>
                    <twig:Label for="hero-login-email">Email</twig:Label>
                    <input type="email" id="hero-login-email" class="input" placeholder="Email" />
                    <twig:Label for="hero-login-password">Password</twig:Label>
                    <input type="password" id="hero-login-password" class="input" placeholder="Password" />
                    <div><a href="#" class="link link-hover">Forgot password?</a></div>
                    <twig:Button color="neutral" class="mt-4">Login</twig:Button>
                </twig:Fieldset>
            </div>
        </div>
    </twig:Hero:Content>
</twig:Hero>
```

### Hero With Overlay Image

```twig {"preview":true}
<twig:Hero
    class="min-h-[30rem] w-full rounded"
    style="background-image: url(https://img.daisyui.com/images/stock/photo-1507358522600-9f71e620c44e.webp);"
>
    <twig:Hero:Overlay class="rounded" />
    <twig:Hero:Content class="text-center text-neutral-content">
        <div class="max-w-md">
            <h1 class="mb-5 text-5xl font-bold">Hello there</h1>
            <p class="mb-5">
                Provident cupiditate voluptatem et in. Quaerat fugiat ut assumenda excepturi exercitationem
                quasi. In deleniti eaque aut repudiandae et a id nisi.
            </p>
            <twig:Button color="primary">Get Started</twig:Button>
        </div>
    </twig:Hero:Content>
</twig:Hero>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Hero class="min-h-[24rem] w-full rounded bg-base-200" dir="rtl">
        <twig:Hero:Content class="flex-col lg:flex-row">
            <img
                alt=""
                src="https://img.daisyui.com/images/stock/photo-1635805737707-575885ab0820.webp"
                class="max-w-sm rounded-lg shadow-2xl"
            />
            <div>
                <h1 class="text-5xl font-bold">أخبار شباك التذاكر!</h1>
                <p class="py-6">اكتشف أحدث الأفلام وأكثرها مشاهدة هذا الأسبوع، واحجز مقعدك قبل نفاد التذاكر.</p>
                <twig:Button color="primary">ابدأ الآن</twig:Button>
            </div>
        </twig:Hero:Content>
    </twig:Hero>
    <twig:Hero class="min-h-[24rem] w-full rounded bg-base-200" dir="rtl">
        <twig:Hero:Content class="flex-col lg:flex-row">
            <img
                alt=""
                src="https://img.daisyui.com/images/stock/photo-1635805737707-575885ab0820.webp"
                class="max-w-sm rounded-lg shadow-2xl"
            />
            <div>
                <h1 class="text-5xl font-bold">חדשות הקופות!</h1>
                <p class="py-6">גלו את הסרטים החדשים והנצפים ביותר השבוע, והזמינו מקום לפני שהכרטיסים אוזלים.</p>
                <twig:Button color="primary">להתחיל עכשיו</twig:Button>
            </div>
        </twig:Hero:Content>
    </twig:Hero>
</div>
```

## API Reference

::: api-reference
