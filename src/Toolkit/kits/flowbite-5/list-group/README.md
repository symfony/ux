# List Group

Use the list group component to display a series of items, buttons or links inside a single element.

```twig {"preview":true}
<twig:ListGroup as="ul">
    <twig:ListGroup:Item>Profile</twig:ListGroup:Item>
    <twig:ListGroup:Item>Settings</twig:ListGroup:Item>
    <twig:ListGroup:Item>Messages</twig:ListGroup:Item>
    <twig:ListGroup:Item>Download</twig:ListGroup:Item>
</twig:ListGroup>
```

## Installation

::: installation

## Usage

```twig
<twig:ListGroup as="div | ul">
    <twig:ListGroup:Item as="li | a | button" active="true | false" disabled="true | false">Profile</twig:ListGroup:Item>
    <twig:ListGroup:Item as="a" href="#">Settings</twig:ListGroup:Item>
</twig:ListGroup>
```

## Examples

### List Group With Links

You can also display a series of links inside the list group element.

```twig {"preview":true}
<twig:ListGroup>
    <twig:ListGroup:Item as="a" href="#" active>Profile</twig:ListGroup:Item>
    <twig:ListGroup:Item as="a" href="#">Settings</twig:ListGroup:Item>
    <twig:ListGroup:Item as="a" href="#">Messages</twig:ListGroup:Item>
    <twig:ListGroup:Item as="a" href="#">Download</twig:ListGroup:Item>
</twig:ListGroup>
```

### List Group With Buttons

It is also possible to display a list of button elements inside the list group component. The following example includes an active and disabled item as well.

```twig {"preview":true}
<twig:ListGroup>
    <twig:ListGroup:Item as="button" active>Profile</twig:ListGroup:Item>
    <twig:ListGroup:Item as="button">Settings</twig:ListGroup:Item>
    <twig:ListGroup:Item as="button">Messages</twig:ListGroup:Item>
    <twig:ListGroup:Item as="button">Options</twig:ListGroup:Item>
    <twig:ListGroup:Item as="button" disabled>Download</twig:ListGroup:Item>
</twig:ListGroup>
```

### List Group With Icons

Use the following example to create a list of links as a menu together with icons.

```twig {"preview":true}
<twig:ListGroup>
    <twig:ListGroup:Item as="a" href="#" active class="flex items-center">
        <twig:ux:icon name="flowbite:user-circle-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
        Profile
    </twig:ListGroup:Item>
    <twig:ListGroup:Item as="a" href="#" class="flex items-center">
        <twig:ux:icon name="flowbite:adjustments-horizontal-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
        Settings
    </twig:ListGroup:Item>
    <twig:ListGroup:Item as="a" href="#" class="flex items-center">
        <twig:ux:icon name="flowbite:inbox-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
        Messages
    </twig:ListGroup:Item>
    <twig:ListGroup:Item as="a" href="#" class="flex items-center">
        <twig:ux:icon name="flowbite:download-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
        Download
    </twig:ListGroup:Item>
</twig:ListGroup>
```

### Features List Group

Use this example to show a list of features with icons in a card component.

```twig {"preview":true}
<div class="w-72 bg-neutral-primary-soft border border-default rounded-base shadow-xs">
    <ul role="list" class="space-y-4 p-6">
            <li class="flex items-center">
                <twig:ux:icon name="flowbite:check-circle-outline" class="w-5 h-5 shrink-0 text-fg-brand me-1.5" aria-hidden="true" />
                <span class="text-body">2 team members</span>
            </li>
            <li class="flex items-center">
                <twig:ux:icon name="flowbite:check-circle-outline" class="w-5 h-5 shrink-0 text-fg-brand me-1.5" aria-hidden="true" />
                <span class="text-body">20GB Cloud storage</span>
            </li>
            <li class="flex items-center">
                <twig:ux:icon name="flowbite:check-circle-outline" class="w-5 h-5 shrink-0 text-fg-brand me-1.5" aria-hidden="true" />
                <span class="text-body">Integration help</span>
            </li>
            <li class="flex items-center line-through decoration-body">
                <twig:ux:icon name="flowbite:check-circle-outline" class="w-5 h-5 shrink-0 text-fg-brand me-1.5" aria-hidden="true" />
                <span class="text-body">Sketch Files</span>
            </li>
            <li class="flex items-center line-through decoration-body">
                <twig:ux:icon name="flowbite:check-circle-outline" class="w-5 h-5 shrink-0 text-fg-brand me-1.5" aria-hidden="true" />
                <span class="text-body">API Access</span>
            </li>
            <li class="flex items-center line-through decoration-body">
                <twig:ux:icon name="flowbite:check-circle-outline" class="w-5 h-5 shrink-0 text-fg-brand me-1.5" aria-hidden="true" />
                <span class="text-body">Complete documentation</span>
            </li>
            <li class="flex items-center line-through decoration-body">
                <twig:ux:icon name="flowbite:check-circle-outline" class="w-5 h-5 shrink-0 text-fg-brand me-1.5" aria-hidden="true" />
                <span class="text-body">24×7 phone support</span>
            </li>
    </ul>
</div>
```

### Statistic List With Divider

This example can be used to show a list of statistical data in a card component.

```twig {"preview":true}
<div class="w-96 bg-neutral-primary-soft border border-default rounded-base shadow-xs">
    <ul role="list" class="space-y-3 p-6 divide-y divide-default">
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:desktop-pc-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Electronics</span>
                </div>
                <span class="text-body font-medium">$5B</span>
            </li>
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:t-shirt-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Fashion</span>
                </div>
                <span class="text-body font-medium">$2.78B</span>
            </li>
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:home-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Home Furnishings</span>
                </div>
                <span class="text-body font-medium">$1.8B</span>
            </li>
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:truck-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Auto & Moto</span>
                </div>
                <span class="text-body font-medium">$1.1B</span>
            </li>
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:wine-glass-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Food and Beverage</span>
                </div>
                <span class="text-body font-medium">$987</span>
            </li>
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:gift-box-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Toys</span>
                </div>
                <span class="text-body font-medium">$705</span>
            </li>
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:book-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Books & Music</span>
                </div>
                <span class="text-body font-medium">$688</span>
            </li>
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:archive-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Office Equipment</span>
                </div>
                <span class="text-body font-medium">$534</span>
            </li>
            <li class="flex items-center justify-between pb-3">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:video-camera-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Audio & Video Equipment</span>
                </div>
                <span class="text-body font-medium">$502</span>
            </li>
            <li class="flex items-center justify-between">
                <div class="flex items-center text-body">
                    <twig:ux:icon name="flowbite:grid-outline" class="w-5 h-5 me-1.5 shrink-0" aria-hidden="true" />
                    <span>Other Categories</span>
                </div>
                <span class="text-body font-medium">$95M</span>
            </li>
    </ul>
</div>
```

### List With Avatars and CTA

Use this component to show a list of users with avatars and CTA buttons.

```twig {"preview":true}
{% set users = [
    {id: 'neil', name: 'Neil Sims', email: 'neil@windster.com', picture: 1},
    {id: 'bonnie', name: 'Bonnie Green', email: 'bonnie@flowbite.com', picture: 3},
    {id: 'michael', name: 'Michael Gough', email: 'michael@themesberg.com', picture: 2},
    {id: 'lana', name: 'Lana Byrd', email: 'lana@apple.com', picture: 4},
    {id: 'thomas', name: 'Thomas Lean', email: 'thomas@google.com', picture: 5},
] %}
<div class="w-full max-w-sm p-6 bg-neutral-primary-soft border border-default rounded-base shadow-xs">
    <h5 class="text-xl font-semibold text-heading mb-6">Latest users</h5>
    <div class="flow-root">
        <ul role="list" class="divide-y divide-default">
            {% for user in users %}
                <li class="py-4 first:pt-0 last:pb-0">
                    <div class="flex items-center gap-2">
                        <div class="shrink-0">
                            <img class="w-8 h-8 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-{{ user.picture }}.jpg" alt="{{ user.name }}">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-heading truncate">{{ user.name }}</p>
                            <p class="text-sm text-body truncate">{{ user.email }}</p>
                        </div>
                        <div class="inline-flex items-center gap-1.5">
                            <twig:Button variant="secondary" size="xs" class="shrink-0">Follow</twig:Button>
                            <twig:Tooltip id="list-group-remove-{{ user.id }}">
                                <twig:Tooltip:Trigger>
                                    <twig:Button variant="ghost" size="icon-sm" class="text-fg-danger" {{ ...tooltip_trigger_attrs }}>
                                        <twig:ux:icon name="flowbite:trash-bin-outline" class="w-5 h-5" aria-hidden="true" />
                                        <span class="sr-only">Remove {{ user.name }}</span>
                                    </twig:Button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Remove</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                    </div>
                </li>
            {% endfor %}
        </ul>
    </div>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col items-center gap-8">
    <twig:ListGroup as="ul" dir="rtl">
        <twig:ListGroup:Item>الملف الشخصي</twig:ListGroup:Item>
        <twig:ListGroup:Item>الإعدادات</twig:ListGroup:Item>
        <twig:ListGroup:Item>الرسائل</twig:ListGroup:Item>
        <twig:ListGroup:Item>تنزيل</twig:ListGroup:Item>
    </twig:ListGroup>
    <twig:ListGroup as="ul" dir="rtl">
        <twig:ListGroup:Item>פרופיל</twig:ListGroup:Item>
        <twig:ListGroup:Item>הגדרות</twig:ListGroup:Item>
        <twig:ListGroup:Item>הודעות</twig:ListGroup:Item>
        <twig:ListGroup:Item>הורדה</twig:ListGroup:Item>
    </twig:ListGroup>
</div>
```

## API Reference

::: api-reference
