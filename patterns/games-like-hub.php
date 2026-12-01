<?php
/**
 * Title: Games like it page: Hub
 * Slug: appcave/games-like-hub
 * Categories: appcave-pages, appcave-hub
 * Keywords: games like, similar games, alternatives, filter, affiliate, full page, hub
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Description: The full "Games like Open City 6" page: title with breadcrumbs, the filterable games grid (platform and setting) and a call-to-action band. Use it with the "Hub page" template on a page at /games-like-open-city-6/ (the Hub header links there). Source: design/Hub-Similar.dc.html.
 *
 * @package AppCave
 */

appcave_hub_page_title(
	array(
		'title_html' => esc_html__( 'Games like', 'appcave' ) . ' ' . appcave_hub_mark( 'Open City 6' ),
		'lede'       => __( 'Open-world crime, big cities and fast cars. Filter by where you play — great for PC players waiting on the port.', 'appcave' ),
		'meta'       => __( 'Updated [date] · Contains affiliate links', 'appcave' ),
	)
);
?>
<!-- wp:pattern {"slug":"appcave/hub-games"} /-->
<!-- wp:pattern {"slug":"appcave/hub-cta"} /-->
