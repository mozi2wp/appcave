<?php
/**
 * Title: Help links
 * Slug: appcave/help-card
 * Categories: appcave, text
 * Keywords: help, support, links, sidebar, install problems
 * Viewport Width: 400
 * Description: Sidebar card with arrow links to install help, permissions and the version history on the landing page. Source: design/Download.dc.html "Need help?".
 *
 * @package AppCave
 */

$appcave_links = array(
	array( home_url( '/#help' ), __( 'Install problems', 'appcave' ) ),
	array( home_url( '/#safety' ), __( 'Permissions explained', 'appcave' ) ),
	array( home_url( '/#versions' ), __( 'Full version history', 'appcave' ) ),
);
?>
<!-- wp:group {"tagName":"section","className":"is-style-panel appcave-panel--compact","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel appcave-panel--compact">
	<!-- wp:heading -->
	<h2 class="wp-block-heading" id="help-title"><?php echo esc_html__( 'Need help?', 'appcave' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:list {"className":"is-style-links"} -->
	<ul class="wp-block-list is-style-links">
		<?php foreach ( $appcave_links as $appcave_link ) : ?>
		<!-- wp:list-item -->
		<li><a href="<?php echo esc_url( $appcave_link[0] ); ?>"><?php echo esc_html( $appcave_link[1] ); ?></a></li>
		<!-- /wp:list-item -->
		<?php endforeach; ?>
	</ul>
	<!-- /wp:list -->
</section>
<!-- /wp:group -->
