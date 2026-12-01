<?php
/**
 * Title: Hub: system requirements (to be announced)
 * Slug: appcave/hub-tracker-specs
 * Categories: appcave-hub
 * Keywords: system requirements, pc specs, minimum, recommended, tba
 * Viewport Width: 1280
 * Description: Minimum and recommended PC requirements table with every cell "TBA", to fill from the official store page once published. Source: design/Hub-PC.dc.html "System requirements".
 *
 * @package AppCave
 */

$appcave_parts = array(
	__( 'Operating system', 'appcave' ),
	__( 'Processor', 'appcave' ),
	__( 'Graphics card', 'appcave' ),
	__( 'Memory', 'appcave' ),
	__( 'Storage', 'appcave' ),
	'DirectX',
);
$appcave_body  = '';
foreach ( $appcave_parts as $appcave_part ) {
	$appcave_body .= '<tr><th scope="row">' . esc_html( $appcave_part ) . '</th><td>' . esc_html__( 'TBA', 'appcave' ) . '</td><td>' . esc_html__( 'TBA', 'appcave' ) . '</td></tr>';
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section appcave-hub-specs","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"constrained","contentSize":"960px"}} -->
<section id="specs" class="wp-block-group alignfull appcave-section appcave-hub-specs">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<?php appcave_hub_eyebrow( __( 'PC specs', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="specs-title"><?php echo esc_html__( 'System requirements', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"appcave-hub-head__lede"} -->
		<p class="appcave-hub-head__lede"><?php echo esc_html__( 'Northline Studios hasn’t published PC requirements. We’ll fill this table from the official store page — no guesses.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-app-table appcave-req appcave-hub-specs__table"} -->
	<figure class="wp-block-table is-style-app-table appcave-req appcave-hub-specs__table"><table><thead><tr><th scope="col"><?php echo esc_html__( 'Part', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'Minimum', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'Recommended', 'appcave' ); ?></th></tr></thead><tbody><?php echo wp_kses_post( $appcave_body ); ?></tbody></table></figure>
	<!-- /wp:table -->
</section>
<!-- /wp:group -->
