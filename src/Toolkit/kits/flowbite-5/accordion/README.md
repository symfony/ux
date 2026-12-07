# Accordion

Use the accordion component to show hidden information based on the collapse and expand state of the child elements.

```twig {"preview":true}
<twig:Accordion id="accordion-collapse" class="w-full">
    <twig:Accordion:Item value="1" open>
        <twig:Accordion:Trigger>What is Flowbite?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.</p>
            <p>Check out this guide to learn how to <a href="https://flowbite.com/docs/getting-started/introduction/" class="text-fg-brand hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="2">
        <twig:Accordion:Trigger>Is there a Figma file available?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is first conceptualized and designed using the Figma software so everything you see in the library has a design equivalent in our Figma file.</p>
            <p>Check out the <a href="https://flowbite.com/figma/" class="text-fg-brand hover:underline">Figma design system</a> based on the utility classes from Tailwind CSS and components from Flowbite.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="3">
        <twig:Accordion:Trigger>What are the differences between Flowbite and Tailwind UI?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">The main difference is that the core components from Flowbite are open source under the MIT license, whereas Tailwind UI is a paid product. Another difference is that Flowbite relies on smaller and standalone components, whereas Tailwind UI offers sections of pages.</p>
            <p class="mb-2">However, we actually recommend using both Flowbite, Flowbite Pro, and even Tailwind UI as there is no technical reason stopping you from using the best of two worlds.</p>
            <p class="mb-2">Learn more about these technologies:</p>
            <ul class="ps-5 list-disc">
                <li><a href="https://flowbite.com/pro/" class="text-fg-brand hover:underline">Flowbite Pro</a></li>
                <li><a href="https://tailwindui.com/" rel="nofollow" class="text-fg-brand hover:underline">Tailwind UI</a></li>
            </ul>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

## Installation

::: installation

## Usage

```twig
<twig:Accordion id="faq" variant="default | separated | flush">
    <twig:Accordion:Item value="shipping" open>
        <twig:Accordion:Trigger>What are your shipping options?</twig:Accordion:Trigger>
        <twig:Accordion:Content>We ship worldwide within 5 days.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="returns">
        <twig:Accordion:Trigger>What is your return policy?</twig:Accordion:Trigger>
        <twig:Accordion:Content>Returns are accepted within 30 days.</twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

## Examples

### Separated Cards

Use the `separated` variant to show an accordion with space delimitation between the accordion items.

```twig {"preview":true}
<twig:Accordion id="accordion-card" variant="separated" class="w-full">
    <twig:Accordion:Item value="1" open>
        <twig:Accordion:Trigger>What is Flowbite?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.</p>
            <p>Check out this guide to learn how to <a href="https://flowbite.com/docs/getting-started/introduction/" class="text-fg-brand hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="2">
        <twig:Accordion:Trigger>Is there a Figma file available?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is first conceptualized and designed using the Figma software so everything you see in the library has a design equivalent in our Figma file.</p>
            <p>Check out the <a href="https://flowbite.com/figma/" class="text-fg-brand hover:underline">Figma design system</a> based on the utility classes from Tailwind CSS and components from Flowbite.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="3">
        <twig:Accordion:Trigger>What are the differences between Flowbite and Tailwind UI?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">The main difference is that the core components from Flowbite are open source under the MIT license, whereas Tailwind UI is a paid product. Another difference is that Flowbite relies on smaller and standalone components, whereas Tailwind UI offers sections of pages.</p>
            <p class="mb-2">However, we actually recommend using both Flowbite, Flowbite Pro, and even Tailwind UI as there is no technical reason stopping you from using the best of two worlds.</p>
            <p class="mb-2">Learn more about these technologies:</p>
            <ul class="ps-5 list-disc">
                <li><a href="https://flowbite.com/pro/" class="text-fg-brand hover:underline">Flowbite Pro</a></li>
                <li><a href="https://tailwindui.com/" rel="nofollow" class="text-fg-brand hover:underline">Tailwind UI</a></li>
            </ul>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### Always Open

Use the `alwaysOpen` prop to keep previously opened accordion items unchanged.

```twig {"preview":true}
<twig:Accordion id="accordion-open" alwaysOpen class="w-full">
    <twig:Accordion:Item value="1" open>
        <twig:Accordion:Trigger>
            <twig:ux:icon name="flowbite:question-circle-outline" class="w-5 h-5 me-2 shrink-0" aria-hidden="true" />
            What is Flowbite?
        </twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.</p>
            <p>Check out this guide to learn how to <a href="https://flowbite.com/docs/getting-started/introduction/" class="text-fg-brand hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="2">
        <twig:Accordion:Trigger>
            <twig:ux:icon name="flowbite:question-circle-outline" class="w-5 h-5 me-2 shrink-0" aria-hidden="true" />
            Is there a Figma file available?
        </twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is first conceptualized and designed using the Figma software so everything you see in the library has a design equivalent in our Figma file.</p>
            <p>Check out the <a href="https://flowbite.com/figma/" class="text-fg-brand hover:underline">Figma design system</a> based on the utility classes from Tailwind CSS and components from Flowbite.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="3">
        <twig:Accordion:Trigger>
            <twig:ux:icon name="flowbite:question-circle-outline" class="w-5 h-5 me-2 shrink-0" aria-hidden="true" />
            What are the differences between Flowbite and Tailwind UI?
        </twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">The main difference is that the core components from Flowbite are open source under the MIT license, whereas Tailwind UI is a paid product. Another difference is that Flowbite relies on smaller and standalone components, whereas Tailwind UI offers sections of pages.</p>
            <p class="mb-2">However, we actually recommend using both Flowbite, Flowbite Pro, and even Tailwind UI as there is no technical reason stopping you from using the best of two worlds.</p>
            <p class="mb-2">Learn more about these technologies:</p>
            <ul class="ps-5 list-disc">
                <li><a href="https://flowbite.com/pro/" class="text-fg-brand hover:underline">Flowbite Pro</a></li>
                <li><a href="https://tailwindui.com/" rel="nofollow" class="text-fg-brand hover:underline">Tailwind UI</a></li>
            </ul>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### Color Options

Use the `activeClasses` and `inactiveClasses` props to set the classes of the trigger of an open and of a closed item. Here's an example where we apply the blue colors instead of gray.

```twig {"preview":true}
<twig:Accordion id="accordion-color" activeClasses="bg-brand-softer text-fg-brand" inactiveClasses="bg-neutral-primary text-body" class="w-full">
    <twig:Accordion:Item value="1" open>
        <twig:Accordion:Trigger class="hover:text-fg-brand hover:bg-brand-softer">What is Flowbite?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.</p>
            <p>Check out this guide to learn how to <a href="https://flowbite.com/docs/getting-started/introduction/" class="text-fg-brand hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="2">
        <twig:Accordion:Trigger class="hover:text-fg-brand hover:bg-brand-softer">Is there a Figma file available?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is first conceptualized and designed using the Figma software so everything you see in the library has a design equivalent in our Figma file.</p>
            <p>Check out the <a href="https://flowbite.com/figma/" class="text-fg-brand hover:underline">Figma design system</a> based on the utility classes from Tailwind CSS and components from Flowbite.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="3">
        <twig:Accordion:Trigger class="hover:text-fg-brand hover:bg-brand-softer">What are the differences between Flowbite and Tailwind UI?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">The main difference is that the core components from Flowbite are open source under the MIT license, whereas Tailwind UI is a paid product. Another difference is that Flowbite relies on smaller and standalone components, whereas Tailwind UI offers sections of pages.</p>
            <p class="mb-2">However, we actually recommend using both Flowbite, Flowbite Pro, and even Tailwind UI as there is no technical reason stopping you from using the best of two worlds.</p>
            <p class="mb-2">Learn more about these technologies:</p>
            <ul class="ps-5 list-disc">
                <li><a href="https://flowbite.com/pro/" class="text-fg-brand hover:underline">Flowbite Pro</a></li>
                <li><a href="https://tailwindui.com/" rel="nofollow" class="text-fg-brand hover:underline">Tailwind UI</a></li>
            </ul>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### Flush Accordion

Use the `flush` variant to remove the background color and rounded borders from the accordion component.

```twig {"preview":true}
<twig:Accordion id="accordion-flush" variant="flush" class="w-full">
    <twig:Accordion:Item value="1" open>
        <twig:Accordion:Trigger>What is Flowbite?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.</p>
            <p>Check out this guide to learn how to <a href="https://flowbite.com/docs/getting-started/introduction/" class="text-fg-brand hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="2">
        <twig:Accordion:Trigger>Is there a Figma file available?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is first conceptualized and designed using the Figma software so everything you see in the library has a design equivalent in our Figma file.</p>
            <p>Check out the <a href="https://flowbite.com/figma/" class="text-fg-brand hover:underline">Figma design system</a> based on the utility classes from Tailwind CSS and components from Flowbite.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="3">
        <twig:Accordion:Trigger>What are the differences between Flowbite and Tailwind UI?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">The main difference is that the core components from Flowbite are open source under the MIT license, whereas Tailwind UI is a paid product. Another difference is that Flowbite relies on smaller and standalone components, whereas Tailwind UI offers sections of pages.</p>
            <p class="mb-2">However, we actually recommend using both Flowbite, Flowbite Pro, and even Tailwind UI as there is no technical reason stopping you from using the best of two worlds.</p>
            <p class="mb-2">Learn more about these technologies:</p>
            <ul class="ps-5 list-disc">
                <li><a href="https://flowbite.com/pro/" class="text-fg-brand hover:underline">Flowbite Pro</a></li>
                <li><a href="https://tailwindui.com/" rel="nofollow" class="text-fg-brand hover:underline">Tailwind UI</a></li>
            </ul>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### Arrow Style

Use the `icon` block of the trigger to remove the arrow or to set another icon. Only the default arrow rotates 180 degrees when the accordion item is expanded.

```twig {"preview":true}
<twig:Accordion id="accordion-arrow" variant="flush" class="w-full">
    <twig:Accordion:Item value="1" open>
        <twig:Accordion:Trigger>
            Accordion without an arrow
            <twig:block name="icon"></twig:block>
        </twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.</p>
            <p>Check out this guide to learn how to <a href="https://flowbite.com/docs/getting-started/introduction/" class="text-fg-brand hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="2">
        <twig:Accordion:Trigger>
            Accordion with another icon
            <twig:block name="icon">
                <twig:ux:icon name="flowbite:question-circle-outline" class="w-5 h-5 shrink-0" aria-hidden="true" />
            </twig:block>
        </twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is first conceptualized and designed using the Figma software so everything you see in the library has a design equivalent in our Figma file.</p>
            <p>Check out the <a href="https://flowbite.com/figma/" class="text-fg-brand hover:underline">Figma design system</a> based on the utility classes from Tailwind CSS and components from Flowbite.</p>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="3">
        <twig:Accordion:Trigger>
            Accordion without arrow rotation
            <twig:block name="icon">
                <twig:ux:icon name="flowbite:angle-down-outline" class="w-5 h-5 shrink-0" aria-hidden="true" />
            </twig:block>
        </twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">The main difference is that the core components from Flowbite are open source under the MIT license, whereas Tailwind UI is a paid product. Another difference is that Flowbite relies on smaller and standalone components, whereas Tailwind UI offers sections of pages.</p>
            <p class="mb-2">However, we actually recommend using both Flowbite, Flowbite Pro, and even Tailwind UI as there is no technical reason stopping you from using the best of two worlds.</p>
            <p class="mb-2">Learn more about these technologies:</p>
            <ul class="ps-5 list-disc">
                <li><a href="https://flowbite.com/pro/" class="text-fg-brand hover:underline">Flowbite Pro</a></li>
                <li><a href="https://tailwindui.com/" rel="nofollow" class="text-fg-brand hover:underline">Tailwind UI</a></li>
            </ul>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### Nesting Accordions

Accordions can be nested: place an accordion in the content of an item. All of the mentioned options are supported.

```twig {"preview":true}
<twig:Accordion id="accordion-parent" class="w-full">
    <twig:Accordion:Item value="1" open>
        <twig:Accordion:Trigger>What is Flowbite?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.</p>
            <p class="mb-4">Check out this guide to learn how to <a href="https://flowbite.com/docs/getting-started/introduction/" class="text-fg-brand hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p>
            <twig:Accordion id="accordion-nested">
                <twig:Accordion:Item value="1" open>
                    <twig:Accordion:Trigger>What is Flowbite?</twig:Accordion:Trigger>
                    <twig:Accordion:Content>
                        <p class="mb-2">Flowbite is an open-source library of interactive components built on top of Tailwind CSS including buttons, dropdowns, modals, navbars, and more.</p>
                        <p>Check out this guide to learn how to <a href="https://flowbite.com/docs/getting-started/introduction/" class="text-fg-brand hover:underline">get started</a> and start developing websites even faster with components on top of Tailwind CSS.</p>
                    </twig:Accordion:Content>
                </twig:Accordion:Item>
                <twig:Accordion:Item value="2">
                    <twig:Accordion:Trigger>Is there a Figma file available?</twig:Accordion:Trigger>
                    <twig:Accordion:Content>
                        <p class="mb-2">Flowbite is first conceptualized and designed using the Figma software so everything you see in the library has a design equivalent in our Figma file.</p>
                        <p>Check out the <a href="https://flowbite.com/figma/" class="text-fg-brand hover:underline">Figma design system</a> based on the utility classes from Tailwind CSS and components from Flowbite.</p>
                    </twig:Accordion:Content>
                </twig:Accordion:Item>
                <twig:Accordion:Item value="3">
                    <twig:Accordion:Trigger>What are the differences between Flowbite and Tailwind UI?</twig:Accordion:Trigger>
                    <twig:Accordion:Content>
                        <p class="mb-2">The main difference is that the core components from Flowbite are open source under the MIT license, whereas Tailwind UI is a paid product. Another difference is that Flowbite relies on smaller and standalone components, whereas Tailwind UI offers sections of pages.</p>
                        <p class="mb-2">However, we actually recommend using both Flowbite, Flowbite Pro, and even Tailwind UI as there is no technical reason stopping you from using the best of two worlds.</p>
                        <p class="mb-2">Learn more about these technologies:</p>
                        <ul class="ps-5 list-disc">
                            <li><a href="https://flowbite.com/pro/" class="text-fg-brand hover:underline">Flowbite Pro</a></li>
                            <li><a href="https://tailwindui.com/" rel="nofollow" class="text-fg-brand hover:underline">Tailwind UI</a></li>
                        </ul>
                    </twig:Accordion:Content>
                </twig:Accordion:Item>
            </twig:Accordion>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item value="2">
        <twig:Accordion:Trigger>What are the differences between Flowbite and Tailwind UI?</twig:Accordion:Trigger>
        <twig:Accordion:Content>
            <p class="mb-2">The main difference is that the core components from Flowbite are open source under the MIT license, whereas Tailwind UI is a paid product. Another difference is that Flowbite relies on smaller and standalone components, whereas Tailwind UI offers sections of pages.</p>
            <p class="mb-2">However, we actually recommend using both Flowbite, Flowbite Pro, and even Tailwind UI as there is no technical reason stopping you from using the best of two worlds.</p>
            <p class="mb-2">Learn more about these technologies:</p>
            <ul class="ps-5 list-disc">
                <li><a href="https://flowbite.com/pro/" class="text-fg-brand hover:underline">Flowbite Pro</a></li>
                <li><a href="https://tailwindui.com/" rel="nofollow" class="text-fg-brand hover:underline">Tailwind UI</a></li>
            </ul>
        </twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <twig:Accordion id="accordion-ar" dir="rtl">
        <twig:Accordion:Item value="1" open>
            <twig:Accordion:Trigger>كيف أنشئ حسابًا؟</twig:Accordion:Trigger>
            <twig:Accordion:Content>انقر على زر «التسجيل» في الزاوية العلوية وتابع خطوات التسجيل.</twig:Accordion:Content>
        </twig:Accordion:Item>
        <twig:Accordion:Item value="2">
            <twig:Accordion:Trigger>نسيت كلمة المرور. ماذا أفعل؟</twig:Accordion:Trigger>
            <twig:Accordion:Content>انقر على «نسيت كلمة المرور» في صفحة الدخول واتبع التعليمات المرسلة إلى بريدك.</twig:Accordion:Content>
        </twig:Accordion:Item>
    </twig:Accordion>
    <twig:Accordion id="accordion-he" dir="rtl">
        <twig:Accordion:Item value="1" open>
            <twig:Accordion:Trigger>איך יוצרים חשבון?</twig:Accordion:Trigger>
            <twig:Accordion:Content>לחצו על הכפתור «הרשמה» בפינה העליונה ופעלו לפי שלבי ההרשמה.</twig:Accordion:Content>
        </twig:Accordion:Item>
        <twig:Accordion:Item value="2">
            <twig:Accordion:Trigger>שכחתי את הסיסמה. מה עושים?</twig:Accordion:Trigger>
            <twig:Accordion:Content>לחצו על «שכחתי סיסמה» בדף הכניסה ופעלו לפי ההוראות שנשלחו לדוא״ל שלכם.</twig:Accordion:Content>
        </twig:Accordion:Item>
    </twig:Accordion>
</div>
```

## API Reference

::: api-reference
