<?php
/**
 * Title: Two practical information sections
 * Slug: jstemplate/responsive-row
 * Categories: jstemplate_text
 * Description: Two editable information sections that stack on small screens.
 */
?>
<!-- wp:columns {"align":"wide","className":"responsive-row"} -->
<div class="wp-block-columns alignwide responsive-row"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e('Your first visit', 'js-wp-block-template'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Explain which ages can join, what to bring and whether families should get in touch beforehand.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e('Good to know', 'js-wp-block-template'); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Add practical details about clothing, weather, costs and a contact for questions.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->