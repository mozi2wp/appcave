<?php
/**
 * Section builders for the Hub look (game news, release tracker and deals site).
 *
 * Source: design/Hub-Main, Hub-Buy, Hub-PC, Hub-Similar and Hub-Guide (.dc.html).
 * The Hub patterns (patterns/hub-*.php) pass their copy to these helpers, as the
 * app-landing patterns do with inc/sections.php. Text arguments arrive already
 * translated and are escaped here.
 *
 * Affiliate links: every store button carries rel="sponsored nofollow", and the
 * demo links point to bracketed placeholders such as "#[AFFILIATE-PSSTORE]"
 * for the site owner to replace. Prices are "[PRICE]" placeholders.
 *
 * @package AppCave
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of one of the Hub's own pages (the pages the Hub header links to).
 *
 * @param string $key buy, pc, guides or similar.
 * @return string
 */
function appcave_hub_url( $key ) {
	$paths = array(
		'buy'     => '/where-to-buy/',
		'pc'      => '/pc-release/',
		'guides'  => '/guides/',
		'similar' => '/games-like-open-city-6/',
	);
	return home_url( isset( $paths[ $key ] ) ? $paths[ $key ] : '/' );
}

/**
 * Inline accent text for a heading or paragraph, as the editor's text-colour
 * format saves it, so the block stays valid and editable.
 *
 * @param string $text  Text (escaped here).
 * @param string $color Palette slug: accent, accent-2 or accent-3.
 * @return string
 */
function appcave_hub_mark( $text, $color = 'accent' ) {
	return '<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-' . esc_attr( $color ) . '-color">' . esc_html( $text ) . '</mark>';
}

/**
 * Hub eyebrow: plain mono label ("01 · Where to buy"), no number badge.
 *
 * @param string $text  Eyebrow text.
 * @param string $extra Extra classes.
 */
function appcave_hub_eyebrow( $text, $extra = '' ) {
	$classes = trim( 'is-style-eyebrow appcave-hub-eyebrow ' . $extra );
	?>
	<!-- wp:paragraph {"className":"<?php echo esc_attr( $classes ); ?>"} -->
	<p class="<?php echo esc_attr( $classes ); ?>"><?php echo esc_html( $text ); ?></p>
	<!-- /wp:paragraph -->
	<?php
}

/**
 * Hub section heading row: eyebrow, h2 and optional lede on the left, an
 * optional "see all" link on the right (design .wrap > flex row).
 *
 * @param array $a Arguments, listed below.
 *
 *     - string $eyebrow  Eyebrow text.
 *     - string $title_id HTML id of the h2.
 *     - string $title    Heading text (escaped), or use $title_html.
 *     - string $title_html Heading with inline marks (built with appcave_hub_mark()).
 *     - string $lede     Optional lede.
 *     - array  $link     Optional [label, url].
 */
function appcave_hub_head( $a ) {
	$a     = wp_parse_args(
		$a,
		array(
			'lede'       => '',
			'link'       => array(),
			'title'      => '',
			'title_html' => '',
		)
	);
	$title = '' !== $a['title_html'] ? $a['title_html'] : esc_html( $a['title'] );
	?>
	<!-- wp:group {"className":"appcave-hub-head","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group appcave-hub-head">
		<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-section__head">
			<?php appcave_hub_eyebrow( $a['eyebrow'] ); ?>

			<!-- wp:heading -->
			<h2 class="wp-block-heading" id="<?php echo esc_attr( $a['title_id'] ); ?>"><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above or built from esc_html() by appcave_hub_mark(). ?></h2>
			<!-- /wp:heading -->
			<?php if ( '' !== $a['lede'] ) : ?>

			<!-- wp:paragraph {"className":"appcave-hub-head__lede"} -->
			<p class="appcave-hub-head__lede"><?php echo esc_html( $a['lede'] ); ?></p>
			<!-- /wp:paragraph -->
			<?php endif; ?>
		</div>
		<!-- /wp:group -->
		<?php if ( ! empty( $a['link'] ) ) : ?>

		<!-- wp:paragraph {"className":"appcave-hub-more"} -->
		<p class="appcave-hub-more"><a href="<?php echo esc_url( $a['link'][1] ); ?>"><?php echo esc_html( $a['link'][0] ); ?></a></p>
		<!-- /wp:paragraph -->
		<?php endif; ?>
	</div>
	<!-- /wp:group -->
	<?php
}

/**
 * One Button block (inside a Buttons block opened by the caller).
 *
 * @param array $b Arguments, listed below.
 *
 *     - string $label   Button text.
 *     - string $url     Link.
 *     - string $style   Block style name ('' for primary).
 *     - string $class   Extra classes.
 *     - bool   $sponsored Affiliate link: rel="sponsored nofollow".
 */
function appcave_hub_button( $b ) {
	$b       = wp_parse_args(
		$b,
		array(
			'style'     => '',
			'class'     => '',
			'sponsored' => false,
		)
	);
	$classes = trim( ( '' !== $b['style'] ? 'is-style-' . $b['style'] : '' ) . ' ' . $b['class'] );
	$attrs   = array();
	if ( '' !== $classes ) {
		$attrs['className'] = $classes;
	}
	if ( $b['sponsored'] ) {
		$attrs['rel'] = 'sponsored nofollow';
	}
	$comment = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES ) : '';
	$rel     = $b['sponsored'] ? ' rel="sponsored nofollow"' : '';
	?>
	<!-- wp:button<?php echo $comment; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of fixed values. ?> -->
	<div class="<?php echo esc_attr( trim( 'wp-block-button ' . $classes ) ); ?>"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $b['url'] ); ?>"<?php echo $rel; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed string. ?>><?php echo esc_html( $b['label'] ); ?></a></div>
	<!-- /wp:button -->
	<?php
}

/**
 * A Buttons block holding several buttons.
 *
 * @param array  $buttons List of appcave_hub_button() arguments.
 * @param string $extra   Extra classes on the Buttons block.
 */
function appcave_hub_buttons( $buttons, $extra = '' ) {
	$attrs = array( 'style' => array( 'spacing' => array( 'blockGap' => '10px' ) ) );
	if ( '' !== $extra ) {
		$attrs = array( 'className' => $extra ) + $attrs;
	}
	?>
	<!-- wp:buttons <?php echo wp_json_encode( $attrs ); ?> -->
	<div class="<?php echo esc_attr( trim( 'wp-block-buttons ' . $extra ) ); ?>">
		<?php
		foreach ( $buttons as $appcave_button ) {
			appcave_hub_button( $appcave_button );
		}
		?>
	</div>
	<!-- /wp:buttons -->
	<?php
}

/**
 * Sign-up slot for release alerts. The theme sends no email and stores no
 * addresses: the site owner replaces this box with the form block of their
 * newsletter plugin (same approach as the Newsletter sign-up pattern).
 *
 * @param string $title Bold first line ("Get one email when the date drops").
 */
function appcave_hub_alert_slot( $title ) {
	?>
	<!-- wp:paragraph {"className":"appcave-hub-alert"} -->
	<p class="appcave-hub-alert"><strong><?php echo esc_html( $title ); ?></strong><br><?php echo esc_html__( 'Sign-up form goes here: replace this box with the form block from your newsletter plugin. Ask for the email address only.', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->
	<?php
}

/**
 * Small print under a section ("Prices shown are launch list prices…").
 *
 * @param string $text Text.
 */
function appcave_hub_fineprint( $text ) {
	?>
	<!-- wp:paragraph {"className":"appcave-hub-fineprint"} -->
	<p class="appcave-hub-fineprint"><?php echo esc_html( $text ); ?></p>
	<!-- /wp:paragraph -->
	<?php
}

/**
 * Store table for one platform (Buy page): store, format, two price columns
 * and an affiliate link per row.
 *
 * @param string $caption  Table caption ("PS5 stores").
 * @param array  $stores   List of [store, format, affiliate key].
 * @param array  $editions Two edition names (column headers).
 */
function appcave_hub_store_table( $caption, $stores, $editions ) {
	$head = '<tr><th scope="col">' . esc_html__( 'Store', 'appcave' ) . '</th><th scope="col">' . esc_html__( 'Format', 'appcave' ) . '</th>';
	foreach ( $editions as $appcave_edition ) {
		$head .= '<th scope="col">' . esc_html( $appcave_edition ) . '</th>';
	}
	$head .= '<th scope="col"><span class="screen-reader-text">' . esc_html__( 'Store link', 'appcave' ) . '</span></th></tr>';

	$body = '';
	foreach ( $stores as $appcave_store ) {
		$body .= '<tr><th scope="row">' . esc_html( $appcave_store[0] ) . '</th><td>' . esc_html( $appcave_store[1] ) . '</td>';
		foreach ( $editions as $appcave_edition ) {
			$body .= '<td>[PRICE]</td>';
		}
		$body .= '<td><a href="' . esc_url( '#[AFFILIATE-' . $appcave_store[2] . ']' ) . '" rel="sponsored nofollow">' . esc_html__( 'Go to store', 'appcave' ) . '</a></td></tr>';
	}
	?>
	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-app-table appcave-hub-stores__table"} -->
	<figure class="wp-block-table is-style-app-table appcave-hub-stores__table"><table><thead><?php echo wp_kses_post( $head ); ?></thead><tbody><?php echo wp_kses_post( $body ); ?></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html( $caption ); ?></figcaption></figure>
	<!-- /wp:table -->
	<?php
}

/**
 * Demo list of games like Open City 6.
 *
 * Each entry: name, affiliate key, setting (modern, period, future), one-line
 * reason, platform slugs. Platform availability checked 2026-11-28.
 *
 * @return array
 */
function appcave_hub_demo_games() {
	return array(
		array( 'Open City 5', 'OC5', 'modern', __( 'Same series and a huge online mode — the easiest pick on PC today.', 'appcave' ), array( 'pc', 'ps5', 'xbox-series', 'ps4', 'xbox-one' ) ),
		array( 'Frontier Rider 2', 'FR2', 'period', __( 'Northline’s most detailed open world, set in 1899.', 'appcave' ), array( 'pc', 'ps4', 'xbox-one' ) ),
		array( 'Neon Circuit 2088', 'NC2088', 'future', __( 'A dense neon city with story-heavy crime and driving.', 'appcave' ), array( 'pc', 'ps5', 'xbox-series' ) ),
		array( 'Old Country Blood', 'OCB', 'period', __( 'Story-first organised crime in early-1900s Sicily.', 'appcave' ), array( 'pc', 'ps5', 'xbox-series' ) ),
		array( 'Old Harbor: Definitive Edition', 'OLDHARBOR', 'period', __( 'A full remake of the 1930s mob classic.', 'appcave' ), array( 'pc', 'ps4', 'xbox-one' ) ),
		array( 'Jade Harbour: Definitive Edition', 'JADEHARBOUR', 'modern', __( 'Undercover in Hong Kong, with great hand-to-hand fights.', 'appcave' ), array( 'pc', 'ps4', 'xbox-one' ) ),
		array( 'Signal Breach: London', 'SBL', 'future', __( 'Recruit anyone and hack your way across near-future London.', 'appcave' ), array( 'pc', 'ps5', 'xbox-series', 'ps4', 'xbox-one' ) ),
		array( 'Signal Breach 2', 'SB2', 'modern', __( 'A bright, playful San Francisco built for hacking and chaos.', 'appcave' ), array( 'pc', 'ps4', 'xbox-one' ) ),
		array( 'Crown Street', 'CROWNST', 'modern', __( 'Over-the-top crime sandbox with co-op.', 'appcave' ), array( 'pc', 'ps5', 'xbox-series', 'ps4', 'xbox-one' ) ),
		array( 'Blue Line Noir', 'BLUENOIR', 'period', __( 'Solve crimes in 1940s Los Angeles.', 'appcave' ), array( 'pc', 'ps4', 'xbox-one' ) ),
	);
}

/**
 * Display names of the platform and setting slugs used by the games grid.
 *
 * @return array Two arrays: platforms, settings.
 */
function appcave_hub_game_terms() {
	return array(
		array(
			'pc'          => __( 'PC', 'appcave' ),
			'ps5'         => __( 'PS5', 'appcave' ),
			'xbox-series' => __( 'Xbox Series', 'appcave' ),
			'ps4'         => __( 'PS4', 'appcave' ),
			'xbox-one'    => __( 'Xbox One', 'appcave' ),
		),
		array(
			'modern' => __( 'Modern city', 'appcave' ),
			'period' => __( 'Period crime', 'appcave' ),
			'future' => __( 'Near future', 'appcave' ),
		),
	);
}

/**
 * One filter button of the games grid. The key is read from the class
 * appcave-filter-{group}-{value} by assets/js/hub-filter.js.
 *
 * @param string $group   plat or set.
 * @param string $value   Slug, or "all".
 * @param string $label   Button text.
 */
function appcave_hub_filter_button( $group, $value, $label ) {
	$classes = 'is-style-ghost-small appcave-hub-filter appcave-filter-' . $group . '-' . $value;
	?>
	<!-- wp:button {"tagName":"button","className":"<?php echo esc_attr( $classes ); ?>"} -->
	<div class="wp-block-button <?php echo esc_attr( $classes ); ?>"><button type="button" class="wp-block-button__link wp-element-button"><?php echo esc_html( $label ); ?></button></div>
	<!-- /wp:button -->
	<?php
}

/**
 * Games grid (games like Open City 6).
 *
 * The "full" variant (Similar page) has a cover image, setting chip, platform
 * chips and two filter rows; the "teaser" variant (home page) is a compact
 * card. Filtering needs JavaScript (assets/js/hub-filter.js): without it the
 * filter rows are hidden and every game is shown.
 *
 * Each card carries its facts as classes, so a site owner can add a game by
 * duplicating a card and editing Advanced > Additional CSS class(es):
 * appcave-plat-{pc|ps5|xbox-series|ps4|xbox-one} and appcave-set-{modern|period|future}.
 *
 * @param array $a Arguments, listed below.
 *
 *     - string $variant teaser or full.
 *     - int    $limit   Number of games (0 for all).
 *     - array  $head    appcave_hub_head() arguments, or empty for none.
 *     - bool   $alt     Alt section background.
 */
function appcave_hub_games( $a ) {
	$a      = wp_parse_args(
		$a,
		array(
			'variant' => 'full',
			'limit'   => 0,
			'head'    => array(),
			'alt'     => false,
		)
	);
	$full   = 'full' === $a['variant'];
	$games  = appcave_hub_demo_games();
	$terms  = appcave_hub_game_terms();
	$games  = $a['limit'] > 0 ? array_slice( $games, 0, $a['limit'] ) : $games;
	$class  = 'appcave-hub-games appcave-hub-games--' . $a['variant'];
	$level  = empty( $a['head'] ) ? 2 : 3;
	$cover  = get_theme_file_uri( 'assets/images/media-placeholder.svg' );
	$plats  = array( 'all', 'pc', 'ps5', 'xbox-series' );
	$sets   = array( 'all', 'modern', 'period', 'future' );
	$labels = array(
		'plat' => __( 'All', 'appcave' ),
		'set'  => __( 'Any', 'appcave' ),
	);

	appcave_section_open(
		array(
			'id'    => $full ? 'games' : 'similar',
			'alt'   => $a['alt'],
			'class' => $class,
		)
	);
	if ( ! empty( $a['head'] ) ) {
		appcave_hub_head( $a['head'] );
	}
	if ( $full ) :
		?>
	<!-- wp:group {"className":"appcave-hub-filters","style":{"spacing":{"blockGap":"20px 32px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group appcave-hub-filters">
		<?php
		$appcave_rows = array(
			'plat' => $plats,
			'set'  => $sets,
		);
		foreach ( $appcave_rows as $appcave_group => $appcave_values ) :
			?>
		<!-- wp:group {"className":"appcave-hub-filters__group","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-hub-filters__group">
			<?php appcave_hub_eyebrow( 'plat' === $appcave_group ? __( 'Platform', 'appcave' ) : __( 'Setting', 'appcave' ), 'appcave-hub-filters__label' ); ?>

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"8px"}}} -->
			<div class="wp-block-buttons">
				<?php
				foreach ( $appcave_values as $appcave_value ) {
					if ( 'all' === $appcave_value ) {
						$appcave_label = $labels[ $appcave_group ];
					} else {
						$appcave_label = 'plat' === $appcave_group ? $terms[0][ $appcave_value ] : $terms[1][ $appcave_value ];
					}
					appcave_hub_filter_button( $appcave_group, $appcave_value, $appcave_label );
				}
				?>
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"className":"appcave-hub-games__count"} -->
	<p class="appcave-hub-games__count"><?php echo esc_html( sprintf( /* translators: %d: number of games. */ _n( '%d game', '%d games', count( $games ), 'appcave' ), count( $games ) ) ); ?></p>
	<!-- /wp:paragraph -->
	<?php endif; ?>

	<!-- wp:group {"className":"appcave-grid appcave-grid--3 appcave-hub-games__grid","style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3 appcave-hub-games__grid">
		<?php
		foreach ( $games as $appcave_game ) :
			$appcave_classes = 'is-style-card appcave-hub-game appcave-set-' . $appcave_game[2];
			foreach ( $appcave_game[4] as $appcave_plat ) {
				$appcave_classes .= ' appcave-plat-' . $appcave_plat;
			}
			$appcave_plat_names = array();
			foreach ( $appcave_game[4] as $appcave_plat ) {
				$appcave_plat_names[] = $terms[0][ $appcave_plat ];
			}
			$appcave_url = '#[AFFILIATE-' . $appcave_game[1] . ']';
			?>
		<!-- wp:group {"tagName":"article","className":"<?php echo esc_attr( $appcave_classes ); ?>","layout":{"type":"default"}} -->
		<article class="wp-block-group <?php echo esc_attr( $appcave_classes ); ?>">
			<?php if ( $full ) : ?>
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"appcave-hub-game__cover"} -->
			<figure class="wp-block-image size-full appcave-hub-game__cover"><img src="<?php echo esc_url( $cover ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"appcave-hub-game__setting"} -->
			<p class="appcave-hub-game__setting"><?php echo esc_html( $terms[1][ $appcave_game[2] ] ); ?></p>
			<!-- /wp:paragraph -->

			<?php endif; ?>
			<!-- wp:heading {"level":<?php echo (int) $level; ?>,"className":"appcave-hub-game__name"} -->
			<h<?php echo (int) $level; ?> class="wp-block-heading appcave-hub-game__name"><?php echo esc_html( $appcave_game[0] ); ?></h<?php echo (int) $level; ?>>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $appcave_game[3] ); ?></p>
			<!-- /wp:paragraph -->

			<?php if ( $full ) : ?>
			<!-- wp:list {"className":"appcave-hub-plats"} -->
			<ul class="wp-block-list appcave-hub-plats">
				<?php foreach ( $appcave_plat_names as $appcave_name ) : ?>
				<!-- wp:list-item -->
				<li><?php echo esc_html( $appcave_name ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
			<?php else : ?>
			<!-- wp:paragraph {"className":"appcave-hub-game__plats"} -->
			<p class="appcave-hub-game__plats"><?php echo esc_html( implode( ' · ', array_slice( $appcave_plat_names, 0, 3 ) ) ); ?></p>
			<!-- /wp:paragraph -->
			<?php endif; ?>

			<?php
			appcave_hub_buttons(
				array(
					array(
						'label'     => __( 'See deals', 'appcave' ),
						'url'       => $appcave_url,
						'style'     => $full ? 'small' : 'ghost-small',
						'sponsored' => true,
					),
				),
				'appcave-hub-game__actions'
			);
			?>
		</article>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
	<?php if ( $full ) : ?>

	<!-- wp:paragraph {"className":"appcave-hub-games__empty"} -->
	<p class="appcave-hub-games__empty"><?php echo esc_html__( 'No games match both filters. Try another setting.', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->
	<?php endif; ?>
	<?php
	appcave_section_close();
}

/**
 * Hub page title: breadcrumbs, h1 with an accent word, lede and a mono meta
 * line (design/Hub-Buy and Hub-Similar title section). Used by the
 * "Hub: page title" pattern and the Hub full-page patterns.
 *
 * @param array $a Arguments, listed below.
 *
 *     - string $title_html h1 content, already escaped (text with appcave_hub_mark()).
 *     - string $lede       Lede paragraph.
 *     - string $meta       "Updated [date] · …" line.
 */
function appcave_hub_page_title( $a ) {
	?>
<!-- wp:group {"tagName":"section","align":"full","className":"appcave-hub-title","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull appcave-hub-title">
	<!-- wp:breadcrumbs /-->

	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading" id="page-title"><?php echo $a['title_html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the caller (esc_html() / appcave_hub_mark()). ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"is-style-lede"} -->
	<p class="is-style-lede"><?php echo esc_html( $a['lede'] ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"className":"appcave-hub-meta"} -->
	<p class="appcave-hub-meta"><?php echo esc_html( $a['meta'] ); ?></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
	<?php
}
