# Fieldset

Fieldset is a container for grouping related form elements. It includes a legend as a title and labels as descriptions.

```twig {"preview":true}
<twig:Fieldset>
    <twig:Fieldset:Legend>Page title</twig:Fieldset:Legend>
    <input type="text" class="input" placeholder="My awesome page" aria-label="Page title" />
    <p class="label">You can edit page title later on from settings</p>
</twig:Fieldset>
```

## Installation

::: installation

## Usage

```twig
<twig:Fieldset>
    <twig:Fieldset:Legend>Page title</twig:Fieldset:Legend>
    <input type="text" class="input" name="title" />
    <p class="label">You can edit page title later on from settings</p>
</twig:Fieldset>
```

## Examples

### With Background And Border

```twig {"preview":true}
<twig:Fieldset class="w-xs rounded-box border border-base-300 bg-base-200 p-4">
    <twig:Fieldset:Legend>Page title</twig:Fieldset:Legend>
    <input type="text" class="input" placeholder="My awesome page" aria-label="Page title" />
    <p class="label">You can edit page title later on from settings</p>
</twig:Fieldset>
```

### With Multiple Inputs

Give each field an `id`, and point its label to it with the `for` attribute. The `id` must be unique on the page.

```twig {"preview":true}
<twig:Fieldset class="w-xs rounded-box border border-base-300 bg-base-200 p-4">
    <twig:Fieldset:Legend>Page details</twig:Fieldset:Legend>

    <label class="label" for="page-title">Title</label>
    <input type="text" id="page-title" class="input" placeholder="My awesome page" />

    <label class="label" for="page-slug">Slug</label>
    <input type="text" id="page-slug" class="input" placeholder="my-awesome-page" />

    <label class="label" for="page-author">Author</label>
    <input type="text" id="page-author" class="input" placeholder="Name" />
</twig:Fieldset>
```

### With Multiple Join Items

```twig {"preview":true}
<twig:Fieldset class="w-xs rounded-box border border-base-300 bg-base-200 p-4">
    <twig:Fieldset:Legend>Settings</twig:Fieldset:Legend>
    <div class="join">
        <input type="text" class="input join-item" placeholder="Product name" aria-label="Product name" />
        <twig:Button class="join-item">save</twig:Button>
    </div>
</twig:Fieldset>
```

### Login Form

Give each field an `id`, and point its label to it with the `for` attribute. The `id` must be unique on the page.

```twig {"preview":true}
<twig:Fieldset class="w-xs rounded-box border border-base-300 bg-base-200 p-4">
    <twig:Fieldset:Legend>Login</twig:Fieldset:Legend>

    <label class="label" for="login-email">Email</label>
    <input type="email" id="login-email" class="input" placeholder="Email" />

    <label class="label" for="login-password">Password</label>
    <input type="password" id="login-password" class="input" placeholder="Password" />

    <twig:Button color="neutral" class="mt-4">Login</twig:Button>
</twig:Fieldset>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Fieldset class="w-xs rounded-box border border-base-300 bg-base-200 p-4" dir="rtl">
        <twig:Fieldset:Legend>تسجيل الدخول</twig:Fieldset:Legend>

        <label class="label" for="login-email-ar">البريد الإلكتروني</label>
        <input type="email" id="login-email-ar" class="input" placeholder="البريد الإلكتروني" />

        <label class="label" for="login-password-ar">كلمة المرور</label>
        <input type="password" id="login-password-ar" class="input" placeholder="كلمة المرور" />

        <twig:Button color="neutral" class="mt-4">تسجيل الدخول</twig:Button>
    </twig:Fieldset>
    <twig:Fieldset class="w-xs rounded-box border border-base-300 bg-base-200 p-4" dir="rtl">
        <twig:Fieldset:Legend>התחברות</twig:Fieldset:Legend>

        <label class="label" for="login-email-he">אימייל</label>
        <input type="email" id="login-email-he" class="input" placeholder="אימייל" />

        <label class="label" for="login-password-he">סיסמה</label>
        <input type="password" id="login-password-he" class="input" placeholder="סיסמה" />

        <twig:Button color="neutral" class="mt-4">התחברות</twig:Button>
    </twig:Fieldset>
</div>
```

## API Reference

::: api-reference
