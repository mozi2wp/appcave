<?php
/**
 * Title: Install guide
 * Slug: appcave/install-steps
 * Categories: appcave, text
 * Keywords: install, steps, guide, how to, apk
 * Viewport Width: 1280
 * Description: Three numbered step cards and a warning note about "Install unknown apps". Source: design/Main.dc.html section 06.
 *
 * @package AppCave
 */

appcave_pattern_install_steps(
	array(
		'num'          => '06',
		'eyebrow'      => __( 'Install guide', 'appcave' ),
		'title'        => __( 'Install in three steps', 'appcave' ),
		'lede'         => __( 'Kitebox is installed directly from this site as an APK file. It takes about a minute.', 'appcave' ),
		'steps'        => array(
			array( __( 'Download the APK', 'appcave' ), esc_html__( 'Tap', 'appcave' ) . ' <strong>' . esc_html__( 'Download APK', 'appcave' ) . '</strong>. ' . esc_html__( 'When it finishes, check the file is 18.6 MB and, if you like, match the SHA-256 code.', 'appcave' ) ),
			array( __( 'Allow this one install', 'appcave' ), esc_html__( 'Android will ask you to allow installs from your browser. Go to', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Apps › Special access › Install unknown apps', 'appcave' ) . '</code> ' . esc_html__( 'and switch it on for your browser.', 'appcave' ) ),
			array( __( 'Open and set up', 'appcave' ), esc_html__( 'Open the downloaded file, tap', 'appcave' ) . ' <strong>' . esc_html__( 'Install', 'appcave' ) . '</strong>, ' . esc_html__( 'then grant storage access so Kitebox can scan your files.', 'appcave' ) ),
		),
		'warning_html' => '<strong>' . esc_html__( 'Before you switch on "Install unknown apps":', 'appcave' ) . '</strong> ' . esc_html__( 'it lets that browser install any APK, not just this one. Only download APKs from the developer\'s own site, and switch the setting back off once Kitebox is installed.', 'appcave' ),
	)
);
