<?php
/**
 * Title: Features grid
 * Slug: appcave/features
 * Categories: appcave, featured
 * Keywords: features, cards, grid, icons
 * Viewport Width: 1280
 * Description: Numbered section with six feature cards (icon, title, text) in a 1/2/3-column grid. Source: design/Main.dc.html section 01.
 *
 * @package AppCave
 */

appcave_pattern_features(
	array(
		'num'     => '01',
		'eyebrow' => __( 'Features', 'appcave' ),
		'title'   => __( 'Everything you need to keep storage tidy', 'appcave' ),
		'lede'    => __( 'Six focused tools in one small app. No account, no subscription, no clutter.', 'appcave' ),
		'items'   => array(
			array( 'duplicate', __( 'Duplicate finder', 'appcave' ), __( 'Spots identical and near-identical photos, then suggests the best copy to keep.', 'appcave' ) ),
			array( 'chart', __( 'Large file scanner', 'appcave' ), __( 'Lists your biggest files by size so you can reclaim space with a few taps.', 'appcave' ) ),
			array( 'bin', __( '30-day safe bin', 'appcave' ), __( 'Removed files wait in a bin for 30 days, so any mistake is one tap from undone.', 'appcave' ) ),
			array( 'folder', __( 'Folder browser', 'appcave' ), __( 'A clean file manager for internal storage and SD cards, with search and sorting.', 'appcave' ) ),
			array( 'refresh', __( 'App cache cleaner', 'appcave' ), __( 'Clears temporary files apps leave behind, without touching your logins or data.', 'appcave' ) ),
			array( 'lock', __( 'Private by design', 'appcave' ), __( 'Scans run on your phone. Works fully offline, and nothing is uploaded.', 'appcave' ) ),
		),
	)
);
