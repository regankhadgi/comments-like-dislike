# WordPress.org release maintenance

These instructions cover both workflows and their shared preflight script. The plugin slug is `comments-like-dislike`.

## Setup

Add `SVN_USERNAME` and `SVN_PASSWORD` under the repository's [Actions secrets](https://github.com/regankhadgi/comments-like-dislike/settings/secrets/actions). Use a WordPress.org account with commit access to this plugin and its [SVN-specific password](https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/#your-account). Keep credentials in GitHub's secret store.

The workflows use the same two 10up actions as the reference plugin. The action revisions are pinned. When updating a pin, verify the upstream release, inputs, and packaging behavior. Both workflows share a concurrency group so they cannot write to SVN at the same time.

## Publish a plugin release

1. Start from current `main`. Use a new numeric `X.Y.Z` version greater than the published version.
2. Update the `Version` header and `CLD_VERSION` in `comments-like-dislike.php`, the `Stable tag` in `readme.txt`, and the matching changelog entry. Change compatibility claims only after testing the relevant versions.
3. Merge the release commit into `main`. Preview the package from that commit with `git archive --format=zip --prefix=comments-like-dislike/ -o /tmp/comments-like-dislike.zip HEAD`. Install the ZIP on a test site.
4. Publish a full GitHub Release with the exact numeric tag (for example, `1.2.6`) pointing to the tested commit on `main`. Publishing the release starts [Deploy to WordPress.org](workflows/deploy.yml). Tag pushes, drafts, and prereleases are safe for preparation.
5. Check the workflow log, the matching SVN tag, and the [WordPress.org listing and download](https://wordpress.org/plugins/comments-like-dislike/). If enabled, complete [WordPress.org release confirmation](https://developer.wordpress.org/plugins/wordpress-org/release-confirmation-emails/) through the plugin's release management page.

The deploy preflight requires matching version fields, a commit contained in `main`, a version newer than the SVN stable tag, and a version tag that is absent from SVN. If a run fails before committing, correct the cause and rerun it. If the tag already exists in SVN, inspect SVN and the release status before taking action. Use a new version for any code correction to a published package.

## Update listing text or artwork

Merge the readme or `.wordpress-org/` changes into `main` and manually run [Update WordPress.org readme and assets](workflows/wporg-assets-readme.yml) on `main`. Keep the version at the currently published WordPress.org stable version. This workflow updates the trunk and stable-tag readmes plus directory assets. If release confirmation is enabled, WordPress.org may require a new release for a stable-tag readme change. Use the release workflow for plugin code.

`.gitattributes` controls the files included in the deploy archive. If adding a `.distignore`, carry across the packaging exclusions because 10up gives that file precedence. Keep `readme.txt` in the package and keep directory artwork in `.wordpress-org/`.

## SVN import and recovery

- The 26 historical Git tags `1.0.0` through `1.2.5` represent the files in [WordPress.org SVN tags](https://plugins.svn.wordpress.org/comments-like-dislike/tags/) at revision 3716339. The annotated tags record their source path, creation revision, and last modification revision. Git archives represent files and executable bits, while SVN also tracks empty directories and repository properties.
- The migration merged the snapshot history into the existing GitHub history and took `main`'s plugin files from SVN `trunk`. The `1.2.5` Git tag reflects the released package, while the imported trunk also contains older font files and an empty language directory in SVN. The SVN listing assets were imported into `.wordpress-org/`.
- Keep historical Git tags fixed. A readme-only WordPress.org update may change the live SVN tag's readme after the Git snapshot. If an emergency SVN change happens outside GitHub, reconcile it into `main` before the next automated release.
