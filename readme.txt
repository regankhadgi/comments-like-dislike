=== Comments Like Dislike ===
Contributors: Happy Coders, regankhadgi
Donate link: http://wphappycoders.com/
Tags: comments, comment, rating, like, dislike
Requires at least: 5.5
Tested up to: 7.2
Stable tag: 1.2.7
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Like Dislike for WordPress Comments

== Description ==
<strong>Comments Like Dislike</strong> is the <strong>Free</strong> WordPress Plugin to enable Like and Dislike Icons for default WordPress Comments. Choose Thumbs Up or Thumbs Down, Smiley or Frown, Right or Wrong icons or your own custom like dislike icons, choice is yours.

<strong>Comments Like Dislike</strong> increases the interaction with the WordPress native comments by enabling likes and dislikes buttons along with the count.

= Comments Like Dislike features =
* Status
    - Enable or Disable Comments Like Dislike for comments
* Like Dislike Position
    - After Comment
    - Before Comment
* Like Dislike Display
    - Display Both Like and Dislike
    - Display Like Only
    - Display Dislike Only
* Like Dislike Restriction
    - Cookie Restriction
    - IP Restriction
    - Logged-in users only
    - No Restriction
* Like Dislike Order
    - Like Dislike
    - Dislike Like 
* 4 Pre Available Icon Templates
    - Thumbs Up Thumbs Down
    - Heart or Heart Beat
    - Right or Wrong
    - Smiley or Frown
* Custom Like Dislike Icon Upload feature
* Icon Color Configuration
* Count Color Configuration
* Custom function to display like dislike icons
* Comment Like Dislike edit from comment edit section

= Comments Like Dislike Custom Function = 
`<?php comments_like_dislike($comment_id);?>`
$comment_id is the ID of the comment for which you want to display the like dislike button.

The buttons load their styles and scripts even when your template has no comment form. Render the buttons before the theme calls wp_footer().
    

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/comments-like-dislike` directory, or install the plugin through the WordPress plugins screen directly.
1. Activate the plugin through the 'Plugins' screen in WordPress
1. Use the Comments Like Dislike settings page inside the Comments Menu to configure the plugin


== Frequently Asked Questions ==
= What does this plugin do ? = 
This plugin provides the ability to add the like and dislike buttons for WordPress native comments.

= I have enabled the plugin but like and dislike icons are not being displayed. What may be the reason ? =
Automatic display uses the comment_text filter. In a custom comment loop that skips this filter, call `comments_like_dislike( get_comment_ID() );` once per comment before wp_footer(). A comment form is optional. Avoid calling the helper when automatic output is already visible.

= What should I check after updating? =
Clear page and asset caches. Keep admin-ajax.php available to guests and avoid sharing cached voter-specific markup across visitors. Restricted voting requires transactional comment metadata storage (InnoDB) and database support for named locks.

= What voter information is stored? =
Cookie and IP restrictions use a site-specific browser cookie and per-comment vote records. IP restriction also stores IP addresses. Account restriction stores user IDs. Records can remain in comment metadata after a cookie expires. Include the enabled modes in your site privacy policy.

= Is there any hooks available to extend the plugin ? = 
Our plugin does contains many actions and filters which are described inside the Help Section

= Is there a way to disable fontawesome and use my own icon? = 
Yes you can disable the fontawesome from loading as well enabling "Disable Font Awesome" option in the display settings. And also we have the option to upload the custom icons where you can upload and use your own icon

= Can I undo like or dislike action =
When voting is restricted, you can undo a recorded vote by clicking the same icon again. Use the same browser for cookie or IP restriction, and the same account for logged-in user restriction. Older votes without a verifiable voter record remain in the totals. Unrestricted votes cannot be undone.

= Why does guest voting require cookies? =

Cookie and IP restrictions confirm a signed browser cookie before counting a new vote. Allow cookies and try again if prompted. In cookie mode, a different browser sharing the same IP address may have to wait one minute to vote on the same comment. This includes visitors behind a shared proxy. The cooldown uses temporary keyed hashes of the address and voter ID. You can still undo your own vote immediately.

Guest restrictions reduce repeat voting but cannot identify unique people. Use account restriction for one vote per account. No restriction intentionally permits repeated votes.

= Can I use my own voting styles? =

In Design Settings, select Disable voting stylesheet to skip the built-in voting CSS and custom color rules. Provide your own layout, focus and selected states. Disable Fontawesome separately if your theme already provides the icons. Voting JavaScript stays enabled.

= What happens to voting cookies from older versions? =
Guest voting uses one browser cookie per site. On an uncached visit, older per-comment cookies are retired in small batches. The migrated records block repeat votes for up to one year from migration, and existing vote totals are preserved. Subdirectory multisite networks leave the older shared cookies to expire naturally.



== Screenshots ==

1. Comments Like Dislike Icon Template 1
2. Comments Like Dislike Icon Template 2
3. Comments Like Dislike Icon Template 3
4. Comments Like Dislike Icon Template 4
5. Comments Like Dislike Icon Custom Template
6. Comments Like Dislike Basic Settings
7. Comments Like Dislike Design Settings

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





