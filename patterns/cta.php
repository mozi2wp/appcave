<?php
/**
 * Title: Final call to action
 * Slug: appcave/cta
 * Categories: appcave, call-to-action
 * Keywords: cta, download, call to action
 * Viewport Width: 1280
 * Description: Rounded card with a heading, version facts and a large download button. Source: design/Main.dc.html final CTA.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-section--cta","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull appcave-section appcave-section--cta">
	<!-- wp:group {"className":"appcave-cta","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-cta">
		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="cta-title"><?php echo esc_html__( 'Ready to get some space back?', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"is-style-lede"} -->
		<p class="is-style-lede"><?php echo esc_html__( 'Version 2.4.1 · 18.6 MB · Android 8.0+', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-large appcave-icon-download"} -->
			<div class="wp-block-button is-style-large appcave-icon-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_download ); ?>"><?php echo esc_html__( 'Download APK', 'appcave' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
