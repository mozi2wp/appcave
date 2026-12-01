<?php
/**
 * Title: Hub: inline buy box
 * Slug: appcave/hub-buybox
 * Categories: appcave-hub
 * Keywords: buy, affiliate, price, call to action, inline, guide
 * Description: Compact box for the middle of a guide: "Don't have it yet?", the game and list price, platforms, and a "Compare prices" button. Source: design/Hub-Guide.dc.html inline affiliate box.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"className":"appcave-hub-buybox","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group appcave-hub-buybox">
	<!-- wp:group {"className":"appcave-hub-buybox__text","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-hub-buybox__text">
		<?php appcave_hub_eyebrow( __( 'Don’t have it yet?', 'appcave' ) ); ?>

		<!-- wp:paragraph {"className":"appcave-hub-buybox__title"} -->
		<p class="appcave-hub-buybox__title"><?php echo esc_html__( 'Open City 6 — from $79.99 list price', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"appcave-hub-buybox__meta"} -->
		<p class="appcave-hub-buybox__meta"><?php echo esc_html__( 'PS5 · Xbox Series X|S · PC not announced', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<?php
	appcave_hub_buttons(
		array(
			array(
				'label' => __( 'Compare prices', 'appcave' ),
				'url'   => appcave_hub_url( 'buy' ),
			),
		)
	);
	?>
</div>
<!-- /wp:group -->
