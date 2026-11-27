<?php
/**
 * Title: File details
 * Slug: appcave/file-details
 * Categories: appcave, text
 * Keywords: file, details, version, size, requirements, sha-256, sidebar
 * Viewport Width: 400
 * Description: Sidebar card listing version, size, release date, requirements, architecture and publisher, then the SHA-256 code with a copy button. Source: design/Download.dc.html "File details".
 *
 * @package AppCave
 */

$appcave_rows = array(
	array( __( 'Version', 'appcave' ), __( 'Version 2.4.1', 'appcave' ) ),
	array( __( 'Size', 'appcave' ), __( '18.6 MB', 'appcave' ) ),
	array( __( 'Released', 'appcave' ), __( '24 Oct 2026', 'appcave' ) ),
	array( __( 'Requires', 'appcave' ), __( 'Android 8.0+', 'appcave' ) ),
	array( __( 'Tested up to', 'appcave' ), __( 'Android 16', 'appcave' ) ),
	array( __( 'Architecture', 'appcave' ), __( 'arm64, armv7', 'appcave' ) ),
	array( __( 'Publisher', 'appcave' ), __( 'Kitebox Labs', 'appcave' ) ),
);

// Table rows on one line: the Table block's saved markup has no whitespace between cells.
$appcave_body = '';
foreach ( $appcave_rows as $appcave_row ) {
	$appcave_body .= '<tr><th scope="row">' . esc_html( $appcave_row[0] ) . '</th><td>' . esc_html( $appcave_row[1] ) . '</td></tr>';
}
?>
<!-- wp:group {"tagName":"section","className":"is-style-panel appcave-panel--compact","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel appcave-panel--compact">
	<!-- wp:heading -->
	<h2 class="wp-block-heading" id="file-title"><?php echo esc_html__( 'File details', 'appcave' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-details"} -->
	<figure class="wp-block-table is-style-details"><table><tbody><?php echo wp_kses_post( $appcave_body ); ?></tbody></table></figure>
	<!-- /wp:table -->

	<!-- wp:group {"className":"appcave-checksum appcave-checksum--side","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-checksum appcave-checksum--side">
		<!-- wp:paragraph {"className":"appcave-checksum__label"} -->
		<p class="appcave-checksum__label">SHA-256</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"appcave-checksum__code"} -->
		<p class="appcave-checksum__code"><code>a3f96c1e0b7d52e89f41c6a07d3be2154c98f0aa61d73e2b90c45f18b7e62d03</code></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"tagName":"button","className":"is-style-chip appcave-copy"} -->
			<div class="wp-block-button is-style-chip appcave-copy"><button type="button" class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Copy code', 'appcave' ); ?></button></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
