<?php

/**
 * Title: Header Navigation
 * Slug: jstemplate/header
 * Categories: header
 * Description: A responsive header with logo and navigation menu.
 * Keywords: header, navigation, menu
 * 
 * @package WordPress
 * @subpackage jstemplate
 * @since JS Block Theme 1.0
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"left":"var:preset|spacing|30","right":"var:preset|spacing|30","top":"0","bottom":"0"},"blockGap":"0"},"position":{"type":"sticky","top":"0px"}},"backgroundColor":"white","fontFamily":"montserrat","layout":{"type":"flex","orientation":"horizontal","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background has-montserrat-font-family" style="padding-top:0;padding-right:var(--wp--preset--spacing--30);padding-bottom:0;padding-left:var(--wp--preset--spacing--30);">
	<!-- wp:navigation {"icon":"menu","style":{"spacing":{"margin":{"top":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","setCascadingProperties":true,"justifyContent":"left","orientation":"horizontal"}} /-->

	<!-- wp:image {"lightbox":{"enabled":false},"width":"150px","aspectRatio":"4/3","scale":"contain","linkDestination":"custom"} -->
	<figure class="wp-block-image is-resized">
		<a href="/">
		<img
			alt="Site Logo"
			src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo.png"
			style="aspect-ratio:4/3;object-fit:contain;width:150px" />
		</a>
	</figure>
	<!-- /wp:image -->
</div>
<!-- /wp:group -->