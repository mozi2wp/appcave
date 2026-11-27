<?php
/**
 * Title: FAQ
 * Slug: appcave/faq
 * Categories: appcave, text
 * Keywords: faq, questions, answers, accordion
 * Viewport Width: 1280
 * Description: Frequently asked questions as an accordion (native details, works without JavaScript). Source: design/Main.dc.html section 11.
 *
 * @package AppCave
 */

$appcave_items = array(
	array( __( 'Is Kitebox free?', 'appcave' ), esc_html__( 'Yes. All features are free, with no account or subscription.', 'appcave' ) ),
	array( __( 'Will it delete anything automatically?', 'appcave' ), esc_html__( 'No. Kitebox only suggests files. You choose what goes, and removed files stay in the bin for 30 days.', 'appcave' ) ),
	array( __( 'How do I get updates?', 'appcave' ), esc_html__( 'The app tells you when a new version is out and links back to this page. Installing it over the old version keeps your settings.', 'appcave' ) ),
	array( __( 'Does it collect my data?', 'appcave' ), esc_html__( 'No. Scans run on your phone and file names never leave it. See the', 'appcave' ) . ' <a href="#safety">' . esc_html__( 'permissions list', 'appcave' ) . '</a> ' . esc_html__( 'for details.', 'appcave' ) ),
	array( __( 'Can I use it on my iPhone or PC?', 'appcave' ), esc_html__( 'Not yet. Kitebox is Android only for now.', 'appcave' ) ),
	array( __( 'How do I uninstall it?', 'appcave' ), esc_html__( 'Like any app: press and hold its icon and choose Uninstall. Empty the bin first if you want those files gone for good.', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="faq" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>11</strong><?php echo esc_html__( 'FAQ', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="faq-title"><?php echo esc_html__( 'Frequently asked questions', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-acc-list","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-acc-list">
		<?php foreach ( $appcave_items as $appcave_item ) : ?>
		<!-- wp:details {"className":"is-style-accordion"} -->
		<details class="wp-block-details is-style-accordion"><summary><?php echo esc_html( $appcave_item[0] ); ?></summary><!-- wp:paragraph -->
		<p><?php echo wp_kses( $appcave_item[1], array( 'a' => array( 'href' => true ) ) ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
