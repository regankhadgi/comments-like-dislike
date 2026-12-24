<?php defined('ABSPATH') or exit; ?>
<div class="cld-settings-section" data-settings-ref="about" style="display:none;">
	<h3><?php esc_html_e( 'Who we are ?', 'comments-like-dislike' ); ?></h3>
	<p><?php echo wp_kses_post(__( 'We are WP Happy Coders {:)} ,bunch of <strong>WordPress Developers</strong> with enthusiasm towards <strong>WordPress</strong> trying to spread happiness through WordPress by developing some Handy Wordpress Plugins.', 'comments-like-dislike' )); ?></p>
	<p><?php echo wp_kses_post(__( 'If you really liked our plugin then please give us a rating from <a href="https://wordpress.org/support/plugin/comments-like-dislike/reviews/#form" target="_blank">here</a>. That\'s the only way to keep us motivated to make the plugin even better.', 'comments-like-dislike' )); ?></p>
	<p><a href="<?php echo esc_url( 'https://www.facebook.com/wphappycoders' ); ?>" rel="noreferrer"><?php esc_html_e( 'Follow WP Happy Coders on Facebook', 'comments-like-dislike' ); ?></a></p>
</div>
