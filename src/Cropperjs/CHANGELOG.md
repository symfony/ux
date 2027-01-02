# CHANGELOG

## 3.10.0

- Crop the rotated and mirrored images, and the ones with an EXIF orientation, as the browser displays them. The maximum size now applies to the rotated image

## 3.9.1

- Bound the offsets of the cropped area to the size of the image (security fix).
- Bound the size of the cropped area to the size of the image (security fix).
  **BC note:** a cropped area larger than the image is reduced to the size of the image. It keeps the pixels of the image it covers, but not the empty space around them.

## 3.5.0

- Add support for Symfony 8.2's standalone `AssetMapperBundle`
- Add support for `intervention/image` 3 and 4, which fixes the deprecations triggered by version 2. Version 2 keeps working and stays the lowest supported version
- Add a configurable image driver through the new `cropperjs.driver` option, accepting `gd` (default), `imagick` or `vips`. A custom driver service can be given through `cropperjs.driver_service`. Both require `intervention/image` 3 or higher
- Add support for Twig 4

## 3.0.0

- Minimum required Symfony version is now 7.4
- Minimum required PHP version is now 8.4
- Always apply rotation in `Crop::getCroppedImage()` and `Crop::getCroppedThumbnail()`

## 2.36.4

- Throw an `\InvalidArgumentException` from `Crop::setOptions()` when the options are not a JSON object or when a numeric option is not a finite number, and report it as a form error in `CropperType`

## 2.34

- Deprecate calling `Crop::getCroppedImage()` and `Crop::getCroppedThumbnail()` without explicitly passing `true` for the $applyRotation parameter. It will always be `true` in 3.0

## 2.30

- Ensure compatibility with PHP 8.5

## 2.29.0

- Add Symfony 8 support

## 2.13.2

- Revert "Change JavaScript package to `type: module`"

## 2.13.0

- Add Symfony 7 support.
- Change JavaScript package to `type: module`

## 2.9.0

- Add support for symfony/asset-mapper

- Minimum required Symfony version is now 5.4

## 2.7.0

- The JavaScript events now bubble up.

- Add `assets/src` to `.gitattributes` to exclude source TypeScript files from
  installing.

- TypeScript types are now included.

## 2.6.0

- [BC BREAK] The `assets/` directory was moved from `Resources/assets/` to `assets/`. Make
  sure the path in your `package.json` file is updated accordingly.

- The directory structure of the bundle was updated to match modern best-practices.

## 2.0

- Support for `stimulus` version 2 was removed and support for `@hotwired/stimulus`
  version 3 was added. See the [@symfony/stimulus-bridge CHANGELOG](https://github.com/symfony/stimulus-bridge/blob/main/CHANGELOG.md#300)
  for more details.
- The individual Cropper.js options in `CropperType` were moved under
  a single `cropper_options` option.
- Support added for Symfony 6

## 1.3

- [DEPENDENCY CHANGE] `cropperjs` is no longer included automatically (#93)
  but `symfony/flex` will automatically add it to your `package.json` file
  when upgrading. Additionally `symfony/flex` 1.13 or higher is now required
  if installed.
