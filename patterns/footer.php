<?php

/**
 * Title: Footer
 * Slug: jstemplate/footer
 * Categories: footer
 * Description: A responsive footer
 * 
 * @package WordPress
 * @subpackage jstemplate
 * @since JS Block Theme 1.0
 */
?>
<!-- wp:group {"tagName":"footer","style":{"elements":{"link":{"color":{"text":"var:preset|color|light-gray"}}},"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"dark-navy","textColor":"light-gray","layout":{"type":"default"}} -->
<footer class="wp-block-group has-light-gray-color has-dark-navy-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50)"><!-- wp:group {"className":"responsive-row","style":{"spacing":,"style":{"spacing":{"blockGap":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group responsive-row"><!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"5px"}},"fontFamily":"montserrat","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
		<div class="wp-block-group has-montserrat-font-family" style="margin-top:0;margin-bottom:0"><!-- wp:heading {"level":5,"fontFamily":"montserrat"} -->
			<h5 class="wp-block-heading has-montserrat-font-family">Kontakt</h5>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fit","flexSize":null}},"fontSize":"small","fontFamily":"montserrat"} -->
			<p class="has-montserrat-font-family has-small-font-size">XY v/o Jungschi-Namen</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"},"layout":{"selfStretch":"fit","flexSize":null}},"fontFamily":"montserrat"} -->
			<p class="has-montserrat-font-family" style="font-size:13px">XY@jswallisellen.ch</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"},"layout":{"selfStretch":"fit","flexSize":null}},"fontFamily":"montserrat"} -->
			<p class="has-montserrat-font-family" style="font-size:13px"></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"},"layout":{"selfStretch":"fit","flexSize":null}},"fontFamily":"montserrat"} -->
			<p class="has-montserrat-font-family" style="font-size:13px"></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"5px"}},"fontFamily":"montserrat","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
		<div class="wp-block-group has-montserrat-font-family" style="margin-top:0;margin-bottom:0"><!-- wp:heading {"level":5,"fontFamily":"montserrat"} -->
			<h5 class="wp-block-heading has-montserrat-font-family">Links</h5>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"layout":{"selfStretch":"fit","flexSize":null}},"fontSize":"small","fontFamily":"montserrat"} -->
			<p class="has-montserrat-font-family has-small-font-size"><a href="http://www.besj.ch/">BESJ</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"},"layout":{"selfStretch":"fit","flexSize":null}},"fontFamily":"montserrat"} -->
			<p class="has-montserrat-font-family" style="font-size:13px"><a href="http://www.feg-wallisellen.ch/home/">FEG Wallisellen</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"},"layout":{"selfStretch":"fit","flexSize":null}},"fontFamily":"montserrat"} -->
			<p class="has-montserrat-font-family" style="font-size:13px"><a href="http://cckj.ch/">Charta christlicher Jugendarbeit</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"13px"},"layout":{"selfStretch":"fit","flexSize":null}},"fontFamily":"montserrat"} -->
			<p class="has-montserrat-font-family" style="font-size:13px"><a href="https://www.projuventute.ch/">Pro Juventute</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:image {"width":"100px","scale":"contain","linkDestination":"custom"} -->
			<figure class="wp-block-image is-resized">
				<a href="http://www.besj.ch/">
				<img
					alt="Site Logo"
					src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/besj-logo.png"
					style="object-fit:contain;width:100px" />
				</a>
			</figure>
			<!-- /wp:image -->

			<!-- wp:image {"width":"100px","aspectRatio":"4/3","scale":"contain","linkDestination":"custom"} -->
			<figure class="wp-block-image is-resized">
				<a href="/">
				<img
					alt="Site Logo"
					src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo.png"
					style="aspect-ratio:4/3;object-fit:contain;width:100px" />
				</a>
			</figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</footer>
<!-- /wp:group -->