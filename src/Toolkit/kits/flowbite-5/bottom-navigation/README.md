# Bottom Navigation

Use the bottom navigation bar component to allow users to navigate through your website or create a control bar using a menu that is positioned at the bottom of the page.

```twig {"preview":true}
<div style="min-height: 256px">
    <twig:BottomNavigation>
        <twig:BottomNavigation:Menu class="grid-cols-4 font-medium">
            <twig:BottomNavigation:Item icon="flowbite:home-outline">Home</twig:BottomNavigation:Item>
            <twig:BottomNavigation:Item icon="flowbite:wallet-outline">Wallet</twig:BottomNavigation:Item>
            <twig:BottomNavigation:Item icon="flowbite:adjustments-vertical-outline">Settings</twig:BottomNavigation:Item>
            <twig:BottomNavigation:Item icon="flowbite:user-circle-outline">Profile</twig:BottomNavigation:Item>
        </twig:BottomNavigation:Menu>
    </twig:BottomNavigation>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:BottomNavigation>
    <twig:BottomNavigation:Menu class="grid-cols-3">
        <twig:BottomNavigation:Item icon="flowbite:home-outline" as="button | a" labelHidden="true | false">Home</twig:BottomNavigation:Item>
        <twig:BottomNavigation:Item icon="flowbite:wallet-outline" as="a" href="#">Wallet</twig:BottomNavigation:Item>
        <twig:BottomNavigation:Item icon="flowbite:user-circle-outline">Profile</twig:BottomNavigation:Item>
    </twig:BottomNavigation:Menu>
</twig:BottomNavigation>
```

## Examples

### Menu Items With Border

This example can be used to show a border between the menu items inside the bottom navbar.

```twig {"preview":true}
<div style="min-height: 256px">
    <twig:BottomNavigation>
        <twig:BottomNavigation:Menu class="grid-cols-4 font-medium">
            <twig:BottomNavigation:Item icon="flowbite:home-outline" class="border-default border-x">Home</twig:BottomNavigation:Item>
            <twig:BottomNavigation:Item icon="flowbite:wallet-outline" class="border-e border-default">Wallet</twig:BottomNavigation:Item>
            <twig:BottomNavigation:Item icon="flowbite:adjustments-vertical-outline">Settings</twig:BottomNavigation:Item>
            <twig:BottomNavigation:Item icon="flowbite:user-circle-outline" class="border-default border-x">Profile</twig:BottomNavigation:Item>
        </twig:BottomNavigation:Menu>
    </twig:BottomNavigation>
</div>
```

### Application Bar Example

Use this example to show a CTA button in the center of the navigation component to create new items.

```twig {"preview":true}
<div style="min-height: 256px">
    <twig:BottomNavigation class="max-w-lg -translate-x-1/2 border rounded-full bottom-4 left-1/2">
        <twig:BottomNavigation:Menu class="grid-cols-5">
            <twig:Tooltip id="application-home">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:home-outline" labelHidden class="rounded-s-full" {{ ...tooltip_trigger_attrs }}>Home</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Home</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="application-wallet">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:wallet-outline" labelHidden {{ ...tooltip_trigger_attrs }}>Wallet</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Wallet</twig:Tooltip:Content>
            </twig:Tooltip>
            <div class="flex items-center justify-center">
                <twig:Tooltip id="application-new">
                    <twig:Tooltip:Trigger>
                        <twig:Button size="icon-xs" shape="pill" {{ ...tooltip_trigger_attrs }}>
                            <twig:ux:icon name="flowbite:plus-outline" class="w-6 h-6" aria-hidden="true" />
                            <span class="sr-only">New item</span>
                        </twig:Button>
                    </twig:Tooltip:Trigger>
                    <twig:Tooltip:Content>Create new item</twig:Tooltip:Content>
                </twig:Tooltip>
            </div>
            <twig:Tooltip id="application-settings">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:adjustments-vertical-outline" labelHidden {{ ...tooltip_trigger_attrs }}>Settings</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Settings</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="application-profile">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:user-circle-outline" labelHidden class="rounded-e-full" {{ ...tooltip_trigger_attrs }}>Profile</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Profile</twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:BottomNavigation:Menu>
    </twig:BottomNavigation>
</div>
```

### Example With Pagination

This example can be used to paginate multiple pages on a single view alongside other menu items.

```twig {"preview":true}
<div style="min-height: 256px">
    <twig:BottomNavigation class="-translate-x-1/2 left-1/2">
        <twig:BottomNavigation:Menu class="grid-cols-6">
            <twig:Tooltip id="pagination-document">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:file-circle-plus-outline" labelHidden {{ ...tooltip_trigger_attrs }}>New document</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>New document</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="pagination-bookmark">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:bookmark-outline" labelHidden {{ ...tooltip_trigger_attrs }}>Bookmark</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Bookmark</twig:Tooltip:Content>
            </twig:Tooltip>
            <div class="flex items-center justify-center col-span-2">
                <div class="flex items-center justify-between w-full text-body bg-neutral-secondary-medium rounded-base border border-default-medium max-w-[128px] mx-2">
                    <button type="button" class="inline-flex items-center justify-center h-8 px-1 w-6 rounded-s-base hover:bg-neutral-tertiary-medium focus:outline-none focus:ring-2 focus:ring-neutral-quaternary">
                        <twig:ux:icon name="flowbite:angle-left-outline" class="w-3.5 h-3.5 rtl:rotate-180" aria-hidden="true" />
                        <span class="sr-only">Previous page</span>
                    </button>
                    <span class="shrink-0 mx-1 text-sm font-medium space-x-0.5">1 of 34</span>
                    <button type="button" class="inline-flex items-center justify-center h-8 px-1 w-6 rounded-e-base hover:bg-neutral-tertiary-medium focus:outline-none focus:ring-2 focus:ring-neutral-quaternary">
                        <twig:ux:icon name="flowbite:angle-right-outline" class="w-3.5 h-3.5 rtl:rotate-180" aria-hidden="true" />
                        <span class="sr-only">Next page</span>
                    </button>
                </div>
            </div>
            <twig:Tooltip id="pagination-settings">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:adjustments-vertical-outline" labelHidden {{ ...tooltip_trigger_attrs }}>Settings</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Settings</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="pagination-profile">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:user-circle-outline" labelHidden {{ ...tooltip_trigger_attrs }}>Profile</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Profile</twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:BottomNavigation:Menu>
    </twig:BottomNavigation>
</div>
```

### Button Group Bottom Bar

Use a group of buttons on top of the menu items to switch between several views.

```twig {"preview":true}
<div style="min-height: 256px">
    <twig:BottomNavigation class="h-auto -translate-x-1/2 left-1/2">
        <div class="w-full">
            <div class="grid max-w-xs grid-cols-3 gap-1 p-1 mx-auto my-2 bg-neutral-tertiary rounded-base" role="group">
                <button type="button" class="px-5 py-1.5 text-xs font-medium text-body hover:bg-dark-strong hover:text-white rounded">New</button>
                <button type="button" aria-pressed="true" class="px-5 py-1.5 text-xs font-medium text-white bg-dark-strong rounded">Popular</button>
                <button type="button" class="px-5 py-1.5 text-xs font-medium text-body hover:bg-dark-strong hover:text-white rounded">Following</button>
            </div>
        </div>
        <twig:BottomNavigation:Menu class="grid-cols-5">
            <twig:Tooltip id="button-group-home">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:home-outline" labelHidden class="p-4" {{ ...tooltip_trigger_attrs }}>Home</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Home</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="button-group-bookmark">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:bookmark-outline" labelHidden class="p-4" {{ ...tooltip_trigger_attrs }}>Bookmark</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Bookmark</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="button-group-post">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:plus-outline" labelHidden class="p-4" {{ ...tooltip_trigger_attrs }}>New post</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>New post</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="button-group-search">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:search-outline" labelHidden class="p-4" {{ ...tooltip_trigger_attrs }}>Search</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Search</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="button-group-settings">
                <twig:Tooltip:Trigger>
                    <twig:BottomNavigation:Item icon="flowbite:adjustments-vertical-outline" labelHidden class="p-4" {{ ...tooltip_trigger_attrs }}>Settings</twig:BottomNavigation:Item>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Settings</twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:BottomNavigation:Menu>
    </twig:BottomNavigation>
</div>
```

### Card With Bottom Bar

This example can be used to position a bottom navigation bar inside of a card element with scroll enabled on the Y axis to allow changing the content inside of the card, enable certain actions or show a list of menu items. Replace the `fixed` position with `sticky` on the bar.

```twig {"preview":true}
<div class="relative w-full max-w-sm overflow-y-scroll bg-neutral-primary-soft border border-default shadow-xs rounded-base h-96">
    <ul>
        <li class="border-b border-default">
            <a href="#" class="flex items-center justify-center w-full px-4 py-3 hover:bg-neutral-secondary-medium">
                <img class="me-3 rounded-full w-11 h-11" src="https://flowbite.com/docs/images/people/profile-picture-1.jpg" alt="Jese Leos Avatar">
                <div>
                    <p class="text-sm text-body">New message from <span class="font-medium text-heading">Jese Leos</span>: "Hey, what's up? All set for the presentation?"</p>
                    <span class="text-xs text-fg-brand">a few moments ago</span>
                </div>
            </a>
        </li>
        <li class="border-b border-default">
            <a href="#" class="flex items-center justify-center w-full px-4 py-3 hover:bg-neutral-secondary-medium">
                <img class="me-3 rounded-full w-11 h-11" src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="Joseph McFall Avatar">
                <div>
                    <p class="text-sm text-body"><span class="font-medium text-heading">Joseph McFall</span> and <span class="font-medium text-heading">5 others</span> started following you.</p>
                    <span class="text-xs text-fg-brand">10 minutes ago</span>
                </div>
            </a>
        </li>
        <li class="border-b border-default">
            <a href="#" class="flex items-center justify-center w-full px-4 py-3 hover:bg-neutral-secondary-medium">
                <img class="me-3 rounded-full w-11 h-11" src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green Avatar">
                <div>
                    <p class="text-sm text-body"><span class="font-medium text-heading">Bonnie Green</span> and <span class="font-medium text-heading">141 others</span> love your story. See it and view more stories.</p>
                    <span class="text-xs text-fg-brand">23 minutes ago</span>
                </div>
            </a>
        </li>
        <li class="border-b border-default">
            <a href="#" class="flex items-center justify-center w-full px-4 py-3 hover:bg-neutral-secondary-medium">
                <img class="me-3 rounded-full w-11 h-11" src="https://flowbite.com/docs/images/people/profile-picture-4.jpg" alt="Leslie Livingston Avatar">
                <div>
                    <p class="text-sm text-body"><span class="font-medium text-heading">Leslie Livingston</span> mentioned you in a comment: <span class="font-medium text-fg-brand hover:underline">@bonnie.green</span> what do you say?</p>
                    <span class="text-xs text-fg-brand">23 minutes ago</span>
                </div>
            </a>
        </li>
        <li>
            <a href="#" class="flex items-center justify-center w-full px-4 py-3 hover:bg-neutral-secondary-medium">
                <img class="me-3 rounded-full w-11 h-11" src="https://flowbite.com/docs/images/people/profile-picture-5.jpg" alt="Robert Brown Avatar">
                <div>
                    <p class="text-sm text-body"><span class="font-medium text-heading">Robert Brown</span> posted a new video: Glassmorphism - learn how to implement the new design trend.</p>
                    <span class="text-xs text-fg-brand">23 minutes ago</span>
                </div>
            </a>
        </li>
    </ul>
    <twig:BottomNavigation class="sticky">
        <twig:BottomNavigation:Menu class="grid-cols-3">
            <twig:BottomNavigation:Item icon="flowbite:clock-outline" class="font-medium">Latest</twig:BottomNavigation:Item>
            <twig:BottomNavigation:Item icon="flowbite:users-group-outline" class="font-medium">Following</twig:BottomNavigation:Item>
            <twig:BottomNavigation:Item icon="flowbite:star-outline" class="font-medium">Favorites</twig:BottomNavigation:Item>
        </twig:BottomNavigation:Menu>
    </twig:BottomNavigation>
</div>
```

### Online Meeting Control Bar

Use this component to show a list of options for online video meetings by showing a list of options such as muting the microphone, hiding the camera, adjusting the volume and more.

```twig {"preview":true}
<div style="min-height: 320px">
    <twig:BottomNavigation class="grid grid-cols-1 px-8 md:grid-cols-3">
        <div class="items-center justify-center hidden text-body me-auto md:flex">
            <twig:ux:icon name="flowbite:clock-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
            <span class="text-sm">12:43 PM</span>
        </div>
        <div class="flex items-center justify-center mx-auto gap-3">
            <twig:Tooltip id="meeting-microphone">
                <twig:Tooltip:Trigger>
                    <twig:Button variant="tertiary" shape="pill" class="p-2.5" {{ ...tooltip_trigger_attrs }}>
                        <twig:ux:icon name="flowbite:microphone-outline" class="w-4 h-4" aria-hidden="true" />
                        <span class="sr-only">Mute microphone</span>
                    </twig:Button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Mute microphone</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="meeting-camera">
                <twig:Tooltip:Trigger>
                    <twig:Button variant="tertiary" shape="pill" class="p-2.5" {{ ...tooltip_trigger_attrs }}>
                        <twig:ux:icon name="flowbite:video-camera-outline" class="w-4 h-4" aria-hidden="true" />
                        <span class="sr-only">Hide camera</span>
                    </twig:Button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Hide camera</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="meeting-feedback">
                <twig:Tooltip:Trigger>
                    <twig:Button variant="tertiary" shape="pill" class="p-2.5" {{ ...tooltip_trigger_attrs }}>
                        <twig:ux:icon name="flowbite:face-grin-outline" class="w-4 h-4" aria-hidden="true" />
                        <span class="sr-only">Share feedback</span>
                    </twig:Button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Share feedback</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="meeting-settings">
                <twig:Tooltip:Trigger>
                    <twig:Button variant="tertiary" shape="pill" class="p-2.5" {{ ...tooltip_trigger_attrs }}>
                        <twig:ux:icon name="flowbite:adjustments-vertical-outline" class="w-4 h-4" aria-hidden="true" />
                        <span class="sr-only">Video settings</span>
                    </twig:Button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Video settings</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Dropdown id="meeting-options" placement="top" class="contents">
                <twig:Dropdown:Trigger>
                    <twig:Button variant="tertiary" shape="pill" class="p-2.5" {{ ...dropdown_trigger_attrs }}>
                        <twig:ux:icon name="flowbite:dots-vertical-outline" class="w-4 h-4" aria-hidden="true" />
                        <span class="sr-only">Show options</span>
                    </twig:Button>
                </twig:Dropdown:Trigger>
                <twig:Dropdown:Content class="w-48">
                    <twig:Dropdown:Group>
                        <twig:Dropdown:Item href="#">Show participants</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">Adjust volume</twig:Dropdown:Item>
                        <twig:Dropdown:Item href="#">Show information</twig:Dropdown:Item>
                    </twig:Dropdown:Group>
                </twig:Dropdown:Content>
            </twig:Dropdown>
        </div>
        <div class="items-center justify-center hidden ms-auto md:flex">
            <twig:Tooltip id="meeting-participants">
                <twig:Tooltip:Trigger>
                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                        <twig:ux:icon name="flowbite:users-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Show participants</span>
                    </button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Show participants</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="meeting-volume">
                <twig:Tooltip:Trigger>
                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                        <twig:ux:icon name="flowbite:volume-up-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Adjust volume</span>
                    </button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Adjust volume</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="meeting-information">
                <twig:Tooltip:Trigger>
                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                        <twig:ux:icon name="flowbite:info-circle-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Show information</span>
                    </button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Show information</twig:Tooltip:Content>
            </twig:Tooltip>
        </div>
    </twig:BottomNavigation>
</div>
```

### Video Player Bar

Use this component to show control buttons for a video or audio that is playing in the browser to control the volume, navigate between videos, pause or start the video, and more.

```twig {"preview":true}
<div style="min-height: 256px">
    <twig:BottomNavigation class="grid grid-cols-1 px-8 h-24 md:grid-cols-3">
        <div class="items-center justify-center hidden me-auto md:flex">
            <img class="h-8 me-3 rounded-sm" src="https://flowbite.com/docs/images/misc/flowbite-yt-screenshot.png" alt="Video preview">
            <span class="text-sm text-body">Flowbite Crash Course</span>
        </div>
        <div class="flex items-center w-full">
            <div class="w-full">
                <div class="flex items-center justify-center mx-auto mb-1">
                    <twig:Tooltip id="video-shuffle">
                        <twig:Tooltip:Trigger>
                            <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                                <twig:ux:icon name="flowbite:shuffle-outline" class="w-5 h-5" aria-hidden="true" />
                                <span class="sr-only">Shuffle video</span>
                            </button>
                        </twig:Tooltip:Trigger>
                        <twig:Tooltip:Content>Shuffle video</twig:Tooltip:Content>
                    </twig:Tooltip>
                    <twig:Tooltip id="video-previous">
                        <twig:Tooltip:Trigger>
                            <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                                <twig:ux:icon name="flowbite:backward-step-outline" class="w-5 h-5 rtl:rotate-180" aria-hidden="true" />
                                <span class="sr-only">Previous video</span>
                            </button>
                        </twig:Tooltip:Trigger>
                        <twig:Tooltip:Content>Previous video</twig:Tooltip:Content>
                    </twig:Tooltip>
                    <twig:Tooltip id="video-pause">
                        <twig:Tooltip:Trigger>
                            <twig:Button shape="pill" class="mx-2 p-2.5" {{ ...tooltip_trigger_attrs }}>
                                <twig:ux:icon name="flowbite:pause-solid" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Pause video</span>
                            </twig:Button>
                        </twig:Tooltip:Trigger>
                        <twig:Tooltip:Content>Pause video</twig:Tooltip:Content>
                    </twig:Tooltip>
                    <twig:Tooltip id="video-next">
                        <twig:Tooltip:Trigger>
                            <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                                <twig:ux:icon name="flowbite:forward-step-outline" class="w-5 h-5 rtl:rotate-180" aria-hidden="true" />
                                <span class="sr-only">Next video</span>
                            </button>
                        </twig:Tooltip:Trigger>
                        <twig:Tooltip:Content>Next video</twig:Tooltip:Content>
                    </twig:Tooltip>
                    <twig:Tooltip id="video-restart">
                        <twig:Tooltip:Trigger>
                            <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                                <twig:ux:icon name="flowbite:refresh-outline" class="w-5 h-5" aria-hidden="true" />
                                <span class="sr-only">Restart video</span>
                            </button>
                        </twig:Tooltip:Trigger>
                        <twig:Tooltip:Content>Restart video</twig:Tooltip:Content>
                    </twig:Tooltip>
                </div>
                <div class="flex items-center justify-between space-x-2">
                    <span class="text-sm font-medium text-body">3:45</span>
                    <div class="w-full bg-neutral-quaternary rounded-full h-1.5">
                        <div class="bg-brand h-1.5 rounded-full" style="width: 65%"></div>
                    </div>
                    <span class="text-sm font-medium text-body">5:00</span>
                </div>
            </div>
        </div>
        <div class="items-center justify-center hidden ms-auto md:flex">
            <twig:Tooltip id="video-playlist">
                <twig:Tooltip:Trigger>
                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                        <twig:ux:icon name="flowbite:list-music-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">View playlist</span>
                    </button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>View playlist</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="video-captions">
                <twig:Tooltip:Trigger>
                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                        <twig:ux:icon name="flowbite:caption-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Captions</span>
                    </button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Toggle captions</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="video-expand">
                <twig:Tooltip:Trigger>
                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                        <twig:ux:icon name="flowbite:expand-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Expand</span>
                    </button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Full screen</twig:Tooltip:Content>
            </twig:Tooltip>
            <twig:Tooltip id="video-volume">
                <twig:Tooltip:Trigger>
                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="p-2 group rounded-full text-body hover:bg-neutral-tertiary-medium hover:text-heading me-1 focus:outline-none focus:ring-4 focus:ring-neutral-tertiary">
                        <twig:ux:icon name="flowbite:volume-up-outline" class="w-5 h-5" aria-hidden="true" />
                        <span class="sr-only">Adjust volume</span>
                    </button>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>Adjust volume</twig:Tooltip:Content>
            </twig:Tooltip>
        </div>
    </twig:BottomNavigation>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <div class="relative h-24">
        <twig:BottomNavigation dir="rtl" class="absolute">
            <twig:BottomNavigation:Menu class="grid-cols-4 font-medium">
                <twig:BottomNavigation:Item icon="flowbite:home-outline">الرئيسية</twig:BottomNavigation:Item>
                <twig:BottomNavigation:Item icon="flowbite:wallet-outline">المحفظة</twig:BottomNavigation:Item>
                <twig:BottomNavigation:Item icon="flowbite:adjustments-vertical-outline">الإعدادات</twig:BottomNavigation:Item>
                <twig:BottomNavigation:Item icon="flowbite:user-circle-outline">الملف الشخصي</twig:BottomNavigation:Item>
            </twig:BottomNavigation:Menu>
        </twig:BottomNavigation>
    </div>
    <div class="relative h-24">
        <twig:BottomNavigation dir="rtl" class="absolute">
            <twig:BottomNavigation:Menu class="grid-cols-4 font-medium">
                <twig:BottomNavigation:Item icon="flowbite:home-outline">בית</twig:BottomNavigation:Item>
                <twig:BottomNavigation:Item icon="flowbite:wallet-outline">ארנק</twig:BottomNavigation:Item>
                <twig:BottomNavigation:Item icon="flowbite:adjustments-vertical-outline">הגדרות</twig:BottomNavigation:Item>
                <twig:BottomNavigation:Item icon="flowbite:user-circle-outline">פרופיל</twig:BottomNavigation:Item>
            </twig:BottomNavigation:Menu>
        </twig:BottomNavigation>
    </div>
</div>
```

## API Reference

::: api-reference
