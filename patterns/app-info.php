<?php
/**
 * Title: App information
 * Slug: appcave/app-info
 * Categories: appcave, text
 * Keywords: app info, details, version, size, requirements, publisher, table
 * Viewport Width: 1280
 * Description: Release card with app icon, name, "Latest version" badge and download button, over a 1/2/3-column grid of twelve facts with icons. Source: design/Sections.dc.html section C.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );
$appcave_icons    = get_theme_file_uri( 'assets/icons/' );

// Bracketed values are sample figures: replace them with real release data.
$appcave_facts = array(
	array( 'tag', __( 'Version', 'appcave' ), __( '2.4.1 (build 241)', 'appcave' ) ),
	array( 'package', __( 'File size', 'appcave' ), __( '18.6 MB', 'appcave' ) ),
	array( 'download', __( 'Downloads', 'appcave' ), __( '[Your number]', 'appcave' ) ),
	array( 'phone', __( 'Requires', 'appcave' ), __( 'Android 8.0 (Oreo) or newer', 'appcave' ) ),
	array( 'shield-check', __( 'Tested up to', 'appcave' ), __( 'Android 16', 'appcave' ) ),
	array( 'building', __( 'Publisher', 'appcave' ), __( 'Kitebox Labs', 'appcave' ) ),
	array( 'calendar', __( 'Last updated', 'appcave' ), __( '24 Oct 2026', 'appcave' ) ),
	array( 'grid', __( 'Category', 'appcave' ), __( 'Tools · Storage', 'appcave' ) ),
	array( 'coin', __( 'Price', 'appcave' ), __( 'Free · no in-app purchases', 'appcave' ) ),
	array( 'globe', __( 'Languages', 'appcave' ), __( 'English, Urdu, Hindi, Arabic +8', 'appcave' ) ),
	array( 'code', __( 'Package name', 'appcave' ), '<code>com.kitebox.cleaner</code>' ),
	array( 'cpu', __( 'Architecture', 'appcave' ), __( 'arm64-v8a, armeabi-v7a', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="info" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>i</strong><?php echo esc_html__( 'App information', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="info-title"><?php echo esc_html__( 'Everything about this release', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-info","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-info">
		<!-- wp:group {"className":"appcave-info__head","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group appcave-info__head">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-app-icon"} -->
			<figure class="wp-block-image size-full is-style-app-icon"><img src="<?php echo esc_url( $appcave_icons . 'app-mark.svg' ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"appcave-info__title","layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-info__title">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Kitebox — Storage Cleaner', 'appcave' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html__( 'Tools · by Kitebox Labs (fictional)', 'appcave' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"className":"is-style-badge-success"} -->
			<p class="is-style-badge-success"><?php echo esc_html__( 'Latest version', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_download ); ?>"><?php echo esc_html__( 'Download 18.6 MB', 'appcave' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"appcave-info__grid","layout":{"type":"grid","columnCount":3}} -->
		<div class="wp-block-group appcave-info__grid">
			<?php foreach ( $appcave_facts as $appcave_fact ) : ?>
			<!-- wp:group {"className":"appcave-info__item","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group appcave-info__item">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
				<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( $appcave_icons . $appcave_fact[0] . '.svg' ); ?>" alt=""/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"className":"appcave-info__label"} -->
					<p class="appcave-info__label"><?php echo esc_html( $appcave_fact[1] ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"className":"appcave-info__value"} -->
					<p class="appcave-info__value"><?php echo wp_kses( $appcave_fact[2], array( 'code' => array() ) ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"appcave-info__foot"} -->
		<p class="appcave-info__foot"><?php echo esc_html__( 'Sample figures for a fictional app. Replace them with your release data.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
