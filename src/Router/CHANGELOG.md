# CHANGELOG

## 3.9.1

- Reject host parameters with characters that are forbidden in a host (security fix).
  `path()` and `url()` now throw an `InvalidParameterError` for such host parameters, like Symfony's `UrlGenerator` does.
- Never generate a path that starts with `//` (security fix)
- Read `%2F` as `/` when checking requirements and dot segments, like Symfony's `UrlGenerator`.

## 3.9.0

- Throw an `InvalidParameterError` when a parameter adds a `.` or `..` segment to the path, like the Symfony `UrlGenerator`
- Move `symfony/dependency-injection` to `require-dev`: it is only needed by `UXRouterBundle`, and is installed by `symfony/framework-bundle` in a Symfony app

## 3.6.0

- Add component
