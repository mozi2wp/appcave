<?php
/**
 * Title: App information
 * Slug: appcave/app-info
 * Categories: appcave, text
 * Keywords: app info, details, version, size, requirements, publisher, table
 * Viewport Width: 1280
 * Description: Release card with app icon, name, "Latest version" badge and download button, over a 1/2/3-column grid of twelve facts with icons. Source: design/Sections.dc.html section C.
 *
 * @package AppCave
 */

// Bracketed values are sample figures: replace them with real release data.
appcave_pattern_app_info(
	array(
		'num'     => 'i',
		'eyebrow' => __( 'App information', 'appcave' ),
		'title'   => __( 'Everything about this release', 'appcave' ),
		'name'    => __( 'Kitebox — Storage Cleaner', 'appcave' ),
		'byline'  => __( 'Tools · by Kitebox Labs (fictional)', 'appcave' ),
		'button'  => array( __( 'Download 18.6 MB', 'appcave' ), home_url( '/download/' ) ),
		'facts'   => array(
			array( 'tag', __( 'Version', 'appcave' ), __( '2.4.1 (build 241)', 'appcave' ) ),
			array( 'package', __( 'File size', 'appcave' ), __( '18.6 MB', 'appcave' ) ),
			array( 'download', __( 'Downloads', 'appcave' ), __( '[Your number]', 'appcave' ) ),
			array( 'phone', __( 'Requires', 'appcave' ), __( 'Android 8.0 (Oreo) or newer', 'appcave' ) ),
			array( 'shield-check', __( 'Tested up to', 'appcave' ), __( 'Android 16', 'appcave' ) ),
			array( 'building', __( 'Publisher', 'appcave' ), __( 'Kitebox Labs', 'appcave' ) ),
			array( 'calendar', __( 'Last updated', 'appcave' ), __( '24 Oct 2026', 'appcave' ) ),
			array( 'grid', __( 'Category', 'appcave' ), __( 'Tools · Storage', 'appcave' ) ),
			array( 'coin', __( 'Price', 'appcave' ), __( 'Free · no in-app purchases', 'appcave' ) ),
			array( 'globe', __( 'Languages', 'appcave' ), __( 'English, Urdu, Hindi, Arabic +8', 'appcave' ) ),
			array( 'code', __( 'Package name', 'appcave' ), '<code>com.kitebox.cleaner</code>' ),
			array( 'cpu', __( 'Architecture', 'appcave' ), __( 'arm64-v8a, armeabi-v7a', 'appcave' ) ),
		),
		'foot'    => __( 'Sample figures for a fictional app. Replace them with your release data.', 'appcave' ),
	)
);
