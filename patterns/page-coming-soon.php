<?php
/**
 * Title: Hero with Header
 * Slug: mosayco/hero-with-header
 * Categories: mosayco_page, featured
 * Keywords: starter
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport width: 1400
 * Description: A full-width cover banner that can be applied to a page or it can work as a single landing page.
 *
 * @package WordPress
 * @subpackage Mosayco
 * @since Mosayco 1.0
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/homepage-landing.webp","id":20,"dimRatio":50,"overlayColor":"accent-4","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.5},"minHeight":100,"minHeightUnit":"vh","contentPosition":"top center","sizeSlug":"large","metadata":{"categories":["mosayco_page","featured"],"patternName":"mosayco/hero-with-header","name":"Hero with Header"},"style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|40","padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-cover has-custom-content-position is-position-top-center" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:100vh"><span aria-hidden="true" class="wp-block-cover__background has-accent-4-background-color has-background-dim"></span><img class="wp-block-cover__image-background wp-image-20 size-large" alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/homepage-landing.webp" style="object-position:50% 50%" data-object-fit="cover" data-object-position="50% 50%"/><div class="wp-block-cover__inner-container"><!-- wp:template-part {"slug":"header","theme":"mosayco","align":"wide"} /-->

		<!-- wp:group {"align":"wide","layout":{"type":"constrained","justifyContent":"center"}} -->
		<div class="wp-block-group alignwide"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"default"}} -->
			<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
				<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","className":"is-style-text-annotation"} -->
					<h2 class="wp-block-heading has-text-align-center is-style-text-annotation">Welcome</h2>
					<!-- /wp:heading --></div>
				<!-- /wp:group -->

				<!-- wp:heading {"textAlign":"left","level":3,"style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"xx-large"} -->
				<h3 class="wp-block-heading has-text-align-left has-xx-large-font-size" style="font-style:normal;font-weight:600"><?php esc_html_e( 'Something great is coming soon.', 'mosayco' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"align":"left"} -->
				<p class="has-text-align-left"><?php esc_html_e( 'Subscribe to get notified when our website is ready.', 'mosayco' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
				<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"base","textColor":"contrast","className":"is-style-fill","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}},"typography":{"textTransform":"uppercase","letterSpacing":"3px","fontStyle":"normal","fontWeight":"500"},"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40","top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"borderColor":"accent-1"} -->
					<div class="wp-block-button is-style-fill" style="font-style:normal;font-weight:500;letter-spacing:3px;text-transform:uppercase"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background has-link-color has-border-color has-accent-1-border-color wp-element-button" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--40)">READ MORE</a></div>
					<!-- /wp:button --></div>
				<!-- /wp:buttons --></div>
			<!-- /wp:group --></div>
		<!-- /wp:group --></div></div>
<!-- /wp:cover -->
