<?php
/**
 * Title: Hub: edition cards
 * Slug: appcave/hub-editions
 * Categories: appcave-hub
 * Keywords: editions, buy, price, standard, ultimate, affiliate
 * Viewport Width: 1280
 * Description: Two edition cards (the second highlighted) with list price and one affiliate button per console (rel="sponsored nofollow"; replace the "#[AFFILIATE-…]" links). Source: design/Hub-Main.dc.html section 01.
 *
 * @package AppCave
 */

// Name, list price, text, affiliate key suffix, highlighted.
$appcave_editions = array(
	array( __( 'Standard', 'appcave' ), '$79.99', __( 'The base game. [Add what’s included from the official store listing.]', 'appcave' ), 'STANDARD', false ),
	array( __( 'Ultimate', 'appcave' ), '$99.99', __( 'Base game plus extras. [Add the bonus content from the official store listing.]', 'appcave' ), 'ULTIMATE', true ),
);

appcave_section_open(
	array(
		'id'    => 'buy',
		'class' => 'appcave-hub-editions',
	)
);
appcave_hub_head(
	array(
		'eyebrow'  => __( '01 · Where to buy', 'appcave' ),
		'title_id' => 'buy-title',
		'title'    => __( 'Pick your edition', 'appcave' ),
		'link'     => array( __( 'All stores and platforms →', 'appcave' ), appcave_hub_url( 'buy' ) ),
	)
);
?>

<!-- wp:group {"className":"appcave-grid appcave-grid--2","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","columnCount":2}} -->
<div class="wp-block-group appcave-grid appcave-grid--2">
	<?php
	foreach ( $appcave_editions as $appcave_edition ) :
		$appcave_class = 'is-style-card appcave-hub-edition' . ( $appcave_edition[4] ? ' appcave-hub-edition--featured' : '' );
		?>
	<!-- wp:group {"tagName":"article","className":"<?php echo esc_attr( $appcave_class ); ?>","layout":{"type":"default"}} -->
	<article class="wp-block-group <?php echo esc_attr( $appcave_class ); ?>">
		<!-- wp:group {"className":"appcave-hub-edition__top","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group appcave-hub-edition__top">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $appcave_edition[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"appcave-hub-price"} -->
			<p class="appcave-hub-price"><?php echo esc_html( $appcave_edition[1] ); ?> <em><?php echo esc_html__( 'MSRP', 'appcave' ); ?></em></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html( $appcave_edition[2] ); ?></p>
		<!-- /wp:paragraph -->

		<?php
		appcave_hub_buttons(
			array(
				array(
					'label'     => __( 'PS5 — see price', 'appcave' ),
					'url'       => '#[AFFILIATE-PS-' . $appcave_edition[3] . ']',
					'sponsored' => true,
				),
				array(
					'label'     => __( 'Xbox — see price', 'appcave' ),
					'url'       => '#[AFFILIATE-XBOX-' . $appcave_edition[3] . ']',
					'style'     => 'ghost',
					'sponsored' => true,
				),
			),
			'appcave-hub-edition__actions'
		);
		?>
	</article>
	<!-- /wp:group -->
	<?php endforeach; ?>
</div>
<!-- /wp:group -->

<?php
appcave_hub_fineprint( __( 'Prices shown are launch list prices. Store prices change — buttons open the live price at the retailer.', 'appcave' ) );
appcave_section_close();
