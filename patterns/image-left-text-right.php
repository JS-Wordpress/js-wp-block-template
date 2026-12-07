<?php
/**
 * Title: Outdoor photograph and text
 * Slug: jstemplate/image-left-text-right
 * Categories: jstemplate_text
 * Description: A replaceable photograph and a short activity introduction.
 */
?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"image-text-section"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center image-text-section"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_theme_file_uri('assets/images/asset1.jpg')); ?>" alt="<?php esc_attr_e('Marshmallows roasting over a small campfire.', 'js-wp-block-template'); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e('Small adventures. Shared stories.', 'js-wp-block-template'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Time outside brings us together. From an afternoon of games to a few days at camp, the best memories are the ones we make together.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->