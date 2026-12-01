<?php
/**
 * Title: Hub: guide header
 * Slug: appcave/hub-guide-head
 * Categories: appcave-hub
 * Inserter: no
 * Description: Header of a single guide for the "Hub guide" template: breadcrumbs, category, post title (h1), excerpt as the one-sentence answer, byline (avatar, author, last updated, reading time) and the featured image. Reads the current post, so it belongs in a single-post template. Source: design/Hub-Guide.dc.html article header.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"tagName":"header","className":"appcave-hub-guide-head","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"constrained","contentSize":"976px"}} -->
<header class="wp-block-group appcave-hub-guide-head">
	<!-- wp:breadcrumbs /-->

	<!-- wp:post-terms {"term":"category","className":"appcave-hub-guide__tag"} /-->

	<!-- wp:post-title {"level":1,"className":"appcave-hub-guide-head__title"} /-->

	<!-- wp:post-excerpt {"moreText":"","className":"appcave-hub-guide-head__lede"} /-->

	<!-- wp:group {"className":"appcave-hub-byline","style":{"spacing":{"blockGap":"6px 12px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group appcave-hub-byline">
		<!-- wp:avatar {"size":36,"className":"appcave-hub-byline__avatar"} /-->

		<!-- wp:post-author {"showAvatar":false,"byline":"<?php echo esc_attr_x( 'By', 'guide byline, before the author name', 'appcave' ); ?>","className":"appcave-hub-byline__author"} /-->

		<!-- wp:group {"className":"appcave-hub-byline__updated","style":{"spacing":{"blockGap":"4px"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group appcave-hub-byline__updated">
			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'Updated', 'guide byline, before the last-modified date', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:post-date {"displayType":"modified"} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:post-time-to-read {"className":"appcave-hub-byline__time"} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:post-featured-image {"aspectRatio":"21/9","className":"appcave-hub-guide-head__image"} /-->
</header>
<!-- /wp:group -->
