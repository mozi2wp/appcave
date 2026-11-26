<?php
/**
 * Title: Footer
 * Slug: appcave/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 * Description: Footer with app name, disclaimer, social links, "On this page" and "Legal" menus. Source: design/Main.dc.html footer.
 *
 * @package AppCave
 */

$appcave_home      = home_url( '/' );
$appcave_copyright = sprintf(
	/* translators: 1: year, 2: site name. */
	__( '© %1$s %2$s. Android is a trademark of Google LLC.', 'appcave' ),
	gmdate( 'Y' ),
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
			<p class="appcave-footer__text"><?php echo esc_html__( 'This is a fictional app used to demonstrate the AppCave theme. Replace this text with your app\'s disclaimer.', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:social-links {"className":"is-style-logos-only appcave-social-row","layout":{"type":"flex","flexWrap":"wrap"}} -->
			<ul class="wp-block-social-links is-style-logos-only appcave-social-row">
				<!-- wp:social-link {"url":"#","service":"youtube"} /-->
				<!-- wp:social-link {"url":"#","service":"instagram"} /-->
				<!-- wp:social-link {"url":"#","service":"x"} /-->
				<!-- wp:social-link {"url":"#","service":"telegram"} /-->
				<!-- wp:social-link {"url":"#","service":"discord"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"appcave-footer__col","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-footer__col">
			<!-- wp:heading {"className":"appcave-footer__heading"} -->
			<h2 class="wp-block-heading appcave-footer__heading"><?php echo esc_html__( 'On this page', 'appcave' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:navigation {"overlayMenu":"never","className":"appcave-footer-nav","metadata":{"name":"<?php echo esc_attr_x( 'Page sections', 'navigation label', 'appcave' ); ?>"},"layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Features', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#features' ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Install guide', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#install' ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Versions', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#versions' ); ?>","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Troubleshooting', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#help' ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"appcave-footer__col","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-footer__col">
			<!-- wp:heading {"className":"appcave-footer__heading"} -->
			<h2 class="wp-block-heading appcave-footer__heading"><?php echo esc_html__( 'Legal', 'appcave' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:navigation {"overlayMenu":"never","className":"appcave-footer-nav","metadata":{"name":"<?php echo esc_attr_x( 'Legal', 'navigation label', 'appcave' ); ?>"},"layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Privacy policy', 'appcave' ); ?>","url":"#","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Terms of use', 'appcave' ); ?>","url":"#","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Contact', 'appcave' ); ?>","url":"#","kind":"custom","isTopLevelLink":true} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Report a problem', 'appcave' ); ?>","url":"#","kind":"custom","isTopLevelLink":true} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"className":"appcave-footer__legal"} -->
	<p class="appcave-footer__legal"><?php echo esc_html( $appcave_copyright ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
