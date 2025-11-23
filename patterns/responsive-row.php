<?php

/**
 * Title: Responsive Row example
 * Slug: jstemplate/responsive-row
 * Categories: text, layout
 * Description: A responsive row with two sections
 * Keywords: text, layout, responsive, row
 * 
 * @package WordPress
 * @subpackage jstemplate
 * @since JS Block Theme 1.0
 */
?>
<!-- wp:group {"className":"responsive-row","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
<div class="wp-block-group responsive-row"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20","padding":{"top":"0","bottom":"0"}}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
    <div class="wp-block-group" style="padding-top:0;padding-bottom:0"><!-- wp:heading -->
        <h2 class="wp-block-heading">Tituskirche (TiKi)</h2>
        <!-- /wp:heading -->

        <!-- wp:image {"width":"100%","linkDestination":"none"} -->
        <figure class="wp-block-image size-large is-resized">
            <img
                src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/asset1.jpg"
                alt="Bild 1" />
        </figure>
        <!-- /wp:image -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading">Schützenhaus Wallisellen</h2>
        <!-- /wp:heading -->

        <!-- wp:image {"width":"100%","linkDestination":"none"} -->
        <figure class="wp-block-image size-large is-resized">
            <img
                src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/asset1.jpg"
                alt="Bild 2" />
        </figure>
        <!-- /wp:image -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->