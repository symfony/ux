# CHANGELOG

## 3.9.1

- Throw an `InvalidArgumentException` when signing a URL without an `origin` for a public ID whose first folder reads as a transformation, like `w_4000/avatars/42.png` (security fix).
  **BC note:** this refuses every first folder that starts like a transformation parameter or a variable, including real folders like `u_42/avatar.png` or `t_shirts/red.jpg`.

## 3.6.0

- Bridge added
