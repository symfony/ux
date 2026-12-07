# Popover

Use the popover component to show detailed information inside a pop-up box relative to the element that is being clicked or hovered based on multiple styles.

```twig {"preview":true}
<div class="flex justify-center pt-32">
    <twig:Popover id="default">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Default popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>Popover title</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Popover
    id="string"
    placement="top | top-start | top-end | bottom | bottom-start | bottom-end | left | left-start | left-end | right | right-start | right-end"
    triggerType="hover | click | none"
    offset="10"
>
    <twig:Popover:Trigger>
        <twig:Button type="button" {{ ...popover_trigger_attrs }}>Popover</twig:Button>
    </twig:Popover:Trigger>

    <twig:Popover:Content arrow="true | false">
        <twig:Popover:Header>Popover title</twig:Popover:Header>
        <twig:Popover:Body>
            <p>Popover content.</p>
        </twig:Popover:Body>
    </twig:Popover:Content>
</twig:Popover>
```

## Examples

### User Profile

Use this example to show more information about a user profile when hovering over the trigger component.

```twig {"preview":true}
<div class="flex justify-center pt-60">
    <twig:Popover id="user-profile">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>User profile</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <div class="p-3">
                <div class="flex items-center justify-between mb-2">
                    <a href="#">
                        <img class="w-8 h-8 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-1.jpg" alt="Jese Leos">
                    </a>
                    <div>
                        <button type="button" class="text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Follow</button>
                    </div>
                </div>
                <p class="text-sm font-semibold text-heading">
                    <a href="#">Jese Leos</a>
                </p>
                <p class="mb-3 text-sm font-normal text-body">
                    <a href="#" class="hover:underline">@jeseleos</a>
                </p>
                <p class="mb-4 text-sm">Open-source contributor &amp; CEO. Building <a href="#" class="text-fg-brand hover:underline">flowbite.com</a>.</p>
                <ul class="flex text-sm">
                    <li class="me-2.5">
                        <a href="#" class="hover:underline">
                            <span class="font-medium text-heading">799</span>
                            <span>Following</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:underline">
                            <span class="font-medium text-heading">3,758</span>
                            <span>Followers</span>
                        </a>
                    </li>
                </ul>
            </div>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Company Profile

This example can be used to show more information about a company profile, with a dropdown menu inside the popover.

```twig {"preview":true}
<div class="flex justify-center pt-80">
    <twig:Popover id="company-profile">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Company profile</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content class="w-80">
            <div class="p-3">
                <div class="flex">
                    <div class="me-3 shrink-0">
                        <a href="#" class="block w-10 h-10 flex items-center justify-center p-2 bg-neutral-tertiary rounded">
                            <img class="w-8 h-8 rounded-full" src="https://flowbite.com/docs/images/logo.svg" alt="Flowbite logo">
                        </a>
                    </div>
                    <div>
                        <p class="text-base font-semibold text-heading">
                            <a href="#" class="hover:underline">Flowbite</a>
                        </p>
                        <p class="mb-3 text-sm font-normal">
                            Tech company
                        </p>
                        <p class="mb-3 text-sm">Breaking news alerts and the most talked about stories.</p>
                        <ul class="text-sm">
                            <li class="flex items-center mb-2">
                                <span class="me-2 font-semibold text-body">
                                    <twig:ux:icon name="flowbite:link-outline" class="w-4 h-4" aria-hidden="true" />
                                </span>
                                <a href="#" class="font-medium text-fg-brand hover:underline">https://flowbite.com/</a>
                            </li>
                            <li class="flex items-start mb-2">
                                <span class="me-2 text-body">
                                    <twig:ux:icon name="flowbite:heart-outline" class="w-4 h-4" aria-hidden="true" />
                                </span>
                                <span class="-mt-1">102,567,936 people like this including 5 of your friends</span>
                            </li>
                        </ul>
                        <div class="flex mb-4 -space-x-3">
                            <img class="w-8 h-8 border-2 border-buffer-medium rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="">
                            <img class="w-8 h-8 border-2 border-buffer-medium rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="">
                            <img class="w-8 h-8 border-2 border-buffer-medium rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="">
                            <a class="flex items-center justify-center w-8 h-8 text-xs font-medium text-heading bg-neutral-tertiary border-2 border-buffer-medium rounded-full hover:bg-neutral-quaternary" href="#">+3</a>
                        </div>
                        <div class="flex space-x-2">
                            <twig:Button type="button" variant="secondary" size="sm" class="flex w-full bg-neutral-primary-medium hover:bg-neutral-secondary-strong hover:border-default-strong focus:ring-neutral-tertiary-soft">
                                <twig:ux:icon name="flowbite:thumbs-up-outline" class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true" />
                                Like page
                            </twig:Button>
                            <twig:Dropdown id="company-profile-menu" placement="right" class="contents">
                                <twig:Dropdown:Trigger>
                                    <twig:Button type="button" variant="secondary" size="icon-sm" class="bg-neutral-primary-medium hover:bg-neutral-secondary-strong hover:border-default-strong focus:ring-neutral-tertiary-soft shrink-0" {{ ...dropdown_trigger_attrs }}>
                                        <twig:ux:icon name="flowbite:dots-horizontal-outline" class="w-4 h-4" aria-hidden="true" />
                                        <span class="sr-only">More options</span>
                                    </twig:Button>
                                </twig:Dropdown:Trigger>

                                <twig:Dropdown:Content class="w-44">
                                    <twig:Dropdown:Group>
                                        <twig:Dropdown:Item href="#">Report this page</twig:Dropdown:Item>
                                        <twig:Dropdown:Item href="#">Add to favorites</twig:Dropdown:Item>
                                        <twig:Dropdown:Item href="#">Block this page</twig:Dropdown:Item>
                                        <twig:Dropdown:Item href="#">Invite users</twig:Dropdown:Item>
                                    </twig:Dropdown:Group>
                                </twig:Dropdown:Content>
                            </twig:Dropdown>
                        </div>
                    </div>
                </div>
            </div>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Image Popover

Use this example to trigger a popover component with detailed information and an image when hovering over a portion of highlighted text inspired by Wikipedia and other large news outlets.

```twig {"preview":true}
<div class="flex justify-center pt-72">
    <twig:Popover id="image">
        <p class="text-body">Due to its central geographic location in Southern Europe, <twig:Popover:Trigger><a href="#" class="text-fg-brand font-medium underline hover:no-underline" {{ html_attr(popover_trigger_attrs) }}>Italy</a></twig:Popover:Trigger> has historically been home to myriad peoples and cultures. In addition to the various ancient peoples dispersed throughout what is now modern-day Italy, the most predominant being the Indo-European Italic peoples who gave the peninsula its name, beginning from the classical era, Phoenicians and Carthaginians founded colonies mostly in insular Italy</p>

        <twig:Popover:Content class="p-3 rounded-lg w-96">
            <div class="grid grid-cols-5">
                <div class="col-span-3 pe-3">
                    <div class="space-y-2">
                        <h3 class="font-semibold text-heading">About Italy</h3>
                        <p class="mb-2">Italy is located in the middle of the Mediterranean Sea, in Southern Europe it is also part of Western Europe.</p>
                        <p>A unitary parliamentary republic with Rome as its capital and largest city.</p>
                        <a href="#" class="flex items-center font-medium text-fg-brand hover:underline">
                            Read more
                            <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1 rtl:rotate-180" aria-hidden="true" />
                        </a>
                    </div>
                </div>
                <img src="https://flowbite.com/docs/images/popovers/italy.png" class="h-full col-span-2 rounded" alt="Italy map" />
            </div>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Description Popover

Show helpful information inside a popover when hovering over a question mark button.

```twig {"preview":true}
<div class="pb-96">
    <twig:Popover id="description" placement="bottom-end">
        <p class="flex items-center text-sm text-body">This is just some informational text <twig:Popover:Trigger><button type="button" {{ html_attr(popover_trigger_attrs) }}><twig:ux:icon name="flowbite:question-circle-outline" class="w-4 h-4 text-body hover:text-heading ms-2" aria-hidden="true" /><span class="sr-only">Show information</span></button></twig:Popover:Trigger></p>

        <twig:Popover:Content class="p-3 w-72">
            <div>
                <h3 class="font-semibold text-heading mb-2">Activity growth - Incremental</h3>
                <p class="mb-4">Report helps navigate cumulative growth of community activities. Ideally, the chart should have a growing trend, as stagnating chart signifies a significant decrease of community activity.</p>
                <h3 class="font-semibold text-heading mb-2">Calculation</h3>
                <p class="mb-4">For each date bucket, the all-time volume of activities is calculated. This means that activities in period n contain all activities up to period n, plus the activities generated by your community in period.</p>
                <a href="#" class="flex items-center font-medium text-fg-brand hover:underline">
                    Read more
                    <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1 rtl:rotate-180" aria-hidden="true" />
                </a>
            </div>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Progress Popover

Show a progress bar with details inside a popover when hovering over a settings button.

```twig {"preview":true}
<div class="flex justify-center pt-52">
    <twig:Popover id="progress">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>
                <twig:ux:icon name="flowbite:database-outline" class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true" />
                Storage status
            </twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content class="p-3">
            <div class="space-y-2.5">
                <h3 class="font-semibold text-heading">Available storage</h3>
                <p>This server has <span class="font-semibold text-heading">30</span> of <span class="font-semibold text-heading">150 GB</span> of block storage remaining.</p>
                <div class="w-full bg-neutral-quaternary rounded-full h-1.5 mb-4">
                    <div class="bg-danger h-1.5 rounded-full" style="width: 85%"></div>
                </div>
            </div>
            <a href="#" class="flex items-center font-medium text-fg-brand hover:underline">
                Upgrade now
                <twig:ux:icon name="flowbite:arrow-right-outline" class="w-4 h-4 ms-1 rtl:rotate-180" aria-hidden="true" />
            </a>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Password Strength

Dynamically show the password strength progress when creating a new password positioned relative to the input element.

```twig {"preview":true}
<div style="min-height: 480px">
    <form>
        <div class="mb-6">
            <twig:Label for="password-strength-email" class="mb-2.5">Your email</twig:Label>
            <twig:Input type="email" id="password-strength-email" class="px-3 py-2.5" placeholder="name@flowbite.com" required />
        </div>
        <div class="mb-6">
            <twig:Label for="password-strength-password" class="mb-2.5">Your password</twig:Label>
            <twig:Popover id="password-strength" placement="bottom" class="contents">
                <twig:Popover:Trigger>
                    <twig:Input type="password" id="password-strength-password" class="px-3 py-2.5" required {{ ...popover_trigger_attrs }} />
                </twig:Popover:Trigger>

                <twig:Popover:Content class="p-3 w-72">
                    <div>
                        <h3 class="font-semibold text-heading mb-3">Must have at least 6 characters</h3>
                        <div class="grid grid-cols-4 gap-2 mb-3">
                            <div class="h-1 bg-warning rounded-full"></div>
                            <div class="h-1 bg-warning rounded-full"></div>
                            <div class="h-1 bg-neutral-quaternary rounded-full"></div>
                            <div class="h-1 bg-neutral-quaternary rounded-full"></div>
                        </div>
                        <p class="mb-2">It’s better to have:</p>
                        <ul>
                            <li class="flex items-center mb-1">
                                <twig:ux:icon name="flowbite:check-outline" class="w-4 h-4 me-1.5 text-success" aria-hidden="true" />
                                Upper &amp; lower case letters
                            </li>
                            <li class="flex items-center mb-1">
                                <twig:ux:icon name="flowbite:close-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                A symbol (#$&amp;)
                            </li>
                            <li class="flex items-center">
                                <twig:ux:icon name="flowbite:close-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                A longer password (min. 12 chars.)
                            </li>
                        </ul>
                    </div>
                </twig:Popover:Content>
            </twig:Popover>
        </div>
        <div class="flex items-start mb-6">
            <div class="flex items-center h-5">
                <twig:Checkbox id="password-strength-remember" required />
            </div>
            <twig:Label for="password-strength-remember" class="ms-2">I agree with the <a href="#" class="text-fg-brand hover:underline">terms and conditions</a>.</twig:Label>
        </div>
        <twig:Button type="submit">Submit</twig:Button>
    </form>
</div>
```

### Placement

Set the position of the popover component relative to the trigger element by using the `placement` prop and its values.

```twig {"preview":true}
<div class="flex flex-wrap justify-center py-24 gap-4">
    <twig:Popover id="placement-top" placement="top">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Top popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>Popover top</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>

    <twig:Popover id="placement-right" placement="right">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Right popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>Popover right</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>

    <twig:Popover id="placement-bottom" placement="bottom">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Bottom popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>Popover bottom</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>

    <twig:Popover id="placement-left" placement="left">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Left popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>Popover left</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Triggering

Manually set the trigger event by using the `triggerType` prop, choosing between a hover or a click event. By default it is set to `hover`.

```twig {"preview":true}
<div class="flex justify-center gap-4 pt-32">
    <twig:Popover id="triggering-hover" triggerType="hover">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Hover popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>Popover hover</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>

    <twig:Popover id="triggering-click" triggerType="click">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Click popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>Popover click</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Offset

Increase or decrease the default offset by using the `offset` prop, where the value is an integer.

```twig {"preview":true}
<div class="flex justify-center pt-32">
    <twig:Popover id="offset" offset="30">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Offset popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>Popover offset</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Animation

Customize the animation of the popover component by using the utility classes from Tailwind CSS such as `transition-opacity` and `duration-{x}`.

```twig {"preview":true}
<div class="flex justify-center pt-32">
    <twig:Popover id="animation">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Animated popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content class="transition-opacity duration-300">
            <twig:Popover:Header>Popover animation</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### Disable Arrow

You can also disable the popover arrow by setting the `arrow` prop of `Popover:Content` to `false`.

```twig {"preview":true}
<div class="flex justify-center pt-32">
    <twig:Popover id="no-arrow">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>Default popover</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content arrow="{{ false }}">
            <twig:Popover:Header>Popover without arrow</twig:Popover:Header>
            <twig:Popover:Body>
                <p>And here's some amazing content. It's very engaging. Right?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col items-center gap-8 pb-40">
    <twig:Popover id="rtl-ar" dir="rtl" placement="bottom">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>نافذة منبثقة</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>عنوان النافذة</twig:Popover:Header>
            <twig:Popover:Body>
                <p>وهنا بعض المحتوى الرائع. إنه جذاب للغاية، أليس كذلك؟</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>

    <twig:Popover id="rtl-he" dir="rtl" placement="bottom">
        <twig:Popover:Trigger>
            <twig:Button type="button" {{ ...popover_trigger_attrs }}>חלון קופץ</twig:Button>
        </twig:Popover:Trigger>

        <twig:Popover:Content>
            <twig:Popover:Header>כותרת החלון</twig:Popover:Header>
            <twig:Popover:Body>
                <p>והנה תוכן מדהים. הוא מרתק מאוד, לא?</p>
            </twig:Popover:Body>
        </twig:Popover:Content>
    </twig:Popover>
</div>
```

## API Reference

::: api-reference
