<?php
/**
 * Title: Final call to action
 * Slug: appcave/cta
 * Categories: appcave, call-to-action
 * Keywords: cta, download, call to action
 * Viewport Width: 1280
 * Description: Rounded card with a heading, version facts and a large download button. Source: design/Main.dc.html final CTA.
 *
 * @package AppCave
 */

appcave_pattern_cta(
	array(
		'title' => __( 'Ready to get some space back?', 'appcave' ),
		'lede'  => __( 'Version 2.4.1 · 18.6 MB · Android 8.0+', 'appcave' ),
		'label' => __( 'Download APK', 'appcave' ),
		'url'   => home_url( '/download/' ),
	)
);
