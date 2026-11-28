# Breadcrumbs

Breadcrumbs helps users to navigate through the website.

```twig {"preview":true}
<twig:Breadcrumbs class="text-sm">
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Documents</a></li>
        <li>Add Document</li>
    </ul>
</twig:Breadcrumbs>
```

## Installation

::: installation

## Usage

The breadcrumbs render a `<nav>` element named "Breadcrumb". Set the `aria-label` attribute to translate it.

```twig
<twig:Breadcrumbs aria-label="Breadcrumb">
    <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/documents">Documents</a></li>
        <li><span aria-current="page">Add Document</span></li>
    </ul>
</twig:Breadcrumbs>
```

## Examples

### With Icons

```twig {"preview":true}
<twig:Breadcrumbs class="text-sm">
    <ul>
        <li>
            <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-4 w-4 stroke-current" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                </svg>
                Home
            </a>
        </li>
        <li>
            <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-4 w-4 stroke-current" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                </svg>
                Documents
            </a>
        </li>
        <li>
            <span class="inline-flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-4 w-4 stroke-current" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Add Document
            </span>
        </li>
    </ul>
</twig:Breadcrumbs>
```

### With Max Width

If you set max-width or the list gets larger than the container it will scroll.

```twig {"preview":true}
<twig:Breadcrumbs class="max-w-xs text-sm">
    <ul>
        <li>Long text 1</li>
        <li>Long text 2</li>
        <li>Long text 3</li>
        <li>Long text 4</li>
        <li>Long text 5</li>
    </ul>
</twig:Breadcrumbs>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex flex-col gap-8">
    <twig:Breadcrumbs class="text-sm" aria-label="مسار التنقل" dir="rtl">
        <ul>
            <li><a href="#">الرئيسية</a></li>
            <li><a href="#">المستندات</a></li>
            <li>إضافة مستند</li>
        </ul>
    </twig:Breadcrumbs>
    <twig:Breadcrumbs class="text-sm" aria-label="פירורי לחם" dir="rtl">
        <ul>
            <li><a href="#">דף הבית</a></li>
            <li><a href="#">מסמכים</a></li>
            <li>הוספת מסמך</li>
        </ul>
    </twig:Breadcrumbs>
</div>
```

## API Reference

::: api-reference
