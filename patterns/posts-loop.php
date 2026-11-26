<?php
/**
 * Title: Posts loop
 * Slug: appcave/posts-loop
 * Inserter: no
 * Description: Post list used by the index, archive and search templates.
 *
 * @package AppCave
 */

?>
<!-- wp:query {"queryId":1,"query":{"inherit":true},"className":"appcave-posts","layout":{"type":"default"}} -->
<div class="wp-block-query appcave-posts">
	<!-- wp:post-template {"className":"appcave-posts__list","layout":{"type":"default"}} -->
		<!-- wp:group {"className":"appcave-posts__item","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-posts__item">
			<!-- wp:post-title {"isLink":true,"className":"appcave-posts__title"} /-->
			<!-- wp:post-date {"className":"appcave-meta"} /-->
			<!-- wp:post-excerpt {"moreText":"<?php echo esc_attr__( 'Read more', 'appcave' ); ?>"} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-pagination {"className":"appcave-pagination","layout":{"type":"flex","justifyContent":"space-between"}} -->
		<!-- wp:query-pagination-previous /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next /-->
	<!-- /wp:query-pagination -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php echo esc_html__( 'Nothing matched. Try a different search, or go back to the home page.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
