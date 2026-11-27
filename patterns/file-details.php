<?php
/**
 * Title: File details
 * Slug: appcave/file-details
 * Categories: appcave, text
 * Keywords: file, details, version, size, requirements, sha-256, sidebar
 * Viewport Width: 400
 * Description: Sidebar card listing version, size, release date, requirements, architecture and publisher, then the SHA-256 code with a copy button. Source: design/Download.dc.html "File details".
 *
 * @package AppCave
 */

appcave_pattern_file_details(
	array(
		'rows' => array(
			array( __( 'Version', 'appcave' ), __( 'Version 2.4.1', 'appcave' ) ),
			array( __( 'Size', 'appcave' ), __( '18.6 MB', 'appcave' ) ),
			array( __( 'Released', 'appcave' ), __( '24 Oct 2026', 'appcave' ) ),
			array( __( 'Requires', 'appcave' ), __( 'Android 8.0+', 'appcave' ) ),
			array( __( 'Tested up to', 'appcave' ), __( 'Android 16', 'appcave' ) ),
			array( __( 'Architecture', 'appcave' ), __( 'arm64, armv7', 'appcave' ) ),
			array( __( 'Publisher', 'appcave' ), __( 'Kitebox Labs', 'appcave' ) ),
		),
		'code' => 'a3f96c1e0b7d52e89f41c6a07d3be2154c98f0aa61d73e2b90c45f18b7e62d03',
	)
);
