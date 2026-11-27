<?php
/**
 * Title: Icon and text list
 * Slug: appcave/icon-list
 * Categories: appcave, text
 * Keywords: benefits, why, icons, list
 * Viewport Width: 1280
 * Description: Six short benefits, each with an icon, without cards, in a 1/2/3-column grid. Source: design/Main.dc.html section 05.
 *
 * @package AppCave
 */

$appcave_icons = get_theme_file_uri( 'assets/icons/' );
$appcave_items = array(
	array( 'download', __( 'Light download', 'appcave' ), __( 'Under 20 MB, so it installs fast even on slow connections.', 'appcave' ) ),
	array( 'battery', __( 'Easy on battery', 'appcave' ), __( 'Scans only when you ask. Nothing runs in the background.', 'appcave' ) ),
	array( 'no-ads', __( 'No pop-up ads', 'appcave' ), __( 'No full-screen ads interrupting you while you clean.', 'appcave' ) ),
	array( 'offline', __( 'Works offline', 'appcave' ), __( 'Every tool works without an internet connection.', 'appcave' ) ),
	array( 'moon', __( 'Dark mode', 'appcave' ), __( 'Follows your phone\'s theme, or pick light or dark yourself.', 'appcave' ) ),
	array( 'refresh', __( 'Regular updates', 'appcave' ), __( 'New releases are listed below with a clear change log.', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="why" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>05</strong><?php echo esc_html__( 'Why Kitebox', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="why-title"><?php echo esc_html__( 'Small app, careful by default', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-grid appcave-grid--3","style":{"spacing":{"blockGap":{"top":"32px","left":"40px"}}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3">
		<?php foreach ( $appcave_items as $appcave_item ) : ?>
		<!-- wp:group {"className":"appcave-icon-item","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group appcave-icon-item">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( $appcave_icons . $appcave_item[0] . '.svg' ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $appcave_item[1] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html( $appcave_item[2] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
