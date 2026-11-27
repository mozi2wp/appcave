<?php
/**
 * Title: Reviews with rating summary
 * Slug: appcave/reviews
 * Categories: appcave, testimonials
 * Keywords: reviews, ratings, stars, testimonials, quotes
 * Viewport Width: 1280
 * Description: Rating summary card (average, stars, count and a 5-to-1 star breakdown) next to two review cards. Ships with placeholders only: publish real reviews, with permission. Stars: add the class appcave-stars-1 to appcave-stars-5 to the stars paragraph. Source: design/Sections.dc.html section H.
 *
 * @package AppCave
 */

// Star, sample share (text), bar class (nearest 5%).
$appcave_dist = array(
	array( '5★', '[74%]', 'appcave-bar-75' ),
	array( '4★', '[16%]', 'appcave-bar-15' ),
	array( '3★', '[5%]', 'appcave-bar-5' ),
	array( '2★', '[2%]', 'appcave-bar-5' ),
	array( '1★', '[3%]', 'appcave-bar-5' ),
);

$appcave_reviews = array(
	array( 5, __( '[Sample review] Short quote about the main benefit goes here, in the reviewer\'s own words.', 'appcave' ), 'AB' ),
	array( 4, __( '[Sample review] A longer quote can wrap onto several lines. Keep it real: only publish reviews people actually wrote, with their permission.', 'appcave' ), 'CD' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="reviews" class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>★</strong><?php echo esc_html__( 'Reviews', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="rev-title"><?php echo esc_html__( 'What people say', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-reviews","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-reviews">
		<!-- wp:group {"className":"is-style-card appcave-rating","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card appcave-rating">
			<!-- wp:paragraph {"className":"appcave-rating__average"} -->
			<p class="appcave-rating__average">[4.6]</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"appcave-stars appcave-stars-4"} -->
			<p class="appcave-stars appcave-stars-4"><?php echo esc_html__( 'Average [4.6] out of 5 stars', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Based on [2,480] ratings', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"is-style-rating-bars"} -->
			<ul class="wp-block-list is-style-rating-bars">
				<?php foreach ( $appcave_dist as $appcave_row ) : ?>
				<!-- wp:list-item {"className":"<?php echo esc_attr( $appcave_row[2] ); ?>"} -->
				<li class="<?php echo esc_attr( $appcave_row[2] ); ?>"><strong><?php echo esc_html( $appcave_row[0] ); ?></strong><?php echo esc_html( $appcave_row[1] ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"appcave-grid appcave-grid--2 appcave-grid--top","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":2}} -->
		<div class="wp-block-group appcave-grid appcave-grid--2 appcave-grid--top">
			<?php foreach ( $appcave_reviews as $appcave_review ) : ?>
			<!-- wp:group {"tagName":"article","className":"is-style-card appcave-review","layout":{"type":"default"}} -->
			<article class="wp-block-group is-style-card appcave-review">
				<!-- wp:paragraph {"className":"appcave-stars appcave-stars-<?php echo (int) $appcave_review[0]; ?>"} -->
				<p class="appcave-stars appcave-stars-<?php echo (int) $appcave_review[0]; ?>"><?php echo esc_html( sprintf( /* translators: %d: star rating from 1 to 5. */ _n( '%d out of 5 stars', '%d out of 5 stars', $appcave_review[0], 'appcave' ), $appcave_review[0] ) ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:quote {"className":"appcave-review__quote"} -->
				<blockquote class="wp-block-quote appcave-review__quote"><!-- wp:paragraph -->
				<p><?php echo esc_html( $appcave_review[1] ); ?></p>
				<!-- /wp:paragraph --></blockquote>
				<!-- /wp:quote -->

				<!-- wp:group {"className":"appcave-review__by","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
				<div class="wp-block-group appcave-review__by">
					<!-- wp:paragraph {"className":"appcave-avatar"} -->
					<p class="appcave-avatar"><?php echo esc_html( $appcave_review[2] ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:group {"layout":{"type":"default"}} -->
					<div class="wp-block-group">
						<!-- wp:paragraph {"className":"appcave-review__name"} -->
						<p class="appcave-review__name"><?php echo esc_html__( '[Reviewer name]', 'appcave' ); ?></p>
						<!-- /wp:paragraph -->

						<!-- wp:paragraph {"className":"appcave-review__source"} -->
						<p class="appcave-review__source"><?php echo esc_html__( '[Source] · [Date]', 'appcave' ); ?></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			</article>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"className":"appcave-sample-note"} -->
	<p class="appcave-sample-note"><?php echo esc_html__( 'Sample layout. Replace with real, verifiable reviews.', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
