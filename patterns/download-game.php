<?php
/**
 * Title: Download page: Game (Cloudhop)
 * Slug: appcave/download-game
 * Categories: appcave-pages, appcave
 * Keywords: download, page, apk, checksum, game, cloudhop
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Description: The Game download page with demo copy: download card under a decorative banner, a Wi-Fi note in the second accent, after-download steps and checksum check, with file details and help links in the sidebar. Use it with the "Download page" template and the Game style variation. Source: design/Game-Download.dc.html.
 *
 * @package AppCave
 */

$appcave_code = '5e1a9b7c3d2f40e8a6b1c9d7e5f3a2b0c8d6e4f2a1b9c7d5e3f1a0b8c6d4e2f0';

appcave_download_layout(
	static function () use ( $appcave_code ) {
		appcave_pattern_download_card(
			array(
				'banner'           => true,
				'title'            => __( 'Download Cloudhop', 'appcave' ),
				'sub'              => __( 'Free to play · Rated Everyone · no account needed', 'appcave' ),
				'version'          => __( 'Version 3.2.0', 'appcave' ),
				'note'             => __( 'Latest · Season 3: Lantern Festival', 'appcave' ),
				'size'             => __( '186 MB', 'appcave' ),
				// Placeholder file address: replace it with the real APK link in the editor.
				'file'             => home_url( '/cloudhop-3.2.0.apk' ),
				'button'           => __( 'Download version 3.2.0 · 186 MB', 'appcave' ),
				'callout'          => array( 'info', __( 'This is a 186 MB download. Wi-Fi is recommended, and you\'ll need about 400 MB free to install.', 'appcave' ) ),
				'callout_position' => 'action',
				'checks'           => array(
					__( 'No countdown', 'appcave' ),
					__( 'No extra data files (OBB)', 'appcave' ),
					__( 'Official, unmodified build', 'appcave' ),
				),
			)
		);
		appcave_pattern_after_download(
			array(
				'steps' => array(
					array( __( 'Open the file', 'appcave' ), esc_html__( 'Tap the download notification, or open cloudhop-3.2.0.apk from your Downloads folder.', 'appcave' ) ),
					array( __( 'Allow this install', 'appcave' ), esc_html__( 'If asked, allow your browser in', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Apps › Special access › Install unknown apps', 'appcave' ) . '</code>.' ),
					array( __( 'Install and play', 'appcave' ), esc_html__( 'Tap Install, then Play. Your first run starts in seconds.', 'appcave' ) ),
				),
				'note'  => __( 'Skip "modded" or "unlimited coins" versions from other sites — they\'re a common source of malware and get accounts banned.', 'appcave' ),
			)
		);
		appcave_pattern_checksum(
			array(
				'version' => '3.2.0',
				'code'    => $appcave_code,
			)
		);
	},
	static function () use ( $appcave_code ) {
		appcave_pattern_file_details(
			array(
				'rows' => array(
					array( __( 'Version', 'appcave' ), __( 'Version 3.2.0', 'appcave' ) ),
					array( __( 'Size', 'appcave' ), __( '186 MB', 'appcave' ) ),
					array( __( 'Released', 'appcave' ), __( '28 Oct 2026', 'appcave' ) ),
					array( __( 'Requires', 'appcave' ), __( 'Android 8.0+ · 3 GB RAM', 'appcave' ) ),
					array( __( 'Tested up to', 'appcave' ), __( 'Android 16', 'appcave' ) ),
					array( __( 'Age rating', 'appcave' ), __( 'Everyone', 'appcave' ) ),
					array( __( 'Developer', 'appcave' ), __( 'Cloudhop Studio', 'appcave' ) ),
				),
				'code' => $appcave_code,
			)
		);
		appcave_pattern_help_card(
			array(
				'links' => array(
					array( home_url( '/#reqs' ), __( 'Will it run on my phone?', 'appcave' ) ),
					array( home_url( '/#faq' ), __( 'Fix lag and install errors', 'appcave' ) ),
					array( home_url( '/#safety' ), __( 'Parents\' guide', 'appcave' ) ),
				),
			)
		);
	}
);
