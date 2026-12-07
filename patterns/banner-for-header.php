<?php
/**
 * Title: Outdoor introduction
 * Slug: jstemplate/banner-for-header
 * Description: An editable photograph, introduction and first-visit links.
 * Inserter: no
 * Keep the WordPress 6.7 span-before-image order for supported editor versions.
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url(get_theme_file_uri('assets/images/banner.jpg')); ?>","dimRatio":60,"overlayColor":"black","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.75},"minHeight":420,"textColor":"white","align":"full","className":"jstemplate-banner","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull jstemplate-banner has-white-color has-text-color" style="min-height:420px"><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url(get_theme_file_uri('assets/images/banner.jpg')); ?>" style="object-position:50% 75%" data-object-fit="cover" data-object-position="50% 75%"/><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1,"textColor":"white"} -->
<h1 class="wp-block-heading has-white-color has-text-color"><?php esc_html_e('This is Jungschar!', 'js-wp-block-template'); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Spending time outside, discovering new things and making friends. Our Jungschar brings children and young people together.', 'js-wp-block-template'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"blue","textColor":"white"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-blue-background-color has-text-color has-background wp-element-button" href="#wer-wir-sind"><?php esc_html_e('Get to know us', 'js-wp-block-template'); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"white","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-white-color has-text-color wp-element-button" href="#mitmachen"><?php esc_html_e('Your first visit', 'js-wp-block-template'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->