<?php
/**
 * Title: Split: text and image
 * Slug: appcave/split
 * Categories: appcave, text, media
 * Keywords: split, media, image, text, how it works
 * Viewport Width: 1280
 * Description: Text with a check list and a button on one side, an image on the other (image on the right on wide screens). Source: design/Main.dc.html section 02.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","layout":{"type":"constrained"}} -->
<section id="how" class="wp-block-group alignfull appcave-section">
	<!-- wp:columns {"className":"appcave-split"} -->
	<div class="wp-block-columns appcave-split">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-section__head">
				<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
				<p class="is-style-eyebrow"><strong>02</strong><?php echo esc_html__( 'How it works', 'appcave' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading -->
				<h2 class="wp-block-heading" id="how-title"><?php echo esc_html__( 'One scan shows you what\'s taking up space', 'appcave' ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"className":"is-style-lede"} -->
				<p class="is-style-lede"><?php echo esc_html__( 'Kitebox sorts everything it finds into clear groups, so you can review a whole category at once instead of digging through folders.', 'appcave' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:list {"className":"is-style-checks"} -->
			<ul class="wp-block-list is-style-checks">
				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'Groups duplicates, large files and cache separately', 'appcave' ); ?></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'Shows how much space each group will free', 'appcave' ); ?></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><?php echo esc_html__( 'Previews every file before you remove it', 'appcave' ); ?></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-ghost"} -->
				<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="#features"><?php echo esc_html__( 'See all features', 'appcave' ); ?></a></div>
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
