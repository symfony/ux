# Accordion

Accordion is used for showing and hiding content but only one item can stay open at a time.

```twig {"preview":true}
<twig:Accordion name="accordion-1" class="w-96">
    <twig:Accordion:Item open class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">How do I create an account?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">I forgot my password. What should I do?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click on "Forgot Password" on the login page and follow the instructions sent to your email.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">How do I update my profile information?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Go to "My Account" settings and select "Edit Profile" to make changes.</twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

## Installation

::: installation

## Usage

The items of an accordion are `<details>` elements that share the `name` of the accordion, so the browser keeps one of them open at a time. If you have more than one accordion on a page, give each one its own `name`. The `open` attribute opens an item.

```twig
<twig:Accordion name="faq" icon="default | arrow | plus">
    <twig:Accordion:Item open>
        <twig:Accordion:Title>How do I create an account?</twig:Accordion:Title>
        <twig:Accordion:Content>Click the "Sign Up" button and follow the registration process.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item>
        <twig:Accordion:Title>I forgot my password. What should I do?</twig:Accordion:Title>
        <twig:Accordion:Content>Click on "Forgot Password" on the login page.</twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

## Examples

### Using Details

daisyUI builds an accordion with radio inputs or with `<details>` elements. The component uses `<details>`: the browser search finds the text of a closed item, and a click on the title of the open item closes it.

```twig {"preview":true}
<twig:Accordion name="accordion-2" class="w-96">
    <twig:Accordion:Item open class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">How do I create an account?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">I forgot my password. What should I do?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click on "Forgot Password" on the login page and follow the instructions sent to your email.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">How do I update my profile information?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Go to "My Account" settings and select "Edit Profile" to make changes.</twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### With Arrow Icon

```twig {"preview":true}
<twig:Accordion name="accordion-3" icon="arrow" class="w-96">
    <twig:Accordion:Item open class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">How do I create an account?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">I forgot my password. What should I do?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click on "Forgot Password" on the login page and follow the instructions sent to your email.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">How do I update my profile information?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Go to "My Account" settings and select "Edit Profile" to make changes.</twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### With Plus Minus Icon

```twig {"preview":true}
<twig:Accordion name="accordion-4" icon="plus" class="w-96">
    <twig:Accordion:Item open class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">How do I create an account?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">I forgot my password. What should I do?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click on "Forgot Password" on the login page and follow the instructions sent to your email.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="border border-base-300 bg-base-100">
        <twig:Accordion:Title class="font-semibold">How do I update my profile information?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Go to "My Account" settings and select "Edit Profile" to make changes.</twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### Using Accordion And Join Together

Put the accordion in a `join` to join the items together and handle border radius automatically.

```twig {"preview":true}
<twig:Accordion name="accordion-5" icon="arrow" class="join join-vertical w-96 bg-base-100">
    <twig:Accordion:Item open class="join-item border border-base-300">
        <twig:Accordion:Title class="font-semibold">How do I create an account?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="join-item border border-base-300">
        <twig:Accordion:Title class="font-semibold">I forgot my password. What should I do?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Click on "Forgot Password" on the login page and follow the instructions sent to your email.</twig:Accordion:Content>
    </twig:Accordion:Item>
    <twig:Accordion:Item class="join-item border border-base-300">
        <twig:Accordion:Title class="font-semibold">How do I update my profile information?</twig:Accordion:Title>
        <twig:Accordion:Content class="text-sm">Go to "My Account" settings and select "Edit Profile" to make changes.</twig:Accordion:Content>
    </twig:Accordion:Item>
</twig:Accordion>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Accordion name="accordion-ar" icon="arrow" class="w-96" dir="rtl">
        <twig:Accordion:Item open class="border border-base-300 bg-base-100">
            <twig:Accordion:Title class="font-semibold">كيف أنشئ حسابًا؟</twig:Accordion:Title>
            <twig:Accordion:Content class="text-sm">انقر على زر «التسجيل» في الزاوية العلوية وتابع خطوات التسجيل.</twig:Accordion:Content>
        </twig:Accordion:Item>
        <twig:Accordion:Item class="border border-base-300 bg-base-100">
            <twig:Accordion:Title class="font-semibold">نسيت كلمة المرور. ماذا أفعل؟</twig:Accordion:Title>
            <twig:Accordion:Content class="text-sm">انقر على «نسيت كلمة المرور» في صفحة الدخول واتبع التعليمات المرسلة إلى بريدك.</twig:Accordion:Content>
        </twig:Accordion:Item>
    </twig:Accordion>
    <twig:Accordion name="accordion-he" icon="arrow" class="w-96" dir="rtl">
        <twig:Accordion:Item open class="border border-base-300 bg-base-100">
            <twig:Accordion:Title class="font-semibold">איך יוצרים חשבון?</twig:Accordion:Title>
            <twig:Accordion:Content class="text-sm">לחצו על הכפתור «הרשמה» בפינה העליונה ופעלו לפי שלבי ההרשמה.</twig:Accordion:Content>
        </twig:Accordion:Item>
        <twig:Accordion:Item class="border border-base-300 bg-base-100">
            <twig:Accordion:Title class="font-semibold">שכחתי את הסיסמה. מה עושים?</twig:Accordion:Title>
            <twig:Accordion:Content class="text-sm">לחצו על «שכחתי סיסמה» בדף הכניסה ופעלו לפי ההוראות שנשלחו לדוא״ל שלכם.</twig:Accordion:Content>
        </twig:Accordion:Item>
    </twig:Accordion>
</div>
```

## API Reference

::: api-reference
