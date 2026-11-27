<?php
/**
 * Title: Safety and permissions
 * Slug: appcave/safety
 * Categories: appcave, text
 * Keywords: safety, permissions, privacy, checksum, sha-256, security
 * Viewport Width: 1280
 * Description: What the app can access and why (with Required/Optional badges and a "Never requested" list), next to a card on checking the download's SHA-256 code. Source: design/Main.dc.html section 09.
 *
 * @package AppCave
 */

$appcave_icons = get_theme_file_uri( 'assets/icons/' );
$appcave_perms = array(
	array( 'folder', __( 'Storage access', 'appcave' ), 'badge', __( 'Required', 'appcave' ), __( 'To scan for duplicates and large files, and move the ones you pick to the bin.', 'appcave' ) ),
	array( 'bell', __( 'Notifications', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'For a weekly reminder to review new clutter. Off by default.', 'appcave' ) ),
	array( 'wifi', __( 'Internet', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'Only to check for updates. You can turn this off in settings.', 'appcave' ) ),
);
$appcave_never = array( __( 'Contacts', 'appcave' ), __( 'Location', 'appcave' ), __( 'Camera', 'appcave' ), __( 'Microphone', 'appcave' ), __( 'SMS', 'appcave' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="safety" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>09</strong><?php echo esc_html__( 'Safety and permissions', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="safety-title"><?php echo esc_html__( 'What the app can access, and why', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-grid appcave-grid--2 appcave-grid--top","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":2}} -->
	<div class="wp-block-group appcave-grid appcave-grid--2 appcave-grid--top">
		<!-- wp:group {"className":"is-style-card appcave-perms","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card appcave-perms">
			<?php foreach ( $appcave_perms as $appcave_perm ) : ?>
			<!-- wp:group {"className":"appcave-perm","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
			<div class="wp-block-group appcave-perm">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
				<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( $appcave_icons . $appcave_perm[0] . '.svg' ); ?>" alt=""/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:group {"className":"appcave-heading-row","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
					<div class="wp-block-group appcave-heading-row">
						<!-- wp:heading {"level":3} -->
						<h3 class="wp-block-heading"><?php echo esc_html( $appcave_perm[1] ); ?></h3>
						<!-- /wp:heading -->

						<!-- wp:paragraph {"className":"is-style-<?php echo esc_attr( $appcave_perm[2] ); ?>"} -->
						<p class="is-style-<?php echo esc_attr( $appcave_perm[2] ); ?>"><?php echo esc_html( $appcave_perm[3] ); ?></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:paragraph -->
					<p><?php echo esc_html( $appcave_perm[4] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>

			<!-- wp:group {"className":"appcave-never","layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-never">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html__( 'Never requested', 'appcave' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:list {"className":"is-style-chips"} -->
				<ul class="wp-block-list is-style-chips">
					<?php foreach ( $appcave_never as $appcave_item ) : ?>
					<!-- wp:list-item -->
					<li><?php echo esc_html( $appcave_item ); ?></li>
					<!-- /wp:list-item -->
					<?php endforeach; ?>
				</ul>
				<!-- /wp:list -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"is-style-card appcave-verify","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card appcave-verify">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( $appcave_icons . 'shield-check.svg' ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Check your download is genuine', 'appcave' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Every release has a SHA-256 code. If the code of your file matches the one shown at the top of this page, the file hasn\'t been changed.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'On a computer, run:', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:code -->
			<pre class="wp-block-code"><code>sha256sum kitebox-2.4.1.apk</code></pre>
			<!-- /wp:code -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'On Android, a free hash-checker app can do the same. If the codes don\'t match, delete the file and download it again from this page.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
