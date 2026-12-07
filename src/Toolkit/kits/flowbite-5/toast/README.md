# Toast

Push notifications to your users using the toast component and choose from multiple sizes, colors, styles, and positions.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast>
        <twig:ux:icon name="flowbite:fire-outline" class="w-6 h-6 text-fg-brand" aria-hidden="true" />
        <div class="ms-2.5 text-sm border-s border-default ps-3.5">Set yourself free.</div>
        <twig:Toast:Close />
    </twig:Toast>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Toast variant="default | danger | warning" class="max-w-sm">
    <div class="text-sm">Item moved successfully.</div>
    <twig:Toast:Close />
</twig:Toast>
```

## Examples

### Colors

Use these contextual toast components to show success, danger, or warning alert messages to your users.

```twig {"preview":true}
<div class="flex flex-col items-center space-y-4">
    <twig:Toast class="max-w-sm">
        <div class="inline-flex items-center justify-center shrink-0 w-7 h-7 text-fg-success bg-success-soft rounded">
            <twig:ux:icon name="flowbite:check-outline" class="w-5 h-5" aria-hidden="true" />
            <span class="sr-only">Check icon</span>
        </div>
        <div class="ms-3 text-sm font-normal">Item moved successfully.</div>
        <twig:Toast:Close />
    </twig:Toast>

    <twig:Toast class="max-w-sm">
        <div class="inline-flex items-center justify-center shrink-0 w-7 h-7 text-fg-danger bg-danger-soft rounded">
            <twig:ux:icon name="flowbite:close-outline" class="w-5 h-5" aria-hidden="true" />
            <span class="sr-only">Error icon</span>
        </div>
        <div class="ms-3 text-sm font-normal">Item has been deleted.</div>
        <twig:Toast:Close />
    </twig:Toast>

    <twig:Toast class="max-w-sm">
        <div class="inline-flex items-center justify-center shrink-0 w-7 h-7 text-fg-warning bg-warning-soft rounded">
            <twig:ux:icon name="flowbite:exclamation-circle-outline" class="w-5 h-5" aria-hidden="true" />
            <span class="sr-only">Warning icon</span>
        </div>
        <div class="ms-3 text-sm font-normal">Improve password difficulty.</div>
        <twig:Toast:Close />
    </twig:Toast>
</div>
```

### Simple Toast

Use this component to show a simple message or notification with a close button.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast class="max-w-sm">
        <twig:ux:icon name="flowbite:paper-plane-outline" class="w-5 h-5 text-fg-brand" aria-hidden="true" />
        <div class="ms-2.5 text-sm border-s border-default ps-3.5">Message sent successfully.</div>
        <twig:Toast:Close />
    </twig:Toast>
</div>
```

### Undo Button

Use this toast component to also show an "undo" button to reverse the action of the user.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast>
        <div class="text-sm font-normal">Conversation archived.</div>
        <div class="flex items-center ms-auto space-x-2">
            <a class="text-sm font-medium text-fg-brand hover:underline" href="#">Undo</a>
            <twig:Toast:Close />
        </div>
    </twig:Toast>
</div>
```

### Toast Message

This component can be used to show messages and a CTA button when receiving chat messages, comment notifications, and other use cases.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast class="relative">
        <div class="flex">
            <img class="w-8 h-8 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-1.jpg" alt="Jese Leos image" />
            <div class="ms-3 text-sm font-normal">
                <span class="text-base font-semibold text-heading">Jese Leos</span>
                <div class="mb-3 mt-1">Hi Neil, thanks for sharing your thoughts regarding Flowbite.</div>
                <twig:Button size="xs">
                    <twig:ux:icon name="flowbite:reply-outline" class="w-3.5 h-3.5 me-1.5 -ms-0.5" aria-hidden="true" />
                    Reply
                </twig:Button>
            </div>
            <twig:Toast:Close class="absolute top-2 end-2" />
        </div>
    </twig:Toast>
</div>
```

### Push Notification

This component can be used to show notifications for an action from another user such as posting a comment, receiving a like, being tagged. You can show an avatar, icon, message, and the time of the notification.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast class="block space-y-4 p-3">
        <div class="flex items-center bg-neutral-tertiary py-2 px-2.5 rounded">
            <span class="text-sm font-medium text-heading">New notification</span>
        </div>
        <div class="flex">
            <div class="relative inline-block shrink-0">
                <img class="w-8 h-8 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-3.jpg" alt="Jese Leos image" />
            </div>
            <div class="ms-3 text-sm font-normal text-body">
                <div class="text-base font-medium text-heading">Bonnie Green</div>
                <div>commented on your photo</div>
                <span class="text-xs text-fg-brand">a few seconds ago</span>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <twig:Button variant="secondary" size="xs" class="w-full" data-action="click->toast#close">Close</twig:Button>
            <twig:Button size="xs" class="w-full">
                <twig:ux:icon name="flowbite:reply-outline" class="w-3.5 h-3.5 me-1.5 -ms-0.5" aria-hidden="true" />
                Reply
            </twig:Button>
        </div>
    </twig:Toast>
</div>
```

### Interactive Toast

Use this interactive toast component to encourage users to make a certain action such as updating to the latest software version. You can set an icon, message, and two CTA buttons.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast class="block space-y-4 p-3">
        <div class="flex">
            <div class="inline-flex items-center justify-center shrink-0 w-9 h-9 text-fg-brand bg-neutral-primary-medium rounded">
                <twig:ux:icon name="flowbite:cloud-arrow-up-outline" class="w-5 h-5" aria-hidden="true" />
                <span class="sr-only">Refresh icon</span>
            </div>
            <div class="ms-3 text-sm font-normal text-body">
                <span class="mb-1 text-base font-medium text-heading">Update available</span>
                <div class="mb-3">A new software version is available for download.</div>
                <div class="grid grid-cols-2 gap-3">
                    <twig:Button variant="secondary" size="xs" class="w-full" data-action="click->toast#close">Not now</twig:Button>
                    <twig:Button size="xs" class="w-full">
                        <twig:ux:icon name="flowbite:download-outline" class="w-3.5 h-3.5 me-1.5 -ms-0.5" aria-hidden="true" />
                        Update
                    </twig:Button>
                </div>
            </div>
        </div>
    </twig:Toast>
</div>
```

### Toast Illustration

This example can be used to show a notification as a toast component with an illustration.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast class="block space-y-4 max-w-sm p-3">
        <div class="flex items-start">
            <img src="https://flowbite.com/docs/images/illustrations/smartphone-application-features.svg" class="dark:hidden w-24 h-auto max-w-full" alt="Smartphone application features" />
            <img src="https://flowbite.com/docs/images/illustrations/smartphone-application-features-dark.svg" class="hidden w-24 h-auto dark:block" alt="Smartphone application features" />
            <div class="ms-4 text-sm font-normal text-body">
                <span class="mb-1 text-base font-medium text-heading">Connect your wallet</span>
                <div class="mb-3">Connect your wallet by clicking the bottom-right blue button.</div>
                <div class="grid grid-cols-2 gap-3">
                    <twig:Button variant="secondary" size="xs" class="w-full" data-action="click->toast#close">Not now</twig:Button>
                    <twig:Button size="xs" class="w-full">
                        <twig:ux:icon name="flowbite:fingerprint-outline" class="w-3.5 h-3.5 me-1.5 -ms-0.5" aria-hidden="true" />
                        Connect
                    </twig:Button>
                </div>
            </div>
        </div>
    </twig:Toast>
</div>
```

### Toast Progress Bar

Use this example to show an upload notification with a progress bar and action buttons.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast class="block space-y-4">
        <div class="inline-flex items-center justify-center shrink-0 w-9 h-9 text-fg-brand bg-neutral-primary-medium rounded">
            <twig:ux:icon name="flowbite:cloud-arrow-up-outline" class="w-5 h-5" aria-hidden="true" />
            <span class="sr-only">Refresh icon</span>
        </div>
        <div class="text-sm font-normal text-body">
            <span class="mb-1 text-base font-medium text-heading">Uploading in progress</span>
            <div class="mb-4 mt-1">Please wait while your file is being uploaded. This may take a moment.</div>
            <div class="flex items-center space-x-2 mb-4">
                <div class="w-full bg-neutral-quaternary rounded-full h-1.5">
                    <div class="bg-brand h-1.5 rounded-full" style="width: 75%"></div>
                </div>
                <div class="text-xs font-medium text-heading">75%</div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <twig:Button variant="secondary" size="xs" class="w-full">Cancel upload</twig:Button>
                <twig:Button size="xs" class="w-full">Go to uploads</twig:Button>
            </div>
        </div>
    </twig:Toast>
</div>
```

### Toast Danger Alert

Use this example to show an alert to your users inside a toast component with a description.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast variant="danger" class="mb-4">
        <h3 class="font-semibold">Whoops! Something went wrong</h3>
        <div class="mt-2 mb-4">
            The file format is not supported. Please upload a valid file type <span class="font-medium">(PDF, JPG, PNG)</span>.
        </div>
        <div class="flex items-center space-x-3">
            <twig:Button variant="danger" size="xs">
                <twig:ux:icon name="flowbite:upload-outline" class="w-3.5 h-3.5 me-1.5" aria-hidden="true" />
                Try again
            </twig:Button>
            <twig:Button variant="danger" size="xs" class="text-fg-danger bg-transparent border-danger hover:border-danger-strong hover:text-white" data-action="click->toast#close">Close</twig:Button>
        </div>
    </twig:Toast>
</div>
```

### Toast Warning Alert

This example can be used to warn users before they perform a certain action inside a toast component.

```twig {"preview":true}
<div class="flex justify-center">
    <twig:Toast variant="warning" class="max-w-md mb-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <twig:ux:icon name="flowbite:info-circle-outline" class="w-4 h-4 shrink-0 me-2" aria-hidden="true" />
                <span class="sr-only">Info</span>
                <h3 class="font-semibold">Upload your invoice</h3>
            </div>
            <twig:Toast:Close class="-mx-1.5 -my-1.5 bg-warning-soft text-fg-warning-strong hover:text-fg-warning-strong focus:ring-2 focus:ring-warning-medium p-1.5 hover:bg-warning-medium">
                <twig:ux:icon name="flowbite:close-outline" class="w-4 h-4" aria-hidden="true" />
            </twig:Toast:Close>
        </div>
        <div class="mt-2 mb-4">
            Upload your invoice in one of the supported formats <span class="font-medium">(PDF, JPG, PNG)</span> with a maximum file size of <span class="font-medium">5MB</span>. Ensure that all relevant details are visible for verification.
        </div>
        <div class="flex items-center space-x-3">
            <twig:Button variant="warning" size="xs">
                <twig:ux:icon name="flowbite:eye-outline" class="w-3.5 h-3.5 me-1.5" aria-hidden="true" />
                Upload invoice
            </twig:Button>
            <twig:Button variant="warning" size="xs" class="text-fg-warning-subtle bg-transparent border-warning hover:border-warning-strong hover:text-white" data-action="click->toast#close">Remind me later</twig:Button>
        </div>
    </twig:Toast>
</div>
```

### Positioning

Use the `fixed` class from Tailwind CSS to position these toast components relative to the viewport, for example with `top-5 start-5`, `top-5 end-5`, `bottom-5 start-5` or `bottom-5 end-5`.

```twig {"preview":true}
<div style="min-height: 240px">
    <twig:Toast class="fixed top-5 start-5">
        <div class="text-sm font-normal">Top left positioning.</div>
    </twig:Toast>
    <twig:Toast class="fixed top-5 end-5">
        <div class="text-sm font-normal">Top right positioning.</div>
    </twig:Toast>
    <twig:Toast class="fixed end-5 bottom-5">
        <div class="text-sm font-normal">Bottom right positioning.</div>
    </twig:Toast>
    <twig:Toast class="fixed bottom-5 start-5">
        <div class="text-sm font-normal">Bottom left positioning.</div>
    </twig:Toast>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col items-center gap-8">
    <twig:Toast dir="rtl">
        <twig:ux:icon name="flowbite:fire-outline" class="w-6 h-6 text-fg-brand" aria-hidden="true" />
        <div class="ms-2.5 text-sm border-s border-default ps-3.5">حرر نفسك.</div>
        <twig:Toast:Close />
    </twig:Toast>
    <twig:Toast dir="rtl">
        <twig:ux:icon name="flowbite:fire-outline" class="w-6 h-6 text-fg-brand" aria-hidden="true" />
        <div class="ms-2.5 text-sm border-s border-default ps-3.5">שחררו את עצמכם.</div>
        <twig:Toast:Close />
    </twig:Toast>
</div>
```

## API Reference

::: api-reference
