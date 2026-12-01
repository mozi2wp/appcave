<?php
/**
 * Title: Hub: store table with platform tabs
 * Slug: appcave/hub-stores
 * Categories: appcave-hub
 * Keywords: stores, where to buy, prices, platforms, tabs, affiliate, compare
 * Viewport Width: 1280
 * Description: Core Tabs block with the "Platform tabs" style: one store table per console (store, format, price per edition, affiliate link) and a "not on PC yet" panel with a sign-up slot. Arrow keys, Home and End move between tabs; without JavaScript the panels are shown one after another. Prices are [PRICE] placeholders and links "#[AFFILIATE-…]". Source: design/Hub-Buy.dc.html platform tabs.
 *
 * @package AppCave
 */

$appcave_editions = array( __( 'Standard', 'appcave' ), __( 'Ultimate', 'appcave' ) );
$appcave_tabs     = array(
	array(
		__( 'PS5 · Available', 'appcave' ),
		__( 'PS5 stores', 'appcave' ),
		array(
			array( 'PlayStation Store', __( 'Digital', 'appcave' ), 'PSSTORE' ),
			array( 'Amazon', __( 'Disc', 'appcave' ), 'AMAZON-PS5' ),
			array( 'Best Buy', __( 'Disc / Digital code', 'appcave' ), 'BESTBUY-PS5' ),
			array( 'Walmart', __( 'Disc', 'appcave' ), 'WALMART-PS5' ),
			array( 'GameStop', __( 'Disc / Digital code', 'appcave' ), 'GAMESTOP-PS5' ),
		),
	),
	array(
		__( 'Xbox Series X|S · Available', 'appcave' ),
		__( 'Xbox Series X|S stores', 'appcave' ),
		array(
			array( 'Microsoft Store', __( 'Digital', 'appcave' ), 'MSSTORE' ),
			array( 'Amazon', __( 'Disc / Digital code', 'appcave' ), 'AMAZON-XBOX' ),
			array( 'Best Buy', __( 'Disc / Digital code', 'appcave' ), 'BESTBUY-XBOX' ),
			array( 'Walmart', __( 'Disc', 'appcave' ), 'WALMART-XBOX' ),
			array( 'GameStop', __( 'Disc / Digital code', 'appcave' ), 'GAMESTOP-XBOX' ),
		),
	),
);
$appcave_pc_label = __( 'PC · TBA', 'appcave' );

$appcave_buttons = '';
foreach ( $appcave_tabs as $appcave_tab ) {
	$appcave_buttons .= '<button type="button" role="tab">' . esc_html( $appcave_tab[0] ) . '</button>';
}
$appcave_buttons .= '<button type="button" role="tab">' . esc_html( $appcave_pc_label ) . '</button>';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-hub-stores","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"constrained"}} -->
<section id="stores" class="wp-block-group alignfull appcave-section appcave-hub-stores">
	<!-- wp:heading {"className":"screen-reader-text"} -->
	<h2 class="wp-block-heading screen-reader-text" id="stores-title"><?php echo esc_html__( 'Stores by platform', 'appcave' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:tabs {"className":"is-style-platform-tabs"} -->
	<div class="wp-block-tabs is-style-platform-tabs"><!-- wp:tab-list {"ariaLabel":"<?php echo esc_attr__( 'Platform', 'appcave' ); ?>"} -->
	<div role="tablist" aria-label="<?php echo esc_attr__( 'Platform', 'appcave' ); ?>" class="wp-block-tab-list"><?php echo wp_kses_post( $appcave_buttons ); ?></div>
	<!-- /wp:tab-list -->

	<!-- wp:tab-panels -->
	<div class="wp-block-tab-panels">
		<?php foreach ( $appcave_tabs as $appcave_tab ) : ?>
		<!-- wp:tab-panel {"label":"<?php echo esc_attr( $appcave_tab[0] ); ?>"} -->
		<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><?php appcave_hub_store_table( $appcave_tab[1], $appcave_tab[2], $appcave_editions ); ?></section>
		<!-- /wp:tab-panel -->
		<?php endforeach; ?>

		<!-- wp:tab-panel {"label":"<?php echo esc_attr( $appcave_pc_label ); ?>"} -->
		<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:group {"className":"is-style-card appcave-hub-pending-card","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card appcave-hub-pending-card">
			<!-- wp:group {"className":"appcave-hub-pending-card__text","layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-hub-pending-card__text">
				<?php appcave_hub_eyebrow( __( 'PC · Not announced', 'appcave' ), 'appcave-hub-eyebrow--a3' ); ?>

				<!-- wp:heading {"level":3,"className":"appcave-hub-display"} -->
				<h3 class="wp-block-heading appcave-hub-display"><?php echo esc_html__( 'Not on PC — yet', 'appcave' ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html__( 'Northline Studios says a PC version will come after the console launch. No date, store page or price yet. We’ll add Steam, Epic and Northline Store links the day they go live.', 'appcave' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"appcave-hub-more"} -->
				<p class="appcave-hub-more"><a href="<?php echo esc_url( appcave_hub_url( 'pc' ) ); ?>"><?php echo esc_html__( 'Follow the PC tracker →', 'appcave' ); ?></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"appcave-hub-pending-card__form","layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-hub-pending-card__form">
				<?php appcave_hub_alert_slot( __( 'Email me when PC pre-orders open', 'appcave' ) ); ?>

				<?php
				appcave_hub_buttons(
					array(
						array(
							'label' => __( 'Games like Open City 6 on PC now', 'appcave' ),
							'url'   => appcave_hub_url( 'similar' ),
							'style' => 'ghost',
						),
					)
				);
				?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group --></section>
		<!-- /wp:tab-panel -->
	</div>
	<!-- /wp:tab-panels --></div>
	<!-- /wp:tabs -->

	<?php appcave_hub_fineprint( __( 'Launch list price: $79.99 Standard, $99.99 Ultimate. We may earn a commission when you buy through these links.', 'appcave' ) ); ?>
</section>
<!-- /wp:group -->
