<?php
/**
 * Title: Hub: quick answers (FAQ)
 * Slug: appcave/hub-faq
 * Categories: appcave-hub, text
 * Keywords: faq, questions, answers, accordion
 * Viewport Width: 1280
 * Description: Hub FAQ as an accordion (native details, works without JavaScript), with the Hub's plain eyebrow. Source: design/Hub-Main.dc.html section 05.
 *
 * @package AppCave
 */

$appcave_items = array(
	array( __( 'Is Open City 6 on PC?', 'appcave' ), __( 'Not yet. It launched on PS5 and Xbox Series X|S on November 19, 2026. Northline Studios says PC comes later and hasn’t set a date.', 'appcave' ) ),
	array( __( 'How much does Open City 6 cost?', 'appcave' ), __( 'The launch list price is $79.99 for Standard and $99.99 for Ultimate. Retailers sometimes discount — compare before you buy.', 'appcave' ) ),
	array( __( 'Which edition should I get?', 'appcave' ), __( '[Your recommendation, once you’ve compared what each edition includes.]', 'appcave' ) ),
	array( __( 'Is this an official Northline site?', 'appcave' ), __( 'No. We’re an independent fan and deals site. We don’t sell the game — store links take you to the retailer.', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-hub-faq","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"constrained","contentSize":"860px"}} -->
<section id="faq" class="wp-block-group alignfull appcave-section appcave-hub-faq">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<?php appcave_hub_eyebrow( __( '05 · FAQ', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="faq-title"><?php echo esc_html__( 'Quick answers', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-hub-faq__list","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-hub-faq__list">
		<?php foreach ( $appcave_items as $appcave_item ) : ?>
		<!-- wp:details {"className":"is-style-accordion"} -->
		<details class="wp-block-details is-style-accordion"><summary><?php echo esc_html( $appcave_item[0] ); ?></summary><!-- wp:paragraph -->
		<p><?php echo esc_html( $appcave_item[1] ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
