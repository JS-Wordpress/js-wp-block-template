<?php
/**
 * Title: Page not found
 * Slug: jstemplate/not-found
 * Inserter: no
 */
?>
<!-- wp:paragraph {"className":"jstemplate-eyebrow"} -->
<p class="jstemplate-eyebrow"><?php esc_html_e('A little off the trail', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e('This path leads somewhere else.', 'js-wp-block-template'); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p><?php esc_html_e('We could not find this page. Search for what you need or head back to the start.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph -->
<!-- wp:search {"showLabel":false,"buttonUseIcon":true} /-->
<!-- wp:buttons -->
<div class="wp-block-buttons">
	<!-- wp:button -->
	<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to the start', 'js-wp-block-template'); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
