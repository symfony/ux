# CHANGELOG

## 3.10.0

- Add the `policy_ttl` option to set how long the upload policy of a rendered field stays valid

## 3.9.1

- Accept signed upload tokens only in the form they were issued, and refuse the paths of completed uploads outside of `completed_prefix` (security fix).
- Use the uploader configured under `uploaders.default` in the upload endpoints, like `UploadType` does.
- Ignore uploads made without the policy of a field in Live targets, and add `#[UploadTarget(field: ...)]` to accept the uploads of one field only (security fix).
- Don't store a file submitted without JavaScript when the CSRF token of the form is invalid.
- Remove the assembled file when an upload fails to complete, and refuse uploads with an empty file name, MIME type or hash (security fix).
- Encode the metadata of an upload before creating its directory, so that invalid metadata leaves no empty directory behind.
- Refuse a form submission that contains the same upload twice, in one field or in several rows of a collection (security fix).

## 3.8

- Add the component
