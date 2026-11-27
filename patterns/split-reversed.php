<?php
/**
 * Title: Split reversed: image and text
 * Slug: appcave/split-reversed
 * Categories: appcave, text, media
 * Keywords: split, media, image, text, reversed
 * Viewport Width: 1280
 * Description: Image on the left and text on the right on wide screens; text stays first for screen readers and on phones. Source: design/Main.dc.html section 03.
 *
 * @package AppCave
 */

appcave_pattern_split(
	array(
		'id'      => 'restore',
		'alt'     => true,
		'reverse' => true,
		'num'     => '03',
		'eyebrow' => __( 'Safe bin', 'appcave' ),
		'title'   => __( 'Changed your mind? Restore it in one tap', 'appcave' ),
		'lede'    => __( 'Nothing you remove is gone straight away. Files wait in the bin for 30 days, and you can put any of them back exactly where they were.', 'appcave' ),
		'checks'  => array(
			__( 'Restores to the original folder', 'appcave' ),
			__( 'Empty the bin early whenever you like', 'appcave' ),
		),
		'button'  => array( __( 'Download APK', 'appcave' ), home_url( '/download/' ), '' ),
		'caption' => __( 'Image placeholder · 1200 × 900', 'appcave' ),
	)
);
