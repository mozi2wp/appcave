<?php
/**
 * Title: Hub: quick answer box
 * Slug: appcave/hub-answer
 * Categories: appcave-hub
 * Keywords: quick answer, key points, summary, tl;dr, guide
 * Description: Bordered box with a "Quick answer" label and three key points, for the top of a guide. Source: design/Hub-Guide.dc.html "Quick answer".
 *
 * @package AppCave
 */

?>
<!-- wp:group {"className":"appcave-hub-answer","layout":{"type":"default"}} -->
<div class="wp-block-group appcave-hub-answer">
	<?php appcave_hub_eyebrow( __( 'Quick answer', 'appcave' ), 'appcave-hub-eyebrow--a3' ); ?>

	<!-- wp:list -->
	<ul class="wp-block-list">
		<!-- wp:list-item -->
		<li><?php echo esc_html__( '[Key point]', 'appcave' ); ?></li>
		<!-- /wp:list-item -->

		<!-- wp:list-item -->
		<li><?php echo esc_html__( '[Key point]', 'appcave' ); ?></li>
		<!-- /wp:list-item -->

		<!-- wp:list-item -->
		<li><?php echo esc_html__( '[Key point]', 'appcave' ); ?></li>
		<!-- /wp:list-item -->
	</ul>
	<!-- /wp:list -->
</div>
<!-- /wp:group -->
