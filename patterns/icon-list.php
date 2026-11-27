<?php
/**
 * Title: Icon and text list
 * Slug: appcave/icon-list
 * Categories: appcave, text
 * Keywords: benefits, why, icons, list
 * Viewport Width: 1280
 * Description: Six short benefits, each with an icon, without cards, in a 1/2/3-column grid. Source: design/Main.dc.html section 05.
 *
 * @package AppCave
 */

appcave_pattern_icon_list(
	array(
		'num'     => '05',
		'eyebrow' => __( 'Why Kitebox', 'appcave' ),
		'title'   => __( 'Small app, careful by default', 'appcave' ),
		'items'   => array(
			array( 'download', __( 'Light download', 'appcave' ), __( 'Under 20 MB, so it installs fast even on slow connections.', 'appcave' ) ),
			array( 'battery', __( 'Easy on battery', 'appcave' ), __( 'Scans only when you ask. Nothing runs in the background.', 'appcave' ) ),
			array( 'no-ads', __( 'No pop-up ads', 'appcave' ), __( 'No full-screen ads interrupting you while you clean.', 'appcave' ) ),
			array( 'offline', __( 'Works offline', 'appcave' ), __( 'Every tool works without an internet connection.', 'appcave' ) ),
			array( 'moon', __( 'Dark mode', 'appcave' ), __( 'Follows your phone\'s theme, or pick light or dark yourself.', 'appcave' ) ),
			array( 'refresh', __( 'Regular updates', 'appcave' ), __( 'New releases are listed below with a clear change log.', 'appcave' ) ),
		),
	)
);
