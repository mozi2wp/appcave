<?php
/**
 * Title: Download card
 * Slug: appcave/download-card
 * Categories: appcave, call-to-action
 * Keywords: download, apk, version, button, card
 * Viewport Width: 1280
 * Description: Page heading (h1) with the app icon, the latest version, a full-width download button and three reassurance notes. Replace the button link with your APK file. Source: design/Download.dc.html download card.
 *
 * @package AppCave
 */

// Placeholder file address: replace it with the real APK link in the editor.
$appcave_file = home_url( '/kitebox-2.4.1.apk' );
?>
<!-- wp:group {"tagName":"section","className":"is-style-panel appcave-panel--raised appcave-dl-card","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel appcave-panel--raised appcave-dl-card">
	<!-- wp:group {"className":"appcave-dl-card__head","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group appcave-dl-card__head">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-app-icon"} -->
		<figure class="wp-block-image size-full is-style-app-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/icons/app-mark.svg' ) ); ?>" alt=""/></figure>
		<!-- /wp:image -->

		<!-- wp:group {"className":"appcave-dl-card__title","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-dl-card__title">
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading" id="dl-title"><?php echo esc_html__( 'Download Kitebox for Android', 'appcave' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Free APK · direct from the developer · no sign-up', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"className":"appcave-dl-card__label"} -->
	<p class="appcave-dl-card__label"><?php echo esc_html__( 'Latest version', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"appcave-version-pick","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group appcave-version-pick">
		<!-- wp:group {"className":"appcave-version-pick__text","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-version-pick__text">
			<!-- wp:paragraph {"className":"appcave-version-pick__name"} -->
			<p class="appcave-version-pick__name"><?php echo esc_html__( 'Version 2.4.1', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"appcave-version-pick__note"} -->
			<p class="appcave-version-pick__note"><?php echo esc_html__( 'Latest · faster duplicate scan', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"is-style-badge"} -->
		<p class="is-style-badge"><?php echo esc_html__( 'Recommended', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"appcave-version-pick__size"} -->
		<p class="appcave-version-pick__size"><?php echo esc_html__( '18.6 MB', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"className":"appcave-dl-card__action"} -->
	<div class="wp-block-buttons appcave-dl-card__action">
		<!-- wp:button {"className":"is-style-xl appcave-icon-download"} -->
		<div class="wp-block-button is-style-xl appcave-icon-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_file ); ?>"><?php echo esc_html__( 'Download version 2.4.1 · 18.6 MB', 'appcave' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:list {"className":"is-style-checks appcave-checks--inline"} -->
	<ul class="wp-block-list is-style-checks appcave-checks--inline">
		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'No waiting or countdown', 'appcave' ); ?></li>
		<!-- /wp:list-item -->

		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'No extra apps bundled', 'appcave' ); ?></li>
		<!-- /wp:list-item -->

		<!-- wp:list-item -->
		<li><?php echo esc_html__( 'Checksum published below', 'appcave' ); ?></li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->

	<!-- wp:paragraph {"className":"appcave-dl-card__older"} -->
	<p class="appcave-dl-card__older"><?php echo esc_html__( 'Need an older version?', 'appcave' ); ?> <a href="<?php echo esc_url( home_url( '/#versions' ) ); ?>"><?php echo esc_html__( 'See the version history', 'appcave' ); ?></a></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
