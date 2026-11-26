<?php
/**
 * Title: Search results content
 * Slug: appcave/template-search
 * Inserter: no
 * Description: Search title, search form and results.
 *
 * @package AppCave
 */

?>
<!-- wp:query-title {"type":"search","className":"appcave-page-title"} /-->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'appcave' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search this site', 'appcave' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'appcave' ); ?>","className":"appcave-search"} /-->

<!-- wp:pattern {"slug":"appcave/posts-loop"} /-->
