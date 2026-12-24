# icdigit-theme

The WordPress block theme "ICDigit 2026" of www.icdigit.com, and the source of its updates.

- `icdigit-2026/`: the theme's code
- `releases/`: one installable zip per version
- `version.json`: the version WordPress offers under Dashboard > Updates

## New version

1. Change the code and raise `Version` in `icdigit-2026/style.css`.
2. Zip the folder to `releases/icdigit-2026-X.Y.Z.zip` and test it on a copy of the site.
3. Push the zip, then set `X.Y.Z` in `version.json`.

Do not store passwords, keys or customer data here. The repository is public.
