<?php
/**
 * Title: Header (simple)
 * Slug: appcave/header-simple
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 * Description: Download-page header with app name, a link back to the overview and the light/dark toggle. Source: design/Download.dc.html header.
 *
 * @package AppCave
 */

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

		<!-- wp:buttons {"className":"appcave-header__actions","style":{"spacing":{"blockGap":"8px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-buttons appcave-header__actions">
			<!-- wp:button {"className":"is-style-ghost-small appcave-icon-back"} -->
			<div class="wp-block-button is-style-ghost-small appcave-icon-back"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Back to overview', 'appcave' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-theme-toggle"} -->
			<div class="wp-block-button is-style-theme-toggle"><a class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Light/dark', 'appcave' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
