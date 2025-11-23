<?php
/**
 * Title: Banner for Header
 * Slug: jstemplate/banner-for-header
 * Categories: header
 * Description: A responsive banner.
 * Keywords: header
 * 
 * @package WordPress
 * @subpackage jstemplate
 * @since JS Block Theme 1.0
 */
?>

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
<div class="wp-block-group">
    <!-- wp:cover {"url":"<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/banner.jpg","dimRatio":50,"overlayColor":"black","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0},"minHeight":278,"minHeightUnit":"px","layout":{"type":"default"}} -->
    <div class="wp-block-cover" style="min-height:278px">
        <span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim"></span>
        <img class="wp-block-cover__image-background" 
            alt="" 
            src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/banner.jpg" 
            style="object-position:50% 0%" 
            data-object-fit="cover" 
            data-object-position="50% 0%" 
        />
        <div class="wp-block-cover__inner-container">
            <!-- wp:paragraph {"align":"center","placeholder":"Write title…","fontSize":"x-large","fontFamily":"sour-gummy-variable"} -->
            <p class="has-text-align-center has-sour-gummy-variable-font-family has-x-large-font-size"><strong>Jungschi Power!!!</strong></p>
            <!-- /wp:paragraph -->
        </div>
    </div>
    <!-- /wp:cover -->
</div>
<!-- /wp:group -->