<?php
defined('ABSPATH') or exit;

if (!class_exists('CLD_Enqueue')) {

    class CLD_Enqueue extends CLD_Library {

        private $frontend_assets_enqueued = false;

        /**
         * Includes all the frontend and backend JS and CSS enqueues
         *
         * @since 1.0.0
         */
        function __construct() {
            parent::__construct();
            add_action('wp_enqueue_scripts', array($this, 'maybe_enqueue_comment_page_assets'));
            add_action('comment_form', array($this, 'enqueue_when_enabled'));
            add_action('cld_enqueue_frontend_assets', array($this, 'register_frontend_assets'));
            add_action('admin_enqueue_scripts', array($this, 'register_backend_assets'));
        }

        function maybe_enqueue_comment_page_assets() {
            if (is_singular() && get_comments_number(get_queried_object_id()) > 0 && !post_password_required(get_queried_object_id())) {
                $this->enqueue_when_enabled();
            }
        }

        function enqueue_when_enabled() {
            if ($this->cld_settings['basic_settings']['status'] == 1) {
                $this->register_frontend_assets();
            }
        }

        function register_frontend_assets() {
            if ($this->frontend_assets_enqueued || is_admin() || is_feed() || (defined('REST_REQUEST') && REST_REQUEST)) {
                return;
            }

            $this->frontend_assets_enqueued = true;
            $cld_settings = $this->get_settings();
            if (empty($cld_settings['design_settings']['disable_fontawesome'])) {
                $fontawesome_url = CLD_CSS_DIR . '/fontawesome/css/all.min.css';
                /**
                 * Filters the fontawesome file being enqueued
                 *
                 * @param string $fontawesome_url
                 * @since 1.0.8
                 */
                $fontawesome_url = apply_filters('cld_fontawesome_url', $fontawesome_url);
                /**
                 * Fontawesome 5 support
                 *
                 * @version 1.0.6
                 */
                wp_enqueue_style('cld-font-awesome', $fontawesome_url, array(), CLD_VERSION);
            }
            if (empty($cld_settings['design_settings']['disable_frontend_css'])) {
                wp_enqueue_style('cld-frontend', CLD_CSS_DIR . '/cld-frontend.css', array(), CLD_VERSION);
                $this->add_custom_styles($cld_settings['design_settings']);
            }
            wp_enqueue_script('cld-frontend', CLD_JS_DIR . '/cld-frontend.js', array('jquery'), CLD_VERSION, true);
            $ajax_nonce = wp_create_nonce('cld-ajax-nonce');

            $js_object = array(
                'admin_ajax_url' => admin_url('admin-ajax.php'),
                'admin_ajax_nonce' => $ajax_nonce,
                'cookie_error' => __('Please allow cookies for this site and try again.', 'comments-like-dislike'),
                'cooldown_error' => __('Another browser on this network recently voted on this comment. Please try again in a minute.', 'comments-like-dislike'),
                'vote_error' => __('Could not update your vote. Please try again.', 'comments-like-dislike'),
            );
            wp_localize_script('cld-frontend', 'cld_js_object', $js_object);
        }

        private function add_custom_styles($design_settings) {
            $selectors = array(
                'icon_color' => 'a.cld-like-dislike-trigger',
                'count_color' => 'span.cld-count-wrap',
                'already_liked_color' => 'a.cld-prevent.cld-undo-trigger',
            );
            $styles = '';
            foreach ($selectors as $setting => $selector) {
                if (!empty($design_settings[$setting]) && is_string($design_settings[$setting]) && sanitize_hex_color($design_settings[$setting])) {
                    $styles .= $selector . ' {color: ' . esc_html($design_settings[$setting]) . ';}' . "\n";
                }
            }
            if ($styles !== '') {
                wp_add_inline_style('cld-frontend', $styles);
            }
        }

        function register_backend_assets($hook) {
            if (!in_array($hook, array('comments_page_comments-like-dislike', 'edit-comments.php', 'comment.php'), true)) {
                return;
            }
            wp_enqueue_style('cld-admin-css', CLD_CSS_DIR . '/cld-backend.css', array(), CLD_VERSION);
            if ($hook !== 'comments_page_comments-like-dislike') {
                return;
            }
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_media();
            wp_enqueue_script('cld-admin-js', CLD_JS_DIR . '/cld-backend.js', array('jquery', 'wp-color-picker'), CLD_VERSION, true);
            $ajax_nonce = wp_create_nonce('cld-backend-ajax-nonce');
            $messages = array('wait' => __('Please wait', 'comments-like-dislike'), 'restore_confirm' => __('Are you sure you want to restore default settings?', 'comments-like-dislike'));
            $js_object = array('admin_ajax_url' => admin_url('admin-ajax.php'), 'admin_ajax_nonce' => $ajax_nonce, 'messages' => $messages);
            wp_localize_script('cld-admin-js', 'cld_admin_js_object', $js_object);
        }
    }

    new CLD_Enqueue();
}
