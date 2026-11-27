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

$appcave_icons = get_theme_file_uri( 'assets/icons/' );
$appcave_links = array(
	array( 'video', 'YouTube', __( 'Video guides', 'appcave' ) ),
	array( 'camera', 'Instagram', __( 'Tips and tricks', 'appcave' ) ),
	array( 'megaphone', 'X', __( 'Release news', 'appcave' ) ),
	array( 'users', 'Facebook', __( 'User group', 'appcave' ) ),
	array( 'send', 'Telegram', __( 'Update alerts', 'appcave' ) ),
	array( 'chat', 'Discord', __( 'Community chat', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="community" class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>12</strong><?php echo esc_html__( 'Community', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="community-title"><?php echo esc_html__( 'Follow Kitebox', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"is-style-lede"} -->
		<p class="is-style-lede"><?php echo esc_html__( 'Get release news, tips and help from other users.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-grid appcave-grid--3","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3">
		<?php foreach ( $appcave_links as $appcave_link ) : ?>
		<!-- wp:group {"className":"is-style-link-card","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group is-style-link-card">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( $appcave_icons . $appcave_link[0] . '.svg' ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph -->
				<p><a href="#"><strong><?php echo esc_html( $appcave_link[1] ); ?></strong></a></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"appcave-link-card__hint"} -->
				<p class="appcave-link-card__hint"><?php echo esc_html( $appcave_link[2] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
