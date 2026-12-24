<?php defined('ABSPATH') or exit; ?>
<div class="cld-settings-section" data-settings-ref="basic">
    <div class="cld-field-wrap">
        <label><?php esc_html_e('Status', 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <input type="checkbox" name="cld_settings[basic_settings][status]" class="cld-form-field" value="1" <?php checked($cld_settings['basic_settings']['status'], true); ?>/>
            <p class="description"><?php esc_html_e('Please check to enable comments like and dislike in frontend', 'comments-like-dislike'); ?></p>
        </div>
    </div>
    <div class="cld-field-wrap">
        <label><?php esc_html_e('Like Dislike Positiion', 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <select name="cld_settings[basic_settings][like_dislike_position]" class="cld-form-field">
                <option value="after" <?php selected($cld_settings['basic_settings']['like_dislike_position'], 'after'); ?>><?php esc_html_e('After Comment', 'comments-like-dislike'); ?></option>
                <option value="before" <?php selected($cld_settings['basic_settings']['like_dislike_position'], 'before'); ?>><?php esc_html_e('Before Comment', 'comments-like-dislike'); ?></option>
            </select>
        </div>
    </div>
    <div class="cld-field-wrap">
        <label><?php esc_html_e('Like Dislike Display', 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <select name="cld_settings[basic_settings][like_dislike_display]" class="cld-form-field">
                <option value="both" <?php selected($cld_settings['basic_settings']['like_dislike_display'], 'both'); ?>><?php esc_html_e('Display Both', 'comments-like-dislike'); ?></option>
                <option value="like_only" <?php selected($cld_settings['basic_settings']['like_dislike_display'], 'like_only'); ?>><?php esc_html_e('Display Like Only', 'comments-like-dislike'); ?></option>
                <option value="dislike_only" <?php selected($cld_settings['basic_settings']['like_dislike_display'], 'dislike_only'); ?>><?php esc_html_e('Display Dislike Only', 'comments-like-dislike'); ?></option>
            </select>
            <p class="description"><?php esc_html_e('Please choose where you want to display the like dislike buttons', 'comments-like-dislike'); ?></p>
        </div>
    </div>
    <div class="cld-field-wrap">
        <label><?php esc_html_e('Like Dislike Restriction', 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <select name="cld_settings[basic_settings][like_dislike_resistriction]" class="cld-form-field cld-toggle-trigger" data-toggle-class="cld-login-link">
                <option value="cookie" <?php selected($cld_settings['basic_settings']['like_dislike_resistriction'], 'cookie'); ?>><?php esc_html_e('Cookie Restriction', 'comments-like-dislike'); ?></option>
                <option value="ip" <?php selected($cld_settings['basic_settings']['like_dislike_resistriction'], 'ip'); ?>><?php esc_html_e('IP Restriction', 'comments-like-dislike'); ?></option>
                <option value="user" <?php selected($cld_settings['basic_settings']['like_dislike_resistriction'], 'user'); ?>><?php esc_html_e('Logged In User Restriction', 'comments-like-dislike'); ?></option>
                <option value="no" <?php selected($cld_settings['basic_settings']['like_dislike_resistriction'], 'no'); ?>><?php esc_html_e('No Restriction', 'comments-like-dislike'); ?></option>
            </select>
            <p class="description"><?php esc_html_e('Please choose the restriction you want to assign to likers and dislikers', 'comments-like-dislike'); ?></p>
        </div>
    </div>
    <div class="cld-field-wrap cld-login-link" data-toggle-value="user" <?php $this->display_none($cld_settings['basic_settings']['like_dislike_resistriction'], 'user'); ?>>
        <label><?php esc_html_e('Login Link', 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <input type="text" name="cld_settings[basic_settings][login_link]" class="cld-form-field" value="<?php echo (!empty($cld_settings['basic_settings']['login_link'])) ? esc_url($cld_settings['basic_settings']['login_link']) : ''; ?>"/>
            <p class="description"><?php esc_html_e('Please enter the login link where users will be redirected while trying to like or dislike without logging in. Please leave blank if you don\'t want to redirect users to login page.', 'comments-like-dislike'); ?></p>
        </div>
    </div>
    <div class="cld-field-wrap">
        <label><?php esc_html_e('Like Dislike Display Order', 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <select name="cld_settings[basic_settings][display_order]" class="cld-form-field">
                <option value="like-dislike" <?php selected($cld_settings['basic_settings']['display_order'], 'like-dislike'); ?>><?php esc_html_e('Like Dislike', 'comments-like-dislike'); ?></option>
                <option value="dislike-like" <?php selected($cld_settings['basic_settings']['display_order'], 'dislike-like'); ?>><?php esc_html_e('Dislike Like', 'comments-like-dislike'); ?></option>
            </select>
        </div>
    </div>
    <div class="cld-field-wrap">
        <label><?php esc_html_e("Like hover text", 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <input type="text" name="cld_settings[basic_settings][like_hover_text]" class="cld-form-field" value="<?php echo isset($cld_settings['basic_settings']['like_hover_text']) ? esc_attr($cld_settings['basic_settings']['like_hover_text']) : ''; ?>" placeholder="<?php esc_attr_e("Like", 'comments-like-dislike'); ?>"/>
        </div>
    </div>
    <div class="cld-field-wrap">
        <label><?php esc_html_e("Dislike hover text", 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <input type="text" name="cld_settings[basic_settings][dislike_hover_text]" class="cld-form-field" value="<?php echo isset($cld_settings['basic_settings']['dislike_hover_text']) ? esc_attr($cld_settings['basic_settings']['dislike_hover_text']) : ''; ?>" placeholder="<?php esc_attr_e('Dislike', 'comments-like-dislike'); ?>"/>
        </div>
    </div>
    <div class="cld-field-wrap">
        <label><?php esc_html_e('Hide Like Dislike Column in Admin', 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <input type="checkbox" name="cld_settings[basic_settings][hide_like_dislike_admin]" class="cld-form-field" value="1" <?php echo (!empty($cld_settings['basic_settings']['hide_like_dislike_admin'])) ? 'checked="checked"' : ''; ?>/>
            <p class="description"><?php esc_html_e('Please check if you want to hide  the like dislike column from comments list table in admin screen.', 'comments-like-dislike'); ?></p>
        </div>
    </div>
    <div class="cld-field-wrap">
        <label><?php esc_html_e('Display 0(Zero) by default', 'comments-like-dislike'); ?></label>
        <div class="cld-field">
            <input type="checkbox" name="cld_settings[basic_settings][display_zero]" class="cld-form-field" value="1" <?php echo (!empty($cld_settings['basic_settings']['display_zero'])) ? 'checked="checked"' : ''; ?>/>
            <p class="description"><?php esc_html_e('Please check if you want to show 0 for no likes and dislikes', 'comments-like-dislike'); ?></p>
        </div>
    </div>
</div>