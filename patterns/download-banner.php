<?php
/**
 * Title: Slim download banner
 * Slug: appcave/download-banner
 * Categories: appcave, call-to-action
 * Keywords: download, banner, strip, apk, cta
 * Viewport Width: 1280
 * Description: One-line card with the app icon, name, version facts, an "App details" link and a download button. Drop it between any two sections. Source: design/Sections.dc.html section B.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );
?>
<!-- wp:group {"tagName":"section","align":"full","ariaLabel":"<?php echo esc_attr__( 'Download Kitebox', 'appcave' ); ?>","className":"appcave-section appcave-section--banner","layout":{"type":"constrained"}} -->
<section id="get-app" class="wp-block-group alignfull appcave-section appcave-section--banner" aria-label="<?php echo esc_attr__( 'Download Kitebox', 'appcave' ); ?>">
	<!-- wp:group {"className":"appcave-strip","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group appcave-strip">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-app-icon"} -->
		<figure class="wp-block-image size-full is-style-app-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/icons/app-mark.svg' ) ); ?>" alt=""/></figure>
		<!-- /wp:image -->

		<!-- wp:group {"className":"appcave-strip__text","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-strip__text">
			<!-- wp:paragraph {"className":"appcave-strip__title"} -->
			<p class="appcave-strip__title"><?php echo esc_html__( 'Get Kitebox for Android', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"appcave-strip__meta"} -->
			<p class="appcave-strip__meta"><?php echo esc_html__( 'v2.4.1 · 18.6 MB · Free', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"style":{"spacing":{"blockGap":"12px"}}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-ghost"} -->
			<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="#info"><?php echo esc_html__( 'App details', 'appcave' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"appcave-icon-download"} -->
			<div class="wp-block-button appcave-icon-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_download ); ?>"><?php echo esc_html__( 'Download', 'appcave' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
