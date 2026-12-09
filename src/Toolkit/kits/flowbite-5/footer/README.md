# Footer

Use the footer section at the bottom of every page to show valuable information to your users, such as sitemap links, a copyright notice, and a logo.

```twig {"preview":true}
<twig:Footer class="rounded-base shadow-xs border border-default m-4">
    <div class="w-full mx-auto max-w-screen-xl p-4 md:flex md:items-center md:justify-between">
        <twig:Footer:Copyright>© 2026 <a href="https://flowbite.com/" class="hover:underline">Flowbite™</a>. All Rights Reserved.</twig:Footer:Copyright>
        <twig:Footer:Links class="mt-3 sm:mt-0">
            <twig:Footer:Link href="#">About</twig:Footer:Link>
            <twig:Footer:Link href="#">Privacy Policy</twig:Footer:Link>
            <twig:Footer:Link href="#">Licensing</twig:Footer:Link>
            <twig:Footer:Link href="#" class="me-0 md:me-0">Contact</twig:Footer:Link>
        </twig:Footer:Links>
    </div>
</twig:Footer>
```

## Installation

::: installation

## Usage

```twig
<twig:Footer>
    <twig:Footer:Copyright>© 2026 Flowbite. All Rights Reserved.</twig:Footer:Copyright>
    <twig:Footer:Links>
        <twig:Footer:Link href="/about">About</twig:Footer:Link>
        <twig:Footer:Link href="/contact">Contact</twig:Footer:Link>
    </twig:Footer:Links>
    <twig:Footer:Heading>Legal</twig:Footer:Heading>
</twig:Footer>
```

## Examples

### Footer With Logo

Use this component to show your brand's logo, a few website links and the copyright notice on a second row.

```twig {"preview":true}
<twig:Footer class="rounded-base shadow-xs border border-default m-4">
    <div class="w-full max-w-screen-xl mx-auto p-4 md:py-8">
        <div class="sm:flex sm:items-center sm:justify-between">
            <a href="https://flowbite.com/" class="flex items-center mb-4 sm:mb-0 space-x-3">
                <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
                <span class="text-heading self-center text-2xl font-semibold whitespace-nowrap">Flowbite</span>
            </a>
            <twig:Footer:Links class="mb-6 sm:mb-0">
                <twig:Footer:Link href="#">About</twig:Footer:Link>
                <twig:Footer:Link href="#">Privacy Policy</twig:Footer:Link>
                <twig:Footer:Link href="#">Licensing</twig:Footer:Link>
                <twig:Footer:Link href="#" class="me-0 md:me-0">Contact</twig:Footer:Link>
            </twig:Footer:Links>
        </div>
        <hr class="my-6 border-default sm:mx-auto lg:my-8" />
        <twig:Footer:Copyright class="block">© 2026 <a href="https://flowbite.com/" class="hover:underline">Flowbite™</a>. All Rights Reserved.</twig:Footer:Copyright>
    </div>
</twig:Footer>
```

### Social Media Icons

This footer component can be used to show your brand's logo, multiple rows of website links, a copyright notice and social media profile icons including Twitter, Facebook, Instagram, and more.

```twig {"preview":true}
<twig:Footer>
    <div class="mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">
        <div class="md:flex md:justify-between">
            <div class="mb-6 md:mb-0">
                <a href="https://flowbite.com/" class="flex items-center">
                    <img src="https://flowbite.com/docs/images/logo.svg" class="h-7 me-3" alt="FlowBite Logo" />
                    <span class="text-heading self-center text-2xl font-semibold whitespace-nowrap">Flowbite</span>
                </a>
            </div>
            <div class="grid grid-cols-2 gap-8 sm:gap-6 sm:grid-cols-3">
                <div>
                    <twig:Footer:Heading>Resources</twig:Footer:Heading>
                    <ul class="text-body font-medium">
                        <li class="mb-4">
                            <a href="https://flowbite.com/" class="hover:underline">Flowbite</a>
                        </li>
                        <li>
                            <a href="https://tailwindcss.com/" class="hover:underline">Tailwind CSS</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <twig:Footer:Heading>Follow us</twig:Footer:Heading>
                    <ul class="text-body font-medium">
                        <li class="mb-4">
                            <a href="https://github.com/themesberg/flowbite" class="hover:underline">Github</a>
                        </li>
                        <li>
                            <a href="https://discord.gg/4eeurUVvTy" class="hover:underline">Discord</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <twig:Footer:Heading>Legal</twig:Footer:Heading>
                    <ul class="text-body font-medium">
                        <li class="mb-4">
                            <a href="#" class="hover:underline">Privacy Policy</a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline">Terms &amp; Conditions</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <hr class="my-6 border-default sm:mx-auto lg:my-8" />
        <div class="sm:flex sm:items-center sm:justify-between">
            <twig:Footer:Copyright>© 2026 <a href="https://flowbite.com/" class="hover:underline">Flowbite™</a>. All Rights Reserved.</twig:Footer:Copyright>
            <div class="flex mt-4 sm:justify-center sm:mt-0">
                <a href="#" class="text-body hover:text-heading">
                    <twig:ux:icon name="flowbite:facebook-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">Facebook page</span>
                </a>
                <a href="#" class="text-body hover:text-heading ms-5">
                    <twig:ux:icon name="flowbite:discord-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">Discord community</span>
                </a>
                <a href="#" class="text-body hover:text-heading ms-5">
                    <twig:ux:icon name="flowbite:x-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">Twitter page</span>
                </a>
                <a href="#" class="text-body hover:text-heading ms-5">
                    <twig:ux:icon name="flowbite:github-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">GitHub account</span>
                </a>
                <a href="#" class="text-body hover:text-heading ms-5">
                    <twig:ux:icon name="flowbite:dribbble-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">Dribbble account</span>
                </a>
            </div>
        </div>
    </div>
</twig:Footer>
```

### Sitemap Links

If you have a website with many pages you can use this footer component to show a sitemap spanning the entire width of a row followed below by a copyright notice and social media icons.

```twig {"preview":true}
<twig:Footer class="bg-neutral-primary">
    <div class="mx-auto w-full max-w-screen-xl">
        <div class="grid grid-cols-2 gap-8 px-4 py-6 lg:py-8 md:grid-cols-4">
            <div>
                <twig:Footer:Heading>Company</twig:Footer:Heading>
                <ul class="text-body font-medium">
                    <li class="mb-4">
                        <a href="#" class="hover:underline">About</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Careers</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Brand Center</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Blog</a>
                    </li>
                </ul>
            </div>
            <div>
                <twig:Footer:Heading>Help center</twig:Footer:Heading>
                <ul class="text-body font-medium">
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Discord Server</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Twitter</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Facebook</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Contact Us</a>
                    </li>
                </ul>
            </div>
            <div>
                <twig:Footer:Heading>Legal</twig:Footer:Heading>
                <ul class="text-body font-medium">
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Privacy Policy</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Licensing</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Terms &amp; Conditions</a>
                    </li>
                </ul>
            </div>
            <div>
                <twig:Footer:Heading>Download</twig:Footer:Heading>
                <ul class="text-body font-medium">
                    <li class="mb-4">
                        <a href="#" class="hover:underline">iOS</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Android</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">Windows</a>
                    </li>
                    <li class="mb-4">
                        <a href="#" class="hover:underline">MacOS</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="px-4 py-6 bg-neutral-secondary-soft md:flex md:items-center md:justify-between">
            <twig:Footer:Copyright>© 2026 <a href="https://flowbite.com/">Flowbite™</a>. All Rights Reserved.</twig:Footer:Copyright>
            <div class="flex mt-4 sm:justify-center md:mt-0 space-x-2">
                <a href="#" class="text-body hover:text-heading">
                    <twig:ux:icon name="flowbite:facebook-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">Facebook page</span>
                </a>
                <a href="#" class="text-body hover:text-heading ms-5">
                    <twig:ux:icon name="flowbite:discord-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">Discord community</span>
                </a>
                <a href="#" class="text-body hover:text-heading ms-5">
                    <twig:ux:icon name="flowbite:x-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">Twitter page</span>
                </a>
                <a href="#" class="text-body hover:text-heading ms-5">
                    <twig:ux:icon name="flowbite:github-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">GitHub account</span>
                </a>
                <a href="#" class="text-body hover:text-heading ms-5">
                    <twig:ux:icon name="flowbite:dribbble-solid" class="w-5 h-5" aria-hidden="true" />
                    <span class="sr-only">Dribbble account</span>
                </a>
            </div>
        </div>
    </div>
</twig:Footer>
```

### Sticky Footer

Use this example to set create a sticky footer by using a fixed position to the bottom of the document page as the user scrolls up or down the main content area.

```twig {"preview":true}
<div style="min-height: 480px">
    <twig:Footer class="fixed bottom-0 left-0 z-20 w-full p-4 border-t border-default shadow-sm md:flex md:items-center md:justify-between md:p-6">
        <twig:Footer:Copyright>© 2026 <a href="https://flowbite.com/" class="hover:underline">Flowbite™</a>. All Rights Reserved.</twig:Footer:Copyright>
        <twig:Footer:Links class="mt-3 sm:mt-0">
            <twig:Footer:Link href="#">About</twig:Footer:Link>
            <twig:Footer:Link href="#">Privacy Policy</twig:Footer:Link>
            <twig:Footer:Link href="#">Licensing</twig:Footer:Link>
            <twig:Footer:Link href="#" class="me-0 md:me-0">Contact</twig:Footer:Link>
        </twig:Footer:Links>
    </twig:Footer>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Footer dir="rtl" class="rounded-base shadow-xs border border-default">
        <div class="w-full mx-auto max-w-screen-xl p-4 md:flex md:items-center md:justify-between">
            <twig:Footer:Copyright>© 2026 <a href="https://flowbite.com/" class="hover:underline">فلوبايت™</a>. جميع الحقوق محفوظة.</twig:Footer:Copyright>
            <twig:Footer:Links class="mt-3 sm:mt-0">
                <twig:Footer:Link href="#">من نحن</twig:Footer:Link>
                <twig:Footer:Link href="#">سياسة الخصوصية</twig:Footer:Link>
                <twig:Footer:Link href="#">الترخيص</twig:Footer:Link>
                <twig:Footer:Link href="#" class="me-0 md:me-0">اتصل بنا</twig:Footer:Link>
            </twig:Footer:Links>
        </div>
    </twig:Footer>
    <twig:Footer dir="rtl" class="rounded-base shadow-xs border border-default">
        <div class="w-full mx-auto max-w-screen-xl p-4 md:flex md:items-center md:justify-between">
            <twig:Footer:Copyright>© 2026 <a href="https://flowbite.com/" class="hover:underline">פלואובייט™</a>. כל הזכויות שמורות.</twig:Footer:Copyright>
            <twig:Footer:Links class="mt-3 sm:mt-0">
                <twig:Footer:Link href="#">אודות</twig:Footer:Link>
                <twig:Footer:Link href="#">מדיניות פרטיות</twig:Footer:Link>
                <twig:Footer:Link href="#">רישוי</twig:Footer:Link>
                <twig:Footer:Link href="#" class="me-0 md:me-0">צור קשר</twig:Footer:Link>
            </twig:Footer:Links>
        </div>
    </twig:Footer>
</div>
```

## API Reference

::: api-reference
