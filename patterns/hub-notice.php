<?php
/**
 * Title: Hub: fan and affiliate notice
 * Slug: appcave/hub-notice
 * Categories: appcave-hub
 * Keywords: affiliate, disclosure, notice, fan site
 * Description: Thin bar saying the site is independent and earns from store links. Source: design/Hub-Main.dc.html notice bar.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"className":"appcave-hub-notice","layout":{"type":"constrained"}} -->
<div class="wp-block-group appcave-hub-notice">
	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center"><?php echo esc_html__( 'Independent fan site — not affiliated with Rockstar Games or Take-Two Interactive.', 'appcave' ); ?> <?php echo esc_html__( 'We may earn a commission from store links.', 'appcave' ); ?> <a href="#disclosure"><?php echo esc_html__( 'How we earn', 'appcave' ); ?></a></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
