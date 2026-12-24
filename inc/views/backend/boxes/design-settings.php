<?php defined('ABSPATH') or exit; ?>
<div class="cld-settings-section" data-settings-ref="design" style="display:none;">
	<div class="cld-field-wrap">
		<label><?php esc_html_e('Choose Template', 'comments-like-dislike'); ?></label>
		<div class="cld-field">
			<select name="cld_settings[design_settings][template]" class="cld-form-field cld-template-dropdown">
				<?php
				/**
				 * Filters total number or templates
				 * 
				 * @param int 
				 * 
				 * @since 1.0.0
				 */
				$cld_total_templates = apply_filters('cld_total_templates', 4);
				for ($i = 1; $i <= $cld_total_templates; $i++) {
				?>
					<option value="template-<?php echo (int) $i; ?>" <?php selected($cld_settings['design_settings']['template'], 'template-' . $i); ?>><?php echo esc_html__('Template ', 'comments-like-dislike') . (int) $i; ?></option>
				<?php
				}
				?>
				<option value="custom" <?php selected($cld_settings['design_settings']['template'], 'custom'); ?>><?php esc_html_e('Custom Template', 'comments-like-dislike'); ?></option>
			</select>
			<div class="cld-template-previews-wrap">
				<?php for ($i = 1; $i <= 4; $i++) {
				?>
					<div class="cld-each-template-preview" <?php if ('template-' . $i != $cld_settings['design_settings']['template']) { ?>style="display:none" <?php } ?> data-template-ref="template-<?php echo (int) $i; ?>"><img src="<?php echo esc_url(CLD_IMG_DIR . '/template-previews/template-' . $i . '.jpeg'); ?>" /></div>
				<?php
				}

				/**
				 * Fires on backend template preview
				 * 
				 * Useful to add additional templates in backend
				 * 
				 * @param array $cld_settings
				 * 
				 * @since 1.0.0
				 * 
				 */
				do_action('cld_template_previews', $cld_settings);
				?>

			</div>
		</div>
	</div>
	<div class="cld-custom-ref" <?php if ($cld_settings['design_settings']['template'] != 'custom') { ?>style="display:none" <?php } ?>>
		<div class="cld-field-wrap">
			<label><?php esc_html_e('Like Icon', 'comments-like-dislike'); ?></label>
			<div class="cld-field">
				<input type="text" name="cld_settings[design_settings][like_icon]" class="cld-form-field" value="<?php echo esc_url($cld_settings['design_settings']['like_icon']) ?>" />
				<input type="button" class="button-primary cld-file-uploader" value="<?php esc_attr_e('Upload Icon', 'comments-like-dislike'); ?>" />
				<span class="cld-preview-holder">
					<?php if ($cld_settings['design_settings']['like_icon'] != '') { ?>
						<img src="<?php echo esc_url($cld_settings['design_settings']['like_icon']); ?>" />
					<?php } ?>
				</span>
			</div>
		</div>
		<div class="cld-field-wrap">
			<label><?php esc_html_e('Dislike Icon', 'comments-like-dislike'); ?></label>
			<div class="cld-field">
				<input type="text" name="cld_settings[design_settings][dislike_icon]" class="cld-form-field" value="<?php echo esc_url($cld_settings['design_settings']['dislike_icon']) ?>" />
				<input type="button" class="button-primary cld-file-uploader" value="<?php esc_attr_e('Upload Icon', 'comments-like-dislike'); ?>" />
				<span class="cld-preview-holder"><?php if ($cld_settings['design_settings']['dislike_icon'] != '') { ?><img src="<?php echo esc_url($cld_settings['design_settings']['dislike_icon']); ?>" /><?php } ?></span>
			</div>
		</div>
	</div>
	<div class="cld-field-wrap cld-template-ref" <?php if ($cld_settings['design_settings']['template'] == 'custom') { ?>style="display:none" <?php } ?>>
		<label><?php esc_html_e('Icon Color', 'comments-like-dislike'); ?></label>
		<div class="cld-field">
			<input type="text" name="cld_settings[design_settings][icon_color]" class="cld-form-field cld-colorpicker" value="<?php echo esc_attr($cld_settings['design_settings']['icon_color']) ?>" />
		</div>
	</div>
	<div class="cld-field-wrap">
		<label><?php esc_html_e('Count Color', 'comments-like-dislike'); ?></label>
		<div class="cld-field">
			<input type="text" name="cld_settings[design_settings][count_color]" class="cld-form-field cld-colorpicker" value="<?php echo esc_attr($cld_settings['design_settings']['count_color']) ?>" />
		</div>
	</div>
	<div class="cld-field-wrap">
		<label><?php esc_html_e('Already Liked Color', 'comments-like-dislike'); ?></label>
		<div class="cld-field">
			<input type="text" name="cld_settings[design_settings][already_liked_color]" class="cld-form-field cld-colorpicker" value="<?php echo (!empty($cld_settings['design_settings']['already_liked_color'])) ? esc_attr($cld_settings['design_settings']['already_liked_color']) : ''; ?>" />
		</div>
	</div>
	<div class="cld-field-wrap">
		<label for="cld-disable-frontend-css"><?php esc_html_e('Disable voting stylesheet', 'comments-like-dislike'); ?></label>
		<div class="cld-field">
			<input type="checkbox" id="cld-disable-frontend-css" name="cld_settings[design_settings][disable_frontend_css]" class="cld-form-field" value="1" <?php checked(!empty($cld_settings['design_settings']['disable_frontend_css'])); ?> />
			<p class="description"><?php esc_html_e('Use your theme for button layout and colors. Voting scripts and Font Awesome are controlled separately.', 'comments-like-dislike'); ?></p>
		</div>
	</div>
	<div class="cld-field-wrap">
		<label><?php esc_html_e('Disable Fontawesome', 'comments-like-dislike'); ?></label>
		<div class="cld-field">
			<input type="checkbox" name="cld_settings[design_settings][disable_fontawesome]" class="cld-form-field" value="1" <?php echo (!empty($cld_settings['design_settings']['disable_fontawesome'])) ? 'checked="checked"' : ''; ?> />
			<p class="description"><?php esc_html_e('Please check to disable fontawesome from loading in the frontend', 'comments-like-dislike'); ?></p>
		</div>
	</div>
</div>