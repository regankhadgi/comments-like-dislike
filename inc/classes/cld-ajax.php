<?php

defined('ABSPATH') or exit;

if (!class_exists('CLD_Ajax')) {

    class CLD_Ajax extends CLD_Library {

        private $sent_guest_voter_token = '';

        function __construct() {
            parent::__construct();
            add_action('template_redirect', array($this, 'migrate_legacy_vote_cookies'));
            add_action('wp_ajax_cld_comment_ajax_action', array($this, 'like_dislike_action'));
            add_action('wp_ajax_nopriv_cld_comment_ajax_action', array($this, 'like_dislike_action'));

            add_action('wp_ajax_cld_comment_undo_ajax_action', array($this, 'like_dislike_undo_action'));
            add_action('wp_ajax_nopriv_cld_comment_undo_ajax_action', array($this, 'like_dislike_undo_action'));
        }

        function like_dislike_action() {
            $this->handle_vote(false);
        }

        function like_dislike_undo_action() {
            $this->handle_vote(true);
        }

        private function handle_vote($undo) {
            $nonce = isset($_POST['_wpnonce']) && is_string($_POST['_wpnonce']) ? sanitize_text_field(wp_unslash($_POST['_wpnonce'])) : '';
            $posted_id = isset($_POST['comment_id']) && is_string($_POST['comment_id']) ? wp_unslash($_POST['comment_id']) : '';
            $comment_id = filter_var($posted_id, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
            $type = isset($_POST['type']) && is_string($_POST['type']) ? wp_unslash($_POST['type']) : '';
            $response = array('success' => false, 'message' => __('Invalid action', 'comments-like-dislike'));

            if (wp_verify_nonce($nonce, 'cld-ajax-nonce') && $comment_id && $this->is_vote_type($type) && $this->can_vote_on_comment($comment_id)) {
                $settings = $this->get_settings();
                $mode = $settings['basic_settings']['like_dislike_resistriction'];
                $needs_cookie = !$undo && in_array($mode, array('cookie', 'ip'), true) && !$this->has_signed_voter_cookie();
                $this->migrate_legacy_vote_cookies();
                // A Set-Cookie header alone does not prove the browser accepted it.
                if ($needs_cookie) {
                    $id = $this->get_guest_voter_token();
                    if ($id === '') {
                        $id = wp_generate_password(32, false, false);
                    }
                    if (!headers_sent() && $this->is_guest_voter_token($id) && $this->send_guest_voter_cookie($id)) {
                        wp_send_json(array('success' => false, 'code' => 'confirm_cookie'));
                    }
                    wp_send_json($response);
                }

                $before_hook = $undo ? 'cld_before_undo_ajax_process' : 'cld_before_ajax_process';
                $after_hook = $undo ? 'cld_after_undo_ajax_process' : 'cld_after_ajax_process';

                // Keep the legacy hook argument and run callbacks outside the database lock.
                do_action($before_hook, (string) $comment_id);
                $vote = $this->with_vote_lock($comment_id, function () use ($comment_id, $type, $undo) {
                    return $this->save_vote($comment_id, $type, $undo);
                });
                if (is_wp_error($vote)) {
                    wp_send_json(array('success' => false, 'code' => $vote->get_error_code()));
                }
                if ($vote !== false) {
                    if ($vote['guest_token'] !== '') {
                        $this->send_guest_voter_cookie($vote['guest_token']);
                    }
                    $response = array('success' => true, 'latest_count' => $vote['count']);
                    do_action($after_hook, (string) $comment_id);
                }
            }

            // The existing frontend parses a text response as JSON.
            echo wp_json_encode($response);
            wp_die();
        }

        function migrate_legacy_vote_cookies() {
            // Old cookies are shared by sites on the same host in a subdirectory network.
            if (headers_sent() || (is_multisite() && !is_subdomain_install())) {
                return;
            }

            $cookies = array();
            foreach (array_keys($_COOKIE) as $name) {
                if (!preg_match('/\Acld_([1-9][0-9]*)\z/', (string) $name, $matches) || !$this->is_legacy_vote_cookie($name)) {
                    continue;
                }

                $comment_id = filter_var($matches[1], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
                if ($comment_id !== false) {
                    $cookies[$name] = $comment_id;
                }
                // Keep the expiration headers small even for browsers with many old cookies.
                if (count($cookies) >= 10) {
                    break;
                }
            }
            if (!$cookies) {
                return;
            }

            $token = $this->get_guest_voter_token();
            if ($token === '') {
                $token = wp_generate_password(32, false, false);
            }
            if (!$this->is_guest_voter_token($token)) {
                return;
            }

            nocache_headers();
            // Older WordPress versions omit these directives for anonymous requests.
            header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
            if (!$this->send_guest_voter_cookie($token)) {
                return;
            }

            // Browsers do not send the old expiration date with the cookie.
            $expires = time() + YEAR_IN_SECONDS;
            foreach ($cookies as $name => $comment_id) {
                $saved = $this->with_vote_lock($comment_id, function () use ($comment_id, $token, $expires) {
                    if (!get_comment($comment_id) || $this->get_active_guest_vote($comment_id, $token)) {
                        return true;
                    }

                    // Legacy cookies prove neither ownership nor the original vote direction.
                    return false !== update_comment_meta($comment_id, $this->guest_vote_meta_key($comment_id, $token, ''), array(
                        'type' => 'legacy',
                        'expires' => $expires,
                    ));
                }, 0);

                if ($saved && setcookie($name, '', time() - YEAR_IN_SECONDS, '/')) {
                    unset($_COOKIE[$name]);
                }
            }
        }

        private function send_guest_voter_cookie($token) {
            if ($this->sent_guest_voter_token === $token) {
                return true;
            }

            $name = $this->guest_voter_cookie_name();
            $expires = time() + YEAR_IN_SECONDS;
            if (PHP_VERSION_ID >= 70300) {
                $sent = setcookie($name, $this->signed_voter_cookie($token), array(
                    'expires' => $expires,
                    'path' => '/',
                    'secure' => is_ssl(),
                    'httponly' => true,
                    'samesite' => 'Lax',
                ));
            } else {
                $sent = setcookie($name, $this->signed_voter_cookie($token), $expires, '/', '', is_ssl(), true);
            }
            if ($sent) {
                $_COOKIE[$name] = $this->signed_voter_cookie($token);
                $this->sent_guest_voter_token = $token;
            }
            return $sent;
        }

        private function can_vote_on_comment($comment_id) {
            $comment = get_comment($comment_id);
            if (!$comment || 'approved' !== wp_get_comment_status($comment)) {
                return false;
            }

            $post = get_post($comment->comment_post_ID);
            if (!$post || !is_post_type_viewable($post->post_type) || post_password_required($post)) {
                return false;
            }

            $status = get_post_status_object(get_post_status($post));
            return $status && ($status->public || ($status->private && current_user_can('read_post', $post->ID)));
        }

        private function save_vote($comment_id, $type, $undo) {
            if (!$this->can_vote_on_comment($comment_id)) {
                return false;
            }

            $settings = $this->get_settings();
            $display = $settings['basic_settings']['like_dislike_display'];
            if (!$undo && (($display === 'like_only' && $type === 'dislike') || ($display === 'dislike_only' && $type === 'like'))) {
                return false;
            }

            $restriction = $settings['basic_settings']['like_dislike_resistriction'];
            $updates = array();
            $guest_token = '';

            if ($restriction === 'user' || $restriction === 'ip') {
                $member = $restriction === 'user' ? get_current_user_id() : $this->get_user_IP('');
                if (!$member || !$this->prepare_member_vote($comment_id, $type, $undo, $restriction, $member, $updates)) {
                    return false;
                }
            }

            if ($restriction === 'cookie' || $restriction === 'ip') {
                $ip = $restriction === 'ip' ? $member : '';
                $guest_token = $this->get_guest_voter_token();
                $recorded_type = $this->get_guest_vote_type($comment_id, $guest_token, $ip);

                if ($undo) {
                    if ($recorded_type !== $type) {
                        return false;
                    }
                    $updates[$this->guest_vote_meta_key($comment_id, $guest_token, $ip)] = null;
                    $guest_token = '';
                } else {
                    if ($recorded_type !== '' || ($restriction === 'cookie' && $this->has_legacy_guest_vote($comment_id, $guest_token)) || headers_sent()) {
                        return false;
                    }
                    if (!$this->has_signed_voter_cookie()) {
                        return false;
                    }
                    $updates[$this->guest_vote_meta_key($comment_id, $guest_token, $ip)] = array(
                        'type' => $type,
                        'expires' => $restriction === 'cookie' ? time() + YEAR_IN_SECONDS : 0,
                    );
                }
            } elseif ($restriction !== 'user' && ($restriction !== 'no' || $undo)) {
                return false;
            }

            $count_key = 'cld_' . $type . '_count';
            $count = $this->parse_vote_count(get_comment_meta($comment_id, $count_key, true));
            if ($count === false || ($undo && $count === 0) || (!$undo && $count === PHP_INT_MAX)) {
                return false;
            }

            $count += $undo ? -1 : 1;
            $updates[$count_key] = $count;
            // The comment lock serializes this check with the count and receipt writes.
            $reservation = '';
            if (!$undo && $restriction === 'cookie') {
                $reservation = $this->reserve_guest_vote($comment_id, $guest_token);
                if (is_wp_error($reservation)) {
                    return $reservation;
                }
            }
            if (!$this->write_vote_metadata($comment_id, $updates)) {
                if ($reservation !== '') {
                    delete_transient($reservation);
                }
                return false;
            }
            return array('count' => $count, 'guest_token' => $guest_token);
        }

        private function reserve_guest_vote($comment_id, $token) {
            $ip = $this->get_user_IP('');
            if ($ip === '') {
                return new WP_Error('invalid_address');
            }

            // Keep only keyed hashes. Allow the same voter to undo and vote again.
            $key = 'cld_recent_' . wp_hash($comment_id . ':' . $ip, 'nonce');
            $voter = wp_hash($comment_id . ':' . $token, 'nonce');
            $recent = get_transient($key);
            if ($recent !== false) {
                return $recent === $voter ? '' : new WP_Error('vote_cooldown');
            }
            return set_transient($key, $voter, MINUTE_IN_SECONDS) ? $key : new WP_Error('vote_cooldown');
        }

        private function prepare_member_vote($comment_id, $type, $undo, $restriction, $member, &$updates) {
            $members_key = $restriction === 'user' ? 'cld_users' : 'cld_ips';
            $types_key = $members_key . '_info';
            $type_index = $restriction === 'user' ? $member : md5($member);
            $members = get_comment_meta($comment_id, $members_key, true);
            $types = get_comment_meta($comment_id, $types_key, true);
            $members = $members === '' ? array() : $members;
            $types = $types === '' ? array() : $types;
            if (!is_array($members) || !is_array($types)) {
                return false;
            }

            // Older user records can represent the same account ID as a string.
            $indexes = array_keys($members, $member, true);
            if ($restriction === 'user') {
                $indexes = array_merge($indexes, array_keys($members, (string) $member, true));
            }
            $recorded_type = isset($types[$type_index]) ? $types[$type_index] : '';

            if ($undo) {
                if (!$indexes || $recorded_type !== $type) {
                    return false;
                }
                $members = array_diff_key($members, array_flip($indexes));
                unset($types[$type_index]);
            } else {
                if ($indexes) {
                    return false;
                }
                $members[] = $member;
                $types[$type_index] = $type;
            }

            $updates[$members_key] = $members;
            if ($undo || $recorded_type !== $type) {
                $updates[$types_key] = $types;
            }
            return true;
        }

    }

    new CLD_Ajax();
}
