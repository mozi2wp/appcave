<?php
/**
 * Title: Troubleshooting
 * Slug: appcave/troubleshooting
 * Categories: appcave, text
 * Keywords: troubleshooting, help, problems, errors, accordion
 * Viewport Width: 1280
 * Description: Common install problems as an accordion (native details, works without JavaScript). Source: design/Main.dc.html section 10.
 *
 * @package AppCave
 */

$appcave_items = array(
	array( __( '"App not installed" error', 'appcave' ), esc_html__( 'An older copy is usually in the way. Uninstall any previous Kitebox version, make sure you have at least 100 MB free, then open the APK again.', 'appcave' ) ),
	array( __( '"There was a problem parsing the package"', 'appcave' ), esc_html__( 'The download was probably cut short. Delete the file, download it again, and check it is 18.6 MB. Also confirm your phone runs Android 8.0 or newer.', 'appcave' ) ),
	array( __( 'The Install button is greyed out', 'appcave' ), esc_html__( 'A screen overlay (like a blue-light filter or chat bubble) can block it. Turn those off for a moment and try again.', 'appcave' ) ),
	array( __( 'The scan stays at 0%', 'appcave' ), esc_html__( 'Storage access wasn\'t granted. Go to', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Apps › Kitebox › Permissions', 'appcave' ) . '</code> ' . esc_html__( 'and allow access to files.', 'appcave' ) ),
	array( __( 'Files on my SD card don\'t show up', 'appcave' ), esc_html__( 'Open Kitebox, tap the storage picker at the top, choose your SD card and approve the one-time access prompt.', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="help" class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>10</strong><?php echo esc_html__( 'Troubleshooting', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="help-title"><?php echo esc_html__( 'Fix common install problems', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-acc-list","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-acc-list">
		<?php foreach ( $appcave_items as $appcave_item ) : ?>
		<!-- wp:details {"className":"is-style-accordion"} -->
		<details class="wp-block-details is-style-accordion"><summary><?php echo esc_html( $appcave_item[0] ); ?></summary><!-- wp:paragraph -->
		<p><?php echo wp_kses( $appcave_item[1], array( 'code' => array() ) ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
