<?php
/**
 * Title: Hero with phone mockup
 * Slug: appcave/hero-mockup
 * Categories: appcave, banner
 * Keywords: hero, download, app, apk, header
 * Viewport Width: 1280
 * Description: Page heading, short pitch, download buttons, file facts and SHA-256 checksum with a copy button, next to a phone mockup. Source: design/Main.dc.html hero.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-section--hero","layout":{"type":"constrained"}} -->
<section id="top" class="wp-block-group alignfull appcave-section appcave-section--hero">
	<!-- wp:columns {"className":"appcave-hero"} -->
	<div class="wp-block-columns appcave-hero">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"is-style-badge appcave-badge-check"} -->
			<p class="is-style-badge appcave-badge-check"><?php echo esc_html__( 'New in 2.4: faster duplicate scan', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading" id="hero-title"><?php echo esc_html__( 'Free up phone storage in minutes — without losing anything you care about.', 'appcave' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"is-style-lede appcave-hero__lede"} -->
			<p class="is-style-lede appcave-hero__lede"><?php echo esc_html__( 'Kitebox finds duplicate photos, oversized videos and leftover app files, then shows you exactly what will go. Nothing is deleted until you say so.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"12px"}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-large appcave-icon-download"} -->
				<div class="wp-block-button is-style-large appcave-icon-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_download ); ?>"><?php echo esc_html__( 'Download APK', 'appcave' ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-ghost-large"} -->
				<div class="wp-block-button is-style-ghost-large"><a class="wp-block-button__link wp-element-button" href="#versions"><?php echo esc_html__( 'Previous versions', 'appcave' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:group {"className":"appcave-facts","layout":{"type":"grid","columnCount":4}} -->
			<div class="wp-block-group appcave-facts">
				<!-- wp:group {"className":"appcave-fact","layout":{"type":"default"}} -->
				<div class="wp-block-group appcave-fact">
					<!-- wp:paragraph {"className":"appcave-fact__label"} -->
					<p class="appcave-fact__label"><?php echo esc_html__( 'Version', 'appcave' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"appcave-fact__value"} -->
					<p class="appcave-fact__value">2.4.1</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"appcave-fact","layout":{"type":"default"}} -->
				<div class="wp-block-group appcave-fact">
					<!-- wp:paragraph {"className":"appcave-fact__label"} -->
					<p class="appcave-fact__label"><?php echo esc_html__( 'File size', 'appcave' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"appcave-fact__value"} -->
					<p class="appcave-fact__value"><?php echo esc_html__( '18.6 MB', 'appcave' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"appcave-fact","layout":{"type":"default"}} -->
				<div class="wp-block-group appcave-fact">
					<!-- wp:paragraph {"className":"appcave-fact__label"} -->
					<p class="appcave-fact__label"><?php echo esc_html__( 'Requires', 'appcave' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"appcave-fact__value"} -->
					<p class="appcave-fact__value"><?php echo esc_html__( 'Android 8.0+', 'appcave' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"appcave-fact","layout":{"type":"default"}} -->
				<div class="wp-block-group appcave-fact">
					<!-- wp:paragraph {"className":"appcave-fact__label"} -->
					<p class="appcave-fact__label"><?php echo esc_html__( 'Updated', 'appcave' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph {"className":"appcave-fact__value"} -->
					<p class="appcave-fact__value"><?php echo esc_html__( 'Oct 2026', 'appcave' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"appcave-sha","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group appcave-sha">
				<!-- wp:paragraph {"className":"appcave-sha__label"} -->
				<p class="appcave-sha__label">SHA-256</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"appcave-sha__code"} -->
				<p class="appcave-sha__code"><code>a3f9 6c1e 0b7d 52e8 9f41 c6a0 7d3b e215 4c98 f0aa 61d7 3e2b 90c4 5f18 b7e6 2d03</code></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"tagName":"button","className":"is-style-chip appcave-copy"} -->
					<div class="wp-block-button is-style-chip appcave-copy"><button type="button" class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Copy', 'appcave' ); ?></button></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-phone-frame"} -->
			<figure class="wp-block-image size-full is-style-phone-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/screen-hero.svg' ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
