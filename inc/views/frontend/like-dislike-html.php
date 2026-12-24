<?php
defined('ABSPATH') or exit;
$cld_library = (isset($this) && $this instanceof CLD_Library) ? $this : $GLOBALS['cld_library'];
$cld_settings = $cld_library->get_settings();
if (!empty($custom_function)) {
    $cld_settings['basic_settings']['status'] = 1;
}
if ($cld_settings['basic_settings']['status'] != 1) {
    // if comments like dislike is disabled from backend
    return;
}
if (isset($comment) && is_object($comment) && isset($comment->comment_ID)) {
    $comment_id = $comment->comment_ID;
}
if (empty($comment_id)) {
    return;
}

// Both automatic output and the PHP helper use this template.
do_action('cld_enqueue_frontend_assets');

$already_liked = 0;
$already_liked_type = 'na';
$href = '#';

/**
 * Cookie Validation
 */
if ($cld_settings['basic_settings']['like_dislike_resistriction'] == 'cookie') {
    $guest_token = $cld_library->get_guest_voter_token();
    $vote_type = $cld_library->get_guest_vote_type($comment_id, $guest_token);
    if ($vote_type !== '' || $cld_library->has_legacy_guest_vote($comment_id, $guest_token)) {
        $already_liked = 1;
        $already_liked_type = $vote_type;
    }
}
/**
 * IP Validation
 */
if ($cld_settings['basic_settings']['like_dislike_resistriction'] == 'ip') {
    $user_ip = $cld_library->get_user_IP('');
    $liked_ips = get_comment_meta($comment_id, 'cld_ips', true);
    if ($user_ip !== '' && is_array($liked_ips) && in_array($user_ip, $liked_ips, true)) {
        $already_liked = 1;
        $liked_ips_info = get_comment_meta($comment_id, 'cld_ips_info', true);
        $vote_type = $cld_library->get_guest_vote_type($comment_id, $cld_library->get_guest_voter_token(), $user_ip);
        if ($vote_type !== '' && is_array($liked_ips_info) && isset($liked_ips_info[md5($user_ip)]) && $liked_ips_info[md5($user_ip)] === $vote_type) {
            $already_liked_type = $vote_type;
        }
    }
}

/**
 * User Logged in validation
 */
if ($cld_settings['basic_settings']['like_dislike_resistriction'] == 'user') {
    if (is_user_logged_in()) {
        $liked_users = get_comment_meta($comment_id, 'cld_users', true);
        $liked_users_info = get_comment_meta($comment_id, 'cld_users_info', true);
        $current_user_id = get_current_user_id();
        if (is_array($liked_users) && (in_array($current_user_id, $liked_users, true) || in_array((string) $current_user_id, $liked_users, true))) {
            $already_liked = 1;
            if (is_array($liked_users_info) && isset($liked_users_info[$current_user_id])) {
                $already_liked_type = $liked_users_info[$current_user_id];
            } else {
                $already_liked_type = 'na';
            }
        }
    } elseif (!empty($cld_settings['basic_settings']['login_link'])) {
        $href = esc_url_raw($cld_settings['basic_settings']['login_link']) ?: '#';
    }
}

$is_toggle = $cld_settings['basic_settings']['like_dislike_resistriction'] !== 'no';
$like_title = isset($cld_settings['basic_settings']['like_hover_text']) ? esc_attr($cld_settings['basic_settings']['like_hover_text']) : __('Like', 'comments-like-dislike');
$dislike_title = isset($cld_settings['basic_settings']['dislike_hover_text']) ? esc_attr($cld_settings['basic_settings']['dislike_hover_text']) : __('Dislike', 'comments-like-dislike');
$like_count = get_comment_meta($comment_id, 'cld_like_count', true);
$dislike_count = get_comment_meta($comment_id, 'cld_dislike_count', true);

if (!empty($cld_settings['basic_settings']['display_zero'])) {
    $like_count = (empty($like_count)) ? 0 : $like_count;
    $dislike_count = (empty($dislike_count)) ? 0 : $dislike_count;
}
/**
 * Filters like count
 *
 * @param type int $like_count
 * @param type int $comment_id
 *
 * @since 1.0.0
 */
$like_count = apply_filters('cld_like_count', $like_count, $comment_id);

/**
 * Filters dislike count
 *
 * @param type int $dislike_count
 * @param type int $comment_id
 *
 * @since 1.0.0
 */
$dislike_count = apply_filters('cld_dislike_count', $dislike_count, $comment_id);
?>
<div class="cld-like-dislike-wrap cld-<?php echo esc_attr($cld_settings['design_settings']['template']); ?>">
    <?php
    /**
     * Like Dislike Order
     */
    if ($cld_settings['basic_settings']['display_order'] == 'like-dislike') {
        if ($cld_settings['basic_settings']['like_dislike_display'] != 'dislike_only') {
            include(CLD_PATH . 'inc/views/frontend/like.php');
        }
        if ($cld_settings['basic_settings']['like_dislike_display'] != 'like_only') {
            include(CLD_PATH . 'inc/views/frontend/dislike.php');
        }
    } else {
        /**
         * Dislike Like Order
         */
        if ($cld_settings['basic_settings']['like_dislike_display'] != 'like_only') {
            include(CLD_PATH . 'inc/views/frontend/dislike.php');
        }
        if ($cld_settings['basic_settings']['like_dislike_display'] != 'dislike_only') {
            include(CLD_PATH . 'inc/views/frontend/like.php');
        }
    }
    ?>
    <span class="cld-vote-status" role="status"></span>
</div>
