<?php
/**
 * Title: Header
 * Slug: appcave/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Sticky header with app name, section links, light/dark toggle and download button. Source: design/Main.dc.html header.
 *
 * @package AppCave
 */

$appcave_home     = home_url( '/' );
$appcave_download = home_url( '/download/' );
?>
<!-- wp:group {"className":"appcave-header__inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group appcave-header__inner">
	<!-- wp:group {"className":"appcave-header__bar","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group appcave-header__bar">
		<!-- wp:group {"className":"appcave-brand","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group appcave-brand">
			<!-- wp:site-logo {"width":36,"shouldSyncIcon":false} /-->
			<!-- wp:site-title {"level":0,"className":"is-style-app-mark"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","className":"appcave-nav","metadata":{"name":"<?php echo esc_attr_x( 'Main', 'navigation label', 'appcave' ); ?>"},"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Features', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#features' ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Install guide', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#install' ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Versions', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#versions' ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Safety', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#safety' ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'FAQ', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_home . '#faq' ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Download APK', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_download ); ?>","kind":"custom","isTopLevelLink":true,"className":"appcave-nav-cta"} /-->
		<!-- /wp:navigation -->

		<!-- wp:buttons {"className":"appcave-header__actions","style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-buttons appcave-header__actions">
			<!-- wp:button {"className":"is-style-theme-toggle"} -->
			<div class="wp-block-button is-style-theme-toggle"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Light/dark', 'appcave' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-small appcave-icon-download appcave-header-download"} -->
			<div class="wp-block-button is-style-small appcave-icon-download appcave-header-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_download ); ?>"><?php echo esc_html__( 'Download', 'appcave' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
