# Rating

Use the rating component to show reviews and testimonials from your users using stars and scores based on multiple styles and sizes.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Rating value="4" aria-label="4 out of 5" />
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Rating value="4" max="5" size="sm" aria-label="4 out of 5" />
```

## Examples

### Rating With Text

If you also want to show a text near the stars you can use this example as a reference.

```twig {"preview":true}
<div class="flex justify-center">
    <div class="flex items-center">
        <twig:Rating value="4" aria-hidden="true" />
        <p class="ms-2 text-sm font-medium text-body">4.95 out of 5</p>
    </div>
</div>
```

### Rating Count

Aggregate more results by using this example to show the amount of reviews and the average score.

```twig {"preview":true}
<div class="flex justify-center">
    <div class="flex items-center">
        <twig:Rating value="1" max="1" aria-hidden="true" />
        <p class="ms-2 text-sm font-bold text-heading">4.95</p>
        <span class="w-1 h-1 mx-1.5 bg-neutral-quaternary rounded-full"></span>
        <a href="#" class="text-sm font-medium text-heading underline hover:no-underline">73 reviews</a>
    </div>
</div>
```

### Star Sizes

Check out the different sizing options for the star review component from small, medium, and large.

```twig {"preview":true}
<div class="flex flex-col items-center space-y-4">
    <twig:Rating value="4" size="sm" aria-label="4 out of 5" />
    <twig:Rating value="4" size="md" aria-label="4 out of 5" />
    <twig:Rating value="4" size="lg" aria-label="4 out of 5" />
</div>
```

### Advanced Rating

This advanced rating component can be used to also show how many reviews have been posted for each star rating (eg. 4% for the 2 star ratings, 17% for 4 star rating etc).

```twig {"preview":true}
<div class="flex items-center mb-3">
    <twig:Rating value="4" aria-hidden="true" />
    <p class="ms-2 text-sm font-medium text-body">4.95 out of 5</p>
</div>
<p class="text-sm font-medium text-body">1,745 global ratings</p>
<div class="flex items-center mt-4">
    <a href="#" class="text-sm font-medium text-fg-brand hover:underline w-14">5 star</a>
    <div class="w-2/4 h-4 mx-4 bg-neutral-quaternary rounded-base">
        <div class="h-4 bg-warning rounded-base" style="width: 70%"></div>
    </div>
    <span class="text-sm font-medium text-body">70%</span>
</div>
<div class="flex items-center mt-4">
    <a href="#" class="text-sm font-medium text-fg-brand hover:underline w-14">4 star</a>
    <div class="w-2/4 h-4 mx-4 bg-neutral-quaternary rounded-base">
        <div class="h-4 bg-warning rounded-base" style="width: 17%"></div>
    </div>
    <span class="text-sm font-medium text-body">17%</span>
</div>
<div class="flex items-center mt-4">
    <a href="#" class="text-sm font-medium text-fg-brand hover:underline w-14">3 star</a>
    <div class="w-2/4 h-4 mx-4 bg-neutral-quaternary rounded-base">
        <div class="h-4 bg-warning rounded-base" style="width: 8%"></div>
    </div>
    <span class="text-sm font-medium text-body">8%</span>
</div>
<div class="flex items-center mt-4">
    <a href="#" class="text-sm font-medium text-fg-brand hover:underline w-14">2 star</a>
    <div class="w-2/4 h-4 mx-4 bg-neutral-quaternary rounded-base">
        <div class="h-4 bg-warning rounded-base" style="width: 4%"></div>
    </div>
    <span class="text-sm font-medium text-body">4%</span>
</div>
<div class="flex items-center mt-4">
    <a href="#" class="text-sm font-medium text-fg-brand hover:underline w-14">1 star</a>
    <div class="w-2/4 h-4 mx-4 bg-neutral-quaternary rounded-base">
        <div class="h-4 bg-warning rounded-base" style="width: 1%"></div>
    </div>
    <span class="text-sm font-medium text-body">1%</span>
</div>
```

### Score Rating

This component can be used to break up a general rating score into multiple categories using progress bars.

```twig {"preview":true}
<div class="flex items-center mb-5">
    <p class="bg-brand-softer text-fg-brand-strong text-sm font-semibold inline-flex items-center p-1.5 rounded-base">8.7</p>
    <p class="ms-2 font-medium text-heading">Excellent</p>
    <span class="w-1 h-1 mx-2 rounded-full bg-neutral-quaternary"></span>
    <p class="text-sm font-medium text-body">376 reviews</p>
    <a href="#" class="ms-auto text-sm font-medium text-fg-brand hover:underline">Read all reviews</a>
</div>
<div class="gap-8 sm:grid sm:grid-cols-2">
    <div>
        <dl>
            <dt class="text-sm font-medium text-body">Staff</dt>
            <dd class="flex items-center mb-3">
                <div class="w-full bg-neutral-quaternary rounded-base h-2.5 me-2">
                    <div class="bg-brand h-2.5 rounded-base" style="width: 88%"></div>
                </div>
                <span class="text-sm font-medium text-body">8.8</span>
            </dd>
        </dl>
        <dl>
            <dt class="text-sm font-medium text-body">Comfort</dt>
            <dd class="flex items-center mb-3">
                <div class="w-full bg-neutral-quaternary rounded-base h-2.5 me-2">
                    <div class="bg-brand h-2.5 rounded-base" style="width: 89%"></div>
                </div>
                <span class="text-sm font-medium text-body">8.9</span>
            </dd>
        </dl>
        <dl>
            <dt class="text-sm font-medium text-body">Free WiFi</dt>
            <dd class="flex items-center mb-3">
                <div class="w-full bg-neutral-quaternary rounded-base h-2.5 me-2">
                    <div class="bg-brand h-2.5 rounded-base" style="width: 88%"></div>
                </div>
                <span class="text-sm font-medium text-body">8.8</span>
            </dd>
        </dl>
        <dl>
            <dt class="text-sm font-medium text-body">Facilities</dt>
            <dd class="flex items-center">
                <div class="w-full bg-neutral-quaternary rounded-base h-2.5 me-2">
                    <div class="bg-brand h-2.5 rounded-base" style="width: 54%"></div>
                </div>
                <span class="text-sm font-medium text-body">5.4</span>
            </dd>
        </dl>
    </div>
    <div>
        <dl>
            <dt class="text-sm font-medium text-body">Value for money</dt>
            <dd class="flex items-center mb-3">
                <div class="w-full bg-neutral-quaternary rounded-base h-2.5 me-2">
                    <div class="bg-brand h-2.5 rounded-base" style="width: 89%"></div>
                </div>
                <span class="text-sm font-medium text-body">8.9</span>
            </dd>
        </dl>
        <dl>
            <dt class="text-sm font-medium text-body">Cleanliness</dt>
            <dd class="flex items-center mb-3">
                <div class="w-full bg-neutral-quaternary rounded-base h-2.5 me-2">
                    <div class="bg-brand h-2.5 rounded-base" style="width: 70%"></div>
                </div>
                <span class="text-sm font-medium text-body">7.0</span>
            </dd>
        </dl>
        <dl>
            <dt class="text-sm font-medium text-body">Location</dt>
            <dd class="flex items-center">
                <div class="w-full bg-neutral-quaternary rounded-base h-2.5 me-2">
                    <div class="bg-brand h-2.5 rounded-base" style="width: 89%"></div>
                </div>
                <span class="text-sm font-medium text-body">8.9</span>
            </dd>
        </dl>
    </div>
</div>
```

### Rating Comment

Use this component to show a single rating comment and its score alongside other components such as the user profile avatar, name, post date, and more.

```twig {"preview":true}
<article>
    <div class="flex items-center mb-4">
        <img class="w-10 h-10 me-3 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="">
        <div class="font-medium text-heading">
            <p>Jese Leos <time datetime="2014-08-16 19:00" class="block text-sm text-body">Joined on August 2014</time></p>
        </div>
    </div>
    <div class="flex items-center mb-1">
        <twig:Rating value="4" aria-hidden="true" />
        <h3 class="ms-2 text-sm font-semibold text-heading leading-none">Thinking to buy another one!</h3>
    </div>
    <footer class="mb-5 text-sm text-body mt-1"><p>Reviewed in the United Kingdom on <time datetime="2017-03-03 19:00">March 3, 2017</time></p></footer>
    <p class="mb-2 text-body">This is my third Invicta Pro Diver. They are just fantastic value for money. This one arrived yesterday and the first thing I did was set the time, popped on an identical strap from another Invicta and went in the shower with it to test the waterproofing.... No problems.</p>
    <p class="mb-3 text-body">It is obviously not the same build quality as those very expensive watches. But that is like comparing a Citroën to a Ferrari. This watch was well under £100! An absolute bargain.</p>
    <a href="#" class="block mb-5 text-sm font-medium text-fg-brand hover:underline">Read more</a>
    <aside>
        <p class="mt-1 text-xs text-body">19 people found this helpful</p>
        <div class="flex items-center mt-3">
            <twig:Button variant="tertiary" size="xs" class="inline-block focus:outline-none">Helpful</twig:Button>
            <a href="#" class="ps-4 text-sm font-medium text-fg-brand hover:underline border-default ms-4 border-s md:mb-0">Report abuse</a>
        </div>
    </aside>
</article>
```

### Review Content

Use this component to show the review content from a user alongside the avatar, location, details, and the score inside a card element.

```twig {"preview":true}
<article class="md:gap-8 md:grid md:grid-cols-3">
    <div>
        <div class="flex items-center mb-6">
            <img class="w-10 h-10 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="">
            <div class="ms-3 font-medium text-heading">
                <p>Jese Leos</p>
                <div class="flex items-center text-sm text-body">
                    United States
                </div>
            </div>
        </div>
        <ul class="space-y-4 text-sm text-body">
            <li class="flex items-center">
                <twig:ux:icon name="flowbite:building-outline" class="w-4 h-4 text-body me-1.5" aria-hidden="true" />
                Apartament with city view
            </li>
            <li class="flex items-center">
                <twig:ux:icon name="flowbite:calendar-month-outline" class="w-4 h-4 text-body me-1.5" aria-hidden="true" />
                3 nights December 2021
            </li>
            <li class="flex items-center">
                <twig:ux:icon name="flowbite:users-group-outline" class="w-4 h-4 text-body me-1.5" aria-hidden="true" />
                Family
            </li>
        </ul>
    </div>
    <div class="col-span-2 mt-6 md:mt-0">
        <div class="flex items-start mb-5">
            <div class="pe-4">
                <footer>
                    <p class="mb-2 text-sm text-body">Reviewed: <time datetime="2022-01-20 19:00">January 20, 2022</time></p>
                </footer>
                <h4 class="text-xl font-semibold text-heading">Spotless, good appliances, excellent layout, host was genuinely nice and helpful.</h4>
            </div>
            <p class="bg-brand-softer text-fg-brand-strong text-sm font-semibold inline-flex items-center p-1.5 rounded-base">8.7</p>
        </div>
        <p class="mb-4 text-body">The flat was spotless, very comfortable, and the host was amazing. I highly recommend this accommodation for anyone visiting New York city centre. It's quite a while since we are no longer using hotel facilities but self contained places. And the main reason is poor cleanliness and staff not being trained properly. This place exceeded our expectation and will return for sure.</p>
        <p class="mb-4 text-body">It is obviously not the same build quality as those very expensive watches. But that is like comparing a Citroën to a Ferrari. This watch was well under £100! An absolute bargain.</p>
        <aside class="flex items-center space-x-4">
            <a href="#" class="inline-flex items-center text-sm font-medium text-fg-brand hover:underline">
                <twig:ux:icon name="flowbite:thumbs-up-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                Helpful
            </a>
            <a href="#" class="inline-flex items-center text-sm font-medium text-fg-brand hover:underline">
                <twig:ux:icon name="flowbite:thumbs-down-outline" class="w-5 h-5 me-1.5" aria-hidden="true" />
                Not helpful
            </a>
        </aside>
    </div>
</article>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <div dir="rtl" class="flex items-center">
        <twig:Rating value="4" aria-hidden="true" />
        <p class="ms-2 text-sm font-medium text-body">4.95 من 5</p>
    </div>
    <div dir="rtl" class="flex items-center">
        <twig:Rating value="4" aria-hidden="true" />
        <p class="ms-2 text-sm font-medium text-body">4.95 מתוך 5</p>
    </div>
</div>
```

## API Reference

::: api-reference
