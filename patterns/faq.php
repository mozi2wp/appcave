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

appcave_pattern_accordion(
	array(
		'id'      => 'faq',
		'alt'     => true,
		'num'     => '11',
		'eyebrow' => __( 'FAQ', 'appcave' ),
		'title'   => __( 'Frequently asked questions', 'appcave' ),
		'items'   => array(
			array( __( 'Is Kitebox free?', 'appcave' ), esc_html__( 'Yes. All features are free, with no account or subscription.', 'appcave' ) ),
			array( __( 'Will it delete anything automatically?', 'appcave' ), esc_html__( 'No. Kitebox only suggests files. You choose what goes, and removed files stay in the bin for 30 days.', 'appcave' ) ),
			array( __( 'How do I get updates?', 'appcave' ), esc_html__( 'The app tells you when a new version is out and links back to this page. Installing it over the old version keeps your settings.', 'appcave' ) ),
			array( __( 'Does it collect my data?', 'appcave' ), esc_html__( 'No. Scans run on your phone and file names never leave it. See the', 'appcave' ) . ' <a href="#safety">' . esc_html__( 'permissions list', 'appcave' ) . '</a> ' . esc_html__( 'for details.', 'appcave' ) ),
			array( __( 'Can I use it on my iPhone or PC?', 'appcave' ), esc_html__( 'Not yet. Kitebox is Android only for now.', 'appcave' ) ),
			array( __( 'How do I uninstall it?', 'appcave' ), esc_html__( 'Like any app: press and hold its icon and choose Uninstall. Empty the bin first if you want those files gone for good.', 'appcave' ) ),
		),
	)
);
