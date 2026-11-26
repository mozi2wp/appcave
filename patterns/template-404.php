<?php
/**
 * Title: Page not found content
 * Slug: appcave/template-404
 * Inserter: no
 * Description: Message, search form and link home for the 404 template.
 *
 * @package AppCave
 */

?>
<!-- wp:heading {"level":1,"className":"appcave-page-title"} -->
<h1 class="wp-block-heading appcave-page-title"><?php echo esc_html__( 'Page not found', 'appcave' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"appcave-lede"} -->
<p class="appcave-lede"><?php echo esc_html__( 'The page you were looking for has moved or no longer exists. Search the site or go back to the home page.', 'appcave' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'appcave' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search this site', 'appcave' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'appcave' ); ?>","className":"appcave-search"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons">
	<!-- wp:button {"className":"is-style-ghost"} -->
	<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Go to the home page', 'appcave' ); ?></a></div>
	<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
