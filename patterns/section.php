<?php
/**
 * Title: Paragraph with Heading
 * Slug: jstemplate/section
 * Categories: text, layout
 * Description: A text section with heading
 * Keywords: text, layout
 * 
 * @package WordPress
 * @subpackage jstemplate
 * @since JS Block Theme 1.0
 */
?>

<!-- wp:group {"className":"text-content","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","justifyContent":"left","contentSize":"100%"}} -->
<div class="wp-block-group">
    <!-- wp:heading {"textAlign":"left"} -->
    <h2 class="wp-block-heading"><mark style="background-color:rgba(0, 0, 0, 0)"
            class="has-inline-color has-blue-color">Wo treffen wir uns?</mark></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph -->
    <p>Die verschiedenen Gruppen treffen sich entweder beim Schützenhaus Wallisellen auf dem Tambel oder bei der
        Tituskirche der FEG Wallisellen. Den jeweiligen Treffpunkt findest du im Programm.</p>
    <!-- /wp:paragraph -->
</div>
<!-- /wp:group -->