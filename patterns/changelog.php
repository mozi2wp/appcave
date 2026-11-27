<?php
/**
 * Title: Changelog timeline
 * Slug: appcave/changelog
 * Categories: appcave, text
 * Keywords: changelog, what's new, releases, timeline, updates
 * Viewport Width: 1280
 * Description: Vertical timeline of releases, newest first, each with a version heading, date and a list of changes tagged New, Improved or Fixed (class appcave-change-new, -improved or -fixed on each list item). Source: design/Sections.dc.html section I.
 *
 * @package AppCave
 */

$appcave_labels   = array(
	'new'      => __( 'New', 'appcave' ),
	'improved' => __( 'Improved', 'appcave' ),
	'fixed'    => __( 'Fixed', 'appcave' ),
);
$appcave_releases = array(
	array(
		'2.4.1',
		__( '24 Oct 2026', 'appcave' ),
		array(
			array( 'new', __( 'Filters in the bin: sort by date removed or size', 'appcave' ) ),
			array( 'improved', __( 'Duplicate scan is about twice as fast on large galleries', 'appcave' ) ),
			array( 'fixed', __( 'Crash when an SD card was removed mid-scan', 'appcave' ) ),
		),
	),
	array(
		'2.4.0',
		__( '12 Sep 2026', 'appcave' ),
		array(
			array( 'new', __( 'SD card support', 'appcave' ) ),
			array( 'improved', __( 'Redesigned home screen', 'appcave' ) ),
		),
	),
	array(
		'2.3.2',
		__( '3 Aug 2026', 'appcave' ),
		array(
			array( 'fixed', __( 'Permission prompt on Android 15', 'appcave' ) ),
		),
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-section is-style-alt-section","style":{"spacing":{"blockGap":"40px"}},"layout":{"type":"constrained"}} -->
<section id="changelog" class="wp-block-group alignfull appcave-section is-style-alt-section">
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong>↻</strong><?php echo esc_html__( 'Changelog', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="log-title"><?php echo esc_html__( 'What\'s new', 'appcave' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"is-style-timeline","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-timeline">
		<?php foreach ( $appcave_releases as $appcave_i => $appcave_release ) : ?>
		<!-- wp:group {"className":"appcave-release","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-release">
			<!-- wp:group {"className":"appcave-heading-row","style":{"spacing":{"blockGap":{"top":"8px","left":"12px"}}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group appcave-heading-row">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html( sprintf( /* translators: %s: version number. */ __( 'Version %s', 'appcave' ), $appcave_release[0] ) ); ?></h3>
				<!-- /wp:heading -->

				<?php if ( 0 === $appcave_i ) : ?>
				<!-- wp:paragraph {"className":"is-style-badge"} -->
				<p class="is-style-badge"><?php echo esc_html__( 'Latest', 'appcave' ); ?></p>
				<!-- /wp:paragraph -->
				<?php endif; ?>

				<!-- wp:paragraph {"className":"appcave-release__date"} -->
				<p class="appcave-release__date"><?php echo esc_html( $appcave_release[1] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:list {"className":"is-style-changes"} -->
			<ul class="wp-block-list is-style-changes">
				<?php foreach ( $appcave_release[2] as $appcave_change ) : ?>
				<!-- wp:list-item {"className":"appcave-change-<?php echo esc_attr( $appcave_change[0] ); ?>"} -->
				<li class="appcave-change-<?php echo esc_attr( $appcave_change[0] ); ?>"><strong><?php echo esc_html( $appcave_labels[ $appcave_change[0] ] ); ?></strong> <?php echo esc_html( $appcave_change[1] ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
