<?php
/**
 * Title: Hub: author box
 * Slug: appcave/hub-author
 * Categories: appcave-hub
 * Keywords: author, bio, byline, about, trust
 * Description: The post author's avatar, name (linked to their posts) and biography (Users > Profile > Biographical Info). Made for the single post template: it reads the current post's author, so place it in the template rather than inside a post. Source: design/Hub-Guide.dc.html "About the author".
 *
 * @package AppCave
 */

?>
<!-- wp:group {"className":"is-style-card appcave-hub-author","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group is-style-card appcave-hub-author">
	<!-- wp:avatar {"size":56,"className":"appcave-hub-author__avatar"} /-->

	<!-- wp:group {"className":"appcave-hub-author__text","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-hub-author__text">
		<!-- wp:post-author-name {"isLink":true,"className":"appcave-hub-author__name"} /-->

		<!-- wp:post-author-biography {"className":"appcave-hub-author__bio"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
