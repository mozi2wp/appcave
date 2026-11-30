<?php
/**
 * Title: Hub: buying tips
 * Slug: appcave/hub-tips
 * Categories: appcave-hub
 * Keywords: tips, before you buy, checks, cards
 * Viewport Width: 1280
 * Description: Three short tip cards under a heading (no disc drive, install size, bundles). Source: design/Hub-Buy.dc.html "Before you buy".
 *
 * @package AppCave
 */

$appcave_tips = array(
	array( __( 'No disc drive?', 'appcave' ), __( 'PS5 Digital Edition and Xbox Series S can’t play discs. Buy the digital version.', 'appcave' ) ),
	array( __( 'Leave room on your drive', 'appcave' ), __( 'Check the install size on the store page before launch-day downloads. [Add size when confirmed.]', 'appcave' ) ),
	array( __( 'Watch for bundles', 'appcave' ), __( 'Console bundles can cost less than buying separately. [Link bundle deals here.]', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-hub-tips","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"constrained"}} -->
<section id="tips" class="wp-block-group alignfull appcave-section appcave-hub-tips">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<?php appcave_hub_eyebrow( __( 'Before you buy', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="tips-title"><?php echo esc_html__( 'Three quick checks', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-grid appcave-grid--3","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3">
		<?php foreach ( $appcave_tips as $appcave_tip ) : ?>
		<!-- wp:group {"tagName":"article","className":"is-style-card appcave-hub-tip","layout":{"type":"default"}} -->
		<article class="wp-block-group is-style-card appcave-hub-tip">
			<!-- wp:heading {"level":3,"className":"appcave-hub-plain"} -->
			<h3 class="wp-block-heading appcave-hub-plain"><?php echo esc_html( $appcave_tip[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $appcave_tip[1] ); ?></p>
			<!-- /wp:paragraph -->
		</article>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
