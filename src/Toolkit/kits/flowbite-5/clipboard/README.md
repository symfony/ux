# Clipboard

Use the clipboard component to copy text, data or lines of code to the clipboard with a single click based on various styles and examples coded with Tailwind CSS and Flowbite.

```twig {"preview":true}
<div class="flex justify-center items-center h-full">
    <twig:Clipboard id="npm-install" class="grid grid-cols-8 gap-2 w-full max-w-[23rem]">
        <label for="npm-install" class="sr-only">Label</label>
        <twig:Clipboard:Target>
            <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="npm install flowbite" disabled readonly />
        </twig:Clipboard:Target>
        <twig:Clipboard:Trigger>
            <button type="button" {{ html_attr(clipboard_trigger_attrs) }} class="col-span-2 text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm py-2.5 focus:outline-none sm:w-auto">
                <twig:Clipboard:Default>Copy</twig:Clipboard:Default>
                <twig:Clipboard:Success>
                    <span class="inline-flex items-center">
                        <twig:ux:icon name="flowbite:check-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        Copied!
                    </span>
                </twig:Clipboard:Success>
            </button>
        </twig:Clipboard:Trigger>
    </twig:Clipboard>
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Clipboard id="npm-install" contentType="input | innerHTML | textContent" htmlEntities="{{ false }}">
    <twig:Clipboard:Target>
        <input {{ html_attr(clipboard_target_attrs) }} type="text" value="npm install flowbite" readonly>
    </twig:Clipboard:Target>
    <twig:Clipboard:Trigger>
        <button type="button" {{ html_attr(clipboard_trigger_attrs) }}>
            <twig:Clipboard:Default>Copy</twig:Clipboard:Default>
            <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
        </button>
    </twig:Clipboard:Trigger>
</twig:Clipboard>
```

## Examples

### Input With Copy Button

Use this example to copy the content of an input field by clicking on a button with an icon positioned inside the form element, and to show a tooltip with a message when the text has been copied.

```twig {"preview":true}
<div class="flex justify-center items-center h-full">
    <div class="w-full max-w-[16rem]">
        <twig:Clipboard id="npm-install-copy-button" class="relative">
            <label for="npm-install-copy-button" class="sr-only">Label</label>
            <twig:Clipboard:Target>
                <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="npm install flowbite" disabled readonly />
            </twig:Clipboard:Target>
            <twig:Tooltip id="copy-npm-install-copy-button">
                <twig:Tooltip:Trigger>
                    <twig:Clipboard:Trigger>
                        <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="absolute end-2 top-1/2 -translate-y-1/2 text-body hover:bg-neutral-quaternary rounded p-1.5 inline-flex items-center justify-center">
                            <twig:Clipboard:Default>
                                <twig:ux:icon name="flowbite:clipboard-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copy to clipboard</span>
                            </twig:Clipboard:Default>
                            <twig:Clipboard:Success>
                                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4 text-fg-brand" aria-hidden="true" />
                                <span class="sr-only">Copied!</span>
                            </twig:Clipboard:Success>
                        </button>
                    </twig:Clipboard:Trigger>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>
                    <twig:Clipboard:Default>Copy to clipboard</twig:Clipboard:Default>
                    <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                </twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:Clipboard>
    </div>
</div>
```

### Copy Button With Text

Use this example to show a copy button inside the input field with a text label and icon that updates to a success state when the text has been copied.

```twig {"preview":true}
<div class="flex justify-center items-center h-full">
    <div class="w-full max-w-[18rem]">
        <twig:Clipboard id="npm-install-copy-text" class="relative">
            <label for="npm-install-copy-text" class="sr-only">Label</label>
            <twig:Clipboard:Target>
                <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="npm install flowbite" disabled readonly />
            </twig:Clipboard:Target>
            <twig:Clipboard:Trigger>
                <button type="button" {{ html_attr(clipboard_trigger_attrs) }} class="absolute flex items-center end-1.5 top-1/2 -translate-y-1/2 text-body bg-neutral-primary-strong border border-default-strong hover:bg-neutral-secondary-strong/70 hover:text-heading focus:ring-4 focus:ring-neutral-tertiary-soft font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">
                    <twig:Clipboard:Default>
                        <span class="flex items-center">
                            <twig:ux:icon name="flowbite:clipboard-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                            <span class="text-xs font-semibold">Copy</span>
                        </span>
                    </twig:Clipboard:Default>
                    <twig:Clipboard:Success>
                        <span class="flex items-center">
                            <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4 text-fg-brand me-1.5" aria-hidden="true" />
                            <span class="text-xs font-semibold text-fg-brand">Copied</span>
                        </span>
                    </twig:Clipboard:Success>
                </button>
            </twig:Clipboard:Trigger>
        </twig:Clipboard>
    </div>
</div>
```

### Input Group With Copy

Use this example to show a copy button inside an input group which has a label positioned inside the input field. The icon inside the button switches to a success state when the text has been copied.

```twig {"preview":true}
<div class="flex justify-center items-center h-full">
    <div class="w-full max-w-sm">
        <twig:Label for="website-url" class="mb-2.5">Verify your website:</twig:Label>
        <twig:Clipboard id="website-url" class="flex items-stretch rounded-base shadow-xs">
            <span class="shrink-0 z-10 inline-flex items-center px-3 py-2.5 text-sm text-body bg-neutral-tertiary border border-default-medium border-e-0 rounded-s-base">URL</span>
            <div class="relative w-full">
                <twig:Clipboard:Target>
                    <input {{ html_attr(clipboard_target_attrs) }} type="text" aria-describedby="helper-text-explanation" class="bg-neutral-secondary-medium border border-default-medium border-e-0 text-body text-sm focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 placeholder:text-body" value="https://flowbite.com" readonly disabled>
                </twig:Clipboard:Target>
            </div>
            <twig:Tooltip id="website-url">
                <twig:Tooltip:Trigger>
                    <twig:Clipboard:Trigger>
                        <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="shrink-0 z-10 inline-flex items-center justify-center text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium font-medium rounded-e-base text-sm px-4 py-2.5 focus:outline-none border border-brand border-s-0">
                            <twig:Clipboard:Default>
                                <twig:ux:icon name="flowbite:clipboard-list-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copy link</span>
                            </twig:Clipboard:Default>
                            <twig:Clipboard:Success>
                                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copied!</span>
                            </twig:Clipboard:Success>
                        </button>
                    </twig:Clipboard:Trigger>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>
                    <twig:Clipboard:Default>Copy link</twig:Clipboard:Default>
                    <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                </twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:Clipboard>
        <p id="helper-text-explanation" class="mt-2.5 text-sm text-body">Security certificate is required for approval</p>
    </div>
</div>
```

### URL Shortener Input Group

Use this example to copy a shortened URL to the clipboard by clicking on a button with an icon positioned next to the input field, and to show a tooltip with a message when the text has been copied.

```twig {"preview":true}
<div class="flex justify-center items-center h-full">
    <div class="w-full max-w-sm">
        <twig:Label for="url-shortener" class="mb-2.5">Shorten URL:</twig:Label>
        <twig:Clipboard id="url-shortener" class="flex items-stretch shadow-xs rounded-base">
            <button type="button" class="shrink-0 z-10 inline-flex items-center justify-center text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium font-medium rounded-s-base text-sm px-4 py-2.5 focus:outline-none border border-brand">Generate</button>
            <div class="relative w-full">
                <twig:Clipboard:Target>
                    <input {{ html_attr(clipboard_target_attrs) }} type="text" aria-describedby="helper-text-url-shortener" class="bg-neutral-secondary-medium border border-default-medium border-s-0 border-e-0 text-body text-sm focus:ring-4 focus:ring-brand-medium block w-full px-3 py-2.5 placeholder:text-body" value="https://bit.ly/3U2SXcF" readonly disabled>
                </twig:Clipboard:Target>
            </div>
            <twig:Tooltip id="url-shortener">
                <twig:Tooltip:Trigger>
                    <twig:Clipboard:Trigger>
                        <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="shrink-0 z-10 inline-flex items-center justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium border-s-0 hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary font-medium leading-5 rounded-e-base text-sm px-4 py-2.5 focus:outline-none">
                            <twig:Clipboard:Default>
                                <twig:ux:icon name="flowbite:clipboard-list-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copy link</span>
                            </twig:Clipboard:Default>
                            <twig:Clipboard:Success>
                                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copied!</span>
                            </twig:Clipboard:Success>
                        </button>
                    </twig:Clipboard:Trigger>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>
                    <twig:Clipboard:Default>Copy link</twig:Clipboard:Default>
                    <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                </twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:Clipboard>
        <p id="helper-text-url-shortener" class="mt-2.5 text-sm text-body">Make sure that your URL is valid</p>
    </div>
</div>
```

### Copy Source Code Block

Use `contentType="innerHTML"` to copy the HTML of a `pre` and `code` block, and `htmlEntities` to decode the HTML entities into plain text that works inside your code editor.

```twig {"preview":true}
<div class="flex justify-center items-center h-full">
    <div class="w-full max-w-lg">
        <div class="mb-2 flex justify-between items-center">
            <p class="block mb-2.5 text-sm font-medium text-heading">Card example with CTA button:</p>
        </div>
        <twig:Clipboard id="code-block" contentType="innerHTML" htmlEntities="{{ true }}" class="relative bg-neutral-secondary-medium border border-default-medium rounded-base p-4 h-64">
            <div class="overflow-scroll max-h-full">
                <twig:Clipboard:Target>
                    <pre><code {{ html_attr(clipboard_target_attrs) }} class="text-sm text-body whitespace-pre">&#x27;use client&#x27;;

import Link from &#x27;next/link&#x27;;
import { Navbar } from &#x27;flowbite-react&#x27;;

function Component() {
  return (
    &#x3C;Navbar fluid rounded&#x3E;
      &#x3C;Navbar.Brand as={Link} href=&#x22;https://flowbite-react.com&#x22;&#x3E;
        &#x3C;img src=&#x22;/favicon.svg&#x22; className=&#x22;mr-3 h-6 sm:h-9&#x22; alt=&#x22;Flowbite React Logo&#x22; /&#x3E;
        &#x3C;span className=&#x22;self-center whitespace-nowrap text-xl font-semibold dark:text-white&#x22;&#x3E;Flowbite React&#x3C;/span&#x3E;
      &#x3C;/Navbar.Brand&#x3E;
      &#x3C;Navbar.Toggle /&#x3E;
      &#x3C;Navbar.Collapse&#x3E;
        &#x3C;Navbar.Link href=&#x22;#&#x22; active&#x3E;
          Home
        &#x3C;/Navbar.Link&#x3E;
        &#x3C;Navbar.Link as={Link} href=&#x22;#&#x22;&#x3E;
          About
        &#x3C;/Navbar.Link&#x3E;
        &#x3C;Navbar.Link href=&#x22;#&#x22;&#x3E;Services&#x3C;/Navbar.Link&#x3E;
        &#x3C;Navbar.Link href=&#x22;#&#x22;&#x3E;Pricing&#x3C;/Navbar.Link&#x3E;
        &#x3C;Navbar.Link href=&#x22;#&#x22;&#x3E;Contact&#x3C;/Navbar.Link&#x3E;
      &#x3C;/Navbar.Collapse&#x3E;
    &#x3C;/Navbar&#x3E;
  );
}
</code></pre>
                </twig:Clipboard:Target>
            </div>
            <div class="absolute top-2 end-2">
                <twig:Clipboard:Trigger>
                    <button type="button" {{ html_attr(clipboard_trigger_attrs) }} class="flex items-center text-body bg-neutral-primary-strong border border-default-strong hover:bg-neutral-secondary-strong/70 hover:text-heading focus:ring-4 focus:ring-neutral-tertiary-soft font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">
                        <twig:Clipboard:Default>
                            <span class="flex items-center">
                                <twig:ux:icon name="flowbite:clipboard-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                                <span class="text-xs font-semibold">Copy</span>
                            </span>
                        </twig:Clipboard:Default>
                        <twig:Clipboard:Success>
                            <span class="flex items-center">
                                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4 text-fg-brand me-1.5" aria-hidden="true" />
                                <span class="text-xs font-semibold text-fg-brand">Copied</span>
                            </span>
                        </twig:Clipboard:Success>
                    </button>
                </twig:Clipboard:Trigger>
            </div>
        </twig:Clipboard>
        <p class="mt-2.5 text-sm text-body">Configure Tailwind CSS and Flowbite before copying the code</p>
    </div>
</div>
```

### Card With API Keys

Use this example to show multiple input fields that have a copy button inside a card component, for more complex applications where you need to copy API keys, account IDs and more.

```twig {"preview":true}
<div class="flex justify-center items-center h-full">
    <div class="w-full max-w-lg bg-neutral-primary-soft border border-default shadow-xs rounded-base p-4 sm:p-6">
        <h2 class="text-lg font-semibold text-heading mb-2">Create a role with read only in-line policies</h2>
        <p class="text-body mb-6">To give Flowbite read access, please create an IAM Role following <a href="#" class="text-fg-brand underline hover:no-underline font-medium">trust relationship</a> and <a href="#" class="text-fg-brand underline hover:no-underline font-medium">inline policy</a>.</p>
        <twig:Label for="account-id" class="mb-2.5">Flowbite account ID:</twig:Label>
        <twig:Clipboard id="account-id" class="relative mb-4">
            <twig:Clipboard:Target>
                <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="756593826" disabled readonly />
            </twig:Clipboard:Target>
            <twig:Tooltip id="account-id">
                <twig:Tooltip:Trigger>
                    <twig:Clipboard:Trigger>
                        <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="absolute end-1.5 top-1/2 -translate-y-1/2 text-body hover:bg-neutral-quaternary hover:text-heading rounded p-2 inline-flex items-center justify-center">
                            <twig:Clipboard:Default>
                                <twig:ux:icon name="flowbite:clipboard-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copy account ID</span>
                            </twig:Clipboard:Default>
                            <twig:Clipboard:Success>
                                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4 text-fg-brand" aria-hidden="true" />
                                <span class="sr-only">Copied!</span>
                            </twig:Clipboard:Success>
                        </button>
                    </twig:Clipboard:Trigger>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>
                    <twig:Clipboard:Default>Copy to clipboard</twig:Clipboard:Default>
                    <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                </twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:Clipboard>
        <twig:Label for="api-key" class="mb-2.5">API key:</twig:Label>
        <twig:Clipboard id="api-key" class="relative mb-4">
            <twig:Clipboard:Target>
                <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="f4h6sd3t-jsy63ind-hsgdt7rs-jdhf76st" disabled readonly />
            </twig:Clipboard:Target>
            <twig:Tooltip id="api-key">
                <twig:Tooltip:Trigger>
                    <twig:Clipboard:Trigger>
                        <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="absolute end-1.5 top-1/2 -translate-y-1/2 text-body hover:bg-neutral-quaternary hover:text-heading rounded p-2 inline-flex items-center justify-center">
                            <twig:Clipboard:Default>
                                <twig:ux:icon name="flowbite:clipboard-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copy API key</span>
                            </twig:Clipboard:Default>
                            <twig:Clipboard:Success>
                                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4 text-fg-brand" aria-hidden="true" />
                                <span class="sr-only">Copied!</span>
                            </twig:Clipboard:Success>
                        </button>
                    </twig:Clipboard:Trigger>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>
                    <twig:Clipboard:Default>Copy to clipboard</twig:Clipboard:Default>
                    <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                </twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:Clipboard>
        <twig:Label for="role-arn" class="mb-2.5">Role ARN:</twig:Label>
        <twig:Clipboard id="role-arn" class="relative mb-6">
            <twig:Clipboard:Target>
                <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="123456789012:user/Flowbite" disabled readonly />
            </twig:Clipboard:Target>
            <twig:Tooltip id="role-arn">
                <twig:Tooltip:Trigger>
                    <twig:Clipboard:Trigger>
                        <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="absolute end-1.5 top-1/2 -translate-y-1/2 text-body hover:bg-neutral-quaternary hover:text-heading rounded p-2 inline-flex items-center justify-center">
                            <twig:Clipboard:Default>
                                <twig:ux:icon name="flowbite:clipboard-outline" class="w-4 h-4" aria-hidden="true" />
                                <span class="sr-only">Copy role ARN</span>
                            </twig:Clipboard:Default>
                            <twig:Clipboard:Success>
                                <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4 text-fg-brand" aria-hidden="true" />
                                <span class="sr-only">Copied!</span>
                            </twig:Clipboard:Success>
                        </button>
                    </twig:Clipboard:Trigger>
                </twig:Tooltip:Trigger>
                <twig:Tooltip:Content>
                    <twig:Clipboard:Default>Copy to clipboard</twig:Clipboard:Default>
                    <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                </twig:Tooltip:Content>
            </twig:Tooltip>
        </twig:Clipboard>
        <div class="flex items-center space-x-4">
            <twig:Button variant="secondary">Cancel</twig:Button>
            <twig:Button>Next step</twig:Button>
        </div>
    </div>
</div>
```

### Copy Contact Details

Use `contentType="textContent"` to copy the text content of an element, such as the contact details inside of an `address` card.

```twig {"preview":true}
<div class="flex justify-center items-center h-full">
    <div class="w-full max-w-md bg-neutral-primary-soft border border-default shadow-xs rounded-base p-4 sm:p-6">
        <h2 class="text-lg font-semibold text-heading mb-4">Contact details</h2>
        <address class="relative bg-neutral-secondary-medium p-4 rounded-base border border-default-medium font-italic grid grid-cols-2">
            <twig:Clipboard id="contact-details" contentType="textContent" class="contents">
                <div class="space-y-2 text-body leading-loose hidden sm:block">
                    Name <br />
                    Email <br />
                    Phone Number
                </div>
                <twig:Clipboard:Target>
                    <div {{ html_attr(clipboard_target_attrs) }} class="space-y-2 text-heading font-medium leading-loose">
                        Bonnie Green <br />
                        name@flowbite.com <br />
                        + 12 345 67890
                    </div>
                </twig:Clipboard:Target>
                <twig:Tooltip id="contact-details">
                    <twig:Tooltip:Trigger>
                        <twig:Clipboard:Trigger>
                            <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="absolute end-2 top-2 text-body hover:bg-neutral-quaternary hover:text-heading rounded-base p-2 inline-flex items-center justify-center">
                                <twig:Clipboard:Default>
                                    <twig:ux:icon name="flowbite:clipboard-outline" class="w-4 h-4" aria-hidden="true" />
                                    <span class="sr-only">Copy contact details</span>
                                </twig:Clipboard:Default>
                                <twig:Clipboard:Success>
                                    <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4 text-fg-brand" aria-hidden="true" />
                                    <span class="sr-only">Copied!</span>
                                </twig:Clipboard:Success>
                            </button>
                        </twig:Clipboard:Trigger>
                    </twig:Tooltip:Trigger>
                    <twig:Tooltip:Content>
                        <twig:Clipboard:Default>Copy to clipboard</twig:Clipboard:Default>
                        <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                    </twig:Tooltip:Content>
                </twig:Tooltip>
            </twig:Clipboard>
        </address>
    </div>
</div>
```

### Copy Button With Modal

Use this example to show an input field where you can copy the URL of the current page inside a modal.

```twig {"preview":true}
<div class="bg-neutral-primary flex justify-center items-center h-full" style="min-height: 580px">
    <twig:Modal id="course-modal">
        <twig:Modal:Trigger>
            <twig:Button variant="secondary" {{ ...modal_trigger_attrs }}>
                <twig:ux:icon name="flowbite:share-nodes-outline" class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true" />
                Share course
            </twig:Button>
        </twig:Modal:Trigger>
        <twig:Modal:Content class="w-full max-w-lg">
            <twig:Modal:Header>
                <twig:Modal:Title>Share course</twig:Modal:Title>
            </twig:Modal:Header>
            <twig:Modal:Body>
                <twig:Label for="course-url" class="mb-2.5">Share the course link below with your friends:</twig:Label>
                <twig:Clipboard id="course-url" class="relative mb-4">
                    <twig:Clipboard:Target>
                        <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="https://flowbite.com/docs/components/alerts/" disabled readonly />
                    </twig:Clipboard:Target>
                    <twig:Tooltip id="course-url">
                        <twig:Tooltip:Trigger>
                            <twig:Clipboard:Trigger>
                                <button type="button" {{ html_attr(tooltip_trigger_attrs) }} {{ html_attr(clipboard_trigger_attrs) }} class="absolute end-1.5 top-1/2 -translate-y-1/2 text-body bg-neutral-secondary-medium hover:bg-neutral-quaternary hover:text-heading rounded p-2 inline-flex items-center justify-center">
                                    <twig:Clipboard:Default>
                                        <twig:ux:icon name="flowbite:clipboard-outline" class="w-4 h-4" aria-hidden="true" />
                                        <span class="sr-only">Copy course link</span>
                                    </twig:Clipboard:Default>
                                    <twig:Clipboard:Success>
                                        <twig:ux:icon name="flowbite:clipboard-check-outline" class="w-4 h-4 text-fg-brand" aria-hidden="true" />
                                        <span class="sr-only">Copied!</span>
                                    </twig:Clipboard:Success>
                                </button>
                            </twig:Clipboard:Trigger>
                        </twig:Tooltip:Trigger>
                        <twig:Tooltip:Content>
                            <twig:Clipboard:Default>Copy to clipboard</twig:Clipboard:Default>
                            <twig:Clipboard:Success>Copied!</twig:Clipboard:Success>
                        </twig:Tooltip:Content>
                    </twig:Tooltip>
                </twig:Clipboard>
                <twig:Modal:Close>
                    <twig:Button variant="secondary" {{ ...modal_close_attrs }}>Close</twig:Button>
                </twig:Modal:Close>
            </twig:Modal:Body>
        </twig:Modal:Content>
    </twig:Modal>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col items-center gap-8">
    <twig:Clipboard id="npm-install-ar" dir="rtl" class="grid grid-cols-8 gap-2 w-full max-w-[23rem]">
        <label for="npm-install-ar" class="sr-only">أمر التثبيت</label>
        <twig:Clipboard:Target>
            <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="npm install flowbite" disabled readonly />
        </twig:Clipboard:Target>
        <twig:Clipboard:Trigger>
            <button type="button" {{ html_attr(clipboard_trigger_attrs) }} class="col-span-2 text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm py-2.5 focus:outline-none sm:w-auto">
                <twig:Clipboard:Default>نسخ</twig:Clipboard:Default>
                <twig:Clipboard:Success>
                    <span class="inline-flex items-center">
                        <twig:ux:icon name="flowbite:check-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        تم النسخ!
                    </span>
                </twig:Clipboard:Success>
            </button>
        </twig:Clipboard:Trigger>
    </twig:Clipboard>
    <twig:Clipboard id="npm-install-he" dir="rtl" class="grid grid-cols-8 gap-2 w-full max-w-[23rem]">
        <label for="npm-install-he" class="sr-only">פקודת ההתקנה</label>
        <twig:Clipboard:Target>
            <twig:Input {{ ...clipboard_target_attrs }} type="text" class="col-span-6 text-body px-3 py-2.5" value="npm install flowbite" disabled readonly />
        </twig:Clipboard:Target>
        <twig:Clipboard:Trigger>
            <button type="button" {{ html_attr(clipboard_trigger_attrs) }} class="col-span-2 text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm py-2.5 focus:outline-none sm:w-auto">
                <twig:Clipboard:Default>העתקה</twig:Clipboard:Default>
                <twig:Clipboard:Success>
                    <span class="inline-flex items-center">
                        <twig:ux:icon name="flowbite:check-outline" class="w-3 h-3 me-1" aria-hidden="true" />
                        הועתק!
                    </span>
                </twig:Clipboard:Success>
            </button>
        </twig:Clipboard:Trigger>
    </twig:Clipboard>
</div>
```

## API Reference

::: api-reference
