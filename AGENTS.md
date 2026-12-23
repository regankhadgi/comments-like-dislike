# Comments Like Dislike

This repository contains the free [Comments Like Dislike plugin](https://wordpress.org/plugins/comments-like-dislike/). Use GitHub `main` for development and WordPress.org SVN for distribution. The plugin runs directly from this repository root and has no build step.

## Repository layout

- `comments-like-dislike.php` bootstraps the plugin and declares its version.
- `inc/classes/` contains activation, settings, hooks, asset loading, voting AJAX, and shared logic. `inc/cores/cld-functions.php` contains public PHP functions.
- `inc/views/` contains the frontend and settings templates. Runtime assets live in `css/`, `js/`, and `images/`.
- `readme.txt` supplies the WordPress.org listing, compatibility metadata, and changelog.
- `.wordpress-org/` contains the directory banners, icons, and screenshots. Keep these out of the installable plugin archive.
- `.github/AGENTS.md` covers versioning, release automation, and SVN history.

## Development

- Implement one requested change at a time and follow the existing WordPress PHP style.
- Preserve existing public hooks, functions, settings, metadata, vote counts, and defaults. Include a migration if a stored key must change.
- Validate and sanitize inputs, escape output at render time, and verify nonces and capabilities where applicable. Treat guest voting data as untrusted and avoid collecting additional personal data.
- Keep assets lightweight and use existing dependencies and rendering paths.
- Document user-facing changes in the readme or admin help where appropriate. Update version metadata as part of preparing a release.

## Verification

- Run `find . -name '*.php' -print0 | xargs -0 -n 1 php -l` from the repository root.
- For runtime changes, test with `WP_DEBUG` on a local WordPress installation. Check frontend rendering, voting as a guest and a signed-in user, the settings page, and comment editing as applicable.
- Before releasing, install and activate the exported ZIP in a test WordPress site. Smoke-test the changed behavior and check that the WordPress debug log has no new plugin notices.
