# Symfony UX Design Tokens

**EXPERIMENTAL** This bundle is currently experimental and is likely to change, possibly significantly, before its first stable release.

Symfony UX Design Tokens reads design tokens written in the [Design Tokens Format 2025.10](https://www.designtokens.org/tr/2025.10/) of the W3C Design Tokens Community Group and gives their resolved values to CSS, Twig and PHP. A console command exports them to JavaScript, to a token file or to a format of your own.

## Installation

```bash
composer require symfony/ux-design-tokens
```

## Usage

Point the bundle at a token file:

```yaml
# config/packages/ux_design_tokens.yaml
ux_design_tokens:
    paths:
        - '%kernel.project_dir%/design/brand.tokens.json'
```

Render the tokens as CSS variables in the base template, and use them in your stylesheets:

```twig
{# templates/base.html.twig #}
{{ ux_token_css() }}
```

```css
/* assets/styles/app.css */
.button {
    background: var(--dt-color-action-primary);
}
```

Where CSS variables do not work, such as in an email, read the value itself. Many email clients do not support `oklch()`, so an email prints the `hex` fallback of the color:

```twig
<h1 style="color: {{ ux_token('color.action.primary').value.hex }}">Welcome</h1>
```

## Resources

- [Documentation](doc/index.rst)
- [Report issues](https://github.com/symfony/ux/issues) and [send Pull Requests](https://github.com/symfony/ux/pulls) in the [main Symfony UX repository](https://github.com/symfony/ux)
