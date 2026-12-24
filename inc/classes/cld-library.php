<?php
defined('ABSPATH') or exit;

if (!class_exists('CLD_Library')) {

    class CLD_Library {

        var $cld_settings;

        function __construct() {
            $this->cld_settings = $this->get_settings();
        }

        function print_array($array) {
            echo "<pre>";
            echo esc_html(wp_json_encode($array, JSON_PRETTY_PRINT));
            echo "</pre>";
        }

        /**
         * Returns default settings array
         *
         * @return array
         *
         * @since 1.0.0
         */
        function get_default_settings() {
            $default_settings = array();
            $default_settings['basic_settings']['status'] = 0;
            $default_settings['basic_settings']['like_dislike_position'] = 'after';
            $default_settings['basic_settings']['like_dislike_display'] = 'both';
            $default_settings['basic_settings']['like_dislike_resistriction'] = 'cookie';
            $default_settings['basic_settings']['display_order'] = 'like-dislike';
            $default_settings['basic_settings']['like_hover_text'] = '';
            $default_settings['basic_settings']['dislike_hover_text'] = '';
            $default_settings['design_settings']['template'] = 'template-1';
            $default_settings['design_settings']['like_icon'] = '';
            $default_settings['design_settings']['dislike_icon'] = '';
            $default_settings['design_settings']['icon_color'] = '';
            $default_settings['design_settings']['count_color'] = '';
            /**
             * Filters deault settings
             *
             * @param type array $default_settings
             *
             * @since 1.0.0
             */
            return apply_filters('cld_default_settings', $default_settings);
        }

        /**
         * Returns saved settings merged with defaults.
         *
         * @return array
         *
         * @since 1.2.5
         */
        function get_settings() {
            $default_settings = $this->get_default_settings();
            $saved_settings = get_option('cld_settings');

            if (!is_array($saved_settings)) {
                return $default_settings;
            }

            foreach ($default_settings as $section => $values) {
                if (isset($saved_settings[$section]) && is_array($saved_settings[$section]) && is_array($values)) {
                    $default_settings[$section] = array_replace($values, $saved_settings[$section]);
                }
            }

            foreach ($saved_settings as $section => $values) {
                if (!isset($default_settings[$section])) {
                    $default_settings[$section] = $values;
                }
            }

            return $default_settings;
        }

        /**
         * Returns visitors IP address
         *
         * @return string $ip
         *
         * @since 1.0.0
         */
        function get_user_IP($fallback = '127.0.0.1') {

            $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';

            // If the IP is in an unexpected format, fallback to a default
            if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
                $ip = $fallback;
            }


            return $ip;
        }

        protected function is_vote_type($type) {
            return in_array($type, array('like', 'dislike'), true);
        }

        protected function parse_vote_count($value) {
            if ($value === '') {
                return 0;
            }
            if ((!is_int($value) && !is_string($value)) || !preg_match('/\A[0-9]+\z/', (string) $value)) {
                return false;
            }

            $digits = ltrim((string) $value, '0');
            $count = (int) $digits;
            return $digits === '' || (string) $count === $digits ? $count : false;
        }

        protected function with_vote_lock($comment_id, $operation, $timeout = 3) {
            global $wpdb;

            // Scope the lock to one site's comment on a shared database server.
            $lock_name = 'cld_vote_' . md5(DB_NAME . ':' . $wpdb->commentmeta . ':' . $comment_id);
            $locked = $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, %d)', $lock_name, $timeout));
            if ((string) $locked !== '1') {
                return false;
            }

            try {
                wp_cache_delete($comment_id, 'comment_meta');
                return $operation();
            } finally {
                wp_cache_delete($comment_id, 'comment_meta');
                $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock_name));
            }
        }

        protected function write_vote_metadata($comment_id, $updates) {
            global $wpdb;

            if (count($updates) === 1) {
                return false !== update_comment_meta($comment_id, key($updates), current($updates));
            }

            // WordPress may have been installed with a nontransactional commentmeta table.
            $engine = $wpdb->get_var($wpdb->prepare(
                'SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s',
                $wpdb->commentmeta
            ));
            if (strtolower((string) $engine) !== 'innodb' || false === $wpdb->query('START TRANSACTION')) {
                return false;
            }

            $committed = false;
            try {
                foreach ($updates as $key => $value) {
                    $written = $value === null
                        ? delete_comment_meta($comment_id, $key)
                        : update_comment_meta($comment_id, $key, $value);
                    if ($written === false) {
                        return false;
                    }
                }
                $committed = false !== $wpdb->query('COMMIT');
                return $committed;
            } finally {
                if (!$committed) {
                    $wpdb->query('ROLLBACK');
                }
            }
        }

        protected function guest_voter_cookie_name() {
            return 'cld_voter_' . COOKIEHASH . '_' . get_current_blog_id();
        }

        protected function is_guest_voter_token($token) {
            return is_string($token) && 1 === preg_match('/\A[A-Za-z0-9]{32}\z/', $token);
        }

        function get_guest_voter_token() {
            $name = $this->guest_voter_cookie_name();
            $token = isset($_COOKIE[$name]) && is_string($_COOKIE[$name]) ? wp_unslash($_COOKIE[$name]) : '';
            // Keep 1.2.6 receipt IDs usable for existing votes and undo.
            if ($this->is_guest_voter_token($token)) {
                return $token;
            }

            $id = substr($token, 0, 32);
            return $this->is_guest_voter_token($id) && hash_equals($this->signed_voter_cookie($id), $token) ? $id : '';
        }

        protected function signed_voter_cookie($id) {
            return $id . '.' . wp_hash($this->guest_voter_cookie_name() . ':' . $id, 'auth');
        }

        protected function has_signed_voter_cookie() {
            $name = $this->guest_voter_cookie_name();
            $id = $this->get_guest_voter_token();
            return $id !== '' && hash_equals($this->signed_voter_cookie($id), wp_unslash($_COOKIE[$name]));
        }

        protected function guest_vote_meta_key($comment_id, $token, $ip) {
            // The key cannot be used to recover the browser token or link votes across comments.
            return 'cld_guest_vote_' . hash('sha256', $comment_id . ':' . $token . ':' . $ip);
        }

        protected function get_active_guest_vote($comment_id, $token, $ip = '') {
            if (!$this->is_guest_voter_token($token)) {
                return null;
            }

            $receipt = get_comment_meta($comment_id, $this->guest_vote_meta_key($comment_id, $token, $ip), true);
            if (!is_array($receipt) || !isset($receipt['type'], $receipt['expires']) || !is_int($receipt['expires'])) {
                return null;
            }
            if ($receipt['type'] !== 'legacy' && !$this->is_vote_type($receipt['type'])) {
                return null;
            }
            if ($receipt['expires'] && $receipt['expires'] <= time()) {
                return null;
            }
            return $receipt;
        }

        function get_guest_vote_type($comment_id, $token, $ip = '') {
            $receipt = $this->get_active_guest_vote($comment_id, $token, $ip);
            return $receipt && $this->is_vote_type($receipt['type']) ? $receipt['type'] : '';
        }

        protected function is_legacy_vote_cookie($name) {
            return isset($_COOKIE[$name]) && in_array($_COOKIE[$name], array('1', 'like', 'dislike'), true);
        }

        function has_legacy_guest_vote($comment_id, $token) {
            if ($this->is_legacy_vote_cookie('cld_' . $comment_id)) {
                return true;
            }
            $receipt = $this->get_active_guest_vote($comment_id, $token);
            return $receipt && $receipt['type'] === 'legacy';
        }

        /**
         * Prints display none
         *
         * @param string $param1
         * @param string $param2
         *
         * @since 1.0.8
         */
        function display_none($param1, $param2) {
            if ($param1 != $param2) {
                echo 'style="display:none"';
            }
        }
    }

    $GLOBALS['cld_library'] = new CLD_Library();
}
