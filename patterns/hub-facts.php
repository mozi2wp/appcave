<?php
/**
 * Title: Hub: quick facts
 * Slug: appcave/hub-facts
 * Categories: appcave-hub
 * Keywords: facts, release date, price, platforms, at a glance
 * Viewport Width: 1280
 * Description: Four big facts in a band (release date, consoles, price from, PC version), 2 columns on phones and 4 from 900px. Source: design/Hub-Main.dc.html quick facts.
 *
 * @package AppCave
 */

// Label, value, highlight (accent-2 for open questions such as "TBA").
$appcave_facts = array(
	array( __( 'Released', 'appcave' ), __( 'Nov 19, 2026', 'appcave' ), false ),
	array( __( 'Consoles', 'appcave' ), __( 'PS5 · Xbox Series', 'appcave' ), false ),
	array( __( 'Editions from', 'appcave' ), '$79.99', false ),
	array( __( 'PC version', 'appcave' ), __( 'TBA', 'appcave' ), true ),
);
?>
<!-- wp:group {"align":"full","className":"appcave-hub-facts","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull appcave-hub-facts">
	<!-- wp:group {"className":"appcave-hub-facts__grid","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"grid","columnCount":4}} -->
	<div class="wp-block-group appcave-hub-facts__grid">
		<?php
		foreach ( $appcave_facts as $appcave_fact ) :
			$appcave_value_class = 'appcave-hub-facts__value' . ( $appcave_fact[2] ? ' is-open' : '' );
			?>
		<!-- wp:group {"className":"appcave-hub-facts__item","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-hub-facts__item">
			<!-- wp:paragraph {"className":"appcave-hub-facts__label"} -->
			<p class="appcave-hub-facts__label"><?php echo esc_html( $appcave_fact[0] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"<?php echo esc_attr( $appcave_value_class ); ?>"} -->
			<p class="<?php echo esc_attr( $appcave_value_class ); ?>"><?php echo esc_html( $appcave_fact[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
