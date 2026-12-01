<?php
/**
 * Title: Hub: related guides
 * Slug: appcave/hub-related
 * Categories: appcave-hub, query
 * Inserter: no
 * Description: Three more guides from the same category as the current post (the current post left out), as cards with category and title. Made for the "Hub guide" template. Source: design/Hub-Guide.dc.html "Related guides".
 *
 * @package AppCave
 */

appcave_section_open(
	array(
		'id'    => 'related',
		'alt'   => true,
		'class' => 'appcave-hub-related',
		'gap'   => false,
	)
);
?>
<!-- wp:heading {"className":"appcave-hub-display"} -->
<h2 class="wp-block-heading appcave-hub-display" id="related-title"><?php echo esc_html__( 'Related guides', 'appcave' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":32,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"appcaveRelated":true},"className":"appcave-hub-related__query"} -->
<div class="wp-block-query appcave-hub-related__query">
	<!-- wp:post-template {"className":"appcave-hub-guides__list","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","columnCount":3}} -->
		<!-- wp:group {"className":"is-style-card appcave-hub-guide appcave-hub-guide--text","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card appcave-hub-guide appcave-hub-guide--text">
			<!-- wp:group {"className":"appcave-hub-guide__body","layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-hub-guide__body">
				<!-- wp:post-terms {"term":"category","className":"appcave-hub-guide__tag"} /-->

				<!-- wp:post-title {"level":3,"isLink":true,"className":"appcave-hub-guide__title appcave-hub-plain"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph {"className":"appcave-hub-fineprint"} -->
		<p class="appcave-hub-fineprint"><?php echo esc_html__( 'No other guides in this category yet.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
<?php
appcave_section_close();
