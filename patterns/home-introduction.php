<?php
/**
 * Title: Homepage or posts-index introduction
 * Slug: jstemplate/home-introduction
 * Inserter: no
 */
?>
<?php if (get_option('show_on_front') === 'page') : ?>
<!-- wp:heading {"level":1,"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<h1 class="wp-block-heading alignwide" style="margin-top:var(--wp--preset--spacing--60)"><?php esc_html_e('News', 'js-wp-block-template'); ?></h1>
<!-- /wp:heading -->
<?php else : ?>
<?php include get_theme_file_path('patterns/landing-content.php'); ?>
<?php include get_theme_file_path('patterns/news-heading.php'); ?>
<?php endif; ?>
