<?php
/**
 * Title: After downloading
 * Slug: appcave/after-download
 * Categories: appcave, text
 * Keywords: install, steps, after download, apk, unknown apps
 * Viewport Width: 1280
 * Description: Three numbered steps joined by a line (open, allow, install) and a warning note to switch "Install unknown apps" back off. Source: design/Download.dc.html "After downloading".
 *
 * @package AppCave
 */

appcave_pattern_after_download(
	array(
		'steps' => array(
			array( __( 'Open the file', 'appcave' ), esc_html__( 'Tap the download notification, or find kitebox-2.4.1.apk in your Files app under Downloads.', 'appcave' ) ),
			array( __( 'Allow this install', 'appcave' ), esc_html__( 'If Android asks, allow your browser to install apps:', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Apps › Special access › Install unknown apps', 'appcave' ) . '</code>.' ),
			array( __( 'Install and open', 'appcave' ), esc_html__( 'Tap Install, then Open. Grant storage access when Kitebox asks.', 'appcave' ) ),
		),
		'note'  => __( 'Switch "Install unknown apps" back off once you\'re done, so nothing else can install without asking.', 'appcave' ),
	)
);
