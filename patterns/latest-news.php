<?php
/**
 * Title: Latest news for a landing page
 * Slug: jstemplate/latest-news
 * Inserter: no
 */
?>
<?php include get_theme_file_path('patterns/news-heading.php'); ?>
<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"jstemplate-post-list"} -->
<div class="wp-block-query alignwide jstemplate-post-list">
<?php include get_theme_file_path('patterns/post-items.php'); ?>
</div>
<!-- /wp:query -->
