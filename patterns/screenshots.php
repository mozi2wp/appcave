<?php
/**
 * Title: Screenshots carousel
 * Slug: appcave/screenshots
 * Categories: appcave, gallery, media
 * Keywords: screenshots, carousel, slider, gallery, phone
 * Viewport Width: 1280
 * Description: Gallery with the "Carousel" style: screenshots in phone frames with captions, play/pause, previous/next and dots. Without JavaScript it is a scrolling row. Source: design/Main.dc.html section 04.
 *
 * @package AppCave
 */

$appcave_shots = array(
	array( 'home', __( 'Storage overview', 'appcave' ) ),
	array( 'duplicates', __( 'Duplicate photos', 'appcave' ) ),
	array( 'large-files', __( 'Largest files', 'appcave' ) ),
	array( 'bin', __( 'Safe bin', 'appcave' ) ),
	array( 'folders', __( 'Folder browser', 'appcave' ) ),
	array( 'cache', __( 'Cache cleaner', 'appcave' ) ),
	array( 'settings', __( 'Settings and themes', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="screens" class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-carousel-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group appcave-carousel-head">
		<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-section__head">
			<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
			<p class="is-style-eyebrow"><strong>04</strong><?php echo esc_html__( 'Screenshots', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading" id="screens-title"><?php echo esc_html__( 'See it before you install', 'appcave' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:gallery {"linkTo":"none","imageCrop":false,"className":"is-style-carousel"} -->
	<figure class="wp-block-gallery has-nested-images columns-default is-style-carousel">
		<?php foreach ( $appcave_shots as $appcave_shot ) : ?>
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/screen-' . $appcave_shot[0] . '.svg' ) ); ?>" alt=""/><figcaption class="wp-element-caption"><?php echo esc_html( $appcave_shot[1] ); ?></figcaption></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</figure>
	<!-- /wp:gallery -->
</section>
<!-- /wp:group -->
