=== Comments Like Dislike – Comment Voting, Upvotes & Downvotes ===
Contributors: Happy Coders, regankhadgi
Donate link: http://wphappycoders.com/
Tags: comment voting, comments, upvote, downvote, like dislike
Requires at least: 5.5
Tested up to: 7.2
Stable tag: 1.2.7
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add like and dislike buttons to WordPress comments. Let guests or members upvote and downvote comments and see vote counts without reloading the page.

== Description ==

**Comments Like Dislike** adds voting to the WordPress comment system you already use. Readers can like a helpful answer or downvote a comment. AJAX updates the vote count in place, so readers keep their spot in the discussion.

For a simple way to thank commenters, show just the like button. For a discussion where readers can vote both ways, show like and dislike buttons with separate counts.

= Comment voting features =

* **Button placement** – Show buttons before or after each comment. Display likes only, dislikes only, or both in either order.
* **Guest voting** – Allow visitors to vote without signing in. Choose cookie or IP restrictions to limit repeat votes.
* **Member voting** – Require readers to sign in for one vote per account on each comment.
* **Vote counts** – View likes and dislikes in the Comments screen and edit totals in the comment editor.
* **Custom icons** – Choose thumbs, hearts, check marks and crosses, or smiley and frowning faces. You can also upload your own icons.
* **Colors and styles** – Set icon and count colors separately. Turn off the voting stylesheet or Font Awesome if your theme supplies its own styles or icons.
* **Theme integration** – Use automatic placement or add the buttons to a custom comment template with a PHP function.

= Choosing a voting restriction =

Cookie restriction limits repeat votes from the same browser. IP restriction can also affect readers who share a network. Both modes require cookies and cannot reliably identify individual people.

Choose logged-in users only for one vote per account. Choose no restriction if you want to allow repeated votes. Unrestricted votes cannot be undone.

== Installation ==

1. In WordPress, go to Plugins > Add New Plugin and search for "Comments Like Dislike".
2. Install and activate the plugin.
3. Go to Comments > Comments Like Dislike, enable voting, choose your display and restriction settings, and save.
4. Open a post with an approved comment to check the buttons. To test guest voting, use a signed-out browser window.

== Frequently Asked Questions ==

= Can I show only a like button on each comment? =

Yes. Choose Like Only in the display options. You can also show only dislikes or display both buttons in your preferred order.

= Can readers undo a like or dislike? =

With voting restrictions enabled, click the same icon again to undo a recorded vote. Use the original browser for cookie or IP restriction and the same account for member voting. Older votes without a verifiable voter record stay in the totals.

= Why does guest voting require cookies? =

Cookie and IP restrictions confirm a signed browser cookie before counting a new vote. Allow cookies and try again if prompted. In cookie mode, another browser sharing the same IP address may have to wait one minute to vote on the same comment. This includes visitors behind a shared proxy. The cooldown uses temporary keyed hashes of the address and voter ID. You can undo your own vote immediately.

= What voter information is stored? =

Cookie and IP restrictions use a site-specific browser cookie and per-comment vote records. IP restriction also stores IP addresses. Account restriction stores user IDs. Records can remain in comment metadata after a cookie expires. Describe the modes you use in your site's privacy policy.

= Why are the voting buttons missing from my theme? =

Check that voting is enabled. Automatic placement uses the WordPress `comment_text` filter. If your theme skips that filter, add this line inside your comment loop, once per comment, before `wp_footer()`.

`<?php if ( function_exists( 'comments_like_dislike' ) ) { comments_like_dislike( get_comment_ID() ); } ?>`

The buttons load their styles and scripts even without a comment form. Skip the PHP call if buttons already appear automatically.

= Can I use custom icons and my own CSS? =

Yes. Upload your icons in Design Settings. Select Disable voting stylesheet to skip the built-in voting CSS and custom color rules. Provide your own layout, keyboard focus and selected states. You can disable Font Awesome separately. Voting JavaScript stays enabled.

= Where can developers find actions and filters? =

The Help section in the plugin settings lists the available hooks.

= What should I check after updating? =

Clear page and asset caches. Keep `admin-ajax.php` available to guests and avoid sharing cached voter-specific markup across visitors. Restricted voting requires transactional comment metadata storage (InnoDB) and database support for named locks.

= What happens to voting cookies from older versions? =

Guest voting uses one browser cookie per site. On an uncached visit, older per-comment cookies are retired in small batches. The migrated records block repeat votes for up to one year from migration, and existing vote totals are preserved. Subdirectory multisite networks leave the older shared cookies to expire naturally.

== Screenshots ==

1. Comment voting buttons with the first built-in icon set.
2. Like and dislike counts with the second icon set.
3. Comment voting with the third icon set.
4. Like and dislike buttons with the fourth icon set.
5. Voting buttons with custom icons.
6. Basic settings for button placement, display and voting restrictions.
7. Design settings for icon templates and colors.

== Credits ==
Font Awesome Free 5.2.0 by Fonticons, Inc. Icons are licensed under CC BY 4.0, fonts under SIL OFL 1.1 and code under MIT. See https://fontawesome.com/license/free.

== Changelog ==

= 1.2.7 =
* Confirm guest cookies before counting restricted votes and limit rapid repeat voting in cookie mode.
* Add an independent option to disable the voting stylesheet.
= 1.2.6 =
* Validate votes and undo requests and protect counts during simultaneous updates.
* Load voting assets on closed discussions and custom templates without a comment form.
* Allow retries after failed requests and limit guest voting cookie growth.
* Preserve special characters and URL parameters when saving settings.
* Replace the Facebook embed with a link and limit admin media loading to settings.
* Improve voting control labels, count output and custom icon previews.
* Escape translated settings output and guard plugin files against direct access.
* Align the bundled license with GPLv2 or later.

= 1.2.5 =
* Fixed PHP warnings/notices when saved plugin settings are missing or incomplete.
* Added safer fallback handling for frontend rendering, admin settings, asset enqueueing, and AJAX vote actions.
* Improved request value handling in settings save, comment vote actions, and comment count metabox save.

= 1.2.4 = 
* Status enable for custom function by default

= 1.2.3 = 
* Fixed User IP security issue

= 1.2.2 = 
* Fixed a security issue

= 1.2.1 = 
* Fixed security issue 

= 1.2.0 = 
* Fixed security issue

= 1.1.9 = 
* Added Like Dislike Undo feature
* Added already liked font color option

= 1.1.8 = 
* Fixed few undefined index issues
* Added fontawesome disable option in the design settings

= 1.1.7 = 
* WP 6.0 Compatiblity check

= 1.1.6 = 
* WP 5.8 Compatibility check

= 1.1.5 = 
* WP 5.8 Compatibility check
* Fixed some backend layout issues
    
= 1.1.4 = 
* Fixed some security issues
* Fixed for ajax loading comments

= 1.1.3 = 
* Fixed some security issues

= 1.1.2 = 
* WP 5.6 compatibility check

= 1.1.1 = 
* Added a custom function to display like dislike buttons
* Added an option to display 0 by default
* Added alt tags for custom image icons
* Added comment like dislike count edit in comment edit section
* Few minor bug fixes

= 1.1.0 = 
* WP 5.4 compatibility check

= 1.0.9 = 
* Added option to hide like dislike column from backend
* Reduced the width of the backend like dislike column in comments list table

= 1.0.8 = 
* Added login link field to redirect users on Login restriction option
* Added cld_fontawesome filter so that users can load the fontawesome from their own theme in case the version is not matched.
 
= 1.0.7 = 
* Stripped quotes from the settings
* Added user logged in restriction 
* Added cld_before_ajax_process action
* Added cld_after_ajax_process action

= 1.0.6 = 
* Removed 0 for 0 likes and dislikes
* Replace click with on for ajax comments
* Fixed the conflict for auto approve comment
* Font awesome updated to v5.2.0

= 1.0.5 = 
* Fixed a typo in settings
* Added likes and dislike columns in admin comments listing page

= 1.0.4 = 
* WordPress 4.8 Compatibility Adjustments

= 1.0.3 = 
* Added like and dislike hover text configuration option in backend

= 1.0.2 = 
* Fixed bug for comments like dislike implementation in backend comments section
* Added separate class for already liked or disliked comments

= 1.0.1 = 
* Fixed small bug regarding the count color implementation
* Compatibility check for WordPress 4.7
* Added review link in the About Us section

= 1.0.0 =
* Initial plugin commit to wordpress.org repository



== Upgrade Notice ==
= 1.2.7 =
Clear page and script caches so the updated voting script can confirm guest cookies. Existing settings and counts are retained.

= 1.2.6 =
Clear page and asset caches after updating. Existing counts and settings are retained. Older guest votes without a verifiable receipt cannot be undone.

= 1.0.0 = 





