<?php
/**
 * Title: Video with transcript
 * Slug: appcave/video
 * Categories: appcave, media
 * Keywords: video, tour, demo, youtube, transcript
 * Viewport Width: 1280
 * Description: 16:9 video area with a transcript below in a native details element. Ships with a poster image: replace it with a Video block (set Preload to None and add a poster) or a YouTube/Vimeo embed. Never autoplays. Source: design/Sections.dc.html section G.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="video" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>▶</strong><?php echo esc_html__( 'Video tour', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="video-title"><?php echo esc_html__( 'See Kitebox in two minutes', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-video","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-video">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-video-poster"} -->
		<figure class="wp-block-image size-full is-style-video-poster"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/video-poster.svg' ) ); ?>" alt=""/><figcaption class="wp-element-caption"><strong><?php echo esc_html__( 'Free up 6 GB in two minutes', 'appcave' ); ?></strong><br><?php echo esc_html__( '1:42 · Video placeholder: replace this image with your video', 'appcave' ); ?></figcaption></figure>
		<!-- /wp:image -->

		<!-- wp:details {"className":"is-style-accordion"} -->
		<details class="wp-block-details is-style-accordion"><summary><?php echo esc_html__( 'Read the transcript', 'appcave' ); ?></summary><!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Open Kitebox and tap Scan. In a few seconds you\'ll see your storage split into duplicates, large files and app cache. Tap a group to review it, untick anything you want to keep, then tap Move to bin. Files stay in the bin for 30 days in case you change your mind.', 'appcave' ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
