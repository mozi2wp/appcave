<?php
/**
 * Title: Stats row
 * Slug: appcave/stats
 * Categories: appcave, text
 * Keywords: stats, numbers, figures, counters
 * Viewport Width: 1280
 * Description: Four large figures with labels in a 2/4-column grid. Ships with bracketed placeholder figures: enter only numbers you can back up. Source: design/Sections.dc.html section D.
 *
 * @package AppCave
 */

// Figure, accent suffix, label. Bracketed figures are placeholders, not real data.
$appcave_stats = array(
	array( '[1M]', '+', __( 'Downloads', 'appcave' ) ),
	array( '[4.6]', '★', __( 'Average rating', 'appcave' ) ),
	array( '[6.2]', __( ' GB', 'appcave' ), __( 'Typical space freed', 'appcave' ) ),
	array( '[12]', '', __( 'Languages', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>#</strong><?php echo esc_html__( 'By the numbers', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="stats-title"><?php echo esc_html__( 'Trusted on phones everywhere', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-stats","layout":{"type":"grid","columnCount":4}} -->
	<div class="wp-block-group appcave-stats">
		<?php
		foreach ( $appcave_stats as $appcave_stat ) :
			// Escaped here, not with wp_kses() on output: kses would strip the rgba()
			// style that the editor's text-colour format saves, and break the block.
			$appcave_value = esc_html( $appcave_stat[0] );
			if ( '' !== $appcave_stat[1] ) {
				$appcave_value .= '<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">' . esc_html( $appcave_stat[1] ) . '</mark>';
			}
			?>
		<!-- wp:group {"className":"appcave-stat","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-stat">
			<!-- wp:paragraph {"className":"appcave-stat__value"} -->
			<p class="appcave-stat__value"><?php echo $appcave_value; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built above from esc_html() parts. ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"appcave-stat__label"} -->
			<p class="appcave-stat__label"><?php echo esc_html( $appcave_stat[2] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"className":"appcave-sample-note"} -->
	<p class="appcave-sample-note"><?php echo esc_html__( 'Placeholder figures. Replace them with numbers you can verify.', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
