<?php
/**
 * Title: Image Left, Text Right
 * Slug: jstemplate/image-left-text-right
 * Categories: text
 * Description: A responsive text section with heading and paragraph on the right and an image on the left.
 * Keywords: text, image, heading, paragraph
 * 
 * @package WordPress
 * @subpackage jstemplate
 * @since JS Block Theme 1.0
 */
?>

<!-- wp:group -->
<div class="wp-block-group image-text-section">
    <!-- wp:image {"linkDestination":"none"} -->
    <figure class="wp-block-image">
        <img
            src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/asset1.jpg"
            alt="Bild 1"
        />
    </figure>
    <!-- /wp:image -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group text-content">
        <!-- wp:heading -->
        <h2 class="wp-block-heading"><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-orange-color">Was machen wir?</mark></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph -->
        <p>An diesen Nachmittagen machen wir Spiele oder basteln nützliche Dinge. Wir pflegen Gemeinschaft am Lagerfeuer, singen zusammen und hören biblische Geschichten. Wir veranstalten jedes Jahr tolle Lager und Weekends. Draussen im Wald können wir uns austoben und lernen dabei mit der Natur richtig umzugehen!</p>
        <!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->