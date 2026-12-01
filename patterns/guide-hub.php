<?php
/**
 * Title: Guide article: Hub
 * Slug: appcave/guide-hub
 * Categories: appcave-pages, appcave-hub
 * Keywords: guide, article, post, walkthrough, table of contents, faq, hub
 * Block Types: core/post-content
 * Post Types: post, wp_template
 * Viewport Width: 1280
 * Description: Starter content for a guide: an "On this page" box next to the body with a quick answer, three sections (text, inline buy box, steps, table) and an FAQ. The "On this page" links point to the section headings' HTML anchors; keep them in step when you rename or add sections. Use it with the "Hub guide" template. Source: design/Hub-Guide.dc.html.
 *
 * @package AppCave
 */

$appcave_sections = array(
	array( 'section-one', __( '[Section one]', 'appcave' ) ),
	array( 'section-two', __( '[Section two]', 'appcave' ) ),
	array( 'section-three', __( '[Section three]', 'appcave' ) ),
	array( 'guide-faq', __( 'FAQ', 'appcave' ) ),
);
?>
<!-- wp:group {"className":"appcave-hub-guide-layout","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"top"}} -->
<div class="wp-block-group appcave-hub-guide-layout">
	<!-- wp:group {"className":"is-style-card appcave-hub-toc","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-card appcave-hub-toc">
		<?php appcave_hub_eyebrow( __( 'On this page', 'appcave' ) ); ?>

		<!-- wp:list {"className":"appcave-hub-toc__list"} -->
		<ul class="wp-block-list appcave-hub-toc__list">
			<?php foreach ( $appcave_sections as $appcave_section ) : ?>
			<!-- wp:list-item -->
			<li><a href="#<?php echo esc_attr( $appcave_section[0] ); ?>"><?php echo esc_html( $appcave_section[1] ); ?></a></li>
			<!-- /wp:list-item -->
			<?php endforeach; ?>
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"appcave-hub-guide-body","style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-hub-guide-body">
		<!-- wp:pattern {"slug":"appcave/hub-answer"} /-->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="section-one"><?php echo esc_html__( '[Section one heading]', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html__( '[Body copy. Short paragraphs, the answer first, then detail. Use your own screenshots.]', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:pattern {"slug":"appcave/hub-buybox"} /-->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="section-two"><?php echo esc_html__( '[Section two heading]', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html__( '[Body copy.]', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:list {"ordered":true} -->
		<ol class="wp-block-list">
			<!-- wp:list-item -->
			<li><?php echo esc_html__( '[Step]', 'appcave' ); ?></li>
			<!-- /wp:list-item -->

			<!-- wp:list-item -->
			<li><?php echo esc_html__( '[Step]', 'appcave' ); ?></li>
			<!-- /wp:list-item -->

			<!-- wp:list-item -->
			<li><?php echo esc_html__( '[Step]', 'appcave' ); ?></li>
			<!-- /wp:list-item -->
		</ol>
		<!-- /wp:list -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="section-three"><?php echo esc_html__( '[Section three heading]', 'appcave' ); ?></h2>
		<!-- /wp:heading -->

		<?php
		$appcave_col  = esc_html__( '[Column]', 'appcave' );
		$appcave_cell = esc_html__( '[Cell]', 'appcave' );
		$appcave_row  = '<tr><td>' . $appcave_cell . '</td><td>' . $appcave_cell . '</td><td>' . $appcave_cell . '</td></tr>';
		?>
		<!-- wp:table {"hasFixedLayout":false,"className":"is-style-app-table appcave-hub-guide-table"} -->
		<figure class="wp-block-table is-style-app-table appcave-hub-guide-table"><table><thead><tr><th scope="col"><?php echo $appcave_col; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></th><th scope="col"><?php echo $appcave_col; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></th><th scope="col"><?php echo $appcave_col; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></th></tr></thead><tbody><?php echo $appcave_row . $appcave_row; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped strings above. ?></tbody></table></figure>
		<!-- /wp:table -->

		<!-- wp:group {"tagName":"section","className":"appcave-hub-guide-faq","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
		<section class="wp-block-group appcave-hub-guide-faq">
			<!-- wp:heading -->
			<h2 class="wp-block-heading" id="guide-faq"><?php echo esc_html__( 'FAQ', 'appcave' ); ?></h2>
			<!-- /wp:heading -->
			<?php for ( $appcave_i = 0; $appcave_i < 2; $appcave_i++ ) : ?>

			<!-- wp:details {"className":"is-style-accordion"} -->
			<details class="wp-block-details is-style-accordion"><summary><?php echo esc_html__( '[Question people search]', 'appcave' ); ?></summary><!-- wp:paragraph -->
			<p><?php echo esc_html__( '[Two-sentence answer.]', 'appcave' ); ?></p>
			<!-- /wp:paragraph --></details>
			<!-- /wp:details -->
			<?php endfor; ?>
		</section>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
