<?php
/**
 * Title: Hub: page title
 * Slug: appcave/hub-page-title
 * Categories: appcave-hub
 * Keywords: title, header, breadcrumb, page, h1, updated
 * Viewport Width: 1280
 * Description: Breadcrumbs (core block, from the page hierarchy), page h1 with an accent word, lede and an "updated / by / affiliate links" line. Use once per page, at the top. Source: design/Hub-Buy.dc.html and Hub-Similar.dc.html title.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-hub-title","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull appcave-hub-title">
	<!-- wp:breadcrumbs /-->

	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading" id="page-title"><?php echo esc_html__( 'Where to buy', 'appcave' ); ?> <?php echo appcave_hub_mark( 'GTA VI' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_html(). ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"is-style-lede"} -->
	<p class="is-style-lede"><?php echo esc_html__( 'Every store, every edition, for each platform. Pick yours below — buttons open the retailer’s live price.', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"className":"appcave-hub-meta"} -->
	<p class="appcave-hub-meta"><?php echo esc_html__( 'Updated [date] · By [author] · Contains affiliate links', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
