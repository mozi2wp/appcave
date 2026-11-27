<?php
/**
 * Title: Screenshots carousel
 * Slug: appcave/screenshots
 * Categories: appcave, gallery, media
 * Keywords: screenshots, carousel, slider, gallery, phone
 * Viewport Width: 1280
 * Description: Gallery with the "Carousel" style: screenshots in phone frames with captions, play/pause, previous/next and dots. Without JavaScript it is a scrolling row. Source: design/Main.dc.html section 04.
 *
 * @package AppCave
 */

appcave_pattern_screenshots(
	array(
		'num'     => '04',
		'eyebrow' => __( 'Screenshots', 'appcave' ),
		'title'   => __( 'See it before you install', 'appcave' ),
		'shots'   => array(
			array( 'screen-home.svg', __( 'Storage overview', 'appcave' ) ),
			array( 'screen-duplicates.svg', __( 'Duplicate photos', 'appcave' ) ),
			array( 'screen-large-files.svg', __( 'Largest files', 'appcave' ) ),
			array( 'screen-bin.svg', __( 'Safe bin', 'appcave' ) ),
			array( 'screen-folders.svg', __( 'Folder browser', 'appcave' ) ),
			array( 'screen-cache.svg', __( 'Cache cleaner', 'appcave' ) ),
			array( 'screen-settings.svg', __( 'Settings and themes', 'appcave' ) ),
		),
	)
);
