# Chat Bubble

Use the chat bubble component to show chat messages in your web application including voice notes, images, galleries and other attachments based on multiple styles and variations.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 380px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Bubble>
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <p class="text-sm py-2.5 text-body">That's awesome. I think our users will really appreciate the improvements.</p>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Bubble>
        <twig:ChatBubble:Menu id="menu-default">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:ChatBubble>
    <twig:ChatBubble:Avatar src="https://example.com/avatar.jpg" alt="Bonnie Green" />
    <twig:ChatBubble:Bubble variant="default | clean">
        <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
        <p class="text-sm py-2.5 text-body">Hello there!</p>
        <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
    </twig:ChatBubble:Bubble>
    <twig:ChatBubble:Menu id="message-1">
        <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
        <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
    </twig:ChatBubble:Menu>
</twig:ChatBubble>
```

To show the header and the status outside of the bubble (the outline style), wrap them with `ChatBubble:Message` and put only the body inside `ChatBubble:Bubble`.

## Examples

### Voice Note Message

This example can be used to show a voice note message with control buttons and a dropdown menu.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 380px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Bubble class="gap-2.5">
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <div class="flex items-center space-x-1.5">
                <button type="button" class="inline-flex self-center items-center text-body hover:text-heading">
                    <twig:ux:icon name="flowbite:circle-pause-outline" class="w-6 h-6" aria-hidden="true" />
                    <span class="sr-only">Pause voice note</span>
                </button>
                <twig:ChatBubble:Waveform />
                <span class="inline-flex self-center items-center text-sm font-medium text-heading">3:42</span>
            </div>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Bubble>
        <twig:ChatBubble:Menu id="menu-voice" class="shrink-0">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### File Attachment

Use this example to send a file attachment inside a chat bubble with the ability to download the file.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 380px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message>
            <twig:ChatBubble:Bubble class="max-w-[326px]">
                <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
                <div class="flex items-start my-2.5 bg-neutral-tertiary rounded-base p-2">
                    <div class="me-1.5">
                        <span class="flex items-center gap-2 text-sm font-medium text-heading pb-2">
                            <twig:ux:icon name="flowbite:file-pdf-solid" class="w-5 h-5 shrink-0 text-danger" aria-hidden="true" />
                            Flowbite Terms &amp; Conditions
                        </span>
                        <span class="flex text-xs font-normal text-heading gap-2">
                            12 Pages
                            <span aria-hidden="true" class="self-center size-[3px] rounded-full bg-gray-500"></span>
                            18 MB
                            <span aria-hidden="true" class="self-center size-[3px] rounded-full bg-gray-500"></span>
                            PDF
                        </span>
                    </div>
                    <div class="inline-flex self-center items-center">
                        <button type="button" class="text-heading bg-neutral-tertiary box-border border border-transparent hover:bg-neutral-quaternary focus:ring-4 focus:ring-neutral-quaternary font-medium leading-5 rounded-base p-2 focus:outline-none">
                            <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                            <span class="sr-only">Download file</span>
                        </button>
                    </div>
                </div>
                <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
            </twig:ChatBubble:Bubble>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-file">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Image Attachment

This example can be used to show an image attachment with a download button when hovering over.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 480px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message>
            <twig:ChatBubble:Bubble class="max-w-[326px]">
                <twig:ChatBubble:Header name="Bonnie Green" time="11:46" class="mb-2" />
                <p class="text-sm text-body">This is the new office &lt;3</p>
                <div class="group relative my-2.5">
                    <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                        <twig:Tooltip id="menu-image-download">
                            <twig:Tooltip:Trigger>
                                <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-10 w-10 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none focus:ring-white">
                                    <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                    <span class="sr-only">Download image</span>
                                </button>
                            </twig:Tooltip:Trigger>
                            <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                        </twig:Tooltip>
                    </div>
                    <img src="https://flowbite.com/docs/images/blog/image-2.jpg" class="rounded-base" alt="The new office" />
                </div>
                <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
            </twig:ChatBubble:Bubble>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-image">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Image Gallery

Use this example to show an image gallery based on a grid layout with the ability to download images.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 480px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message>
            <twig:ChatBubble:Bubble class="max-w-[326px]">
                <twig:ChatBubble:Header name="Bonnie Green" time="11:46" class="mb-2" />
                <p class="text-sm text-body">This is the new office &lt;3</p>
                <div class="grid gap-4 grid-cols-2 my-2.5">
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="menu-gallery-download-1">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-1.jpg" class="rounded-base" alt="Office picture 1" />
                    </div>
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="menu-gallery-download-2">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-2.jpg" class="rounded-base" alt="Office picture 2" />
                    </div>
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="menu-gallery-download-3">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-3.jpg" class="rounded-base" alt="Office picture 3" />
                    </div>
                    <div class="group relative">
                        <button type="button" class="absolute w-full h-full bg-brand/90 hover:bg-brand/30 transition-all duration-300 rounded-base flex items-center justify-center">
                            <span class="text-xl font-medium text-white">+7</span>
                            <span class="sr-only">Show all images</span>
                        </button>
                        <img src="https://flowbite.com/docs/images/blog/image-1.jpg" class="rounded-base" alt="Office picture 4" />
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
                    <button type="button" class="text-sm text-fg-brand font-medium inline-flex items-center hover:underline">
                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                        Save all
                    </button>
                </div>
            </twig:ChatBubble:Bubble>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-gallery">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### URL Preview Sharing

Use this example to show a OG preview of the URL that is being shared inside the chat bubble.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 520px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Bubble>
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <p class="text-sm py-2.5 text-body">Check out this open-source UI component library based on Tailwind CSS:</p>
            <p class="text-sm pb-2.5"><a href="https://github.com/themesberg/flowbite" class="text-fg-brand underline hover:no-underline font-medium break-all">https://github.com/themesberg/flowbite</a></p>
            <a href="#" class="bg-neutral-tertiary rounded-base p-4 mb-2 hover:bg-neutral-quaternary">
                <img src="https://flowbite.com/docs/images/og-image.png" class="rounded-base mb-2" alt="" />
                <span class="text-sm font-medium text-heading">GitHub - themesberg/flowbite: The most popular and open source libra ...</span>
                <p class="text-xs text-body font-normal mt-2">github.com</p>
            </a>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Bubble>
        <twig:ChatBubble:Menu id="menu-url">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Outline Chat Bubble

Use this example to show a text message with the user profile and timestamp outside the chat bubble.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 370px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message class="w-full max-w-[320px]">
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble>
                <p class="text-sm text-body">That's awesome. I think our users will really appreciate the improvements.</p>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-outline">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Outline Voice Note

This example can be used to show a voice note with the user profile and timestamp outside the chat bubble.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 370px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message>
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble>
                <div class="flex items-center space-x-1.5">
                    <button type="button" class="inline-flex self-center items-center text-body hover:text-heading">
                        <twig:ux:icon name="flowbite:circle-pause-outline" class="w-6 h-6" aria-hidden="true" />
                        <span class="sr-only">Pause voice note</span>
                    </button>
                    <twig:ChatBubble:Waveform />
                    <span class="inline-flex self-center items-center text-sm font-medium text-heading">3:42</span>
                </div>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-outline-voice">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Outline File Attachment

Use this example to show a file attachment with the user profile and timestamp outside the chat bubble.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 380px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message>
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble>
                <div class="flex items-start my-2.5 bg-neutral-tertiary rounded-base p-2">
                    <div class="me-1.5">
                        <span class="flex items-center gap-2 text-sm font-medium text-heading pb-2">
                            <twig:ux:icon name="flowbite:file-pdf-solid" class="w-5 h-5 shrink-0 text-danger" aria-hidden="true" />
                            Flowbite Terms &amp; Conditions
                        </span>
                        <span class="flex text-xs font-normal text-heading gap-2">
                            12 Pages
                            <span aria-hidden="true" class="self-center size-[3px] rounded-full bg-gray-500"></span>
                            18 MB
                            <span aria-hidden="true" class="self-center size-[3px] rounded-full bg-gray-500"></span>
                            PDF
                        </span>
                    </div>
                    <div class="inline-flex self-center items-center">
                        <button type="button" class="text-heading bg-neutral-tertiary box-border border border-transparent hover:bg-neutral-quaternary focus:ring-4 focus:ring-neutral-quaternary font-medium leading-5 rounded-base p-2 focus:outline-none">
                            <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                            <span class="sr-only">Download file</span>
                        </button>
                    </div>
                </div>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-outline-file">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Outline Image Attachment

This example can be used to send an image attachment with the user profile outside the chat bubble.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 460px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message>
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble>
                <p class="text-sm text-body">I'm working from home today! 😅</p>
                <div class="group relative my-2.5">
                    <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                        <twig:Tooltip id="menu-outline-image-download">
                            <twig:Tooltip:Trigger>
                                <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-10 w-10 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                    <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                    <span class="sr-only">Download image</span>
                                </button>
                            </twig:Tooltip:Trigger>
                            <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                        </twig:Tooltip>
                    </div>
                    <img src="https://flowbite.com/docs/images/blog/image-1.jpg" class="rounded-base" alt="The new office" />
                </div>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-outline-image">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Outline Image Gallery

Use this example to show an image gallery with the user profile and timestamp outside the chat bubble.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 480px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message>
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble>
                <p class="text-sm text-body">I'm working from home today! 😅</p>
                <div class="grid gap-4 grid-cols-2 my-2.5">
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="menu-outline-gallery-download-1">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-1.jpg" class="rounded-base" alt="Office picture 1" />
                    </div>
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="menu-outline-gallery-download-2">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-2.jpg" class="rounded-base" alt="Office picture 2" />
                    </div>
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="menu-outline-gallery-download-3">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-3.jpg" class="rounded-base" alt="Office picture 3" />
                    </div>
                    <div class="group relative">
                        <button type="button" class="absolute w-full h-full bg-brand/90 hover:bg-brand/30 transition-all duration-300 rounded-base flex items-center justify-center">
                            <span class="text-xl font-medium text-white">+7</span>
                            <span class="sr-only">Show all images</span>
                        </button>
                        <img src="https://flowbite.com/docs/images/blog/image-1.jpg" class="rounded-base" alt="Office picture 4" />
                    </div>
                </div>
                <div class="flex justify-end items-center">
                    <button type="button" class="text-sm text-fg-brand font-medium inline-flex items-center hover:underline">
                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                        Save all
                    </button>
                </div>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-outline-gallery">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Outline URL Preview Sharing

Use this example to show a URL preview with the user profile and timestamp outside the chat bubble.

```twig {"preview":true}
<div class="flex items-start justify-center" style="min-height: 520px">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message class="w-full max-w-[320px]">
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble>
                <p class="text-sm py-2.5 text-body">Check out this open-source UI component library based on Tailwind CSS:</p>
                <p class="text-sm pb-2.5"><a href="https://github.com/themesberg/flowbite" class="text-fg-brand underline hover:no-underline font-medium break-all">https://github.com/themesberg/flowbite</a></p>
                <a href="#" class="bg-neutral-tertiary rounded-base p-4 mb-2 hover:bg-neutral-quaternary">
                    <img src="https://flowbite.com/docs/images/og-image.png" class="rounded-base mb-2" alt="" />
                    <span class="text-sm font-medium text-heading">GitHub - themesberg/flowbite: The most popular and open source libra ...</span>
                    <p class="text-xs text-body font-normal mt-2">github.com</p>
                </a>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
        <twig:ChatBubble:Menu id="menu-outline-url">
            <twig:Dropdown:Item href="#">Reply</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Forward</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Copy</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Report</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">Delete</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

### Clean Chat Bubble

Use the `clean` variant to show a text message with the user profile and timestamp with a transparent background.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Bubble variant="clean">
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <p class="text-sm py-2 text-heading">That's awesome. I think our users will really appreciate the improvements.</p>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Bubble>
    </twig:ChatBubble>
</div>
```

### Clean Voice Note

This example can be used to show a voice note with a transparent background.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message>
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble variant="clean" class="py-2 rounded-e-base rounded-es-base">
                <div class="flex items-center space-x-1.5">
                    <button type="button" class="inline-flex self-center items-center text-body hover:text-heading">
                        <twig:ux:icon name="flowbite:circle-pause-outline" class="w-6 h-6" aria-hidden="true" />
                        <span class="sr-only">Pause voice note</span>
                    </button>
                    <twig:ChatBubble:Waveform />
                    <span class="inline-flex self-center items-center text-sm font-medium text-heading">3:42</span>
                </div>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
    </twig:ChatBubble>
</div>
```

### Clean File Attachment

Use this example to show a file attachment and a download button with a transparent background.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message class="gap-2.5">
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble variant="clean">
                <div class="flex items-start bg-neutral-secondary-soft rounded-xl p-2">
                    <div class="me-1.5">
                        <span class="flex items-center gap-2 text-sm font-medium text-heading pb-2">
                            <twig:ux:icon name="flowbite:file-pdf-solid" class="w-5 h-5 shrink-0 text-danger" aria-hidden="true" />
                            Flowbite Terms &amp; Conditions
                        </span>
                        <span class="flex text-xs font-normal text-heading gap-2">
                            12 Pages
                            <span aria-hidden="true" class="self-center size-[3px] rounded-full bg-gray-500"></span>
                            18 MB
                            <span aria-hidden="true" class="self-center size-[3px] rounded-full bg-gray-500"></span>
                            PDF
                        </span>
                    </div>
                    <div class="inline-flex self-center items-center">
                        <button type="button" class="text-heading bg-neutral-secondary-soft box-border border border-transparent hover:bg-neutral-quaternary focus:ring-4 focus:ring-neutral-quaternary font-medium leading-5 rounded-base p-2 focus:outline-none">
                            <twig:ux:icon name="flowbite:download-outline" class="w-5 h-5" aria-hidden="true" />
                            <span class="sr-only">Download file</span>
                        </button>
                    </div>
                </div>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
    </twig:ChatBubble>
</div>
```

### Clean Image Attachment

This example can be used to show an image and a download button with a transparent background.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message class="gap-2.5">
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble variant="clean">
                <p class="text-sm text-body">This is the new office &lt;3</p>
                <div class="group relative mt-2">
                    <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                        <twig:Tooltip id="clean-image-download">
                            <twig:Tooltip:Trigger>
                                <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-10 w-10 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                    <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                    <span class="sr-only">Download image</span>
                                </button>
                            </twig:Tooltip:Trigger>
                            <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                        </twig:Tooltip>
                    </div>
                    <img src="https://flowbite.com/docs/images/blog/image-2.jpg" class="rounded-base" alt="The new office" />
                </div>
            </twig:ChatBubble:Bubble>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Message>
    </twig:ChatBubble>
</div>
```

### Clean Image Gallery

Use this example to show an image gallery with a transparent background as a chat message.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Message class="gap-2.5">
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <twig:ChatBubble:Bubble variant="clean">
                <p class="text-sm text-body">This is the new office &lt;3</p>
                <div class="grid gap-4 grid-cols-2 mt-2">
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="clean-gallery-download-1">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-1.jpg" class="rounded-base" alt="Office picture 1" />
                    </div>
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="clean-gallery-download-2">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-2.jpg" class="rounded-base" alt="Office picture 2" />
                    </div>
                    <div class="group relative">
                        <div class="absolute w-full h-full bg-gray-900/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-base flex items-center justify-center">
                            <twig:Tooltip id="clean-gallery-download-3">
                                <twig:Tooltip:Trigger>
                                    <button type="button" {{ html_attr(tooltip_trigger_attrs) }} class="inline-flex items-center justify-center rounded-full h-8 w-8 bg-white/30 hover:bg-white/50 focus:ring-4 focus:outline-none dark:text-white focus:ring-gray-50">
                                        <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-5 h-5 text-white" aria-hidden="true" />
                                        <span class="sr-only">Download image</span>
                                    </button>
                                </twig:Tooltip:Trigger>
                                <twig:Tooltip:Content>Download image</twig:Tooltip:Content>
                            </twig:Tooltip>
                        </div>
                        <img src="https://flowbite.com/docs/images/blog/image-3.jpg" class="rounded-base" alt="Office picture 3" />
                    </div>
                    <div class="group relative">
                        <button type="button" class="absolute w-full h-full bg-brand/90 hover:bg-brand/30 transition-all duration-300 rounded-base flex items-center justify-center">
                            <span class="text-xl font-medium text-white">+7</span>
                            <span class="sr-only">Show all images</span>
                        </button>
                        <img src="https://flowbite.com/docs/images/blog/image-1.jpg" class="rounded-base" alt="Office picture 4" />
                    </div>
                </div>
            </twig:ChatBubble:Bubble>
            <div class="flex justify-between items-center">
                <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
                <button type="button" class="text-sm text-fg-brand font-medium inline-flex items-center hover:underline">
                    <twig:ux:icon name="flowbite:arrow-down-to-bracket-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                    Save all
                </button>
            </div>
        </twig:ChatBubble:Message>
    </twig:ChatBubble>
</div>
```

### Clean URL Preview Sharing

This example can be used to show a URL preview with a transparent background.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:ChatBubble>
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Bonnie Green image" />
        <twig:ChatBubble:Bubble variant="clean">
            <twig:ChatBubble:Header name="Bonnie Green" time="11:46" />
            <p class="text-sm py-2.5 text-body">Check out this open-source UI component library based on Tailwind CSS:</p>
            <p class="text-sm pb-2.5"><a href="https://github.com/themesberg/flowbite" class="text-fg-brand underline hover:no-underline font-medium break-all">https://github.com/themesberg/flowbite</a></p>
            <a href="#" class="bg-neutral-tertiary rounded-base p-4 mb-2 hover:bg-neutral-quaternary">
                <img src="https://flowbite.com/docs/images/og-image.png" class="rounded-base mb-2" alt="" />
                <span class="text-sm font-medium text-heading">GitHub - themesberg/flowbite: The most popular and open source libra ...</span>
                <p class="text-xs text-body font-normal mt-2">github.com</p>
            </a>
            <twig:ChatBubble:Status>Delivered</twig:ChatBubble:Status>
        </twig:ChatBubble:Bubble>
    </twig:ChatBubble>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="space-y-8" style="min-height: 440px">
    <twig:ChatBubble dir="rtl">
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="بوني غرين" />
        <twig:ChatBubble:Bubble>
            <twig:ChatBubble:Header name="بوني غرين" time="11:46" />
            <p class="text-sm py-2.5 text-body">هذا رائع. أعتقد أن مستخدمينا سيقدرون التحسينات حقًا.</p>
            <twig:ChatBubble:Status>تم التسليم</twig:ChatBubble:Status>
        </twig:ChatBubble:Bubble>
        <twig:ChatBubble:Menu id="rtl-ar-menu" label="المزيد من الإجراءات">
            <twig:Dropdown:Item href="#">رد</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">إعادة توجيه</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">نسخ</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">إبلاغ</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">حذف</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
    <twig:ChatBubble dir="rtl">
        <twig:ChatBubble:Avatar src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="בוני גרין" />
        <twig:ChatBubble:Bubble>
            <twig:ChatBubble:Header name="בוני גרין" time="11:46" />
            <p class="text-sm py-2.5 text-body">זה מדהים. אני חושב שהמשתמשים שלנו באמת יעריכו את השיפורים.</p>
            <twig:ChatBubble:Status>נמסר</twig:ChatBubble:Status>
        </twig:ChatBubble:Bubble>
        <twig:ChatBubble:Menu id="rtl-he-menu" label="פעולות נוספות">
            <twig:Dropdown:Item href="#">השב</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">העבר</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">העתק</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">דווח</twig:Dropdown:Item>
            <twig:Dropdown:Item href="#">מחק</twig:Dropdown:Item>
        </twig:ChatBubble:Menu>
    </twig:ChatBubble>
</div>
```

## API Reference

::: api-reference
