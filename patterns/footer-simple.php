<?php
/**
 * Title: Footer (simple)
 * Slug: appcave/footer-simple
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: One-line footer for the download page. Source: design/Download.dc.html footer.
 *
 * @package AppCave
 */

$appcave_copyright = sprintf(
	/* translators: 1: year, 2: site name. */
	__( '© %1$s %2$s. Android is a trademark of Google LLC.', 'appcave' ),
	gmdate( 'Y' ),
	get_bloginfo( 'name' )
);
?>
<!-- wp:group {"className":"appcave-footer__inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group appcave-footer__inner">
	<!-- wp:group {"className":"appcave-footer__row","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group appcave-footer__row">
		<!-- wp:paragraph -->
		<p><?php echo esc_html( $appcave_copyright ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><a href="#"><?php echo esc_html__( 'Privacy', 'appcave' ); ?></a> · <a href="#"><?php echo esc_html__( 'Terms', 'appcave' ); ?></a> · <a href="#"><?php echo esc_html__( 'Contact', 'appcave' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
