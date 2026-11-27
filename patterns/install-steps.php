<?php
/**
 * Title: Install guide
 * Slug: appcave/install-steps
 * Categories: appcave, text
 * Keywords: install, steps, guide, how to, apk
 * Viewport Width: 1280
 * Description: Three numbered step cards and a warning note about "Install unknown apps". Source: design/Main.dc.html section 06.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="install" class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>06</strong><?php echo esc_html__( 'Install guide', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="install-title"><?php echo esc_html__( 'Install in three steps', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"is-style-lede"} -->
		<p class="is-style-lede"><?php echo esc_html__( 'Kitebox is installed directly from this site as an APK file. It takes about a minute.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"is-style-steps","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group is-style-steps">
		<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Download the APK', 'appcave' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Tap', 'appcave' ); ?> <strong><?php echo esc_html__( 'Download APK', 'appcave' ); ?></strong>. <?php echo esc_html__( 'When it finishes, check the file is 18.6 MB and, if you like, match the SHA-256 code.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Allow this one install', 'appcave' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Android will ask you to allow installs from your browser. Go to', 'appcave' ); ?> <code><?php echo esc_html__( 'Settings › Apps › Special access › Install unknown apps', 'appcave' ); ?></code> <?php echo esc_html__( 'and switch it on for your browser.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Open and set up', 'appcave' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Open the downloaded file, tap', 'appcave' ); ?> <strong><?php echo esc_html__( 'Install', 'appcave' ); ?></strong>, <?php echo esc_html__( 'then grant storage access so Kitebox can scan your files.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"is-style-alert-warning","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-alert-warning">
		<!-- wp:paragraph -->
		<p><strong><?php echo esc_html__( 'Before you switch on "Install unknown apps":', 'appcave' ); ?></strong> <?php echo esc_html__( 'it lets that browser install any APK, not just this one. Only download APKs from the developer\'s own site, and switch the setting back off once Kitebox is installed.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
