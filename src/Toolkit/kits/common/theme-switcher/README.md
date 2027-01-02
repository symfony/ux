# Theme Switcher

A Stimulus behavior that lets visitors choose the light theme, the dark theme, or the one of their system, and remembers their choice.

```twig {"preview":true,"collapseClass":true}
{# In your app, this goes in the <head> of the base template #}
<twig:ThemeSwitcher:Script />

<fieldset data-controller="theme-switcher" class="flex gap-1 rounded-lg bg-violet-100 p-1 dark:bg-violet-950">
    <legend class="sr-only">Theme</legend>
    <label class="flex cursor-pointer items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-violet-700 has-checked:bg-white has-checked:text-violet-900 has-checked:shadow-sm has-focus-visible:ring-2 has-focus-visible:ring-violet-500 dark:text-violet-300 dark:has-checked:bg-violet-800 dark:has-checked:text-violet-50">
        <input type="radio" name="theme" value="light" data-theme-switcher-target="input" class="sr-only">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
        Light
    </label>
    <label class="flex cursor-pointer items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-violet-700 has-checked:bg-white has-checked:text-violet-900 has-checked:shadow-sm has-focus-visible:ring-2 has-focus-visible:ring-violet-500 dark:text-violet-300 dark:has-checked:bg-violet-800 dark:has-checked:text-violet-50">
        <input type="radio" name="theme" value="dark" data-theme-switcher-target="input" class="sr-only">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
        Dark
    </label>
    <label class="flex cursor-pointer items-center gap-2 rounded-md px-3 py-1.5 text-sm font-medium text-violet-700 has-checked:bg-white has-checked:text-violet-900 has-checked:shadow-sm has-focus-visible:ring-2 has-focus-visible:ring-violet-500 dark:text-violet-300 dark:has-checked:bg-violet-800 dark:has-checked:text-violet-50">
        <input type="radio" name="theme" value="system" data-theme-switcher-target="input" class="sr-only">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4"><rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
        System
    </label>
</fieldset>
```

## Installation

::: installation

## Usage

Render `ThemeSwitcher:Script` in the `<head>` of your base template. It sets the theme before the browser paints the page, which avoids a flash of the wrong one:

```twig
{# templates/base.html.twig #}
<head>
    <twig:ThemeSwitcher:Script />
</head>
```

Then, on any page, add `data-controller="theme-switcher"` around radio buttons or a `<select>`, marked as `input` targets, with the values `light`, `dark` and `system`:

```twig
<fieldset data-controller="theme-switcher">
    <legend>Theme</legend>
    <label><input type="radio" name="theme" value="light" data-theme-switcher-target="input"> Light</label>
    <label><input type="radio" name="theme" value="dark" data-theme-switcher-target="input"> Dark</label>
    <label><input type="radio" name="theme" value="system" data-theme-switcher-target="input"> System</label>
</fieldset>
```

The choice is saved in the `localStorage` of the browser, and applies to every open tab. Until visitors choose a theme, and when they choose `system`, the page has the theme of their system, and follows it when it changes.

In the dark theme, the `<html>` element has the `dark` class, as the Shadcn and Flowbite kits expect. With Tailwind CSS alone, make the `dark` variant use this class:

```css
@import 'tailwindcss';

@custom-variant dark (&:is(.dark *));
```

The script also sets the `color-scheme` of the page. Scrollbars and form controls follow the theme, and your own CSS can use the [`light-dark()`](https://developer.mozilla.org/en-US/docs/Web/CSS/Reference/Values/color_value/light-dark) function.

> [!TIP]
> If your app has a Content Security Policy, give the script its nonce. For instance, with NelmioSecurityBundle: `<twig:ThemeSwitcher:Script nonce="{{ csp_nonce('script') }}" />`.

## Examples

### Select

A `<select>` takes less room, for instance in a settings page.

```twig {"preview":true,"collapseClass":true}
<twig:ThemeSwitcher:Script />

<div data-controller="theme-switcher" class="flex w-72 items-center justify-between gap-4">
    <label for="theme" class="text-sm font-medium text-violet-900 dark:text-violet-100">Appearance</label>
    <select id="theme" data-theme-switcher-target="input" class="rounded-md border border-violet-200 bg-violet-50 px-3 py-2 text-sm text-violet-900 dark:border-violet-900 dark:bg-violet-950 dark:text-violet-100">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
        <option value="system">System</option>
    </select>
</div>
```

### Toggle Button

Call `theme-switcher#toggle` from a button to switch between the light and the dark theme. Going back to the theme of the system forgets the choice, so the page follows the system again.

```twig {"preview":true,"collapseClass":true}
<twig:ThemeSwitcher:Script />

<button type="button" data-controller="theme-switcher" data-action="theme-switcher#toggle" class="cursor-pointer rounded-md border border-violet-200 p-2 text-violet-700 hover:bg-violet-100 dark:border-violet-900 dark:text-violet-300 dark:hover:bg-violet-950">
    <svg role="img" aria-label="Switch to the dark theme" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5 dark:hidden"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
    <svg role="img" aria-label="Switch to the light theme" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hidden size-5 dark:block"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
</button>
```

### Data Attribute

Set the `attribute` prop when your CSS reads the theme from an attribute of `<html>` instead of a class: `data-bs-theme` for Bootstrap, or `data-theme` for daisyUI. Its value is then `light` or `dark`.

```twig {"preview":true,"collapseClass":true}
<twig:ThemeSwitcher:Script attribute="data-theme" />

<style>
    .theme-card { border: 1px solid #ddd6fe; background-color: #f5f3ff; color: #4c1d95; }
    [data-theme="dark"] .theme-card { border-color: #4c1d95; background-color: #2e1065; color: #ede9fe; }
</style>
<fieldset data-controller="theme-switcher" class="theme-card flex gap-4 rounded-lg p-4 text-sm">
    <legend class="sr-only">Theme</legend>
    <label class="flex items-center gap-1.5"><input type="radio" name="theme" value="light" data-theme-switcher-target="input"> Light</label>
    <label class="flex items-center gap-1.5"><input type="radio" name="theme" value="dark" data-theme-switcher-target="input"> Dark</label>
    <label class="flex items-center gap-1.5"><input type="radio" name="theme" value="system" data-theme-switcher-target="input"> System</label>
</fieldset>
```

## API Reference

::: api-reference
