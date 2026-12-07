<?php
/**
 * Title: Footer
 * Slug: jstemplate/footer
 * Categories: footer
 * Description: Local site identity, navigation and search without preset affiliations.
 */
?>
<!-- wp:group {"backgroundColor":"light-gray","align":"full","className":"jstemplate-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull jstemplate-footer has-light-gray-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"align":"wide","className":"jstemplate-footer__inner"} -->
<div class="wp-block-columns alignwide jstemplate-footer__inner"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:site-title {"level":0} /-->

<!-- wp:paragraph -->
<p><?php esc_html_e('News and information from our Jungschar.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"horizontal","flexWrap":"wrap"}} /-->

<!-- wp:search {"showLabel":false,"buttonUseIcon":true} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->