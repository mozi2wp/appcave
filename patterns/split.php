<?php
/**
 * Title: Split: text and image
 * Slug: appcave/split
 * Categories: appcave, text, media
 * Keywords: split, media, image, text, how it works
 * Viewport Width: 1280
 * Description: Text with a check list and a button on one side, an image on the other (image on the right on wide screens). Source: design/Main.dc.html section 02.
 *
 * @package AppCave
 */

appcave_pattern_split(
	array(
		'id'      => 'how',
		'num'     => '02',
		'eyebrow' => __( 'How it works', 'appcave' ),
		'title'   => __( 'One scan shows you what\'s taking up space', 'appcave' ),
		'lede'    => __( 'Kitebox sorts everything it finds into clear groups, so you can review a whole category at once instead of digging through folders.', 'appcave' ),
		'checks'  => array(
			__( 'Groups duplicates, large files and cache separately', 'appcave' ),
			__( 'Shows how much space each group will free', 'appcave' ),
			__( 'Previews every file before you remove it', 'appcave' ),
		),
		'button'  => array( __( 'See all features', 'appcave' ), '#features', 'ghost' ),
		'caption' => __( 'Image placeholder · 1200 × 900', 'appcave' ),
	)
);
