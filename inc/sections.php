<?php
/**
 * Section builders shared by the AppCave patterns.
 *
 * The three looks (Utility, Game, Social) use the same sections with different
 * demo copy. Each pattern file passes its copy to one of these functions, so
 * the block markup is written once and stays identical across looks.
 *
 * Every function prints block markup for one section. Text arguments arrive
 * already translated (the pattern files call __()), and are escaped here.
 * Arguments named *_html may hold a little inline markup (strong, code, a)
 * and are filtered with wp_kses().
 *
 * @package AppCave
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline tags allowed in *_html arguments.
 *
 * @return array
 */
function appcave_inline_tags() {
	return array(
		'strong' => array(),
		'code'   => array(),
		'a'      => array( 'href' => true ),
	);
}

/**
 * URL of a theme icon (assets/icons/{name}.svg).
 *
 * @param string $name Icon name.
 * @return string
 */
function appcave_icon_url( $name ) {
	return get_theme_file_uri( 'assets/icons/' . $name . '.svg' );
}

/**
 * Is the AppCave Kit plugin active and set up with at least one version?
 *
 * When it is, the patterns show the plugin's blocks (version picker, version
 * history, checksum verifier, app details) and bind facts such as the version
 * and file size to the plugin's data. Otherwise they keep their static demo
 * copy, so the theme works on its own.
 *
 * @return bool
 */
function appcave_has_kit() {
	return function_exists( 'appcave_kit_is_ready' ) && appcave_kit_is_ready();
}

/**
 * Plugin data key for a fact label ("Version" => "latestVersion"), or ''.
 *
 * Labels are compared after translation, as the pattern files pass them.
 *
 * @param string $label Fact label.
 * @return string
 */
function appcave_fact_key( $label ) {
	static $map = null;
	if ( null === $map ) {
		$map = array(
			__( 'Version', 'appcave' )      => 'latestVersion',
			__( 'File size', 'appcave' )    => 'latestSize',
			__( 'Size', 'appcave' )         => 'latestSize',
			__( 'Requires', 'appcave' )     => 'minOs',
			__( 'Updated', 'appcave' )      => 'latestMonth',
			__( 'Released', 'appcave' )     => 'latestDate',
			__( 'Last updated', 'appcave' ) => 'latestDate',
			__( 'Tested up to', 'appcave' ) => 'testedUpTo',
			__( 'Publisher', 'appcave' )    => 'developer',
			__( 'Developer', 'appcave' )    => 'developer',
			__( 'Architecture', 'appcave' ) => 'architecture',
			__( 'Category', 'appcave' )     => 'category',
			__( 'Price', 'appcave' )        => 'price',
			__( 'Package name', 'appcave' ) => 'package',
			__( 'Age rating', 'appcave' )   => 'ageRating',
		);
	}
	return isset( $map[ $label ] ) ? $map[ $label ] : '';
}

/**
 * Block comment attributes as JSON (with a leading space, or '' for none),
 * plus a binding to the plugin's data when the plugin is ready.
 *
 * @param array  $attrs     Other block attributes.
 * @param string $key       Plugin data key ('' for none).
 * @param string $attribute Bound attribute: content (Paragraph, Heading), text or url (Button).
 * @return string
 */
function appcave_block_attrs( $attrs, $key = '', $attribute = 'content' ) {
	if ( '' !== $key && appcave_has_kit() ) {
		$attrs['metadata']['bindings'][ $attribute ] = array(
			'source' => 'appcave-kit/app',
			'args'   => array( 'key' => $key ),
		);
	}
	return $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
}

/**
 * Field of the plugin's App details block for a file-details label, or ''.
 *
 * @param string $label Row label.
 * @return string
 */
function appcave_detail_field( $label ) {
	$map = array(
		__( 'Version', 'appcave' )      => 'version',
		__( 'Size', 'appcave' )         => 'size',
		__( 'Released', 'appcave' )     => 'released',
		__( 'Requires', 'appcave' )     => 'requires',
		__( 'Tested up to', 'appcave' ) => 'tested',
		__( 'Architecture', 'appcave' ) => 'architecture',
		__( 'Publisher', 'appcave' )    => 'developer',
		__( 'Developer', 'appcave' )    => 'developer',
		__( 'Age rating', 'appcave' )   => 'ageRating',
	);
	return isset( $map[ $label ] ) ? $map[ $label ] : '';
}

/**
 * Opening markup of a full-width section Group.
 *
 * @param array $args Arguments, listed below.
 *
 *     - string $id    Section id (anchor). Empty for none.
 *     - bool   $alt   Use the "Alt section" background.
 *     - string $class Extra classes.
 *     - bool   $gap   Add the 40px block gap used by sections with a heading row.
 */
function appcave_section_open( $args ) {
	$args    = wp_parse_args(
		$args,
		array(
			'id'    => '',
			'alt'   => false,
			'class' => '',
			'gap'   => true,
		)
	);
	$classes = trim( preg_replace( '/\s+/', ' ', 'appcave-section ' . $args['class'] . ( $args['alt'] ? ' is-style-alt-section' : '' ) ) );
	$attrs   = array(
		'tagName'   => 'section',
		'align'     => 'full',
		'className' => $classes,
	);
	if ( $args['gap'] ) {
		$attrs['style'] = array( 'spacing' => array( 'blockGap' => '40px' ) );
	}
	$attrs['layout'] = array( 'type' => 'constrained' );

	$id = '' !== $args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : '';
	echo '<!-- wp:group ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . " -->\n";
	echo '<section' . $id . ' class="wp-block-group alignfull ' . esc_attr( $classes ) . '">' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $id is escaped above.
}

/**
 * Closing markup of a section Group.
 */
function appcave_section_close() {
	echo "</section>\n<!-- /wp:group -->\n";
}

/**
 * Section heading group: eyebrow with number, h2 and optional lede.
 *
 * @param string $num      Number badge ("01").
 * @param string $eyebrow  Eyebrow text.
 * @param string $title_id HTML id of the h2.
 * @param string $title    Heading text.
 * @param string $lede     Optional lede.
 */
function appcave_section_head( $num, $eyebrow, $title_id, $title, $lede = '' ) {
	?>
	<!-- wp:group {"className":"appcave-section__head","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-section__head">
		<!-- wp:paragraph {"className":"is-style-eyebrow"} -->
		<p class="is-style-eyebrow"><strong><?php echo esc_html( $num ); ?></strong><?php echo esc_html( $eyebrow ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( $title ); ?></h2>
		<!-- /wp:heading -->
		<?php if ( '' !== $lede ) : ?>

		<!-- wp:paragraph {"className":"is-style-lede"} -->
		<p class="is-style-lede"><?php echo esc_html( $lede ); ?></p>
		<!-- /wp:paragraph -->
		<?php endif; ?>
	</div>
	<!-- /wp:group -->
	<?php
}

/**
 * A Buttons block with one button.
 *
 * @param string $label Button text.
 * @param string $url   Link.
 * @param string $style Block style name ('' for primary).
 * @param string $extra Extra classes on the button.
 */
function appcave_single_button( $label, $url, $style = '', $extra = '' ) {
	$classes = trim( ( '' !== $style ? 'is-style-' . $style : '' ) . ' ' . $extra );
	$comment = '' !== $classes ? ' ' . wp_json_encode( array( 'className' => $classes ) ) : '';
	$class   = 'wp-block-button' . ( '' !== $classes ? ' ' . $classes : '' );
	?>
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button<?php echo $comment; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of fixed class names. ?> -->
		<div class="<?php echo esc_attr( $class ); ?>"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	<?php
}

/**
 * A list with the "Check marks" style.
 *
 * @param string[] $items List items.
 * @param string   $extra Extra classes.
 */
function appcave_check_list( $items, $extra = '' ) {
	$classes = trim( 'is-style-checks ' . $extra );
	?>
	<!-- wp:list {"className":"<?php echo esc_attr( $classes ); ?>"} -->
	<ul class="wp-block-list <?php echo esc_attr( $classes ); ?>">
		<?php foreach ( $items as $appcave_i => $appcave_item ) : ?>
			<?php if ( $appcave_i > 0 ) : ?>

			<?php endif; ?>
		<!-- wp:list-item -->
		<li><?php echo esc_html( $appcave_item ); ?></li>
		<!-- /wp:list-item -->
		<?php endforeach; ?>
	</ul>
	<!-- /wp:list -->
	<?php
}

/**
 * Hero with phone mockup (design hero).
 *
 * @param array $a Arguments, listed below.
 *
 *     - string $badge   Badge above the heading.
 *     - string $title   h1 text.
 *     - string $lede    Pitch.
 *     - array  $primary [label, url].
 *     - array  $ghost   [label, url].
 *     - array  $facts   List of [label, value].
 *     - string $sha     Optional SHA-256 code (spaced), shown with a copy button.
 *     - array  $note    Optional [kind, text]; kind "info" or "people".
 *     - string $image   Screen image file in assets/images/.
 */
function appcave_pattern_hero( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'sha'   => '',
			'note'  => array(),
			'image' => 'screen-hero.svg',
		)
	);
	appcave_section_open(
		array(
			'id'    => 'top',
			'class' => 'appcave-section--hero',
			'gap'   => false,
		)
	);
	?>
	<!-- wp:columns {"className":"appcave-hero"} -->
	<div class="wp-block-columns appcave-hero">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"className":"is-style-badge appcave-badge-check"} -->
			<p class="is-style-badge appcave-badge-check"><?php echo esc_html( $a['badge'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading" id="hero-title"><?php echo esc_html( $a['title'] ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"is-style-lede appcave-hero__lede"} -->
			<p class="is-style-lede appcave-hero__lede"><?php echo esc_html( $a['lede'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"12px"}}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-large appcave-icon-download"} -->
				<div class="wp-block-button is-style-large appcave-icon-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $a['primary'][1] ); ?>"><?php echo esc_html( $a['primary'][0] ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-ghost-large"} -->
				<div class="wp-block-button is-style-ghost-large"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $a['ghost'][1] ); ?>"><?php echo esc_html( $a['ghost'][0] ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:group {"className":"appcave-facts","layout":{"type":"grid","columnCount":4}} -->
			<div class="wp-block-group appcave-facts">
				<?php foreach ( $a['facts'] as $appcave_i => $appcave_fact ) : ?>
					<?php if ( $appcave_i > 0 ) : ?>

					<?php endif; ?>
				<!-- wp:group {"className":"appcave-fact","layout":{"type":"default"}} -->
				<div class="wp-block-group appcave-fact">
					<!-- wp:paragraph {"className":"appcave-fact__label"} -->
					<p class="appcave-fact__label"><?php echo esc_html( $appcave_fact[0] ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:paragraph<?php echo appcave_block_attrs( array( 'className' => 'appcave-fact__value' ), appcave_fact_key( $appcave_fact[0] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of fixed values. ?> -->
					<p class="appcave-fact__value"><?php echo esc_html( $appcave_fact[1] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<?php endforeach; ?>
			</div>
			<!-- /wp:group -->
			<?php if ( '' !== $a['sha'] ) : ?>

			<!-- wp:group {"className":"appcave-sha","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group appcave-sha">
				<!-- wp:paragraph {"className":"appcave-sha__label"} -->
				<p class="appcave-sha__label">SHA-256</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph<?php echo appcave_block_attrs( array( 'className' => 'appcave-sha__code' ), 'latestSha' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of fixed values. ?> -->
				<p class="appcave-sha__code"><code><?php echo esc_html( $a['sha'] ); ?></code></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"tagName":"button","className":"is-style-chip appcave-copy"} -->
					<div class="wp-block-button is-style-chip appcave-copy"><button type="button" class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Copy', 'appcave' ); ?></button></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
			<?php endif; ?>
			<?php if ( ! empty( $a['note'] ) ) : ?>
				<?php $appcave_class = 'appcave-hero__note appcave-hero__note--' . $a['note'][0]; ?>

			<!-- wp:paragraph {"className":"<?php echo esc_attr( $appcave_class ); ?>"} -->
			<p class="<?php echo esc_attr( $appcave_class ); ?>"><?php echo esc_html( $a['note'][1] ); ?></p>
			<!-- /wp:paragraph -->
			<?php endif; ?>
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-phone-frame"} -->
			<figure class="wp-block-image size-full is-style-phone-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $a['image'] ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<?php
	appcave_section_close();
}

/**
 * Features grid: cards with icon, title and text (design section 01).
 *
 * @param array $a num, eyebrow, title, lede, items (list of [icon, title, text]), id, alt.
 */
function appcave_pattern_features( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'id'   => 'features',
			'alt'  => true,
			'lede' => '',
		)
	);
	appcave_section_open(
		array(
			'id'  => $a['id'],
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], $a['id'] . '-title', $a['title'], $a['lede'] );
	?>

	<!-- wp:group {"className":"appcave-grid appcave-grid--3","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3">
		<?php foreach ( $a['items'] as $appcave_item ) : ?>
		<!-- wp:group {"tagName":"article","className":"is-style-card","layout":{"type":"default"}} -->
		<article class="wp-block-group is-style-card">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( appcave_icon_url( $appcave_item[0] ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $appcave_item[1] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $appcave_item[2] ); ?></p>
			<!-- /wp:paragraph -->
		</article>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
	<?php
	appcave_section_close();
}

/**
 * Split section: text with check list and button, next to an image.
 *
 * @param array $a Arguments, listed below.
 *
 *     - string $id      Section id.
 *     - bool   $alt     Alt background.
 *     - bool   $reverse Image on the other side.
 *     - string $num, $eyebrow, $title, $lede
 *     - array  $checks  Check list items.
 *     - array  $button  [label, url, style] (style '' = primary).
 *     - string $caption Image caption.
 */
function appcave_pattern_split( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'alt'     => false,
			'reverse' => false,
		)
	);
	appcave_section_open(
		array(
			'id'  => $a['id'],
			'alt' => $a['alt'],
			'gap' => false,
		)
	);
	$classes = 'appcave-split' . ( $a['reverse'] ? ' appcave-split--reverse' : '' );
	?>
	<!-- wp:columns {"className":"<?php echo esc_attr( $classes ); ?>"} -->
	<div class="wp-block-columns <?php echo esc_attr( $classes ); ?>">
		<!-- wp:column -->
		<div class="wp-block-column">
			<?php appcave_section_head( $a['num'], $a['eyebrow'], $a['id'] . '-title', $a['title'], $a['lede'] ); ?>

			<?php appcave_check_list( $a['checks'] ); ?>

			<?php appcave_single_button( $a['button'][0], $a['button'][1], $a['button'][2] ); ?>
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-media"} -->
			<figure class="wp-block-image size-full is-style-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/media-placeholder.svg' ) ); ?>" alt=""/><figcaption class="wp-element-caption"><?php echo esc_html( $a['caption'] ); ?></figcaption></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<?php
	appcave_section_close();
}

/**
 * Screenshots carousel (Gallery with the "Carousel" style).
 *
 * @param array $a num, eyebrow, title, shots (list of [image file in assets/images/, caption]), alt.
 */
function appcave_pattern_screenshots( $a ) {
	$a = wp_parse_args( $a, array( 'alt' => false ) );
	appcave_section_open(
		array(
			'id'  => 'screens',
			'alt' => $a['alt'],
		)
	);
	?>
	<!-- wp:group {"className":"appcave-carousel-head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group appcave-carousel-head">
		<?php appcave_section_head( $a['num'], $a['eyebrow'], 'screens-title', $a['title'] ); ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:gallery {"linkTo":"none","imageCrop":false,"className":"is-style-carousel"} -->
	<figure class="wp-block-gallery has-nested-images columns-default is-style-carousel">
		<?php foreach ( $a['shots'] as $appcave_shot ) : ?>
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $appcave_shot[0] ) ); ?>" alt=""/><figcaption class="wp-element-caption"><?php echo esc_html( $appcave_shot[1] ); ?></figcaption></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</figure>
	<!-- /wp:gallery -->
	<?php
	appcave_section_close();
}

/**
 * Icon + text grid, without cards (design .ilist).
 *
 * @param array $items List of [icon, title, text].
 */
function appcave_icon_grid( $items ) {
	?>
	<!-- wp:group {"className":"appcave-grid appcave-grid--3","style":{"spacing":{"blockGap":{"top":"32px","left":"40px"}}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3">
		<?php foreach ( $items as $appcave_item ) : ?>
		<!-- wp:group {"className":"appcave-icon-item","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group appcave-icon-item">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( appcave_icon_url( $appcave_item[0] ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:heading {"level":3,"fontSize":"large"} -->
				<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $appcave_item[1] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html( $appcave_item[2] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
	<?php
}

/**
 * Icon list section (design section 05, Utility).
 *
 * @param array $a id, alt, num, eyebrow, title, items.
 */
function appcave_pattern_icon_list( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'id'  => 'why',
			'alt' => true,
		)
	);
	appcave_section_open(
		array(
			'id'  => $a['id'],
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], $a['id'] . '-title', $a['title'] );
	echo "\n";
	appcave_icon_grid( $a['items'] );
	appcave_section_close();
}

/**
 * Install guide: three numbered step cards and a warning note.
 *
 * @param array $a alt, num, eyebrow, title, lede, steps (list of [title, text_html]), warning_html.
 */
function appcave_pattern_install_steps( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'alt'  => false,
			'lede' => '',
		)
	);
	appcave_section_open(
		array(
			'id'  => 'install',
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], 'install-title', $a['title'], $a['lede'] );
	?>

	<!-- wp:group {"className":"is-style-steps","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group is-style-steps">
		<?php foreach ( $a['steps'] as $appcave_i => $appcave_step ) : ?>
			<?php if ( $appcave_i > 0 ) : ?>

			<?php endif; ?>
		<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $appcave_step[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo wp_kses( $appcave_step[1], appcave_inline_tags() ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"is-style-alert-warning","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-alert-warning">
		<!-- wp:paragraph -->
		<p><?php echo wp_kses( $a['warning_html'], appcave_inline_tags() ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<?php
	appcave_section_close();
}

/**
 * Version history table.
 *
 * @param array $a alt, num, eyebrow, title, lede, url, rows (list of [version, released, size, changes]); the first row is the latest.
 */
function appcave_pattern_versions( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'alt'  => false,
			'lede' => '',
		)
	);

	// Table rows on one line: the Table block's saved markup has no whitespace between cells.
	$body = '';
	foreach ( $a['rows'] as $i => $row ) {
		/* translators: %s: version number, read by screen readers after the word "Download". */
		$sr    = sprintf( __( 'version %s', 'appcave' ), $row[0] );
		$badge = 0 === $i ? ' <span class="appcave-badge">' . esc_html__( 'Latest', 'appcave' ) . '</span>' : '';

		$body .= '<tr><th scope="row">' . esc_html( $row[0] ) . $badge . '</th>'
			. '<td>' . esc_html( $row[1] ) . '</td>'
			. '<td>' . esc_html( $row[2] ) . '</td>'
			. '<td>' . esc_html( $row[3] ) . '</td>'
			. '<td><a href="' . esc_url( $a['url'] ) . '">' . esc_html__( 'Download', 'appcave' ) . '<span class="screen-reader-text"> ' . esc_html( $sr ) . '</span></a></td></tr>';
	}

	appcave_section_open(
		array(
			'id'  => 'versions',
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], 'versions-title', $a['title'], $a['lede'] );

	if ( appcave_has_kit() ) {
		// The plugin's table lists every version entered in Settings › AppCave Kit.
		echo "\n\t<!-- wp:appcave-kit/version-list /-->\n";
		appcave_section_close();
		return;
	}
	?>

	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-app-table"} -->
	<figure class="wp-block-table is-style-app-table"><table><thead><tr><th scope="col"><?php echo esc_html__( 'Version', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'Released', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'Size', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'What changed', 'appcave' ); ?></th><th scope="col"><span class="screen-reader-text"><?php echo esc_html__( 'Download', 'appcave' ); ?></span></th></tr></thead><tbody><?php echo wp_kses_post( $body ); ?></tbody></table><figcaption class="wp-element-caption"><?php echo esc_html__( 'Each release with its date, size and main changes', 'appcave' ); ?></figcaption></figure>
	<!-- /wp:table -->
	<?php
	appcave_section_close();
}

/**
 * Accordion section (FAQ, troubleshooting): Details blocks with the "Accordion" style.
 *
 * @param array $a id, alt, num, eyebrow, title, items (list of [question, answer_html]).
 */
function appcave_pattern_accordion( $a ) {
	$a = wp_parse_args( $a, array( 'alt' => false ) );
	appcave_section_open(
		array(
			'id'  => $a['id'],
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], $a['id'] . '-title', $a['title'] );
	?>

	<!-- wp:group {"className":"appcave-acc-list","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-acc-list">
		<?php foreach ( $a['items'] as $appcave_item ) : ?>
		<!-- wp:details {"className":"is-style-accordion"} -->
		<details class="wp-block-details is-style-accordion"><summary><?php echo esc_html( $appcave_item[0] ); ?></summary><!-- wp:paragraph -->
		<p><?php echo wp_kses( $appcave_item[1], appcave_inline_tags() ); ?></p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
	<?php
	appcave_section_close();
}

/**
 * Community link cards.
 *
 * @param array $a alt, num, eyebrow, title, lede, links (list of [icon, name, hint]).
 */
function appcave_pattern_community( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'alt'  => false,
			'lede' => '',
		)
	);
	appcave_section_open(
		array(
			'id'  => 'community',
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], 'community-title', $a['title'], $a['lede'] );
	?>

	<!-- wp:group {"className":"appcave-grid appcave-grid--3","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group appcave-grid appcave-grid--3">
		<?php foreach ( $a['links'] as $appcave_link ) : ?>
		<!-- wp:group {"className":"is-style-link-card","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group is-style-link-card">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( appcave_icon_url( $appcave_link[0] ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph -->
				<p><a href="#"><strong><?php echo esc_html( $appcave_link[1] ); ?></strong></a></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"appcave-link-card__hint"} -->
				<p class="appcave-link-card__hint"><?php echo esc_html( $appcave_link[2] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
	<?php
	appcave_section_close();
}

/**
 * Final call to action.
 *
 * @param array $a title, lede, label, url, class (extra classes on the inner card, e.g. "appcave-cta--people").
 */
function appcave_pattern_cta( $a ) {
	$a       = wp_parse_args( $a, array( 'class' => '' ) );
	$classes = trim( 'appcave-cta ' . $a['class'] );
	appcave_section_open(
		array(
			'class' => 'appcave-section--cta',
			'gap'   => false,
		)
	);
	?>
	<!-- wp:group {"className":"<?php echo esc_attr( $classes ); ?>","layout":{"type":"default"}} -->
	<div class="wp-block-group <?php echo esc_attr( $classes ); ?>">
		<!-- wp:heading -->
		<h2 class="wp-block-heading" id="cta-title"><?php echo esc_html( $a['title'] ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"is-style-lede"} -->
		<p class="is-style-lede"><?php echo esc_html( $a['lede'] ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-large appcave-icon-download"} -->
			<div class="wp-block-button is-style-large appcave-icon-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $a['url'] ); ?>"><?php echo esc_html( $a['label'] ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	<?php
	appcave_section_close();
}

/**
 * App information card: icon, name, badge, download button and a grid of facts.
 *
 * @param array $a Arguments, listed below.
 *
 *     - bool   $alt, $num, $eyebrow, $title
 *     - string $name     App name and tagline (h3).
 *     - string $byline   Category and publisher line.
 *     - array  $button   [label, url].
 *     - array  $facts    List of [icon, label, value_html].
 *     - string $foot     Note under the grid.
 */
function appcave_pattern_app_info( $a ) {
	$a = wp_parse_args( $a, array( 'alt' => true ) );
	appcave_section_open(
		array(
			'id'  => 'info',
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], 'info-title', $a['title'] );
	?>

	<!-- wp:group {"className":"appcave-info","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-info">
		<!-- wp:group {"className":"appcave-info__head","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group appcave-info__head">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-app-icon"} -->
			<figure class="wp-block-image size-full is-style-app-icon"><img src="<?php echo esc_url( appcave_icon_url( 'app-mark' ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"className":"appcave-info__title","layout":{"type":"default"}} -->
			<div class="wp-block-group appcave-info__title">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html( $a['name'] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html( $a['byline'] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"className":"is-style-badge-success"} -->
			<p class="is-style-badge-success"><?php echo esc_html__( 'Latest version', 'appcave' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button<?php echo appcave_block_attrs( array(), 'downloadLabel', 'text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of fixed values. ?> -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $a['button'][1] ); ?>"><?php echo esc_html( $a['button'][0] ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"appcave-info__grid","layout":{"type":"grid","columnCount":3}} -->
		<div class="wp-block-group appcave-info__grid">
			<?php foreach ( $a['facts'] as $appcave_fact ) : ?>
			<!-- wp:group {"className":"appcave-info__item","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group appcave-info__item">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
				<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( appcave_icon_url( $appcave_fact[0] ) ); ?>" alt=""/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:paragraph {"className":"appcave-info__label"} -->
					<p class="appcave-info__label"><?php echo esc_html( $appcave_fact[1] ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph<?php echo appcave_block_attrs( array( 'className' => 'appcave-info__value' ), appcave_fact_key( $appcave_fact[1] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of fixed values. ?> -->
					<p class="appcave-info__value"><?php echo wp_kses( $appcave_fact[2], array( 'code' => array() ) ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"appcave-info__foot"} -->
		<p class="appcave-info__foot"><?php echo esc_html( $a['foot'] ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<?php
	appcave_section_close();
}

/**
 * Permissions card: permission rows with badges and a "Never requested" list.
 *
 * @param array  $perms      List of [icon, title, badge style, badge text, text].
 * @param array  $never_list Items never requested.
 * @param string $title      Optional card heading ("Permissions, and why").
 */
function appcave_permissions_card( $perms, $never_list, $title = '' ) {
	?>
	<!-- wp:group {"className":"is-style-card appcave-perms","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-card appcave-perms">
		<?php if ( '' !== $title ) : ?>
		<!-- wp:heading {"level":3,"className":"appcave-perms__title"} -->
		<h3 class="wp-block-heading appcave-perms__title"><?php echo esc_html( $title ); ?></h3>
		<!-- /wp:heading -->

		<?php endif; ?>
		<?php foreach ( $perms as $appcave_perm ) : ?>
		<!-- wp:group {"className":"appcave-perm","style":{"spacing":{"blockGap":"14px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
		<div class="wp-block-group appcave-perm">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( appcave_icon_url( $appcave_perm[0] ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:group {"layout":{"type":"default"}} -->
			<div class="wp-block-group">
				<!-- wp:group {"className":"appcave-heading-row","style":{"spacing":{"blockGap":"6px"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
				<div class="wp-block-group appcave-heading-row">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading"><?php echo esc_html( $appcave_perm[1] ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"className":"is-style-<?php echo esc_attr( $appcave_perm[2] ); ?>"} -->
					<p class="is-style-<?php echo esc_attr( $appcave_perm[2] ); ?>"><?php echo esc_html( $appcave_perm[3] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html( $appcave_perm[4] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>

		<!-- wp:group {"className":"appcave-never","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-never">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html__( 'Never requested', 'appcave' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"is-style-chips"} -->
			<ul class="wp-block-list is-style-chips">
				<?php foreach ( $never_list as $appcave_item ) : ?>
				<!-- wp:list-item -->
				<li><?php echo esc_html( $appcave_item ); ?></li>
				<!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<?php
}

/**
 * Safety section: optional icon grid, a permissions card and a second card.
 *
 * The second card is either the checksum card of the Utility look ("verify",
 * with a command in a Code block) or a plain card with optional check list and
 * button (Game "Parent-friendly purchases", Social "Get it only from here").
 *
 * @param array $a Arguments, listed below.
 *
 *     - string $id, $num, $eyebrow, $title
 *     - bool   $alt
 *     - array  $items       Optional icon grid above the cards ([icon, title, text]).
 *     - string $perms_title Optional heading inside the permissions card.
 *     - array  $perms, $never
 *     - array  $card       The second card, with these keys:
 *         - string $icon, $title Icon name and heading.
 *         - array  $paragraphs Paragraph texts (inline HTML allowed).
 *         - string $code       Optional command shown after the first paragraph.
 *         - array  $checks     Optional check list.
 *         - array  $button     Optional [label, url, style].
 *         - string $class      Extra class on the card ("appcave-verify" for the checksum card).
 */
function appcave_pattern_safety( $a ) {
	$a    = wp_parse_args(
		$a,
		array(
			'id'          => 'safety',
			'alt'         => true,
			'items'       => array(),
			'perms_title' => '',
		)
	);
	$card = wp_parse_args(
		$a['card'],
		array(
			'code'   => '',
			'checks' => array(),
			'button' => array(),
			'class'  => '',
		)
	);
	appcave_section_open(
		array(
			'id'  => $a['id'],
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], $a['id'] . '-title', $a['title'] );
	echo "\n";
	if ( ! empty( $a['items'] ) ) {
		appcave_icon_grid( $a['items'] );
		echo "\n";
	}
	$card_class = trim( 'is-style-card ' . $card['class'] );
	?>
	<!-- wp:group {"className":"appcave-grid appcave-grid--2 appcave-grid--top","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"grid","columnCount":2}} -->
	<div class="wp-block-group appcave-grid appcave-grid--2 appcave-grid--top">
		<?php appcave_permissions_card( $a['perms'], $a['never'], $a['perms_title'] ); ?>

		<!-- wp:group {"className":"<?php echo esc_attr( $card_class ); ?>","layout":{"type":"default"}} -->
		<div class="wp-block-group <?php echo esc_attr( $card_class ); ?>">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-feature-icon"} -->
			<figure class="wp-block-image size-full is-style-feature-icon"><img src="<?php echo esc_url( appcave_icon_url( $card['icon'] ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $card['title'] ); ?></h3>
			<!-- /wp:heading -->
			<?php foreach ( $card['paragraphs'] as $appcave_i => $appcave_text ) : ?>

			<!-- wp:paragraph -->
			<p><?php echo wp_kses( $appcave_text, appcave_inline_tags() ); ?></p>
			<!-- /wp:paragraph -->
				<?php if ( 1 === $appcave_i && '' !== $card['code'] ) : ?>

			<!-- wp:code -->
			<pre class="wp-block-code"><code><?php echo esc_html( $card['code'] ); ?></code></pre>
			<!-- /wp:code -->
				<?php endif; ?>
			<?php endforeach; ?>
			<?php if ( ! empty( $card['checks'] ) ) : ?>

				<?php appcave_check_list( $card['checks'] ); ?>
			<?php endif; ?>
			<?php if ( ! empty( $card['button'] ) ) : ?>

				<?php appcave_single_button( $card['button'][0], $card['button'][1], $card['button'][2] ); ?>
			<?php endif; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<?php
	appcave_section_close();
}

/**
 * System requirements table: minimum and recommended (design Game section 06).
 *
 * @param array $a alt, num, eyebrow, title, lede, caption (optional), rows (list of [spec, minimum, recommended]).
 */
function appcave_pattern_requirements( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'alt'     => false,
			'lede'    => '',
			'caption' => '',
		)
	);

	$body = '';
	foreach ( $a['rows'] as $row ) {
		$body .= '<tr><th scope="row">' . esc_html( $row[0] ) . '</th><td>' . esc_html( $row[1] ) . '</td><td>' . esc_html( $row[2] ) . '</td></tr>';
	}

	$caption = '' !== $a['caption'] ? '<figcaption class="wp-element-caption">' . esc_html( $a['caption'] ) . '</figcaption>' : '';

	appcave_section_open(
		array(
			'id'  => 'reqs',
			'alt' => $a['alt'],
		)
	);
	appcave_section_head( $a['num'], $a['eyebrow'], 'reqs-title', $a['title'], $a['lede'] );
	?>

	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-app-table appcave-req"} -->
	<figure class="wp-block-table is-style-app-table appcave-req"><table><thead><tr><th scope="col"><span class="screen-reader-text"><?php echo esc_html__( 'Spec', 'appcave' ); ?></span></th><th scope="col"><?php echo esc_html__( 'Minimum', 'appcave' ); ?></th><th scope="col"><?php echo esc_html__( 'Recommended', 'appcave' ); ?></th></tr></thead><tbody><?php echo wp_kses_post( $body ); ?></tbody></table><?php echo $caption; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_html() above. ?></figure>
	<!-- /wp:table -->
	<?php
	appcave_section_close();
}

/**
 * Download card: the page's h1, the latest version and one download link.
 *
 * @param array $a Arguments, listed below.
 *
 *     - string $title, $sub      Heading and line under it.
 *     - string $version          "Version 2.4.1".
 *     - string $note             Note next to the version.
 *     - string $size             File size.
 *     - string $file             File URL.
 *     - string $button           Button text.
 *     - array  $checks           Small print under the button.
 *     - bool   $banner           Decorative banner above the head (Game look).
 *     - array  $callout          Optional [kind, text]: a tinted note in the second accent.
 *                                    kind "people" adds decorative avatars (Social look).
 *     - string $callout_position "top" (under the heading) or "action" (above the button).
 */
function appcave_pattern_download_card( $a ) {
	$a       = wp_parse_args(
		$a,
		array(
			'banner'           => false,
			'callout'          => array(),
			'callout_position' => 'top',
		)
	);
	$classes = 'is-style-panel appcave-panel--raised appcave-dl-card' . ( $a['banner'] ? ' appcave-dl-card--banner' : '' );
	?>
<!-- wp:group {"tagName":"section","className":"<?php echo esc_attr( $classes ); ?>","layout":{"type":"default"}} -->
<section class="wp-block-group <?php echo esc_attr( $classes ); ?>">
	<?php if ( $a['banner'] ) : ?>
	<!-- wp:group {"className":"appcave-dl-card__banner","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-dl-card__banner"></div>
	<!-- /wp:group -->

	<?php endif; ?>
	<!-- wp:group {"className":"appcave-dl-card__head","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group appcave-dl-card__head">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"is-style-app-icon"} -->
		<figure class="wp-block-image size-full is-style-app-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/icons/app-mark.svg' ) ); ?>" alt=""/></figure>
		<!-- /wp:image -->

		<!-- wp:group {"className":"appcave-dl-card__title","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-dl-card__title">
			<!-- wp:heading<?php echo appcave_block_attrs( array( 'level' => 1 ), 'downloadTitle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON of fixed values. ?> -->
			<h1 class="wp-block-heading" id="dl-title"><?php echo esc_html( $a['title'] ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $a['sub'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<?php
	if ( ! empty( $a['callout'] ) && 'top' === $a['callout_position'] ) {
		appcave_callout( $a['callout'] );
	}

	if ( appcave_has_kit() ) {
		if ( ! empty( $a['callout'] ) && 'action' === $a['callout_position'] ) {
			appcave_callout( $a['callout'] );
		}
		// The plugin's picker: every version, and a download button that follows the choice.
		echo "\n\t<!-- wp:appcave-kit/download-card /-->\n";
	} else {
		appcave_download_card_static( $a );
	}

	appcave_check_list( $a['checks'], 'appcave-checks--inline' );
	?>

	<!-- wp:paragraph {"className":"appcave-dl-card__older"} -->
	<p class="appcave-dl-card__older"><?php echo esc_html__( 'Need an older version?', 'appcave' ); ?> <a href="<?php echo esc_url( home_url( '/#versions' ) ); ?>"><?php echo esc_html__( 'See the version history', 'appcave' ); ?></a></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
	<?php
}

/**
 * Static middle of the download card (without the plugin): the latest version
 * drawn as the selected option, and one download link.
 *
 * @param array $a Arguments of appcave_pattern_download_card().
 */
function appcave_download_card_static( $a ) {
	?>

	<!-- wp:paragraph {"className":"appcave-dl-card__label"} -->
	<p class="appcave-dl-card__label"><?php echo esc_html__( 'Latest version', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"appcave-version-pick","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group appcave-version-pick">
		<!-- wp:group {"className":"appcave-version-pick__text","layout":{"type":"default"}} -->
		<div class="wp-block-group appcave-version-pick__text">
			<!-- wp:paragraph {"className":"appcave-version-pick__name"} -->
			<p class="appcave-version-pick__name"><?php echo esc_html( $a['version'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"appcave-version-pick__note"} -->
			<p class="appcave-version-pick__note"><?php echo esc_html( $a['note'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"is-style-badge"} -->
		<p class="is-style-badge"><?php echo esc_html__( 'Recommended', 'appcave' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"appcave-version-pick__size"} -->
		<p class="appcave-version-pick__size"><?php echo esc_html( $a['size'] ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<?php
	if ( ! empty( $a['callout'] ) && 'action' === $a['callout_position'] ) {
		appcave_callout( $a['callout'] );
	}
	?>

	<!-- wp:buttons {"className":"appcave-dl-card__action"} -->
	<div class="wp-block-buttons appcave-dl-card__action">
		<!-- wp:button {"className":"is-style-xl appcave-icon-download"} -->
		<div class="wp-block-button is-style-xl appcave-icon-download"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $a['file'] ); ?>"><?php echo esc_html( $a['button'] ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	<?php
}

/**
 * A note tinted with the second accent (design Game .wifi, Social .invite).
 *
 * @param array $callout [kind, text]; kind "info" or "people".
 */
function appcave_callout( $callout ) {
	$classes = 'appcave-callout appcave-callout--' . $callout[0];
	?>

	<!-- wp:group {"className":"<?php echo esc_attr( $classes ); ?>","layout":{"type":"default"}} -->
	<div class="wp-block-group <?php echo esc_attr( $classes ); ?>">
		<!-- wp:paragraph -->
		<p><?php echo esc_html( $callout[1] ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
	<?php
}

/**
 * "After downloading" panel: vertical numbered steps and a warning note.
 *
 * @param array $a steps (list of [title, text_html]), note.
 */
function appcave_pattern_after_download( $a ) {
	?>
<!-- wp:group {"tagName":"section","className":"is-style-panel","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel">
	<!-- wp:heading -->
	<h2 class="wp-block-heading" id="next-title"><?php echo esc_html__( 'After downloading', 'appcave' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"is-style-step-list","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-step-list">
		<?php foreach ( $a['steps'] as $appcave_i => $appcave_step ) : ?>
			<?php if ( $appcave_i > 0 ) : ?>

			<?php endif; ?>
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $appcave_step[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo wp_kses( $appcave_step[1], appcave_inline_tags() ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"is-style-alert-warning appcave-note","layout":{"type":"default"}} -->
	<div class="wp-block-group is-style-alert-warning appcave-note">
		<!-- wp:paragraph -->
		<p><?php echo esc_html( $a['note'] ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
	<?php
}

/**
 * "Check your file is genuine" panel with the official code and a copy button.
 *
 * @param array $a version (number), code.
 */
function appcave_pattern_checksum( $a ) {
	/* translators: %s: version number. */
	$lede = sprintf( __( 'Open a hash-checker app on your phone and compare the SHA-256 code it shows for the downloaded file with the official code for version %s. Spaces and capital letters don\'t matter.', 'appcave' ), $a['version'] );
	/* translators: %s: version number. */
	$label = sprintf( __( 'Official SHA-256 for version %s', 'appcave' ), $a['version'] );
	?>
<!-- wp:group {"tagName":"section","className":"is-style-panel","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel">
	<!-- wp:heading -->
	<h2 class="wp-block-heading" id="verify-title"><?php echo esc_html__( 'Check your file is genuine', 'appcave' ); ?></h2>
	<!-- /wp:heading -->
	<?php if ( appcave_has_kit() ) : ?>

	<!-- wp:appcave-kit/checksum-verifier /-->
</section>
<!-- /wp:group -->
		<?php
		return;
	endif;
	?>

	<!-- wp:paragraph {"className":"appcave-panel__lede"} -->
	<p class="appcave-panel__lede"><?php echo esc_html( $lede ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"appcave-checksum","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-checksum">
		<!-- wp:paragraph {"className":"appcave-checksum__label"} -->
		<p class="appcave-checksum__label"><?php echo esc_html( $label ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"appcave-checksum__code"} -->
		<p class="appcave-checksum__code"><code><?php echo esc_html( $a['code'] ); ?></code></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"tagName":"button","className":"is-style-chip appcave-copy"} -->
			<div class="wp-block-button is-style-chip appcave-copy"><button type="button" class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Copy code', 'appcave' ); ?></button></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

	<!-- wp:paragraph {"className":"appcave-panel__hint"} -->
	<p class="appcave-panel__hint"><?php echo esc_html__( 'No match? Delete the file and download it again from this page.', 'appcave' ); ?></p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
	<?php
}

/**
 * "File details" sidebar panel: details table and SHA-256 with a copy button.
 *
 * @param array $a rows (list of [label, value]), code.
 */
function appcave_pattern_file_details( $a ) {
	// Table rows on one line: the Table block's saved markup has no whitespace between cells.
	$body = '';
	foreach ( $a['rows'] as $row ) {
		$body .= '<tr><th scope="row">' . esc_html( $row[0] ) . '</th><td>' . esc_html( $row[1] ) . '</td></tr>';
	}
	?>
<!-- wp:group {"tagName":"section","className":"is-style-panel appcave-panel--compact","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel appcave-panel--compact">
	<!-- wp:heading -->
	<h2 class="wp-block-heading" id="file-title"><?php echo esc_html__( 'File details', 'appcave' ); ?></h2>
	<!-- /wp:heading -->
	<?php
	if ( appcave_has_kit() ) :
		// The plugin's details follow the version chosen in the picker; rows it
		// has no field for keep their text.
		$appcave_rows = array();
		foreach ( $a['rows'] as $appcave_row ) {
			$appcave_field  = appcave_detail_field( $appcave_row[0] );
			$appcave_rows[] = '' !== $appcave_field
				? array(
					'label' => $appcave_row[0],
					'field' => $appcave_field,
				)
				: array(
					'label' => $appcave_row[0],
					'value' => $appcave_row[1],
				);
		}
		?>

	<!-- wp:appcave-kit/app-info <?php echo wp_json_encode( array( 'rows' => $appcave_rows ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON in a block comment. ?> /-->
</section>
<!-- /wp:group -->
		<?php
		return;
	endif;
	?>

	<!-- wp:table {"hasFixedLayout":false,"className":"is-style-details"} -->
	<figure class="wp-block-table is-style-details"><table><tbody><?php echo wp_kses_post( $body ); ?></tbody></table></figure>
	<!-- /wp:table -->

	<!-- wp:group {"className":"appcave-checksum appcave-checksum--side","layout":{"type":"default"}} -->
	<div class="wp-block-group appcave-checksum appcave-checksum--side">
		<!-- wp:paragraph {"className":"appcave-checksum__label"} -->
		<p class="appcave-checksum__label">SHA-256</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"appcave-checksum__code"} -->
		<p class="appcave-checksum__code"><code><?php echo esc_html( $a['code'] ); ?></code></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"tagName":"button","className":"is-style-chip appcave-copy"} -->
			<div class="wp-block-button is-style-chip appcave-copy"><button type="button" class="wp-block-button__link wp-element-button"><?php echo esc_html__( 'Copy code', 'appcave' ); ?></button></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
	<?php
}

/**
 * "Need help?" sidebar panel with arrow links.
 *
 * @param array $a links (list of [url, label]).
 */
function appcave_pattern_help_card( $a ) {
	?>
<!-- wp:group {"tagName":"section","className":"is-style-panel appcave-panel--compact","layout":{"type":"default"}} -->
<section class="wp-block-group is-style-panel appcave-panel--compact">
	<!-- wp:heading -->
	<h2 class="wp-block-heading" id="help-title"><?php echo esc_html__( 'Need help?', 'appcave' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:list {"className":"is-style-links"} -->
	<ul class="wp-block-list is-style-links">
		<?php foreach ( $a['links'] as $appcave_link ) : ?>
		<!-- wp:list-item -->
		<li><a href="<?php echo esc_url( $appcave_link[0] ); ?>"><?php echo esc_html( $appcave_link[1] ); ?></a></li>
		<!-- /wp:list-item -->
		<?php endforeach; ?>
	</ul>
	<!-- /wp:list -->
</section>
<!-- /wp:group -->
	<?php
}

/**
 * Download page layout: main column and a sidebar.
 *
 * @param callable $main  Prints the main column.
 * @param callable $aside Prints the sidebar.
 */
function appcave_download_layout( $main, $aside ) {
	?>
<!-- wp:group {"className":"appcave-dl-layout","layout":{"type":"grid","columnCount":2}} -->
<div class="wp-block-group appcave-dl-layout">
	<!-- wp:group {"className":"appcave-dl-layout__main","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
	<div class="wp-block-group appcave-dl-layout__main">
		<?php call_user_func( $main ); ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"tagName":"aside","ariaLabel":"<?php echo esc_attr__( 'File details and help', 'appcave' ); ?>","className":"appcave-dl-layout__aside","style":{"spacing":{"blockGap":"24px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
	<aside class="wp-block-group appcave-dl-layout__aside" aria-label="<?php echo esc_attr__( 'File details and help', 'appcave' ); ?>">
		<?php call_user_func( $aside ); ?>
	</aside>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
	<?php
}
