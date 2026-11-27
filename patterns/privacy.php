<?php
/**
 * Title: Privacy and safety
 * Slug: appcave/privacy
 * Categories: appcave, text
 * Keywords: privacy, safety, permissions, encryption, report, block
 * Viewport Width: 1280
 * Description: Six privacy points with icons, then a permissions card (Optional badges and a "Never requested" list) next to a card that sends people to the download page. Source: design/Social-Main.dc.html section 06.
 *
 * @package AppCave
 */

appcave_pattern_safety(
	array(
		'id'          => 'privacy',
		'alt'         => false,
		'num'         => '06',
		'eyebrow'     => __( 'Privacy and safety', 'appcave' ),
		'title'       => __( 'You\'re in control of who sees what', 'appcave' ),
		'items'       => array(
			array( 'lock', __( 'Encrypted chats', 'appcave' ), __( 'Messages, voice notes and photos are end-to-end encrypted. Not even we can read them.', 'appcave' ) ),
			array( 'search-off', __( 'Not searchable', 'appcave' ), __( 'People can only reach you through an invite or a username you share.', 'appcave' ) ),
			array( 'no-ads', __( 'Block and report', 'appcave' ), __( 'Two taps from any message. Reports go to a human review team.', 'appcave' ) ),
			array( 'download', __( 'Your data, your call', 'appcave' ), __( 'Export everything or delete your account from settings, any time.', 'appcave' ) ),
			array( 'person', __( 'Teen protections', 'appcave' ), __( 'Accounts under 18 start private, with stricter invite rules by default.', 'appcave' ) ),
			array( 'heart', __( 'Kind by design', 'appcave' ), __( 'No likes or public counts, so there\'s nothing to compete over.', 'appcave' ) ),
		),
		'perms_title' => __( 'Permissions, and why', 'appcave' ),
		'perms'       => array(
			array( 'contact', __( 'Contacts', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'Only if you choose "Find friends". Numbers are matched as anonymous codes.', 'appcave' ) ),
			array( 'mic', __( 'Microphone and camera', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'Only while you record a voice note or take a photo.', 'appcave' ) ),
			array( 'image', __( 'Photos', 'appcave' ), 'badge-neutral', __( 'Selected only', 'appcave' ), __( 'You pick which photos to share. The app never scans your gallery.', 'appcave' ) ),
		),
		'never'       => array( __( 'Background location', 'appcave' ), __( 'SMS', 'appcave' ), __( 'Call logs', 'appcave' ) ),
		'card'        => array(
			'icon'       => 'shield-check',
			'title'      => __( 'Get Circlet only from here', 'appcave' ),
			'paragraphs' => array(
				esc_html__( 'Copies on other sites can be changed to read your messages. Check the file\'s SHA-256 code on the download page before installing.', 'appcave' ),
			),
			'button'     => array( __( 'Go to download page', 'appcave' ), home_url( '/download/' ), 'ghost' ),
		),
	)
);
