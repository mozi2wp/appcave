<?php
/**
 * Title: Hub: hero with platform status
 * Slug: appcave/hub-hero
 * Categories: appcave-hub
 * Keywords: hero, game, release, platforms, status, compare prices
 * Viewport Width: 1280
 * Description: Page h1 with an accent line, pitch, "Compare prices" and "PC release tracker" buttons, and a platform status list (available or not announced; the text says it, the dot only repeats it). The drawn sunset scene takes the palette colours; replace it with your own licensed screenshot. Source: design/Hub-Main.dc.html hero.
 *
 * @package AppCave
 */

$appcave_items = array(
	array( 'is-available', __( 'PS5 — Available', 'appcave' ) ),
	array( 'is-available', __( 'Xbox Series X|S — Available', 'appcave' ) ),
	array( 'is-pending', __( 'PC — Not announced', 'appcave' ) ),
);

appcave_section_open(
	array(
		'id'    => 'top',
		'class' => 'appcave-section--hero appcave-hub-hero',
		'gap'   => false,
	)
);
?>
<!-- wp:columns {"verticalAlignment":"center","className":"appcave-hub-hero__cols"} -->
<div class="wp-block-columns are-vertically-aligned-center appcave-hub-hero__cols">
	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<?php appcave_hub_eyebrow( __( 'Out now on console · PC date not announced', 'appcave' ) ); ?>

		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading" id="hero-title"><?php echo esc_html__( 'Open City 6 is here.', 'appcave' ); ?><br><?php echo appcave_hub_mark( __( 'Get it for less.', 'appcave' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_html(). ?></h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"is-style-lede appcave-hero__lede"} -->
		<p class="is-style-lede appcave-hero__lede"><?php echo esc_html__( 'Compare prices for every edition on PS5 and Xbox Series X|S, follow the PC version, and find your next open-world game while you wait.', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<?php
		appcave_hub_buttons(
			array(
				array(
					'label' => __( 'Compare prices', 'appcave' ),
					'url'   => appcave_hub_url( 'buy' ),
					'style' => 'large',
					'class' => 'appcave-icon-cart',
				),
				array(
					'label' => __( 'PC release tracker', 'appcave' ),
					'url'   => appcave_hub_url( 'pc' ),
					'style' => 'ghost-large',
				),
			)
		);
		?>

		<!-- wp:list {"className":"appcave-hub-status"} -->
		<ul class="wp-block-list appcave-hub-status">
			<?php foreach ( $appcave_items as $appcave_item ) : ?>
			<!-- wp:list-item {"className":"<?php echo esc_attr( $appcave_item[0] ); ?>"} -->
			<li class="<?php echo esc_attr( $appcave_item[0] ); ?>"><?php echo esc_html( $appcave_item[1] ); ?></li>
			<!-- /wp:list-item -->
			<?php endforeach; ?>
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"appcave-hub-scene"} -->
		<figure class="wp-block-image size-full appcave-hub-scene"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hub-scene.svg' ) ); ?>" alt=""/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Replace with your licensed screenshot', 'appcave' ); ?></figcaption></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
<?php
appcave_section_close();
