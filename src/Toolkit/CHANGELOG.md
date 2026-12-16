# CHANGELOG

## 2.36.5

- Refuse to install a recipe when a symbolic link would lead one of its files out of the destination directory, before writing any file (security fix).
- Refuse to install files of a recipe in a `.git` directory.

## 2.36.4

- Reject glob characters in the sources of the `copy-files` of a recipe manifest.
- Validate the version constraints and the Importmap package names of recipe dependencies, and shell-quote the suggested install commands.

## 2.36.1

- Harden recipe installer against path traversal (security fix).

## 2.35

- [Flowbite] Add Flowbite v4 kit
- [Shadcn] Add `toggle` recipe
- [Shadcn] Use `html_attr_type` filter from `twig/html-extra:^3.24` for composable trigger attributes
- [Shadcn] Rename `trigger_attrs` to `alert_dialog_trigger_attrs` in `AlertDialog:Trigger`
- [Shadcn] Rename `trigger_attrs` to `dialog_trigger_attrs` in `Dialog:Trigger`
- [Shadcn] Rename `close_attrs` to `dialog_close_attrs` in `Dialog:Close`
- [Shadcn] Rename `trigger_attrs` to `tooltip_trigger_attrs` in `Tooltip:Trigger`
- Allow Symfony UX 3.x packages

## 2.33.0

- [Shadcn] Add `accordion` recipe
- [Shadcn] Add `tabs` recipe
- [Shadcn] Add `tooltip` recipe
- [Shadcn] Rework templates of `alert` recipe
- [Shadcn] Rework templates of `avatar` recipe
- [Shadcn] Rework templates of `badge` recipe
- [Shadcn] Rework templates of `button` recipe
- [Shadcn] Rework templates of `card` recipe
- [Shadcn] Rework templates of `input-group` recipe
- [Shadcn] Rework templates of `table` recipe
- [Shadcn] Rework templates of `textarea` recipe
- [Shadcn] Add `Avatar:Badge` component
- [Shadcn] Add `Avatar:Fallback` component
- [Shadcn] Add `Avatar:Group` component
- [Shadcn] Add `Avatar:GroupCount` component
- [Shadcn] Add `Alert:Action` component
- [Shadcn] Remove `Avatar:Text` component

## 2.29.0

- Add Symfony 8 support

## 2.25

- Package added
