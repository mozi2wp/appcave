<?php
/**
 * Title: Hero with phone mockup
 * Slug: appcave/hero-mockup
 * Categories: appcave, banner
 * Keywords: hero, download, app, apk, header
 * Viewport Width: 1280
 * Description: Page heading, short pitch, download buttons, file facts and SHA-256 checksum with a copy button, next to a phone mockup. Source: design/Main.dc.html hero.
 *
 * @package AppCave
 */

appcave_pattern_hero(
	array(
		'badge'   => __( 'New in 2.4: faster duplicate scan', 'appcave' ),
		'title'   => __( 'Free up phone storage in minutes — without losing anything you care about.', 'appcave' ),
		'lede'    => __( 'Kitebox finds duplicate photos, oversized videos and leftover app files, then shows you exactly what will go. Nothing is deleted until you say so.', 'appcave' ),
		'primary' => array( __( 'Download APK', 'appcave' ), home_url( '/download/' ) ),
		'ghost'   => array( __( 'Previous versions', 'appcave' ), '#versions' ),
		'facts'   => array(
			array( __( 'Version', 'appcave' ), '2.4.1' ),
			array( __( 'File size', 'appcave' ), __( '18.6 MB', 'appcave' ) ),
			array( __( 'Requires', 'appcave' ), __( 'Android 8.0+', 'appcave' ) ),
			array( __( 'Updated', 'appcave' ), __( 'Oct 2026', 'appcave' ) ),
		),
		'sha'     => 'a3f9 6c1e 0b7d 52e8 9f41 c6a0 7d3b e215 4c98 f0aa 61d7 3e2b 90c4 5f18 b7e6 2d03',
	)
);
