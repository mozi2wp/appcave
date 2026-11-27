<?php
/**
 * Title: Version history
 * Slug: appcave/versions
 * Categories: appcave, text
 * Keywords: versions, changelog, releases, history, table, download
 * Viewport Width: 1280
 * Description: Table of releases with date, size, changes and a download link; scrolls inside its own box on small screens. Source: design/Main.dc.html section 08.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );
$appcave_rows     = array(
	array( '2.4.1', __( 'Oct 2026', 'appcave' ), __( '18.6 MB', 'appcave' ), __( 'Faster duplicate scan, bin filters', 'appcave' ) ),
	array( '2.4.0', __( 'Sep 2026', 'appcave' ), __( '18.2 MB', 'appcave' ), __( 'SD card support, new home screen', 'appcave' ) ),
	array( '2.3.2', __( 'Aug 2026', 'appcave' ), __( '17.5 MB', 'appcave' ), __( 'Fixes for Android 15 permissions', 'appcave' ) ),
	array( '2.3.0', __( 'Jun 2026', 'appcave' ), __( '17.1 MB', 'appcave' ), __( 'Added 30-day safe bin', 'appcave' ) ),
);
foreach ( $appcave_rows as $appcave_i => $appcave_row ) {
	/* translators: %s: version number, read by screen readers after the word "Download". */
	$appcave_rows[ $appcave_i ][4] = sprintf( __( 'version %s', 'appcave' ), $appcave_row[0] );
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="versions" class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>08</strong><?php echo esc_html__( 'Versions', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="versions-title"><?php echo esc_html__( 'Version history', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"is-style-lede"} -->
		<p class="is-style-lede"><?php echo esc_html__( 'Use the latest version unless a newer one doesn\'t work on your phone.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-app-table"} -->
	<figure class="wp-block-table is-style-app-table"><table><thead><tr><th scope="col"><?php echo esc_html__( 'Version', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'Released', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'Size', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'What changed', 'appcave' ); ?></th><th scope="col"><span class="screen-reader-text"><?php echo esc_html__( 'Download', 'appcave' ); ?></span></th></tr></thead><tbody><?php foreach ( $appcave_rows as $appcave_i => $appcave_row ) : ?><tr><th scope="row"><?php echo esc_html( $appcave_row[0] ); ?><?php if ( 0 === $appcave_i ) : ?> <span class="appcave-badge"><?php echo esc_html__( 'Latest', 'appcave' ); ?></span><?php endif; ?></th><td><?php echo esc_html( $appcave_row[1] ); ?></td><td><?php echo esc_html( $appcave_row[2] ); ?></td><td><?php echo esc_html( $appcave_row[3] ); ?></td><td><a href="<?php echo esc_url( $appcave_download ); ?>"><?php echo esc_html__( 'Download', 'appcave' ); ?><span class="screen-reader-text"> <?php echo esc_html( $appcave_row[4] ); ?></span></a></td></tr><?php endforeach; ?></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html__( 'Each release with its date, size and main changes', 'appcave' ); ?></figcaption></figure>
	<!-- /wp:table -->
</section>
<!-- /wp:group -->
