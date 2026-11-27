<?php
/**
 * Title: Version history
 * Slug: appcave/versions
 * Categories: appcave, text
 * Keywords: versions, changelog, releases, history, table, download
 * Viewport Width: 1280
 * Description: Table of releases with date, size, changes and a download link; scrolls inside its own box on small screens. Source: design/Main.dc.html section 08.
 *
 * @package AppCave
 */

appcave_pattern_versions(
	array(
		'num'     => '08',
		'eyebrow' => __( 'Versions', 'appcave' ),
		'title'   => __( 'Version history', 'appcave' ),
		'lede'    => __( 'Use the latest version unless a newer one doesn\'t work on your phone.', 'appcave' ),
		'url'     => home_url( '/download/' ),
		'rows'    => array(
			array( '2.4.1', __( 'Oct 2026', 'appcave' ), __( '18.6 MB', 'appcave' ), __( 'Faster duplicate scan, bin filters', 'appcave' ) ),
			array( '2.4.0', __( 'Sep 2026', 'appcave' ), __( '18.2 MB', 'appcave' ), __( 'SD card support, new home screen', 'appcave' ) ),
			array( '2.3.2', __( 'Aug 2026', 'appcave' ), __( '17.5 MB', 'appcave' ), __( 'Fixes for Android 15 permissions', 'appcave' ) ),
			array( '2.3.0', __( 'Jun 2026', 'appcave' ), __( '17.1 MB', 'appcave' ), __( 'Added 30-day safe bin', 'appcave' ) ),
		),
	)
);
