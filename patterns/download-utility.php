<?php
/**
 * Title: Download page: Utility (Kitebox)
 * Slug: appcave/download-utility
 * Categories: appcave-pages, appcave
 * Keywords: download, page, apk, checksum, utility, kitebox
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Description: The full download page: download card, after-download steps and checksum check, with file details and help links in a sidebar that stays in view on wide screens. Use it with the "Download page" template. Source: design/Download.dc.html.
 *
 * @package AppCave
 */

?>
<!-- wp:group {"className":"appcave-dl-layout","layout":{"type":"grid","columnCount":2}} -->
<div class="wp-block-group appcave-dl-layout">
	<!-- wp:group {"className":"appcave-dl-layout__main","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
	<div class="wp-block-group appcave-dl-layout__main">
		<!-- wp:pattern {"slug":"appcave/download-card"} /-->
		<!-- wp:pattern {"slug":"appcave/after-download"} /-->
		<!-- wp:pattern {"slug":"appcave/checksum"} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"tagName":"aside","ariaLabel":"<?php echo esc_attr__( 'File details and help', 'appcave' ); ?>","className":"appcave-dl-layout__aside","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
	<aside class="wp-block-group appcave-dl-layout__aside" aria-label="<?php echo esc_attr__( 'File details and help', 'appcave' ); ?>">
		<!-- wp:pattern {"slug":"appcave/file-details"} /-->
		<!-- wp:pattern {"slug":"appcave/help-card"} /-->
	</aside>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
