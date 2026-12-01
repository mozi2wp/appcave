<?php
/**
 * Title: Hub: games like it (teaser)
 * Slug: appcave/hub-games-teaser
 * Categories: appcave-hub
 * Keywords: similar games, games like, alternatives, recommendations, affiliate
 * Viewport Width: 1280
 * Description: Six compact game cards (name, why it fits, platforms, "See deals" affiliate button) under a heading with a link to the full list. Source: design/Hub-Main.dc.html section 04.
 *
 * @package AppCave
 */

appcave_hub_games(
	array(
		'variant' => 'teaser',
		'limit'   => 6,
		'alt'     => true,
		'head'    => array(
			'eyebrow'  => __( '04 · While you wait', 'appcave' ),
			'title_id' => 'similar-title',
			'title'    => __( 'Games like Open City 6', 'appcave' ),
			'lede'     => __( 'Open-world crime and city games you can play today — most of them on PC.', 'appcave' ),
			'link'     => array( __( 'See the full list →', 'appcave' ), appcave_hub_url( 'similar' ) ),
		),
	)
);
