<?php
/**
 * Title: Hub: call to action band
 * Slug: appcave/hub-cta
 * Categories: appcave-hub, call-to-action
 * Keywords: call to action, cta, buy, compare, tracker, band
 * Viewport Width: 1280
 * Description: Alt-background band with a heading on one side and "Compare prices" and "PC release tracker" buttons on the other. Source: design/Hub-Similar.dc.html "Still want the real thing?".
 *
 * @package AppCave
 */

appcave_section_open(
	array(
		'id'    => 'cta',
		'alt'   => true,
		'class' => 'appcave-hub-cta',
		'gap'   => false,
	)
);
?>
<!-- wp:columns {"verticalAlignment":"center","className":"appcave-hub-split"} -->
<div class="wp-block-columns are-vertically-aligned-center appcave-hub-split">
	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<?php appcave_hub_eyebrow( __( 'Still want the real thing?', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="cta-title"><?php echo esc_html__( 'Open City 6 is on PS5 and Xbox now', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<?php
		appcave_hub_buttons(
			array(
				array(
					'label' => __( 'Compare Open City 6 prices', 'appcave' ),
					'url'   => appcave_hub_url( 'buy' ),
					'style' => 'large',
				),
				array(
					'label' => __( 'PC release tracker', 'appcave' ),
					'url'   => appcave_hub_url( 'pc' ),
					'style' => 'ghost-large',
				),
			)
		);
		?>
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<?php
appcave_section_close();
