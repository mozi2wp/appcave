<?php
/**
 * Title: Download page: Social (Circlet)
 * Slug: appcave/download-social
 * Categories: appcave-pages, appcave
 * Keywords: download, page, apk, checksum, social, circlet
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Description: The Social download page with demo copy: download card with an invite note in the second accent, after-download steps and checksum check, with file details and help links in the sidebar. Use it with the "Download page" template and the Social style variation. Source: design/Social-Download.dc.html.
 *
 * @package AppCave
 */

$appcave_code = 'e7c41d0a9b8f2e3c6d5a4b1f0e9d8c7b6a5f4e3d2c1b0a9f8e7d6c5b4a3f2e1d';

appcave_download_layout(
	static function () use ( $appcave_code ) {
		appcave_pattern_download_card(
			array(
				'title'   => __( 'Download Circlet for Android', 'appcave' ),
				'sub'     => __( 'Free · no ads in chats · ages 13 and up', 'appcave' ),
				'version' => __( 'Version 5.0.2', 'appcave' ),
				'note'    => __( 'Latest · shared photo albums', 'appcave' ),
				'size'    => __( '42 MB', 'appcave' ),
				// Placeholder file address: replace it with the real APK link in the editor.
				'file'    => home_url( '/circlet-5.0.2.apk' ),
				'button'  => __( 'Download version 5.0.2 · 42 MB', 'appcave' ),
				'callout' => array( 'people', __( 'Got an invite link? Install first, then open the link again and you\'ll join the circle automatically.', 'appcave' ) ),
				'checks'  => array(
					__( 'No countdown', 'appcave' ),
					__( 'Official, signed build', 'appcave' ),
					__( 'Checksum below', 'appcave' ),
				),
			)
		);
		appcave_pattern_after_download(
			array(
				'steps' => array(
					array( __( 'Open the file', 'appcave' ), esc_html__( 'Tap the download notification, or open circlet-5.0.2.apk from your Downloads folder.', 'appcave' ) ),
					array( __( 'Allow this install', 'appcave' ), esc_html__( 'If asked, allow your browser in', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Apps › Special access › Install unknown apps', 'appcave' ) . '</code>.' ),
					array( __( 'Verify your number', 'appcave' ), esc_html__( 'Open Circlet, enter your phone number and type the 6-digit code we send you.', 'appcave' ) ),
				),
				'note'  => __( 'Never share your 6-digit code with anyone — not even someone claiming to be from Circlet.', 'appcave' ),
			)
		);
		appcave_pattern_checksum(
			array(
				'version' => '5.0.2',
				'code'    => $appcave_code,
			)
		);
	},
	static function () use ( $appcave_code ) {
		appcave_pattern_file_details(
			array(
				'rows' => array(
					array( __( 'Version', 'appcave' ), __( 'Version 5.0.2', 'appcave' ) ),
					array( __( 'Size', 'appcave' ), __( '42 MB', 'appcave' ) ),
					array( __( 'Released', 'appcave' ), __( '21 Oct 2026', 'appcave' ) ),
					array( __( 'Requires', 'appcave' ), __( 'Android 8.0+', 'appcave' ) ),
					array( __( 'Tested up to', 'appcave' ), __( 'Android 16', 'appcave' ) ),
					array( __( 'Ages', 'appcave' ), __( '13 and up', 'appcave' ) ),
					array( __( 'Publisher', 'appcave' ), __( 'Circlet Inc.', 'appcave' ) ),
				),
				'code' => $appcave_code,
			)
		);
		appcave_pattern_help_card(
			array(
				'links' => array(
					array( home_url( '/#faq' ), __( 'Verification code not arriving', 'appcave' ) ),
					array( home_url( '/#privacy' ), __( 'Privacy and permissions', 'appcave' ) ),
					array( home_url( '/#faq' ), __( 'Move chats to a new phone', 'appcave' ) ),
				),
			)
		);
	}
);
