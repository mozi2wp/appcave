<?php
/**
 * Title: Header (Hub)
 * Slug: appcave/header-hub
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Fan and affiliate notice bar above a sticky header with site name, hub links, light/dark toggle and a "Compare prices" button. Source: design/Hub-Main.dc.html header.
 *
 * @package AppCave
 */

$appcave_buy     = home_url( '/where-to-buy/' );
$appcave_pc      = home_url( '/pc-release/' );
$appcave_guides  = home_url( '/guides/' );
$appcave_similar = home_url( '/games-like-open-city-6/' );
?>
<!-- wp:pattern {"slug":"appcave/hub-notice"} /-->

<!-- wp:group {"className":"appcave-header__inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group appcave-header__inner">
	<!-- wp:group {"className":"appcave-header__bar","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group appcave-header__bar">
		<!-- wp:group {"className":"appcave-brand","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group appcave-brand">
			<!-- wp:site-logo {"width":34,"shouldSyncIcon":false} /-->
			<!-- wp:site-title {"level":0,"className":"is-style-app-mark"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","className":"appcave-nav","metadata":{"name":"<?php echo esc_attr_x( 'Main', 'navigation label', 'appcave' ); ?>"},"style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Where to buy', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_buy ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'PC tracker', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_pc ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Guides', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_guides ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Games like Open City 6', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_similar ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Compare prices', 'appcave' ); ?>","url":"<?php echo esc_url( $appcave_buy ); ?>","kind":"custom","isTopLevelLink":true,"className":"appcave-nav-cta"} /-->
		<!-- /wp:navigation -->

		<!-- wp:buttons {"className":"appcave-header__actions","style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-buttons appcave-header__actions">
			<!-- wp:button {"className":"is-style-theme-toggle"} -->
			<div class="wp-block-button is-style-theme-toggle"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Light/dark', 'appcave' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-small appcave-header-download"} -->
			<div class="wp-block-button is-style-small appcave-header-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $appcave_buy ); ?>"><?php echo esc_html__( 'Compare prices', 'appcave' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
