# CHANGELOG

## 3.9.1

- Accept signed upload tokens only in the form they were issued, and refuse the paths of completed uploads outside of `completed_prefix` (security fix).
- Ignore uploads made without the policy of a field in Live targets, and add `#[UploadTarget(field: ...)]` to accept the uploads of one field only (security fix).

## 3.8

- Add the component
