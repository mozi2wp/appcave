<?php
/**
 * Title: Split reversed: image and text
 * Slug: appcave/split-reversed
 * Categories: appcave, text, media
 * Keywords: split, media, image, text, reversed
 * Viewport Width: 1280
 * Description: Image on the left and text on the right on wide screens; text stays first for screen readers and on phones. Source: design/Main.dc.html section 03.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","layout":{"type":"constrained"}} -->
<section id="restore" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:columns {"className":"appcave-split appcave-split--reverse"} -->
	<div class="wp-block-columns appcave-split appcave-split--reverse">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-section__head">
				<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
				<p class="is-style-eyebrow"><strong>03</strong><?php echo esc_html__( 'Safe bin', 'appcave' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading -->
				<h2 class="wp-block-heading" id="restore-title"><?php echo esc_html__( 'Changed your mind? Restore it in one tap', 'appcave' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"is-style-lede"} -->
				<p class="is-style-lede"><?php echo esc_html__( 'Nothing you remove is gone straight away. Files wait in the bin for 30 days, and you can put any of them back exactly where they were.', 'appcave' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:list {"className":"is-style-checks"} -->
			<ul class="wp-block-list is-style-checks">
				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'Restores to the original folder', 'appcave' ); ?></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'Empty the bin early whenever you like', 'appcave' ); ?></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_download ); ?>"><?php echo esc_html__( 'Download APK', 'appcave' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-media"} -->
			<figure class="wp-block-image size-full is-style-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/media-placeholder.svg' ) ); ?>" alt=""/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Image placeholder · 1200 × 900', 'appcave' ); ?></figcaption></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
