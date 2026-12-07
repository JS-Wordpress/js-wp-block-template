<?php
/**
 * Title: Inherited posts and pagination
 * Slug: jstemplate/post-list
 * Inserter: no
 */
?>
<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","className":"jstemplate-post-list"} -->
<div class="wp-block-query alignwide jstemplate-post-list">
<?php include get_theme_file_path('patterns/post-items.php'); ?>
	<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
		<!-- wp:query-pagination-previous /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next /-->
	<!-- /wp:query-pagination -->
</div>
<!-- /wp:query -->
