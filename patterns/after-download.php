<?php
/**
 * Title: After downloading
 * Slug: appcave/after-download
 * Categories: appcave, text
 * Keywords: install, steps, after download, apk, unknown apps
 * Viewport Width: 1280
 * Description: Three numbered steps joined by a line (open, allow, install) and a warning note to switch "Install unknown apps" back off. Source: design/Download.dc.html "After downloading".
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"section","className":"is-style-panel","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel">
	<!-- wp:heading -->
	<h2 class="wp-block-heading" id="next-title"><?php echo esc_html__( 'After downloading', 'appcave' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"is-style-step-list","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-step-list">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Open the file', 'appcave' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Tap the download notification, or find kitebox-2.4.1.apk in your Files app under Downloads.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Allow this install', 'appcave' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'If Android asks, allow your browser to install apps:', 'appcave' ); ?> <code><?php echo esc_html__( 'Settings › Apps › Special access › Install unknown apps', 'appcave' ); ?></code>.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Install and open', 'appcave' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Tap Install, then Open. Grant storage access when Kitebox asks.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"is-style-alert-warning appcave-note","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-alert-warning appcave-note">
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Switch "Install unknown apps" back off once you\'re done, so nothing else can install without asking.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
