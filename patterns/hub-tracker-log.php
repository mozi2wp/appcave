<?php
/**
 * Title: Hub: update log and "play now" card
 * Slug: appcave/hub-tracker-log
 * Categories: appcave-hub
 * Keywords: update log, changelog, news, timeline, play now, alternatives
 * Viewport Width: 1280
 * Description: Dated update log (newest first; the date is the bold part of each item) next to a card pointing to games you can play on PC today. Source: design/Hub-PC.dc.html "Update log" and "Can't wait?".
 *
 * @package AppCave
 */

$appcave_log = array(
	array( __( '[Date]', 'appcave' ), __( '[What changed — e.g. "Store listing spotted on Steam."]', 'appcave' ) ),
	array( __( 'Nov 19, 2026', 'appcave' ), __( 'Console launch. No PC date given.', 'appcave' ) ),
);

appcave_section_open(
	array(
		'id'    => 'log',
		'alt'   => true,
		'class' => 'appcave-hub-log-section',
		'gap'   => false,
	)
);
?>
<!-- wp:columns {"className":"appcave-hub-split"} -->
<div class="wp-block-columns appcave-hub-split">
	<!-- wp:column -->
	<div class="wp-block-column">
		<?php appcave_hub_eyebrow( __( 'Update log', 'appcave' ) ); ?>

		<!-- wp:heading {"className":"appcave-hub-display"} -->
		<h2 class="wp-block-heading appcave-hub-display" id="log-title"><?php echo esc_html__( 'What changed', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:list {"ordered":true,"className":"appcave-hub-log"} -->
		<ol class="wp-block-list appcave-hub-log">
			<?php foreach ( $appcave_log as $appcave_entry ) : ?>
			<!-- wp:list-item -->
			<li><strong><?php echo esc_html( $appcave_entry[0] ); ?></strong> <?php echo esc_html( $appcave_entry[1] ); ?></li>
			<!-- /wp:list-item -->
			<?php endforeach; ?>
		</ol>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:group {"className":"is-style-card appcave-hub-playnow","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card appcave-hub-playnow">
			<?php appcave_hub_eyebrow( __( 'Play on PC today', 'appcave' ), 'appcave-hub-eyebrow--a3' ); ?>

			<!-- wp:heading {"className":"appcave-hub-display"} -->
			<h2 class="wp-block-heading appcave-hub-display" id="playnow-title"><?php echo esc_html__( 'Can’t wait?', 'appcave' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html__( 'Open City 5, Frontier Rider 2, Neon Circuit 2088 and more open-world games are on PC right now.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<?php
			appcave_hub_buttons(
				array(
					array(
						'label' => __( 'Games like Open City 6 on PC', 'appcave' ),
						'url'   => appcave_hub_url( 'similar' ),
					),
				)
			);
			?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<?php
appcave_section_close();
