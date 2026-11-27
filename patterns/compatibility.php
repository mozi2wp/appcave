<?php
/**
 * Title: Compatibility
 * Slug: appcave/compatibility
 * Categories: appcave, text
 * Keywords: compatibility, devices, supported, requirements
 * Viewport Width: 1280
 * Description: Device support cards with status badges (Supported, Limited, Not available); each badge has an icon and text. Source: design/Main.dc.html section 07.
 *
 * @package AppCave
 */

$appcave_rows = array(
	array( __( 'Android phones', 'appcave' ), __( 'Android 8.0 or newer', 'appcave' ), 'success', __( 'Supported', 'appcave' ) ),
	array( __( 'Tablets and Chromebooks', 'appcave' ), __( 'With Android app support', 'appcave' ), 'success', __( 'Supported', 'appcave' ) ),
	array( __( 'Android TV', 'appcave' ), __( 'Browsing works; cleaning is limited', 'appcave' ), 'warning', __( 'Limited', 'appcave' ) ),
	array( __( 'iPhone, iPad, Windows, Mac', 'appcave' ), __( 'No version for these yet', 'appcave' ), 'error', __( 'Not available', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="compat" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>07</strong><?php echo esc_html__( 'Compatibility', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="compat-title"><?php echo esc_html__( 'Where it works', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-grid appcave-grid--2","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":2}} -->
	<div class="wp-block-group appcave-grid appcave-grid--2">
		<?php foreach ( $appcave_rows as $appcave_row ) : ?>
		<!-- wp:group {"className":"is-style-card appcave-compat","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group is-style-card appcave-compat">
			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $appcave_row[0] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html( $appcave_row[1] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"className":"is-style-badge-<?php echo esc_attr( $appcave_row[2] ); ?>"} -->
			<p class="is-style-badge-<?php echo esc_attr( $appcave_row[2] ); ?>"><?php echo esc_html( $appcave_row[3] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
