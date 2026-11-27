<?php
/**
 * Title: Checksum check
 * Slug: appcave/checksum
 * Categories: appcave, text
 * Keywords: checksum, sha-256, hash, verify, genuine, copy
 * Viewport Width: 1280
 * Description: How to check the downloaded file is genuine, with the official SHA-256 code and a copy button. The companion plugin replaces it with a paste-and-compare form. Source: design/Download.dc.html checksum verifier.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"section","className":"is-style-panel","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel">
	<!-- wp:heading -->
	<h2 class="wp-block-heading" id="verify-title"><?php echo esc_html__( 'Check your file is genuine', 'appcave' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"appcave-panel__lede"} -->
	<p class="appcave-panel__lede"><?php echo esc_html__( 'Open a hash-checker app on your phone and compare the SHA-256 code it shows for the downloaded file with the official code for version 2.4.1. Spaces and capital letters don\'t matter.', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"appcave-checksum","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-checksum">
		<!-- wp:paragraph {"className":"appcave-checksum__label"} -->
		<p class="appcave-checksum__label"><?php echo esc_html__( 'Official SHA-256 for version 2.4.1', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"appcave-checksum__code"} -->
		<p class="appcave-checksum__code"><code>a3f96c1e0b7d52e89f41c6a07d3be2154c98f0aa61d73e2b90c45f18b7e62d03</code></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"tagName":"button","className":"is-style-chip appcave-copy"} -->
			<div class="wp-block-button is-style-chip appcave-copy"><button type="button" class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Copy code', 'appcave' ); ?></button></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"className":"appcave-panel__hint"} -->
	<p class="appcave-panel__hint"><?php echo esc_html__( 'No match? Delete the file and download it again from this page.', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
