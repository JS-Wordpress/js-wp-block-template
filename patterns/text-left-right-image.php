<?php
/**
 * Title: Text and outdoor photograph
 * Slug: jstemplate/text-left-right-image
 * Categories: jstemplate_text
 * Description: An introduction with text on the left and a replaceable photograph.
 */
?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"text-image-section"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center text-image-section"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e('Room to explore.', 'js-wp-block-template'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e('A woodland game, a new friendship, something made with your own hands. There is space here to try things out and be yourself.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url(get_theme_file_uri('assets/images/banner.jpg')); ?>" alt="<?php esc_attr_e('A sunlit woodland clearing with a path and picnic tables.', 'js-wp-block-template'); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->