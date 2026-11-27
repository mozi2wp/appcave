<?php
/**
 * Title: Community links
 * Slug: appcave/community
 * Categories: appcave, call-to-action
 * Keywords: community, social, follow, links, youtube, discord
 * Viewport Width: 1280
 * Description: Six link cards for social channels, each with an icon, name and short note. Uses generic icons on purpose; swap in each platform's own icon from its brand kit. Source: design/Main.dc.html section 12.
 *
 * @package AppCave
 */

appcave_pattern_community(
	array(
		'num'     => '12',
		'eyebrow' => __( 'Community', 'appcave' ),
		'title'   => __( 'Follow Kitebox', 'appcave' ),
		'lede'    => __( 'Get release news, tips and help from other users.', 'appcave' ),
		'links'   => array(
			array( 'video', 'YouTube', __( 'Video guides', 'appcave' ) ),
			array( 'camera', 'Instagram', __( 'Tips and tricks', 'appcave' ) ),
			array( 'megaphone', 'X', __( 'Release news', 'appcave' ) ),
			array( 'users', 'Facebook', __( 'User group', 'appcave' ) ),
			array( 'send', 'Telegram', __( 'Update alerts', 'appcave' ) ),
			array( 'chat', 'Discord', __( 'Community chat', 'appcave' ) ),
		),
	)
);
