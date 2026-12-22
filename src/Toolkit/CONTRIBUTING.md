# Contributing

Due to its nature, the Symfony UX Toolkit requires a specific setup to develop and test it properly. Please follow the instructions below to set up your development environment.

## Setting up the development environment

First, ensure you have followed the [Symfony UX's Contribution Guide](https://github.com/symfony/ux/blob/3.x/CONTRIBUTING.md) to set up your fork of the main repository, install dependencies, etc.

Then, install the UX Toolkit dependencies:

```shell
# src/Toolkit
composer install
```

## Previewing kits

The [`apps/toolkit`](../../apps/toolkit/) app renders every `{"preview": true}` example of the kits, in light and dark mode. Follow its [`README.md`](../../apps/toolkit/README.md) to install it, then start it:

```shell
# apps/toolkit
symfony serve
```

The app listens on http://127.0.0.1:9889. The homepage lists the examples. Each example has its own URL, for example http://127.0.0.1:9889/shadcn/badge/with-icon?theme=dark.

### Previewing the documentation pages

The Symfony UX Website renders the documentation pages of the kits. It lives in [its own repository](https://github.com/symfony/ux.symfony.com). To see your changes there, install the website. Then run these commands from its directory:

```shell
# Link local UX packages
php /path/to/ux/link

# Run the local web server
symfony serve -d
```

## Kit structure

A kit is composed of several recipes, each providing Twig components, styles, and JavaScript.

1. Each kit is located in the `src/Toolkit/kits/` directory
2. Each kit has its own directory named after the kit, e.g., `shadcn/` for the Shadcn UI Kit
3. Each kit directory contains:
    - An `INSTALL.md` file with installation instructions (used by the UX Website)
    - A `manifest.json` file containing metadata about the kit: its name, description, license, homepage, etc.
    - A folder for each recipe provided by the kit, e.g., `button/` for the Button recipe
4. Each recipe directory contains:
    - A `manifest.json` file containing metadata about the recipe: its type, name, files to copy, dependencies, etc.
    - A `README.md` file with the recipe documentation: description, examples, and API reference. The Toolkit tests and previews use the `{"preview": true}` examples
    - A `tests/` folder with the screenshots of the examples. For an interactive recipe, it also contains a `<recipe>.spec.ts` file
    - Based on the "files to copy" setting, the kit may contain subdirectories such as:
        - `templates/components/` for Twig components
        - `assets/controllers/` for Stimulus controllers
    - The "files to copy" structure is flexible, but we recommend following the above conventions for consistency across kits and Symfony apps

## Working with kits

Once `apps/toolkit` is running, you can start modifying the kits. `symfony serve` rebuilds the stylesheets of the kits while you edit them. Reload an example to see your changes.

### Running tests & snapshots

Tests use snapshots and screenshots to check that kits and recipes work as expected. This also helps prevent regressions.

Every `{"preview": true}` example of a recipe `README.md` is rendered in an isolated environment. It is compared with a stored HTML snapshot. It is also screenshotted in a browser, in light and dark mode. Each screenshot is compared with a stored screenshot.

To update snapshots and screenshots after a change, run this command from the repository root. Docker must be running:

```shell
# One recipe, one kit (bin/update_toolkit_tests.sh shadcn), or every kit (no argument)
bin/update_toolkit_tests.sh shadcn/popover

# Add the updated files to git
git add src/Toolkit/tests/Functional/__snapshots__ src/Toolkit/kits
```
