<?php
/**
 * Title: Post summaries and empty state
 * Slug: jstemplate/post-items
 * Inserter: no
 */
?>
<!-- wp:post-template {"layout":{"type":"grid","columnCount":1}} -->
<!-- wp:columns {"className":"jstemplate-story","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-columns jstemplate-story"><!-- wp:column {"width":"80%"} -->
<div class="wp-block-column" style="flex-basis:80%"><!-- wp:post-date {"fontSize":"small"} /-->

<!-- wp:post-title {"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":24} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e('No stories found. Try another search or come back for our next adventure.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
