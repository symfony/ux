# File Input

The file input component can be used to let the user upload one or more files from their device storage, in multiple sizes and styles.

```twig {"preview":true}
<div class="w-full">
    <twig:Label for="file_input" class="mb-2.5">Upload file</twig:Label>
    <twig:FileInput id="file_input" />
</div>
```

## Installation

::: installation

## Usage

```twig
<twig:Label for="file_input">Upload file</twig:Label>
<twig:FileInput id="file_input" size="default | lg" multiple />
```

## Examples

### Helper Text

Add a descriptive helper text to inform users the allowed extensions and sizes of the files.

```twig {"preview":true}
<div class="w-full">
    <twig:Label for="file_input_help_example" class="mb-2.5">Upload file</twig:Label>
    <twig:FileInput id="file_input_help_example" aria-describedby="file_input_help" />
    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help">SVG, PNG, JPG or GIF (MAX. 800x400px).</p>
</div>
```

### Multiple Files

Apply the `multiple` attribute to the file input component to allow more files to be uploaded.

```twig {"preview":true}
<div class="w-full">
    <twig:Label for="multiple_files" class="mb-2.5">Upload multiple files</twig:Label>
    <twig:FileInput id="multiple_files" multiple />
</div>
```

### Sizes

Use the `size` prop to choose between the default and the large file input sizes.

```twig {"preview":true}
<div class="w-full space-y-6">
    <div>
        <twig:Label for="small_size" class="mb-2.5">Base file input</twig:Label>
        <twig:FileInput id="small_size" />
    </div>
    <div>
        <twig:Label for="large_size" class="mb-2.5">Large file input</twig:Label>
        <twig:FileInput id="large_size" size="lg" />
    </div>
</div>
```

### Dropzone

The dropzone file input component can be used to upload one or more files by clicking anywhere in the area.

```twig {"preview":true}
<div class="flex items-center justify-center w-full">
    <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base cursor-pointer hover:bg-neutral-tertiary-medium">
        <div class="flex flex-col items-center justify-center text-body pt-5 pb-6">
            <twig:ux:icon name="flowbite:cloud-arrow-up-outline" class="w-8 h-8 mb-4" aria-hidden="true" />
            <p class="mb-2 text-sm"><span class="font-semibold">Click to upload</span> or drag and drop</p>
            <p class="text-xs">SVG, PNG, JPG or GIF (MAX. 800x400px)</p>
        </div>
        <input id="dropzone-file" type="file" class="hidden" />
    </label>
</div>
```

### Dropzone With Button

Use this dropzone component to upload files with a button element.

```twig {"preview":true}
<div class="flex items-center justify-center w-full">
    <div class="flex flex-col items-center justify-center w-full h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base">
        <div class="flex flex-col items-center justify-center text-body pt-5 pb-6">
            <twig:ux:icon name="flowbite:upload-outline" class="w-8 h-8 mb-4" aria-hidden="true" />
            <p class="mb-2 text-sm">Click the button below to upload</p>
            <p class="text-xs mb-4">Max. File Size: <span class="font-semibold">30MB</span></p>
            <twig:Button as="label" for="dropzone-file-2" size="sm" class="cursor-pointer focus-within:ring-4 focus-within:ring-brand-medium">
                <twig:ux:icon name="flowbite:search-outline" class="w-4 h-4 me-1.5" aria-hidden="true" />
                Browse file
                <input id="dropzone-file-2" type="file" class="sr-only" />
            </twig:Button>
        </div>
    </div>
</div>
```

### RTL

To enable RTL support, set the `dir="rtl"` attribute on the root element.

```twig {"preview":true}
<div class="flex w-full flex-col gap-8">
    <div dir="rtl">
        <twig:Label for="file_input_ar" class="mb-2.5">رفع ملف</twig:Label>
        <twig:FileInput id="file_input_ar" aria-describedby="file_input_ar_help" />
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_ar_help">SVG أو PNG أو JPG أو GIF (الحد الأقصى 800x400 بكسل).</p>
    </div>
    <div dir="rtl">
        <twig:Label for="file_input_he" class="mb-2.5">העלאת קובץ</twig:Label>
        <twig:FileInput id="file_input_he" aria-describedby="file_input_he_help" />
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_he_help">SVG, PNG, JPG או GIF (מקסימום 800x400 פיקסלים).</p>
    </div>
</div>
```

## API Reference

::: api-reference
