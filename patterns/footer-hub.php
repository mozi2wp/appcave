<?php
/**
 * Title: Footer (Hub)
 * Slug: appcave/footer-hub
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: Footer with site name, hub links, site links, affiliate disclosure and "not affiliated" notice. Source: design/Hub-Main.dc.html footer.
 *
 * @package AppCave
 */

$appcave_notice = sprintf(
	/* translators: %s: site name. */
	__( '%s is an independent fan site and is not affiliated with, endorsed or sponsored by Rockstar Games or Take-Two Interactive. Grand Theft Auto and all game names are trademarks of their respective owners.', 'appcave' ),
	get_bloginfo( 'name' )
);
?>
<!-- wp:group {"className":"appcave-footer__inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group appcave-footer__inner">
	<!-- wp:group {"className":"appcave-footer__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-footer__grid">
		<!-- wp:group {"className":"appcave-footer__about","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-footer__about">
			<!-- wp:site-title {"level":0,"isLink":false,"className":"appcave-footer__name"} /-->

			<!-- wp:paragraph {"className":"appcave-footer__text"} -->
			<p class="appcave-footer__text"><?php echo esc_html__( 'Prices, guides and release news for GTA VI and open-world games.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"appcave-footer__col","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-footer__col">
			<!-- wp:navigation {"overlayMenu":"never","className":"appcave-footer-nav","metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'navigation label', 'appcave' ); ?>"},"layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Where to buy', 'appcave' ); ?>","url":"<?php echo esc_url( home_url( '/where-to-buy/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'PC tracker', 'appcave' ); ?>","url":"<?php echo esc_url( home_url( '/pc-release/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Guides', 'appcave' ); ?>","url":"<?php echo esc_url( home_url( '/guides/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Games like GTA VI', 'appcave' ); ?>","url":"<?php echo esc_url( home_url( '/games-like-gta-vi/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"appcave-footer__col","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-footer__col">
			<!-- wp:navigation {"overlayMenu":"never","className":"appcave-footer-nav","metadata":{"name":"<?php echo esc_attr_x( 'Site', 'navigation label', 'appcave' ); ?>"},"layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'About', 'appcave' ); ?>","url":"#","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Contact', 'appcave' ); ?>","url":"#","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Privacy policy', 'appcave' ); ?>","url":"#","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Affiliate disclosure', 'appcave' ); ?>","url":"<?php echo esc_url( home_url( '/affiliate-disclosure/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"anchor":"disclosure","className":"appcave-footer__legal appcave-hub-disclosure","layout":{"type":"default"}} -->
	<div id="disclosure" class="wp-block-group appcave-footer__legal appcave-hub-disclosure">
		<!-- wp:paragraph -->
		<p><strong><?php echo esc_html__( 'Affiliate disclosure:', 'appcave' ); ?></strong> <?php echo esc_html__( 'some links are affiliate links. If you buy through them we may earn a commission, at no extra cost to you. It never changes which games we cover.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html( $appcave_notice ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
