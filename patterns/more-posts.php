<?php
/**
 * Title: More stories carousel
 * Slug: jstemplate/more-posts
 * Inserter: no
 */
?>
<!-- wp:query {"namespace":"jstemplate/more-posts","query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"jstemplate-more-posts"} -->
<div class="wp-block-query alignwide jstemplate-more-posts">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e('More stories', 'js-wp-block-template'); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","textColor":"muted"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e('Scroll sideways for more stories.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-template {"className":"jstemplate-carousel","layout":{"type":"default"}} -->
<!-- wp:group {"className":"jstemplate-post-card","layout":{"type":"default"}} -->
<div class="wp-block-group jstemplate-post-card">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10"} /-->
<!-- wp:group {"className":"jstemplate-post-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group jstemplate-post-card__body">
<!-- wp:post-date {"fontSize":"small"} /-->
<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->
<!-- wp:post-excerpt {"excerptLength":18} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e('No other posts yet.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
