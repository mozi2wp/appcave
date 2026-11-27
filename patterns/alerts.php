<?php
/**
 * Title: Alerts and banners
 * Slug: appcave/alerts
 * Categories: appcave, text
 * Keywords: alert, notice, banner, warning, error, success, info, update
 * Viewport Width: 1280
 * Description: Four notices using the Group "Alert" styles (info, warning, success, error), each with an icon, a bold title, text and optional buttons. Status is never shown by colour alone. Copy any single alert into other sections. Source: design/Sections.dc.html section K.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );

// Style, title, text (may contain a link), buttons: [ label, href, style ].
$appcave_alerts = array(
	array(
		'info',
		__( 'Update available: version 2.4.1', 'appcave' ),
		esc_html__( 'Faster scans and bin filters. Installing keeps your settings.', 'appcave' ),
		array(
			array( __( 'Update now', 'appcave' ), $appcave_download, 'small' ),
			array( __( 'What\'s new', 'appcave' ), '#changelog', 'ghost-small' ),
		),
	),
	array(
		'warning',
		__( 'You\'re viewing an older version (2.3.0)', 'appcave' ),
		esc_html__( 'It may miss fixes for newer Android versions.', 'appcave' ) . ' <a href="' . esc_url( $appcave_download ) . '">' . esc_html__( 'Get the latest version', 'appcave' ) . '</a>.',
		array(),
	),
	array(
		'success',
		__( 'File verified', 'appcave' ),
		esc_html__( 'The checksum matches the official release.', 'appcave' ),
		array(),
	),
	array(
		'error',
		__( 'Download didn\'t finish', 'appcave' ),
		esc_html__( 'Check your connection and try again. The file should be 18.6 MB.', 'appcave' ),
		array(
			array( __( 'Try again', 'appcave' ), $appcave_download, 'ghost-small' ),
		),
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"constrained"}} -->
<section id="notices" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>!</strong><?php echo esc_html__( 'Notices', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="alerts-title"><?php echo esc_html__( 'Alerts and banners', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-acc-list","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-acc-list">
		<?php foreach ( $appcave_alerts as $appcave_alert ) : ?>
		<!-- wp:group {"className":"is-style-alert-<?php echo esc_attr( $appcave_alert[0] ); ?>","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-alert-<?php echo esc_attr( $appcave_alert[0] ); ?>">
			<!-- wp:group {"className":"appcave-alert__body","layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-alert__body">
				<!-- wp:paragraph {"className":"appcave-alert__title"} -->
				<p class="appcave-alert__title"><?php echo esc_html( $appcave_alert[1] ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php echo wp_kses( $appcave_alert[2], array( 'a' => array( 'href' => true ) ) ); ?></p>
				<!-- /wp:paragraph -->
				<?php if ( $appcave_alert[3] ) : ?>

				<!-- wp:buttons {"className":"appcave-alert__actions","style":{"spacing":{"blockGap":"8px"}}} -->
				<div class="wp-block-buttons appcave-alert__actions">
					<?php foreach ( $appcave_alert[3] as $appcave_button ) : ?>
					<!-- wp:button {"className":"is-style-<?php echo esc_attr( $appcave_button[2] ); ?>"} -->
					<div class="wp-block-button is-style-<?php echo esc_attr( $appcave_button[2] ); ?>"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_button[1] ); ?>"><?php echo esc_html( $appcave_button[0] ); ?></a></div>
					<!-- /wp:button -->
					<?php endforeach; ?>
				</div>
				<!-- /wp:buttons -->
				<?php endif; ?>
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
