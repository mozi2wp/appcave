<?php
/**
 * Title: Big-headline hero
 * Slug: appcave/hero-headline
 * Categories: appcave, banner
 * Keywords: hero, headline, download, app, apk, centered
 * Viewport Width: 1280
 * Description: Centred page heading without a mockup: release badge, very large headline, short pitch, download and tour buttons, and file-detail chips. Use instead of the phone-mockup hero (one h1 per page). Source: design/Sections.dc.html section A.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-section--bighero","layout":{"type":"constrained"}} -->
<section id="top" class="wp-block-group alignfull appcave-section appcave-section--bighero">
	<!-- wp:group {"className":"appcave-bighero","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group appcave-bighero">
		<!-- wp:paragraph {"className":"is-style-badge appcave-badge-check"} -->
		<p class="is-style-badge appcave-badge-check"><?php echo esc_html__( 'Version 2.4.1 is out', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","level":1,"className":"appcave-bighero__title"} -->
		<h1 class="wp-block-heading has-text-align-center appcave-bighero__title" id="bh-title"><?php echo esc_html__( 'A tidy phone, one tap away.', 'appcave' ); ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","className":"is-style-lede appcave-hero__lede"} -->
		<p class="has-text-align-center is-style-lede appcave-hero__lede"><?php echo esc_html__( 'Kitebox finds the files you don\'t need and lets you clear them safely. Free, offline and under 20 MB.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"12px"}}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-large appcave-icon-download"} -->
			<div class="wp-block-button is-style-large appcave-icon-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_download ); ?>"><?php echo esc_html__( 'Download APK', 'appcave' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-ghost-large"} -->
			<div class="wp-block-button is-style-ghost-large"><a class="wp-block-button__link wp-element-button" href="#video"><?php echo esc_html__( 'Watch the 2-minute tour', 'appcave' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:list {"className":"is-style-chips appcave-chips--facts"} -->
		<ul class="wp-block-list is-style-chips appcave-chips--facts"><!-- wp:list-item -->
		<li><?php echo esc_html__( 'Version', 'appcave' ); ?> <strong>2.4.1</strong></li>
		<!-- /wp:list-item -->

		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'Size', 'appcave' ); ?> <strong><?php echo esc_html__( '18.6 MB', 'appcave' ); ?></strong></li>
		<!-- /wp:list-item -->

		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'Requires', 'appcave' ); ?> <strong><?php echo esc_html__( 'Android 8.0+', 'appcave' ); ?></strong></li>
		<!-- /wp:list-item -->

		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'Updated', 'appcave' ); ?> <strong><?php echo esc_html__( 'Oct 2026', 'appcave' ); ?></strong></li>
		<!-- /wp:list-item --></ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
