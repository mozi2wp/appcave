<?php
/**
 * Title: System requirements
 * Slug: appcave/requirements
 * Categories: appcave, text
 * Keywords: requirements, specs, minimum, recommended, game, ram, android
 * Viewport Width: 1280
 * Description: Table of minimum and recommended specs (Android version, memory, storage, graphics, frame rate), with the recommended column in bold. Source: design/Game-Main.dc.html section 06.
 *
 * @package AppCave
 */

appcave_pattern_requirements(
	array(
		'num'     => '06',
		'eyebrow' => __( 'Requirements', 'appcave' ),
		'title'   => __( 'Will it run on my phone?', 'appcave' ),
		'lede'    => __( 'Most phones from the last five years run it smoothly. Recommended specs unlock 60 fps and high effects.', 'appcave' ),
		'rows'    => array(
			array( __( 'Android', 'appcave' ), '8.0', __( '12 or newer', 'appcave' ) ),
			array( __( 'Memory (RAM)', 'appcave' ), __( '3 GB', 'appcave' ), __( '6 GB', 'appcave' ) ),
			array( __( 'Free storage', 'appcave' ), __( '400 MB', 'appcave' ), __( '1 GB', 'appcave' ) ),
			array( __( 'Graphics', 'appcave' ), 'OpenGL ES 3.0', 'Vulkan 1.1' ),
			array( __( 'Frame rate', 'appcave' ), __( '30 fps', 'appcave' ), __( '60 fps', 'appcave' ) ),
		),
	)
);
