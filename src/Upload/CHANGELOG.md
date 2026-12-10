# CHANGELOG

## 3.9.1

- Ignore uploads made without the policy of a field in Live targets, and add `#[UploadTarget(field: ...)]` to accept the uploads of one field only (security fix).
  **BC note:** a Live target now ignores the uploads of a standalone `Uploader` that has no `policyToken`.

## 3.8

- Add the component
