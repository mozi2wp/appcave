<?php
/**
 * Title: Download card
 * Slug: appcave/download-card
 * Categories: appcave, call-to-action
 * Keywords: download, apk, version, button, card
 * Viewport Width: 1280
 * Description: Page heading (h1) with the app icon, the latest version, a full-width download button and three reassurance notes. Replace the button link with your APK file. Source: design/Download.dc.html download card.
 *
 * @package AppCave
 */

appcave_pattern_download_card(
	array(
		'title'   => __( 'Download Kitebox for Android', 'appcave' ),
		'sub'     => __( 'Free APK · direct from the developer · no sign-up', 'appcave' ),
		'version' => __( 'Version 2.4.1', 'appcave' ),
		'note'    => __( 'Latest · faster duplicate scan', 'appcave' ),
		'size'    => __( '18.6 MB', 'appcave' ),
		// Placeholder file address: replace it with the real APK link in the editor.
		'file'    => home_url( '/kitebox-2.4.1.apk' ),
		'button'  => __( 'Download version 2.4.1 · 18.6 MB', 'appcave' ),
		'checks'  => array(
			__( 'No waiting or countdown', 'appcave' ),
			__( 'No extra apps bundled', 'appcave' ),
			__( 'Checksum published below', 'appcave' ),
		),
	)
);
