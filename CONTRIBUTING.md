# Contributing

Thank you for considering contributing to Symfony UX!

Symfony UX is an open source, community-driven project, and we are happy to receive contributions from the community!

> [!TIP]
> It's a good idea to read the [Symfony's Contribution Guide](https://symfony.com/doc/current/contributing/index.html) first

## Reporting an issue

If you find a bug, have a feature request, or need help/have a question, please [open an issue](https://github.com/symfony/ux/issues/new/choose).

Please provide as much information as possible,
and remember to follow our [Code of Conduct](https://symfony.com/doc/current/contributing/code_of_conduct/index.html)
to ensure a friendly environment for all contributors.

## Contributing to the code and documentation

Thanks for your interest in contributing to Symfony UX! Here are some guidelines to help you get started.

### Working with a coding agent

If you work with a coding agent, ask it to follow the skills in `.agents/skills/`:

- `pr-authoring` to prepare your changes
- `pr-review-merge-prep` to review your changes before you open a pull request, and to review the pull requests of others

### Forking the repository

To contribute to Symfony UX, you need to [fork the **symfony/ux** repository](https://github.com/symfony/ux/fork) on GitHub.
This will give you a copy of the code under your GitHub user account. Read [the documentation "How to fork a repository"](https://docs.github.com/en/pull-requests/collaborating-with-pull-requests/working-with-forks/fork-a-repo).

After forking the repository, you can clone it to your local machine:

```shell
# With GitHub CLI https://cli.github.com/
$ gh repo clone <USERNAME>/symfony-ux symfony-ux

# Using SSH
$ git clone git@github.com:<USERNAME>/symfony-ux.git symfony-ux
$ cd symfony-ux
# Add the upstream repository, to keep your fork up-to-date
$ git remote add upstream git@github.com:symfony/ux.git
```

### Setting up the development environment

To set up the development environment, you need the following tools:

- **[PHP](https://www.php.net/downloads.php) 8.4 or higher** - Required for running Symfony components
- **[Composer](https://getcomposer.org/download/)** - PHP dependency manager
- **[Node.js](https://nodejs.org/en/download/package-manager) 22.18 or higher** - Required for asset compilation
- **[pnpm](https://pnpm.io/installation) 11.21.0 or higher** - JavaScript package manager

With these tools installed, you can install the project dependencies:

```shell
# Install root PHP dependencies
$ composer install

# Install JavaScript dependencies
$ pnpm install
```

### Linking Symfony UX packages to your project

If you want to test your code in an existing project that uses Symfony UX packages,
you can use the `link` utility provided in this Git repository (that you have to clone).

This tool scans the `vendor/` directory of your project, finds Symfony UX packages it uses,
and replaces them by symbolic links to the ones in the Git repository.

```shell
$ php link /path/to/your/project
```

### Working with PHP code

Symfony UX follows Symfony [PHP coding standards](https://symfony.com/doc/current/contributing/code/standards.html)
and [the Backward Compatibility Promise](https://symfony.com/doc/current/contributing/code/bc.html).

When contributing, please make sure to follow these standards and to write tests for your code,
runnable with `php vendor/bin/phpunit` from the directory of the package.

#### Generate snapshots for UX Toolkit

If you make changes to a component template or add a new one, create or update the examples in the `README.md` of its recipe.
Then, update the snapshots and screenshots by running this command from the repository root. Docker must be running:

```shell
bin/update_toolkit_tests.sh <kit>/<recipe>
```

> [!IMPORTANT]
> Snapshots and screenshots only cover the `{"preview": true}` examples of the `README.md`.

### Working with assets

Assets are specific to each Symfony UX package:

- They are located in the `assets/` directory of each package and can be either TypeScript or CSS files, all compiled through [tsdown](https://github.com/rolldown/tsdown)
- Assets are mentioned in the `package.json` file of each package
- Assets **must be** compiled before committing changes
- Assets **must be** compatible with the [Symfony AssetMapper](https://symfony.com/doc/current/frontend/asset_mapper.html) and [Symfony Webpack Encore](https://symfony.com/doc/current/frontend/encore/index.html)

To help you with assets, you can run the following commands in a specific package directory (e.g., `src/Map/assets/`):

- `pnpm run build`: build (compile) assets from the package
- `pnpm run watch`: watch for modifications and rebuild assets from the package
- `pnpm run test`: run the tests from the package
- `pnpm run test:unit`: run the unit tests from the package
- `pnpm run test:browser`: run the browser tests from the package in a headless browser
- `pnpm run test:browser:ui`: run the browser tests from the package in interactive mode, allowing you to see the tests running in a browser window and debug them if needed

Thanks to [PNPM Workspaces](https://pnpm.io/workspaces), you can also run these commands from the root directory of the project:

- `pnpm run build`: build (compile) assets from **all** packages
- `pnpm run test`: run the tests from **all** packages
- `pnpm run test:unit`: run the unit tests from **all** packages
- `pnpm run test:browser`: run the browser tests from **all** packages in a headless browser
- `pnpm run fmt:check`: run the code formatter for **all** packages, and **fail** if any modifications are needed
- `pnpm run fmt`: run the code formatter for **all** packages, and **write** modifications
- `pnpm run lint`: run the linter for **all** packages
- `pnpm run lint:fix`: run the linter for **all** packages, and **fix** any fixable issues

> [!IMPORTANT]
> Always run `pnpm run build` before committing your changes to ensure assets are properly compiled.

#### Working with Unit tests

We use [Vitest](https://vitest.dev/) for unit testing of the assets,
and test files are located in the `assets/test/unit/` directory of each UX package,
for example: `src/Vue/assets/test/unit/render_controller.test.ts`.

**Running tests:**

- At the project's root, you can run the following commands:
    - `pnpm run test:unit`: runs the unit tests for **all** UX packages
- Inside the `assets/` directory of each UX package, you can run the following commands:
    - `pnpm run test:unit`: runs the unit tests for the package

> [!IMPORTANT]
> The command `pnpm run test:unit` ensures that each possible combination of dependencies is tested
> (e.g., `"chart.js": "^3.4.1 || ^4.0"` for UX Chartjs).
> Thus it may take some time to run, and **we don't recommend using watch mode**.

#### Working with End-to-End (E2E) tests

> [!NOTE]
> E2E tests simulate real user interactions in a browser, to ensure that the
> UX packages work as expected in a real-world scenario.

Symfony UX uses [Playwright](https://playwright.dev/) for browser automation and testing,
and a dedicated Symfony application located in the [`apps/e2e/`](./apps/e2e/) directory,
which contains many examples of Symfony UX package usages.

Test files are located in the `assets/test/browser/` directory of each UX package,
for example: `src/Vue/assets/test/browser/vue.test.ts`.

**Setup:**

1. Ensure you have followed the steps in the [Setting up the development environment](#setting-up-the-development-environment) section
2. Read and follow the instructions in the [`apps/e2e/README.md`](./apps/e2e/README.md) file

**Running tests:**

- At the project's root, you can run the following commands:
    - `pnpm run test:browser`: runs the browser tests for **all** UX packages using a headless browser
- Inside the `assets/` directory of each UX package, you can run the following commands:
    - `pnpm run test:browser`: runs browser tests for the package using a headless browser
    - `pnpm run test:browser:ui`: runs the browser tests in interactive mode, allowing you to see the tests running in a browser window and debug them if needed

> [!IMPORTANT]
> Due to their nature, E2E tests may be slower to run than unit tests.
> During development, we recommend running `pnpm run test:browser` or `pnpm run test:browser:ui` for a specific UX package.

> [!TIP]
> If tests are failing locally, try running them in headed mode to see what's happening:
>
> ```shell
> $ pnpm run test:browser:ui
> ```

### Working on documentation

Symfony UX documentation is written in ReStructuredText (`.rst`) and is located in the `doc/` directory
of each package.

When contributing to the documentation, please make sure to follow the Symfony
[documentation guidelines](https://symfony.com/doc/current/contributing/documentation/index.html).

To verify your changes locally, you can use the `oskarstark/doctor-rst` Docker image. Run the following
command from the root directory of the project:

```shell
docker run --rm -it -e DOCS_DIR='/docs' -v ${PWD}:/docs  oskarstark/doctor-rst -vvv
```

## Useful commands

To keep your fork up-to-date with the upstream repository and `3.x` branch:

```shell
$ git checkout 3.x && \
  git fetch upstream && \
  git reset --hard upstream/3.x && \
  git push origin 3.x
```

To rebase your branch on top of the `3.x` branch:

```shell
$ git checkout my-feature-branch && \
  git rebase upstream/3.x && \
  git push -u origin my-feature-branch
```
