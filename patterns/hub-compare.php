<?php
/**
 * Title: Hub: edition comparison table
 * Slug: appcave/hub-compare
 * Categories: appcave-hub
 * Keywords: editions, compare, table, standard, ultimate
 * Viewport Width: 1280
 * Description: Two-edition comparison table (list price, base game, bonus content, disc). Bracketed cells are placeholders to fill from the official store listing. Source: design/Hub-Buy.dc.html editions.
 *
 * @package AppCave
 */

// Row label, Standard, Ultimate.
$appcave_rows = array(
	array( __( 'List price', 'appcave' ), '$79.99', '$99.99' ),
	array( __( 'Base game', 'appcave' ), __( 'Yes', 'appcave' ), __( 'Yes', 'appcave' ) ),
	array( __( 'Bonus content', 'appcave' ), '—', __( '[From the official listing]', 'appcave' ) ),
	array( __( 'Disc available', 'appcave' ), __( '[Check]', 'appcave' ), __( '[Check]', 'appcave' ) ),
);

$appcave_body = '';
foreach ( $appcave_rows as $appcave_row ) {
	$appcave_body .= '<tr><th scope="row">' . esc_html( $appcave_row[0] ) . '</th><td>' . esc_html( $appcave_row[1] ) . '</td><td>' . esc_html( $appcave_row[2] ) . '</td></tr>';
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section appcave-hub-compare","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"constrained","contentSize":"960px"}} -->
<section id="editions" class="wp-block-group alignfull appcave-section is-style-alt-section appcave-hub-compare">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<?php appcave_hub_eyebrow( __( 'Editions', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="editions-title"><?php echo esc_html__( 'Standard vs Ultimate', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:table {"hasFixedLayout":false,"className":"appcave-hub-compare__table"} -->
	<figure class="wp-block-table appcave-hub-compare__table"><table><thead><tr><th scope="col"><span class="screen-reader-text"><?php echo esc_html__( 'Feature', 'appcave' ); ?></span></th><th scope="col"><?php echo esc_html__( 'Standard', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'Ultimate', 'appcave' ); ?></th></tr></thead><tbody><?php echo wp_kses_post( $appcave_body ); ?></tbody></table></figure>
	<!-- /wp:table -->
</section>
<!-- /wp:group -->
