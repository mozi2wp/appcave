<?php
/**
 * Title: Hub: upcoming store cards
 * Slug: appcave/hub-tracker-stores
 * Categories: appcave-hub
 * Keywords: stores, steam, epic, pre-order, not listed, pc
 * Viewport Width: 1280
 * Description: Three dashed cards for stores that will sell the game, each marked "Not listed yet" (plain text, not a link). Swap the label for an affiliate button once a store page goes live. Source: design/Hub-PC.dc.html "Where it'll be sold".
 *
 * @package AppCave
 */

$appcave_stores = array( 'Steam', 'Epic Games Store', 'Northline Store' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-hub-upcoming","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"constrained"}} -->
<section id="pc-stores" class="wp-block-group alignfull appcave-section appcave-hub-upcoming">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<?php appcave_hub_eyebrow( __( 'PC stores', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="pc-stores-title"><?php echo esc_html__( 'Where it’ll be sold', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-grid appcave-grid--3","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3">
		<?php foreach ( $appcave_stores as $appcave_store ) : ?>
		<!-- wp:group {"tagName":"article","className":"is-style-card appcave-hub-upcoming__card","layout":{"type":"default"}} -->
		<article class="wp-block-group is-style-card appcave-hub-upcoming__card">
			<!-- wp:heading {"level":3,"className":"appcave-hub-plain"} -->
			<h3 class="wp-block-heading appcave-hub-plain"><?php echo esc_html( $appcave_store ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'No store page yet. [Swap in the affiliate link once listed.]', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"appcave-hub-pending"} -->
			<p class="appcave-hub-pending"><?php echo esc_html__( 'Not listed yet', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</article>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
