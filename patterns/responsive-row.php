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

        <!-- wp:html -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4347.306954066146!2d8.6051508868838!3d47.411554826494246!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x479aa1b205dec79b%3A0x3ed75e1d62894291!2sSpitzackerstrasse%2012%2C%208304%20Wallisellen!5e1!3m2!1sen!2sch!4v1762871047551!5m2!1sen!2sch" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <!-- /wp:html -->
    </div>
    <!-- /wp:group -->

    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap","justifyContent":"stretch"}} -->
    <div class="wp-block-group"><!-- wp:heading -->
        <h2 class="wp-block-heading">Schützenhaus Wallisellen</h2>
        <!-- /wp:heading -->

        <!-- wp:html -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4346.364630060118!2d8.59195840427767!3d47.42297161025035!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x479aa0386a769467%3A0xbd5647312d1a8423!2sSch%C3%BCtzenhaus%20Wallisellen!5e1!3m2!1sen!2sch!4v1762871204747!5m2!1sen!2sch" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <!-- /wp:html -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->