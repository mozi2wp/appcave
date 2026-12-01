<?php
/**
 * Title: Hub: release gap history
 * Slug: appcave/hub-tracker-history
 * Categories: appcave-hub
 * Keywords: history, months, bars, chart, pc port, gap
 * Viewport Width: 1280
 * Description: Bar list of past console-to-PC gaps in months, with dates and the figure as text (the bar only repeats it). Bar length comes from the row's class appcave-hub-months-N (N = 1 to 24): change it in Advanced > Additional CSS class(es) when you edit a figure. Source: design/Hub-PC.dc.html "How long PC usually waits".
 *
 * @package AppCave
 */

// Game, dates, months (bar), label.
$appcave_rows = array(
	array( 'Open City 4', __( 'Apr 2008 → Dec 2008', 'appcave' ), 8, __( '~8 months', 'appcave' ) ),
	array( 'Frontier Rider 2', __( 'Oct 2018 → Nov 2019', 'appcave' ), 13, __( '13 months', 'appcave' ) ),
	array( 'Open City 5', __( 'Sep 2013 → Apr 2015', 'appcave' ), 19, __( '19 months', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section appcave-hub-history","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"constrained"}} -->
<section id="history" class="wp-block-group alignfull appcave-section is-style-alt-section appcave-hub-history">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<?php appcave_hub_eyebrow( __( 'The pattern', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="history-title"><?php echo esc_html__( 'How long PC usually waits', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"appcave-hub-head__lede"} -->
		<p class="appcave-hub-head__lede"><?php echo esc_html__( 'Months between console and PC launch for Northline’s last big releases. Not a prediction — just history.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-hub-history__list","style":{"spacing":{"blockGap":"18px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-hub-history__list">
		<?php
		foreach ( $appcave_rows as $appcave_row ) :
			$appcave_class = 'appcave-hub-history__row appcave-hub-months-' . (int) $appcave_row[2];
			?>
		<!-- wp:group {"className":"<?php echo esc_attr( $appcave_class ); ?>","layout":{"type":"default"}} -->
		<div class="wp-block-group <?php echo esc_attr( $appcave_class ); ?>">
			<!-- wp:paragraph {"className":"appcave-hub-history__game"} -->
			<p class="appcave-hub-history__game"><strong><?php echo esc_html( $appcave_row[0] ); ?></strong><br><?php echo esc_html( $appcave_row[1] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"appcave-hub-history__bar"} -->
			<p class="appcave-hub-history__bar"><?php echo esc_html( $appcave_row[3] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
