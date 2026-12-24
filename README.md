![Comments Like Dislike](.wordpress-org/banner-1544x500.png)

# Comments Like Dislike

Add like and dislike buttons to native WordPress comments. Readers can upvote or downvote a comment and see the count change without reloading the page.

[Download on WordPress.org](https://wordpress.org/plugins/comments-like-dislike/) · [Support forum](https://wordpress.org/support/plugin/comments-like-dislike/) · [FAQ and changelog](readme.txt)

## Get started

1. In WordPress, go to **Plugins → Add New Plugin** and search for **Comments Like Dislike**.
2. Install and activate the plugin.
3. Open **Comments → Comments Like Dislike**, enable voting, choose a voting restriction, and save your settings.
4. Open a post with an approved comment and try the buttons. To check guest voting, use a signed-out browser window.

## Customize the buttons

- Show both buttons, likes only, or dislikes only. Choose their order and place them before or after the comment.
- Pick one of four icon sets or upload your own icons. Set separate colors for icons and counts.
- Disable the built-in voting stylesheet or Font Awesome independently if your theme supplies its own styles or icons.
- Edit like and dislike totals from the WordPress comment editor.

Preview the [default buttons](.wordpress-org/screenshot-1.jpg), [custom icons](.wordpress-org/screenshot-5.jpg), [basic settings](.wordpress-org/screenshot-6.jpg), and [design settings](.wordpress-org/screenshot-7.jpg).

## Choose a voting restriction

| Mode | How it works | How to undo a vote |
| --- | --- | --- |
| Cookie | Limits repeat votes from the same browser on a comment. | Click the same icon again in that browser. |
| IP | Limits repeat votes from the same IP address. Visitors on a shared network may share a limit. | Click the same icon again in the original browser. |
| Logged-in users only | Allows one vote per account on each comment. | Click the same icon again while signed in to that account. |
| No restriction | Allows repeated votes. | Votes cannot be undone. |

Both guest restriction modes require cookies. Choose **Logged-in users only** if you need one vote per account. Older votes without a verifiable voter record remain in the totals.

**Privacy** — Cookie and IP modes use a site-specific browser cookie and store vote records in comment metadata. IP mode also stores IP addresses. Account mode stores user IDs. Records can outlast the cookie. Describe the mode you use in your site's privacy policy.

## Integrate with a custom theme

The plugin adds buttons automatically through the WordPress `comment_text` filter. If your template skips that filter, place this snippet inside the comment loop, once per comment, before `wp_footer()`.

```php
<?php
if ( function_exists( 'comments_like_dislike' ) ) {
    comments_like_dislike( get_comment_ID() );
}
?>
```

The function prints the buttons directly. It works without a comment form. Skip the snippet if your theme already displays the buttons automatically.

## Troubleshooting

- **Guest votes fail** — Check that the browser accepts cookies and that guests can reach `wp-admin/admin-ajax.php`.
- **Visitors see someone else's selected vote** — Exclude voter-specific markup from shared page caches. Clear page and asset caches after updates.
- **Restricted votes fail to save** — Check that the comment metadata table uses a transactional engine such as InnoDB and that the database supports named locks.

## Development

Clone this repository into `wp-content/plugins/comments-like-dislike` on a local WordPress site and activate the plugin. No build step is required.

Start with the [plugin entry point](comments-like-dislike.php), [voting handler](inc/classes/cld-ajax.php), or [public PHP functions](inc/cores/cld-functions.php). The **Help** section in the plugin settings lists available actions and filters.

Report reproducible bugs in [GitHub Issues](https://github.com/regankhadgi/comments-like-dislike/issues). Include your WordPress and PHP versions, theme, voting mode, and steps to reproduce the issue.

## License

[GPL-2.0-or-later](LICENSE)
