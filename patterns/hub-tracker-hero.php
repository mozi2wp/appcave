<?php
/**
 * Title: Hub: release tracker hero
 * Slug: appcave/hub-tracker-hero
 * Categories: appcave-hub
 * Keywords: release date, tracker, pc, status, countdown, alert
 * Viewport Width: 1280
 * Description: Page title (breadcrumbs, h1, lede, "last checked" line) next to a status card: current status, console launch, past PC gaps and a sign-up slot for the announcement. Use once per page, at the top. Source: design/Hub-PC.dc.html hero.
 *
 * @package AppCave
 */

$appcave_facts = array(
	array( __( 'Console launch', 'appcave' ), __( 'Nov 19, 2026', 'appcave' ) ),
	array( __( 'Past PC gaps', 'appcave' ), __( '8–19 months', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-hub-title appcave-hub-title--split","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull appcave-hub-title appcave-hub-title--split">
	<!-- wp:columns {"verticalAlignment":"center","className":"appcave-hub-split"} -->
	<div class="wp-block-columns are-vertically-aligned-center appcave-hub-split">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:breadcrumbs /-->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading" id="page-title">Open City 6 <?php echo appcave_hub_mark( __( 'PC', 'appcave' ), 'accent-3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_html(). ?> <?php echo esc_html__( 'release date', 'appcave' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"is-style-lede"} -->
			<p class="is-style-lede"><?php echo esc_html__( 'Everything confirmed so far about Open City 6 on PC — date, stores, price and system requirements. We update this page the moment Northline Studios announces anything.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"appcave-hub-meta"} -->
			<p class="appcave-hub-meta"><?php echo esc_html__( 'Last checked [date] · By [author]', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"is-style-card appcave-hub-status-card","layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-card appcave-hub-status-card">
				<?php appcave_hub_eyebrow( __( 'Status', 'appcave' ), 'appcave-hub-status-card__label' ); ?>

				<!-- wp:paragraph {"className":"appcave-hub-status-card__value"} -->
				<p class="appcave-hub-status-card__value"><?php echo esc_html__( 'Not announced', 'appcave' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:group {"className":"appcave-hub-status-card__facts","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":2}} -->
				<div class="wp-block-group appcave-hub-status-card__facts">
					<?php foreach ( $appcave_facts as $appcave_fact ) : ?>
					<!-- wp:group {"layout":{"type":"default"}} -->
					<div class="wp-block-group">
						<!-- wp:paragraph {"className":"appcave-hub-facts__label"} -->
						<p class="appcave-hub-facts__label"><?php echo esc_html( $appcave_fact[0] ); ?></p>
						<!-- /wp:paragraph -->

						<!-- wp:paragraph {"className":"appcave-hub-status-card__fact"} -->
						<p class="appcave-hub-status-card__fact"><?php echo esc_html( $appcave_fact[1] ); ?></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
					<?php endforeach; ?>
				</div>
				<!-- /wp:group -->

				<?php appcave_hub_alert_slot( __( 'Get one email when the date drops', 'appcave' ) ); ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
