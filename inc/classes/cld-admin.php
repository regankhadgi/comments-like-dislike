<?php

defined('ABSPATH') or die('No script kiddies please!!');

if (!class_exists('CLD_Admin')) {

    class CLD_Admin extends CLD_Library {

        function __construct() {
            parent::__construct();
            add_action('admin_menu', array($this, 'cld_admin_menu'));

            /**
             * Plugin Settings link in plugins screen
             *
             */
            add_filter('plugin_action_links_' . CLD_BASENAME, array($this, 'add_setting_link'));

            /**
             * Settings save action
             */
            add_action('wp_ajax_cld_settings_save_action', array($this, 'save_settings'));
            add_action('wp_ajax_nopriv_cld_settings_save_action', array($this, 'no_permission'));

            /**
             * Settings restore action
             */
            add_action('wp_ajax_cld_settings_restore_action', array($this, 'restore_settings'));
            add_action('wp_ajax_nopriv_cld_settings_restore_action', array($this, 'no_permission'));

            /**
             * Add like dislike columns in comments section
             *
             * @since 1.0.5
             */
            add_filter('manage_edit-comments_columns', array($this, 'add_like_dislike_column'));

            /**
             * Display Like Dislike count in each column
             *
             * @since 1.0.5
             */
            add_filter('manage_comments_custom_column', array($this, 'display_like_dislike_values'), 10, 2);

            /**
             * Count Info Meta Box
             */
            add_action('add_meta_boxes', array($this, 'render_count_info_metabox'));

            /**
             * Save comments like dislike meta box
             */
            add_action('edit_comment', array($this, 'save_cld_metabox'));
        }

        function cld_admin_menu() {
            add_comments_page(__('Comments Like Dislike', 'comments-like-dislike'), __('Comments Like Dislike', 'comments-like-dislike'), 'manage_options', 'comments-like-dislike', array($this, 'cld_settings'));
        }

        function cld_settings() {
            include(CLD_PATH . 'inc/views/backend/settings.php');
        }

        function save_settings() {
            $nonce = isset($_POST['_wpnonce']) && is_string($_POST['_wpnonce']) ? sanitize_text_field(wp_unslash($_POST['_wpnonce'])) : '';
            if (!wp_verify_nonce($nonce, 'cld-backend-ajax-nonce') || !current_user_can('manage_options')) {
                $this->no_permission();
            }

            $posted_settings = isset($_POST['settings_data']) && is_string($_POST['settings_data']) ? wp_unslash($_POST['settings_data']) : '';
            parse_str($posted_settings, $settings_data);
            if (empty($settings_data['cld_settings']) || !is_array($settings_data['cld_settings'])) {
                die(esc_html__('Invalid settings data.', 'comments-like-dislike'));
            }

            $url_fields = array(
                'basic_settings' => array('login_link'),
                'design_settings' => array('like_icon', 'dislike_icon'),
            );
            $cld_settings = array();
            foreach ($settings_data['cld_settings'] as $section => $values) {
                if (!is_array($values)) {
                    $cld_settings[$section] = sanitize_text_field($values);
                    continue;
                }
                $cld_settings[$section] = array();
                foreach ($values as $field => $value) {
                    if ($section === 'design_settings' && in_array($field, array('icon_color', 'count_color', 'already_liked_color'), true)) {
                        $cld_settings[$section][$field] = is_string($value) ? (string) sanitize_hex_color($value) : '';
                        continue;
                    }
                    $is_url = isset($url_fields[$section]) && in_array($field, $url_fields[$section], true);
                    $cld_settings[$section][$field] = $is_url && is_string($value) ? esc_url_raw($value) : sanitize_text_field($value);
                }
            }

            /**
             * Fires before storing the settings array into database
             *
             * @param type array $settings_data - before sanitization
             * @param type array $cld_settings - after sanitization
             *
             * @since 1.0.0
             */
            do_action('cld_before_save_settings', $settings_data, $cld_settings);

            /**
             * Filters the settings stored in the database
             *
             * @param type array $cld_settings
             *
             * @since 1.0.0
             */
            update_option('cld_settings', apply_filters('cld_settings', $cld_settings));
            die(esc_html__('Settings saved successfully', 'comments-like-dislike'));
        }

        function no_permission() {
            die('No script kiddies please!!');
        }

        function restore_settings() {
            $nonce = isset($_POST['_wpnonce']) && is_string($_POST['_wpnonce']) ? sanitize_text_field(wp_unslash($_POST['_wpnonce'])) : '';
            if (wp_verify_nonce($nonce, 'cld-backend-ajax-nonce') && current_user_can('manage_options')) {
                $default_settings = $this->get_default_settings();
                update_option('cld_settings', $default_settings);
                die(esc_html__('Settings restored successfully.Redirecting...', 'comments-like-dislike'));
            } else {
                die('No script kiddies please!!');
            }
        }

        /**
         * Adds settings link
         *
         * @since 1.0.0
         */
        function add_setting_link($links) {
            $settings_link = array(
                '<a href="' . admin_url('edit-comments.php?page=comments-like-dislike') . '">' . esc_html__('Settings', 'comments-like-dislike') . '</a>',
            );
            return array_merge($links, $settings_link);
        }

        function add_like_dislike_column($columns) {
            $cld_settings = $this->cld_settings;
            if (empty($cld_settings['basic_settings']['hide_like_dislike_admin'])) {
                $columns['cld_like_column'] = __('Likes', 'comments-like-dislike');
                $columns['cld_dislike_column'] = __('Dislikes', 'comments-like-dislike');
            }
            return $columns;
        }

        function display_like_dislike_values($column, $comment_id) {
            if ('cld_like_column' == $column) {
                $like_count = get_comment_meta($comment_id, 'cld_like_count', true);
                if (empty($like_count)) {
                    $like_count = 0;
                }
                echo (int) $this->parse_vote_count($like_count);
            }
            if ('cld_dislike_column' == $column) {
                $dislike_count = get_comment_meta($comment_id, 'cld_dislike_count', true);
                if (empty($dislike_count)) {
                    $dislike_count = 0;
                }
                echo (int) $this->parse_vote_count($dislike_count);
            }
        }

        function render_count_info_metabox() {
            add_meta_box('cld-count-info', esc_html__('Comments Like Dislike', 'comments-like-dislike'), array($this, 'render_count_info_html'), 'comment', 'normal');
        }

        function render_count_info_html($comment) {
            $comment_id = $comment->comment_ID;
            $like_count = get_comment_meta($comment_id, 'cld_like_count', true);
            $dislike_count = get_comment_meta($comment_id, 'cld_dislike_count', true);
            include(CLD_PATH . '/inc/views/backend/cld-metabox.php');
        }

        function save_cld_metabox($comment_id) {
            $nonce_name = isset($_POST['cld_metabox_nonce_field']) ? sanitize_text_field(wp_unslash($_POST['cld_metabox_nonce_field'])) : '';
            $nonce_action = 'cld_metabox_nonce';

            // Check if nonce is valid.
            if (!wp_verify_nonce($nonce_name, $nonce_action) || !current_user_can('edit_comment', $comment_id)) {
                return;
            }


            if (isset($_POST['cld_like_count'], $_POST['cld_dislike_count']) && is_string($_POST['cld_like_count']) && is_string($_POST['cld_dislike_count'])) {
                $cld_like_count = sanitize_text_field(wp_unslash($_POST['cld_like_count']));
                $cld_dislike_count = sanitize_text_field(wp_unslash($_POST['cld_dislike_count']));
                if ($this->parse_vote_count($cld_like_count) !== false && $this->parse_vote_count($cld_dislike_count) !== false) {
                    $this->with_vote_lock($comment_id, function () use ($comment_id, $cld_like_count, $cld_dislike_count) {
                        $counts = array('cld_like_count' => $cld_like_count, 'cld_dislike_count' => $cld_dislike_count);
                        foreach ($counts as $key => $count) {
                            if ($count === get_comment_meta($comment_id, $key, true)) {
                                unset($counts[$key]);
                            }
                        }
                        if ($counts) {
                            $this->write_vote_metadata($comment_id, $counts);
                        }
                    });
                }
            }
            return $comment_id;
        }
    }

    new CLD_Admin();
}
