<?php
/**
 * Title: Hub: PC version teaser
 * Slug: appcave/hub-pc-teaser
 * Categories: appcave-hub
 * Keywords: pc, release, waiting, alert, history, port
 * Viewport Width: 1280
 * Description: "Waiting for PC?" text with a sign-up slot and a link to the tracker, next to a list of past console-to-PC gaps ending in a dashed "TBA" card. Source: design/Hub-Main.dc.html section 02.
 *
 * @package AppCave
 */

// Game, dates, gap, is the open one.
$appcave_gaps = array(
	array( 'Open City 4', __( 'Apr 2008 → Dec 2008', 'appcave' ), __( '~8 mo', 'appcave' ), false ),
	array( 'Frontier Rider 2', __( 'Oct 2018 → Nov 2019', 'appcave' ), __( '13 mo', 'appcave' ), false ),
	array( 'Open City 5', __( 'Sep 2013 → Apr 2015', 'appcave' ), __( '19 mo', 'appcave' ), false ),
	array( 'Open City 6', __( 'Nov 2026 → ?', 'appcave' ), __( 'TBA', 'appcave' ), true ),
);

appcave_section_open(
	array(
		'id'    => 'pc',
		'alt'   => true,
		'class' => 'appcave-hub-pc',
		'gap'   => false,
	)
);
?>
<!-- wp:columns {"verticalAlignment":"center","className":"appcave-hub-split"} -->
<div class="wp-block-columns are-vertically-aligned-center appcave-hub-split">
	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<?php appcave_hub_eyebrow( __( '02 · PC version', 'appcave' ) ); ?>

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="pc-title"><?php echo esc_html__( 'Waiting for', 'appcave' ); ?> <?php echo appcave_hub_mark( __( 'PC?', 'appcave' ), 'accent-3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_html(). ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"is-style-lede"} -->
		<p class="is-style-lede"><?php echo esc_html__( 'Northline Studios has said a PC version is coming later but hasn’t given a date. Its last big games reached PC 8 to 19 months after console. Get one email the day it’s announced.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<?php appcave_hub_alert_slot( __( 'PC release alert', 'appcave' ) ); ?>

		<!-- wp:paragraph {"className":"appcave-hub-more"} -->
		<p class="appcave-hub-more"><a href="<?php echo esc_url( appcave_hub_url( 'pc' ) ); ?>"><?php echo esc_html__( 'Full PC tracker and system requirements →', 'appcave' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:list {"ordered":true,"className":"appcave-hub-gaps"} -->
		<ol class="wp-block-list appcave-hub-gaps">
			<?php
			foreach ( $appcave_gaps as $appcave_gap ) :
				$appcave_class = $appcave_gap[3] ? 'is-open' : '';
				$appcave_attrs = $appcave_class ? ' {"className":"is-open"}' : '';
				?>
			<!-- wp:list-item<?php echo $appcave_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed string. ?> -->
			<li<?php echo $appcave_class ? ' class="is-open"' : ''; ?>><strong><?php echo esc_html( $appcave_gap[0] ); ?></strong> <em><?php echo esc_html( $appcave_gap[1] ); ?></em> <?php echo appcave_hub_mark( $appcave_gap[2], $appcave_gap[3] ? 'accent-3' : 'accent-2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_html(). ?></li>
			<!-- /wp:list-item -->
			<?php endforeach; ?>
		</ol>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<?php
appcave_section_close();
