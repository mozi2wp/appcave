<?php
/**
 * Title: Logo strip
 * Slug: appcave/logos
 * Categories: appcave, featured
 * Keywords: logos, press, partners, featured in
 * Viewport Width: 1280
 * Description: Small "Featured in" heading over six dashed logo slots (2/3/6 columns). Replace each slot's text with an Image block of a logo you have permission to use. Source: design/Sections.dc.html section E.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-section--logos is-style-alt-section","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull appcave-section appcave-section--logos is-style-alt-section">
	<!-- wp:heading {"textAlign":"center","className":"appcave-logos__title"} -->
	<h2 class="wp-block-heading has-text-align-center appcave-logos__title" id="logos-title"><?php echo esc_html__( 'Featured in', 'appcave' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"appcave-logos","layout":{"type":"grid","columnCount":6}} -->
	<div class="wp-block-group appcave-logos">
		<?php for ( $appcave_i = 1; $appcave_i <= 6; $appcave_i++ ) : ?>
		<!-- wp:group {"className":"appcave-logo","layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
		<div class="wp-block-group appcave-logo">
			<!-- wp:paragraph -->
			<p><?php echo esc_html( sprintf( /* translators: %s: two-digit slot number. */ __( 'Logo %s', 'appcave' ), sprintf( '%02d', $appcave_i ) ) ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endfor; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
