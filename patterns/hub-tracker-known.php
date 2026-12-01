<?php
/**
 * Title: Hub: confirmed vs unknown
 * Slug: appcave/hub-tracker-known
 * Categories: appcave-hub
 * Keywords: release tracker, confirmed, rumours, what we know, facts
 * Viewport Width: 1280
 * Description: Two cards side by side: what is confirmed (check icon) and what is not announced yet (question icon). Keep only facts with an official source in the first card. Source: design/Hub-PC.dc.html "What we know".
 *
 * @package AppCave
 */

$appcave_cards = array(
	array(
		'is-confirmed',
		__( 'Confirmed', 'appcave' ),
		array(
			__( 'A PC version is planned for after the console launch.', 'appcave' ),
			__( 'Northline Studios put consoles first because most of its players are there.', 'appcave' ),
			__( 'Console launch: November 19, 2026 on PS5 and Xbox Series X|S.', 'appcave' ),
		),
	),
	array(
		'is-unknown',
		__( 'Not announced yet', 'appcave' ),
		array(
			__( 'Release date or window', 'appcave' ),
			__( 'PC price and editions', 'appcave' ),
			__( 'Stores (Steam, Epic Games Store, Northline Store)', 'appcave' ),
			__( 'Minimum and recommended system requirements', 'appcave' ),
		),
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-hub-known","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"constrained"}} -->
<section id="known" class="wp-block-group alignfull appcave-section appcave-hub-known">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<?php appcave_hub_eyebrow( __( 'What we know', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="known-title"><?php echo esc_html__( 'Confirmed vs still unknown', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-grid appcave-grid--2 appcave-grid--top","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","columnCount":2}} -->
	<div class="wp-block-group appcave-grid appcave-grid--2 appcave-grid--top">
		<?php
		foreach ( $appcave_cards as $appcave_card ) :
			$appcave_class = 'is-style-card appcave-hub-known__card ' . $appcave_card[0];
			?>
		<!-- wp:group {"className":"<?php echo esc_attr( $appcave_class ); ?>","layout":{"type":"default"}} -->
		<div class="wp-block-group <?php echo esc_attr( $appcave_class ); ?>">
			<!-- wp:heading {"level":3,"className":"appcave-hub-plain"} -->
			<h3 class="wp-block-heading appcave-hub-plain"><?php echo esc_html( $appcave_card[1] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:list -->
			<ul class="wp-block-list">
				<?php foreach ( $appcave_card[2] as $appcave_item ) : ?>
				<!-- wp:list-item -->
				<li><?php echo esc_html( $appcave_item ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
