<?php
/**
 * Title: Safety and permissions
 * Slug: appcave/safety
 * Categories: appcave, text
 * Keywords: safety, permissions, privacy, checksum, sha-256, security
 * Viewport Width: 1280
 * Description: What the app can access and why (with Required/Optional badges and a "Never requested" list), next to a card on checking the download's SHA-256 code. Source: design/Main.dc.html section 09.
 *
 * @package AppCave
 */

appcave_pattern_safety(
	array(
		'num'     => '09',
		'eyebrow' => __( 'Safety and permissions', 'appcave' ),
		'title'   => __( 'What the app can access, and why', 'appcave' ),
		'perms'   => array(
			array( 'folder', __( 'Storage access', 'appcave' ), 'badge', __( 'Required', 'appcave' ), __( 'To scan for duplicates and large files, and move the ones you pick to the bin.', 'appcave' ) ),
			array( 'bell', __( 'Notifications', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'For a weekly reminder to review new clutter. Off by default.', 'appcave' ) ),
			array( 'wifi', __( 'Internet', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'Only to check for updates. You can turn this off in settings.', 'appcave' ) ),
		),
		'never'   => array( __( 'Contacts', 'appcave' ), __( 'Location', 'appcave' ), __( 'Camera', 'appcave' ), __( 'Microphone', 'appcave' ), __( 'SMS', 'appcave' ) ),
		'card'    => array(
			'class'      => 'appcave-verify',
			'icon'       => 'shield-check',
			'title'      => __( 'Check your download is genuine', 'appcave' ),
			'paragraphs' => array(
				esc_html__( 'Every release has a SHA-256 code. If the code of your file matches the one shown at the top of this page, the file hasn\'t been changed.', 'appcave' ),
				esc_html__( 'On a computer, run:', 'appcave' ),
				esc_html__( 'On Android, a free hash-checker app can do the same. If the codes don\'t match, delete the file and download it again from this page.', 'appcave' ),
			),
			'code'       => 'sha256sum kitebox-2.4.1.apk',
		),
	)
);
