<?php
/**
 * Title: Text Left, Right Image
 * Slug: jstemplate/text-left-right-image
 * Categories: text
 * Description: A responsive text section with heading and paragraph on the left and an image on the right.
 * Keywords: text, image, heading, paragraph
 * 
 * @package WordPress
 * @subpackage jstemplate
 * @since JS Block Theme 1.0
 */
?>

<!-- wp:group -->
<div class="wp-block-group text-image-section">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group text-content">
            <!-- wp:heading -->
            <h2 class="wp-block-heading"><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-blue-color">Wer sind wir?</mark></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Wir von der Jungschar Wallisellen bestehen aus drei Gruppen und bieten ein Programm für Mädchen und Knaben zwischen 5 und 15 Jahren, die sich regelmässig alle 14 Tage treffen.<br><br>Die Tigerlis sind für Kids vom Kindergarten bis zur zweiten Klasse, die Pumas von der dritten bis zur sechsten Klasse und wer bereits in die Oberstufe geht, der ist bei den Lions herzlich willkommen.</p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

    <!-- wp:image {"width":"500px","linkDestination":"none"} -->
    <figure class="wp-block-image size-large is-resized">
        <img 
            src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/asset1.jpg" 
            alt="Bild 2"
        />
    </figure>
    <!-- /wp:image -->
</div>
<!-- /wp:group -->