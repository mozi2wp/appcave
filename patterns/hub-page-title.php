<?php
/**
 * Title: Hub: page title
 * Slug: appcave/hub-page-title
 * Categories: appcave-hub
 * Keywords: title, header, breadcrumb, page, h1, updated
 * Viewport Width: 1280
 * Description: Breadcrumbs (core block, from the page hierarchy), page h1 with an accent word, lede and an "updated / by / affiliate links" line. Use once per page, at the top. Source: design/Hub-Buy.dc.html and Hub-Similar.dc.html title.
 *
 * @package AppCave
 */

appcave_hub_page_title(
	array(
		'title_html' => esc_html__( 'Where to buy', 'appcave' ) . ' ' . appcave_hub_mark( 'Open City 6' ),
		'lede'       => __( 'Every store, every edition, for each platform. Pick yours below — buttons open the retailer’s live price.', 'appcave' ),
		'meta'       => __( 'Updated [date] · By [author] · Contains affiliate links', 'appcave' ),
	)
);
