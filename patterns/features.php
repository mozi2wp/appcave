<?php
/**
 * Title: Features grid
 * Slug: appcave/features
 * Categories: appcave, featured
 * Keywords: features, cards, grid, icons
 * Viewport Width: 1280
 * Description: Numbered section with six feature cards (icon, title, text) in a 1/2/3-column grid. Source: design/Main.dc.html section 01.
 *
 * @package AppCave
 */

$appcave_icons    = get_theme_file_uri( 'assets/icons/' );
$appcave_features = array(
	array( 'duplicate', __( 'Duplicate finder', 'appcave' ), __( 'Spots identical and near-identical photos, then suggests the best copy to keep.', 'appcave' ) ),
	array( 'chart', __( 'Large file scanner', 'appcave' ), __( 'Lists your biggest files by size so you can reclaim space with a few taps.', 'appcave' ) ),
	array( 'bin', __( '30-day safe bin', 'appcave' ), __( 'Removed files wait in a bin for 30 days, so any mistake is one tap from undone.', 'appcave' ) ),
	array( 'folder', __( 'Folder browser', 'appcave' ), __( 'A clean file manager for internal storage and SD cards, with search and sorting.', 'appcave' ) ),
	array( 'refresh', __( 'App cache cleaner', 'appcave' ), __( 'Clears temporary files apps leave behind, without touching your logins or data.', 'appcave' ) ),
	array( 'lock', __( 'Private by design', 'appcave' ), __( 'Scans run on your phone. Works fully offline, and nothing is uploaded.', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="features" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>01</strong><?php echo esc_html__( 'Features', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="features-title"><?php echo esc_html__( 'Everything you need to keep storage tidy', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"is-style-lede"} -->
		<p class="is-style-lede"><?php echo esc_html__( 'Six focused tools in one small app. No account, no subscription, no clutter.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-grid appcave-grid--3","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3">
		<?php foreach ( $appcave_features as $appcave_feature ) : ?>
		<!-- wp:group {"tagName":"article","className":"is-style-card","layout":{"type":"default"}} -->
		<article class="wp-block-group is-style-card">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( $appcave_icons . $appcave_feature[0] . '.svg' ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $appcave_feature[1] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $appcave_feature[2] ); ?></p>
			<!-- /wp:paragraph -->
		</article>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
