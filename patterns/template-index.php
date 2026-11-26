<?php
/**
 * Title: Blog index content
 * Slug: appcave/template-index
 * Inserter: no
 * Description: Heading and post list for the blog index.
 *
 * @package AppCave
 */

?>
<!-- wp:heading {"level":1,"className":"appcave-page-title"} -->
<h1 class="wp-block-heading appcave-page-title"><?php echo esc_html__( 'Latest posts', 'appcave' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"appcave/posts-loop"} /-->
