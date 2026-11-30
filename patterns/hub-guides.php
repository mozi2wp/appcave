<?php
/**
 * Title: Hub: latest guides
 * Slug: appcave/hub-guides
 * Categories: appcave-hub, query
 * Keywords: guides, posts, articles, latest, grid, blog
 * Viewport Width: 1280
 * Description: Query Loop of the six latest posts as cards (featured image, category, title, excerpt; the whole card is clickable), under a heading with a link to all guides. Pick a category in the Query Loop settings to show only guides. Source: design/Hub-Main.dc.html section 03.
 *
 * @package AppCave
 */

appcave_section_open(
	array(
		'id'    => 'guides',
		'class' => 'appcave-hub-guides-section',
	)
);
appcave_hub_head(
	array(
		'eyebrow'  => __( '03 · Guides', 'appcave' ),
		'title_id' => 'guides-title',
		'title'    => __( 'Play smarter', 'appcave' ),
		'link'     => array( __( 'All guides →', 'appcave' ), appcave_hub_url( 'guides' ) ),
	)
);
?>

<!-- wp:query {"queryId":31,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"appcave-hub-guides"} -->
<div class="wp-block-query appcave-hub-guides">
	<!-- wp:post-template {"className":"appcave-hub-guides__list","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","columnCount":3}} -->
		<!-- wp:group {"className":"is-style-card appcave-hub-guide","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card appcave-hub-guide">
			<!-- wp:post-featured-image {"aspectRatio":"16/9","className":"appcave-hub-guide__image"} /-->

			<!-- wp:group {"className":"appcave-hub-guide__body","layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-hub-guide__body">
				<!-- wp:post-terms {"term":"category","className":"appcave-hub-guide__tag"} /-->

				<!-- wp:post-title {"level":3,"isLink":true,"className":"appcave-hub-guide__title appcave-hub-plain"} /-->

				<!-- wp:post-excerpt {"excerptLength":18,"className":"appcave-hub-guide__excerpt"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph {"className":"appcave-hub-fineprint"} -->
		<p class="appcave-hub-fineprint"><?php echo esc_html__( 'No guides yet. Publish a post and it shows up here.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
<?php
appcave_section_close();
