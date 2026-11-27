<?php
/**
 * Title: Category tabs
 * Slug: appcave/tabs
 * Categories: appcave, text
 * Keywords: tabs, modes, categories, features, explore
 * Viewport Width: 1280
 * Description: Core Tabs block with the "Pill tabs" style: three tabs, each with a heading, text, check list and image. Arrow keys, Home and End move between tabs; without JavaScript the panels are shown one after another. Source: design/Sections.dc.html section F.
 *
 * @package AppCave
 */

$appcave_placeholder = get_theme_file_uri( 'assets/images/media-placeholder.svg' );
$appcave_tabs        = array(
	array(
		__( 'Clean', 'appcave' ),
		__( 'Clear clutter safely', 'appcave' ),
		__( 'Find duplicates, big files and leftover cache, and review everything before it goes.', 'appcave' ),
		array( __( 'Grouped by type and size', 'appcave' ), __( 'Preview before removing', 'appcave' ), __( '30-day safe bin', 'appcave' ) ),
	),
	array(
		__( 'Organise', 'appcave' ),
		__( 'Find any file fast', 'appcave' ),
		__( 'A clean file manager for internal storage and SD cards.', 'appcave' ),
		array( __( 'Search across all folders', 'appcave' ), __( 'Sort by size, date or type', 'appcave' ), __( 'Move and rename in bulk', 'appcave' ) ),
	),
	array(
		__( 'Protect', 'appcave' ),
		__( 'Private by design', 'appcave' ),
		__( 'Every scan runs on your phone. Nothing is uploaded.', 'appcave' ),
		array( __( 'Works fully offline', 'appcave' ), __( 'No account needed', 'appcave' ), __( 'Minimal permissions', 'appcave' ) ),
	),
);

$appcave_buttons = '';
foreach ( $appcave_tabs as $appcave_tab ) {
	$appcave_buttons .= '<button type="button" role="tab">' . esc_html( $appcave_tab[0] ) . '</button>';
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section","style":{"spacing":{"blockGap":"32px"}},"layout":{"type":"constrained"}} -->
<section id="explore" class="wp-block-group alignfull appcave-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>⇆</strong><?php echo esc_html__( 'Explore', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="tabs-title"><?php echo esc_html__( 'Three tools, one app', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:tabs {"className":"is-style-pills"} -->
	<div class="wp-block-tabs is-style-pills"><!-- wp:tab-list {"ariaLabel":"<?php echo esc_attr__( 'App modes', 'appcave' ); ?>"} -->
	<div role="tablist" aria-label="<?php echo esc_attr__( 'App modes', 'appcave' ); ?>" class="wp-block-tab-list"><?php echo wp_kses_post( $appcave_buttons ); ?></div>
	<!-- /wp:tab-list -->

	<!-- wp:tab-panels -->
	<div class="wp-block-tab-panels">
		<?php foreach ( $appcave_tabs as $appcave_tab ) : ?>
		<!-- wp:tab-panel {"label":"<?php echo esc_attr( $appcave_tab[0] ); ?>"} -->
		<section role="tabpanel" tabindex="0" class="wp-block-tab-panel"><!-- wp:group {"className":"appcave-tab__text","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-tab__text">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $appcave_tab[1] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"is-style-lede"} -->
			<p class="is-style-lede"><?php echo esc_html( $appcave_tab[2] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"is-style-checks"} -->
			<ul class="wp-block-list is-style-checks">
				<?php foreach ( $appcave_tab[3] as $appcave_point ) : ?>
				<!-- wp:list-item -->
				<li><?php echo esc_html( $appcave_point ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-media"} -->
		<figure class="wp-block-image size-full is-style-media"><img src="<?php echo esc_url( $appcave_placeholder ); ?>" alt=""/><figcaption class="wp-element-caption"><?php echo esc_html( sprintf( /* translators: %s: tab name. */ __( '%s · image 1200 × 900', 'appcave' ), $appcave_tab[0] ) ); ?></figcaption></figure>
		<!-- /wp:image --></section>
		<!-- /wp:tab-panel -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:tab-panels --></div>
	<!-- /wp:tabs -->
</section>
<!-- /wp:group -->
