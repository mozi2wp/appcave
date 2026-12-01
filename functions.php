<?php
/**
 * AppCave theme setup.
 *
 * Phase 1 (tokens): base styles, dark mode, colour-mode toggle and the
 * no-flash head script.
 * Phase 2 (frame): header and footer parts, templates, skip link, navigation
 * labels and overlay styling.
 * Phase 3 (core sections): component block styles, per-block CSS, section
 * patterns, carousel and copy scripts.
 * Phase 4 (extra sections): block styles for tabs, timeline, rating bars,
 * app icon and video poster; core Tabs server state and no-JavaScript fallback.
 * Phase 5 (download page): block styles for panels, vertical steps, link
 * lists, details tables and the full-width download button; breadcrumb styles.
 * Phase 6 (presets): Game and Social style variations, colour palettes and
 * font pairs under styles/; shared section builders in inc/sections.php;
 * preload of the active look's heading font.
 * Phase 7 (plugin): the patterns use the AppCave Kit plugin's blocks and
 * bindings when it is active (inc/sections.php); dismissible notice that
 * recommends the plugin.
 * Phase 8 (hardening): minified assets (.min files, SCRIPT_DEBUG loads the
 * sources); extra-section and download styles split out of group.css and
 * loaded only where used.
 * Hub H3 (sections): Hub section builders in inc/hub.php, hub.css (loaded
 * only where a Hub section is), "Platform tabs" style, games-grid filter
 * script and the inline drawn hero scene.
 * Hub H4 (full pages): "Hub page" and "Hub guide" templates, guide "On this
 * page" box as a nav landmark, related guides query.
 *
 * @package AppCave
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/sections.php';
require_once get_template_directory() . '/inc/hub.php';

/**
 * Theme version, used to bust asset caches.
 *
 * @return string
 */
function appcave_version() {
	static $version = null;
	if ( null === $version ) {
		$version = (string) wp_get_theme( get_template() )->get( 'Version' );
	}
	return $version;
}

/**
 * Theme-relative path of the file to load: the .min copy (written by
 * `npm run minify`) unless SCRIPT_DEBUG is on or the copy is missing.
 *
 * @param string $file Theme-relative path of the source file, e.g. assets/css/base.css.
 * @return string
 */
function appcave_asset( $file ) {
	if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
		return $file;
	}
	$min = preg_replace( '/\.(css|js)$/', '.min.$1', $file );
	return file_exists( get_theme_file_path( $min ) ) ? $min : $file;
}

/**
 * Theme supports and editor styles.
 */
function appcave_setup() {
	load_theme_textdomain( 'appcave', get_template_directory() . '/languages' );
	add_editor_style(
		array(
			'assets/css/base.css',
			'assets/css/frame.css',
			// Section styles that load on demand on the front end (see appcave_enqueue_section_styles()).
			'assets/css/blocks/group-extra.css',
			'assets/css/blocks/download.css',
			'assets/css/blocks/hub.css',
		)
	);

	// The theme prints its own skip link (works without JavaScript, matches the design).
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
	remove_action( 'wp_footer', 'the_block_template_skip_link' );
}
add_action( 'after_setup_theme', 'appcave_setup' );

/**
 * Default colour mode of the active look: auto, light or dark.
 *
 * Read from settings.custom.colorMode so each style variation can set its own.
 *
 * @return string
 */
function appcave_default_color_mode() {
	$mode = wp_get_global_settings( array( 'custom', 'colorMode' ) );
	return in_array( $mode, array( 'auto', 'light', 'dark' ), true ) ? $mode : 'auto';
}

/**
 * Put the default colour mode on <html> so the page is right without JavaScript.
 *
 * @param string $output Language attributes.
 * @return string
 */
function appcave_language_attributes( $output ) {
	if ( is_admin() ) {
		return $output;
	}
	return $output . ' data-theme="' . esc_attr( appcave_default_color_mode() ) . '"';
}
add_filter( 'language_attributes', 'appcave_language_attributes' );

/**
 * Apply the visitor's saved colour mode before first paint, and preload the heading font.
 */
function appcave_head_early() {
	$script = "(function(d){var r=d.documentElement,m;try{m=localStorage.getItem('appcave-color-mode');}catch(e){}if(m==='light'||m==='dark'){r.setAttribute('data-theme',m);}r.classList.add('appcave-js');})(document);";
	wp_print_inline_script_tag( $script, array( 'id' => 'appcave-color-mode' ) );

	$font = appcave_heading_font_url();
	if ( '' !== $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( $font )
		);
	}
}

/**
 * URL of the active look's heading font (latin subset), for preloading.
 *
 * Reads the "display" font family from the merged global settings, so a style
 * variation or font pair chosen in the Site Editor is followed. Only theme
 * files that exist are returned; fonts from the Font Library are left alone.
 *
 * @return string URL, or '' when there is nothing to preload.
 */
function appcave_heading_font_url() {
	$families = wp_get_global_settings( array( 'typography', 'fontFamilies' ) );
	if ( ! is_array( $families ) ) {
		return '';
	}

	// Later origins win: a user choice (custom) over the theme's own.
	foreach ( array( 'custom', 'theme' ) as $origin ) {
		if ( empty( $families[ $origin ] ) || ! is_array( $families[ $origin ] ) ) {
			continue;
		}
		foreach ( $families[ $origin ] as $family ) {
			if ( ! isset( $family['slug'] ) || 'display' !== $family['slug'] ) {
				continue;
			}
			if ( empty( $family['fontFace'][0]['src'] ) ) {
				return '';
			}
			$src = (array) $family['fontFace'][0]['src'];
			$src = (string) reset( $src );
			if ( 0 !== strpos( $src, 'file:./' ) ) {
				return '';
			}
			$file = substr( $src, strlen( 'file:./' ) );
			return file_exists( get_theme_file_path( $file ) ) ? get_theme_file_uri( $file ) : '';
		}
	}
	return '';
}
add_action( 'wp_head', 'appcave_head_early', 1 );

/**
 * Front-end styles and scripts.
 */
function appcave_enqueue_assets() {
	wp_enqueue_style( 'appcave-base', get_theme_file_uri( appcave_asset( 'assets/css/base.css' ) ), array(), appcave_version() );
	wp_enqueue_style( 'appcave-dark', get_theme_file_uri( appcave_asset( 'assets/css/dark.css' ) ), array( 'appcave-base' ), appcave_version() );
	wp_enqueue_style( 'appcave-frame', get_theme_file_uri( appcave_asset( 'assets/css/frame.css' ) ), array( 'appcave-base' ), appcave_version() );

	// Section styles, enqueued by appcave_enqueue_section_styles() when their sections are on the page.
	// They build on group.css. Its handle is normally registered when a Group block renders;
	// registering it here too keeps the dependency whole on a page without one.
	wp_register_style( 'appcave-block-group', get_theme_file_uri( appcave_asset( 'assets/css/blocks/group.css' ) ), array(), appcave_version() );
	wp_register_style( 'appcave-group-extra', get_theme_file_uri( appcave_asset( 'assets/css/blocks/group-extra.css' ) ), array( 'appcave-block-group' ), appcave_version() );
	wp_register_style( 'appcave-download', get_theme_file_uri( appcave_asset( 'assets/css/blocks/download.css' ) ), array( 'appcave-block-group' ), appcave_version() );
	// Hub sections override some base.css card rules, so they print after it.
	wp_register_style( 'appcave-hub', get_theme_file_uri( appcave_asset( 'assets/css/blocks/hub.css' ) ), array( 'appcave-base', 'appcave-block-group' ), appcave_version() );

	wp_register_script(
		'appcave-hub-filter',
		get_theme_file_uri( appcave_asset( 'assets/js/hub-filter.js' ) ),
		array(),
		appcave_version(),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_add_inline_script(
		'appcave-hub-filter',
		'window.appcaveHubFilter = ' . wp_json_encode(
			array(
				/* translators: %d: number of games shown (always 1). */
				'one'  => _n( '%d game', '%d games', 1, 'appcave' ),
				/* translators: %d: number of games shown. */
				'many' => _n( '%d game', '%d games', 2, 'appcave' ),
			)
		) . ';',
		'before'
	);

	wp_register_script(
		'appcave-theme-toggle',
		get_theme_file_uri( appcave_asset( 'assets/js/theme-toggle.js' ) ),
		array(),
		appcave_version(),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_register_script(
		'appcave-carousel',
		get_theme_file_uri( appcave_asset( 'assets/js/carousel.js' ) ),
		array(),
		appcave_version(),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_add_inline_script(
		'appcave-carousel',
		'window.appcaveCarousel = ' . wp_json_encode(
			array(
				'pause'       => __( 'Pause automatic sliding', 'appcave' ),
				'play'        => __( 'Start automatic sliding', 'appcave' ),
				'prev'        => __( 'Previous screenshots', 'appcave' ),
				'next'        => __( 'Next screenshots', 'appcave' ),
				'dots'        => __( 'Choose screenshot position', 'appcave' ),
				/* translators: 1: first visible slide, 2: last visible slide, 3: total slides. */
				'dot'         => __( 'Show screenshots %1$s to %2$s of %3$s', 'appcave' ),
				/* translators: 1: slide number, 2: total slides. */
				'dotOne'      => __( 'Show screenshot %1$s of %2$s', 'appcave' ),
				/* translators: 1: first visible slide, 2: last visible slide, 3: total slides. */
				'showingMany' => __( 'Showing screenshots %1$s to %2$s of %3$s', 'appcave' ),
				/* translators: 1: slide number, 2: total slides. */
				'showingOne'  => __( 'Showing screenshot %1$s of %2$s', 'appcave' ),
				/* translators: 1: slide number, 2: total slides. */
				'slide'       => __( '%1$s of %2$s', 'appcave' ),
			)
		) . ';',
		'before'
	);

	wp_register_script(
		'appcave-copy',
		get_theme_file_uri( appcave_asset( 'assets/js/copy.js' ) ),
		array(),
		appcave_version(),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_add_inline_script(
		'appcave-copy',
		'window.appcaveCopy = ' . wp_json_encode(
			array(
				'copied' => __( 'Copied', 'appcave' ),
				'status' => __( 'Checksum copied to clipboard', 'appcave' ),
				'failed' => __( 'Could not copy. Select the code and copy it by hand.', 'appcave' ),
			)
		) . ';',
		'before'
	);

	wp_add_inline_script(
		'appcave-theme-toggle',
		'window.appcaveToggle = ' . wp_json_encode(
			array(
				'toDark'  => __( 'Switch to dark theme', 'appcave' ),
				'toLight' => __( 'Switch to light theme', 'appcave' ),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'appcave_enqueue_assets' );

/**
 * Block styles for the base components.
 */
function appcave_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'ghost',
			'label' => __( 'Ghost', 'appcave' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'small',
			'label' => __( 'Small', 'appcave' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'ghost-small',
			'label' => __( 'Ghost small', 'appcave' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'theme-toggle',
			'label' => __( 'Light/dark toggle', 'appcave' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'card',
			'label' => __( 'Card', 'appcave' ),
		)
	);
	register_block_style(
		'core/site-title',
		array(
			'name'  => 'app-mark',
			'label' => __( 'With app mark', 'appcave' ),
		)
	);

	// Phase 3 components. A block can only carry one style, so combinations
	// (ghost + large) are their own style, as with "Ghost small".
	$styles = array(
		'core/button'    => array(
			'large'       => __( 'Large', 'appcave' ),
			'ghost-large' => __( 'Ghost large', 'appcave' ),
			'chip'        => __( 'Chip', 'appcave' ),
			'xl'          => __( 'Extra large (full width)', 'appcave' ),
		),
		'core/group'     => array(
			'alt-section'   => __( 'Alt section', 'appcave' ),
			'panel'         => __( 'Panel', 'appcave' ),
			'step-list'     => __( 'Numbered steps (vertical)', 'appcave' ),
			'timeline'      => __( 'Timeline', 'appcave' ),
			'steps'         => __( 'Numbered steps', 'appcave' ),
			'link-card'     => __( 'Link card', 'appcave' ),
			'alert-info'    => __( 'Alert: info', 'appcave' ),
			'alert-success' => __( 'Alert: success', 'appcave' ),
			'alert-warning' => __( 'Alert: warning', 'appcave' ),
			'alert-error'   => __( 'Alert: error', 'appcave' ),
		),
		'core/paragraph' => array(
			'eyebrow'       => __( 'Eyebrow', 'appcave' ),
			'lede'          => __( 'Lede', 'appcave' ),
			'badge'         => __( 'Badge', 'appcave' ),
			'badge-neutral' => __( 'Badge: neutral', 'appcave' ),
			'badge-success' => __( 'Badge: success', 'appcave' ),
			'badge-warning' => __( 'Badge: warning', 'appcave' ),
			'badge-error'   => __( 'Badge: error', 'appcave' ),
		),
		'core/list'      => array(
			'checks'      => __( 'Check marks', 'appcave' ),
			'chips'       => __( 'Chips', 'appcave' ),
			'changes'     => __( 'Changes (New, Improved, Fixed)', 'appcave' ),
			'rating-bars' => __( 'Rating bars', 'appcave' ),
			'links'       => __( 'Links with arrows', 'appcave' ),
		),
		'core/image'     => array(
			'phone-frame'  => __( 'Phone frame', 'appcave' ),
			'media'        => __( 'Rounded media', 'appcave' ),
			'feature-icon' => __( 'Feature icon', 'appcave' ),
			'app-icon'     => __( 'App icon', 'appcave' ),
			'video-poster' => __( 'Video poster', 'appcave' ),
		),
		'core/gallery'   => array(
			'carousel' => __( 'Carousel', 'appcave' ),
		),
		'core/details'   => array(
			'accordion' => __( 'Accordion', 'appcave' ),
		),
		'core/table'     => array(
			'app-table' => __( 'App table', 'appcave' ),
			'details'   => __( 'Details list', 'appcave' ),
		),
		'core/tabs'      => array(
			'pills'         => __( 'Pill tabs', 'appcave' ),
			'platform-tabs' => __( 'Platform tabs', 'appcave' ),
		),
	);

	foreach ( $styles as $block_name => $block_styles ) {
		foreach ( $block_styles as $style_name => $style_label ) {
			register_block_style(
				$block_name,
				array(
					'name'  => $style_name,
					'label' => $style_label,
				)
			);
		}
	}
}
add_action( 'init', 'appcave_register_block_styles' );

/**
 * Per-block styles, loaded only when the block is on the page (and in the editor).
 */
function appcave_enqueue_block_styles() {
	$blocks = array( 'breadcrumbs', 'button', 'columns', 'details', 'gallery', 'group', 'image', 'list', 'paragraph', 'quote', 'table', 'tabs' );
	foreach ( $blocks as $block ) {
		wp_enqueue_block_style(
			'core/' . $block,
			array(
				'handle' => 'appcave-block-' . $block,
				'src'    => get_theme_file_uri( appcave_asset( 'assets/css/blocks/' . $block . '.css' ) ),
				'path'   => get_theme_file_path( appcave_asset( 'assets/css/blocks/' . $block . '.css' ) ),
				'ver'    => appcave_version(),
			)
		);
	}
}
add_action( 'init', 'appcave_enqueue_block_styles' );

/**
 * Load the extra-section and download-page styles only on pages that use them.
 *
 * The landing-page sections live in group.css. The extra sections A to K
 * (group-extra.css) and the download page (download.css) are separate files,
 * enqueued here when a block carries one of their class names. (AppCave Kit's
 * blocks bring their own styles; inside the download card the card's own class
 * loads download.css.) Block themes
 * render the page before wp_head, so the styles still print in <head>.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_enqueue_section_styles( $block_content, $block ) {
	static $done = array();

	$markers = array(
		'appcave-group-extra' => array( 'appcave-bighero', 'appcave-strip', 'appcave-info', 'appcave-stat', 'appcave-logo', 'appcave-video', 'appcave-review', 'appcave-rating', 'appcave-news', 'appcave-sample-note', 'appcave-section--banner', 'appcave-section--bighero', 'appcave-chips--facts', 'appcave-alert__', 'appcave-release__', 'is-style-timeline' ),
		'appcave-download'    => array( 'appcave-dl-', 'appcave-checksum', 'appcave-note', 'appcave-panel', 'appcave-version-pick', 'appcave-checks--inline', 'is-style-panel', 'is-style-step-list' ),
		'appcave-hub'         => array( 'appcave-hub-' ),
	);
	// The Hub notice and disclosure are styled in frame.css; they alone do not need hub.css.
	$skip = array( 'appcave-hub-notice', 'appcave-hub-disclosure' );

	if ( count( $done ) === count( $markers ) ) {
		return $block_content;
	}

	$classes = isset( $block['attrs']['className'] ) ? preg_split( '/\s+/', (string) $block['attrs']['className'] ) : array();
	if ( ! $classes ) {
		return $block_content;
	}

	foreach ( $markers as $handle => $prefixes ) {
		if ( ! empty( $done[ $handle ] ) ) {
			continue;
		}
		foreach ( $classes as $class_name ) {
			if ( in_array( $class_name, $skip, true ) ) {
				continue;
			}
			foreach ( $prefixes as $prefix ) {
				if ( 0 === strpos( $class_name, $prefix ) ) {
					wp_enqueue_style( $handle );
					$done[ $handle ] = true;
					continue 3;
				}
			}
		}
	}
	return $block_content;
}
add_filter( 'render_block', 'appcave_enqueue_section_styles', 10, 2 );

/**
 * Pattern categories.
 */
function appcave_register_pattern_categories() {
	register_block_pattern_category(
		'appcave',
		array(
			'label'       => __( 'App Landing', 'appcave' ),
			'description' => __( 'Sections for an app landing page.', 'appcave' ),
		)
	);
	register_block_pattern_category(
		'appcave-pages',
		array(
			'label'       => __( 'App Landing: full pages', 'appcave' ),
			'description' => __( 'Complete landing and download pages.', 'appcave' ),
		)
	);
	register_block_pattern_category(
		'appcave-hub',
		array(
			'label'       => __( 'Hub', 'appcave' ),
			'description' => __( 'Sections for a game news, release tracker and deals site.', 'appcave' ),
		)
	);
}
add_action( 'init', 'appcave_register_pattern_categories' );

/**
 * Turn a Button block with the "Light/dark toggle" style into an icon button.
 *
 * The button text typed in the editor is not shown; the accessible name is set
 * by the script and changes with the current mode, as in the design.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_render_theme_toggle( $block_content, $block ) {
	$class_name = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( ' ' . $class_name . ' ', ' is-style-theme-toggle ' ) ) {
		return $block_content;
	}

	$wrapper_class = 'wp-block-button is-style-theme-toggle';
	$tags          = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag() ) {
		$found = $tags->get_attribute( 'class' );
		if ( is_string( $found ) && '' !== $found ) {
			$wrapper_class = $found;
		}
	}

	wp_enqueue_script( 'appcave-theme-toggle' );

	$label = __( 'Switch to dark theme', 'appcave' );
	$sun   = '<svg class="appcave-toggle__sun" aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>';
	$moon  = '<svg class="appcave-toggle__moon" aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>';

	return sprintf(
		'<div class="%1$s"><button type="button" class="appcave-icon-btn appcave-toggle" data-appcave-toggle aria-label="%2$s" title="%2$s">%3$s%4$s</button></div>',
		esc_attr( $wrapper_class ),
		esc_attr( $label ),
		$sun,
		$moon
	);
}
add_filter( 'render_block_core/button', 'appcave_render_theme_toggle', 10, 2 );

/**
 * Skip link, first thing in <body>. Every template's <main> has id="main".
 */
function appcave_skip_link() {
	printf(
		'<a class="appcave-skip-link" href="#main">%s</a>' . "\n",
		esc_html__( 'Skip to content', 'appcave' )
	);
}
add_action( 'wp_body_open', 'appcave_skip_link', 1 );

/**
 * Label each Navigation block's <nav> landmark with the block's name.
 *
 * The name is set in the List View ("Rename"), so every menu gets its own
 * label ("Main", "Page sections", "Legal") without custom attributes.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_navigation_label( $block_content, $block ) {
	$name = isset( $block['attrs']['metadata']['name'] ) ? trim( (string) $block['attrs']['metadata']['name'] ) : '';
	if ( '' === $name ) {
		return $block_content;
	}

	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag( 'nav' ) ) {
		$tags->set_attribute( 'aria-label', $name );
		return $tags->get_updated_html();
	}
	return $block_content;
}
add_filter( 'render_block_core/navigation', 'appcave_navigation_label', 10, 2 );


/**
 * Has a parsed block got this class name?
 *
 * @param array  $block      Parsed block.
 * @param string $class_name Class to look for.
 * @return bool
 */
function appcave_block_has_class( $block, $class_name ) {
	$classes = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	return false !== strpos( ' ' . $classes . ' ', ' ' . $class_name . ' ' );
}

/**
 * Label each <section> Group with its first h1 or h2 (aria-labelledby), as in the design.
 *
 * The heading needs an HTML anchor (Advanced > HTML anchor); the patterns set one.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_section_label( $block_content, $block ) {
	if ( empty( $block['attrs']['tagName'] ) || 'section' !== $block['attrs']['tagName'] ) {
		return $block_content;
	}

	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $tags->next_tag( 'section' ) ) {
		return $block_content;
	}
	if ( null !== $tags->get_attribute( 'aria-labelledby' ) || null !== $tags->get_attribute( 'aria-label' ) ) {
		return $block_content;
	}
	$tags->set_bookmark( 'appcave-section' );

	$heading_id = '';
	while ( $tags->next_tag() ) {
		$tag = $tags->get_tag();
		if ( 'H1' === $tag || 'H2' === $tag ) {
			$id = $tags->get_attribute( 'id' );
			if ( is_string( $id ) && '' !== $id ) {
				$heading_id = $id;
			}
			break;
		}
	}

	if ( '' === $heading_id ) {
		return $block_content;
	}

	$tags->seek( 'appcave-section' );
	$tags->set_attribute( 'aria-labelledby', $heading_id );
	$tags->release_bookmark( 'appcave-section' );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', 'appcave_section_label', 10, 2 );

/**
 * Inline SVG markup of a theme icon (assets/icons/{name}.svg), or '' if missing.
 *
 * @param string $name Icon file name without extension.
 * @return string
 */
function appcave_icon_svg( $name ) {
	static $cache = array();
	if ( isset( $cache[ $name ] ) ) {
		return $cache[ $name ];
	}

	$cache[ $name ] = '';
	if ( ! preg_match( '/^[a-z0-9-]+$/', $name ) ) {
		return '';
	}
	$file = get_theme_file_path( 'assets/icons/' . $name . '.svg' );
	if ( ! is_readable( $file ) ) {
		return '';
	}

	$svg = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
	// Leave out embedded metadata (for example a C2PA provenance record) so it is not copied into every page.
	$svg = (string) preg_replace( array( '#<metadata>.*?</metadata>#s', '/ xmlns:c2pa="[^"]*"/' ), '', $svg );
	$svg = preg_replace( '/^<svg\b/', '<svg aria-hidden="true" focusable="false"', trim( $svg ) );

	$cache[ $name ] = (string) $svg;
	return $cache[ $name ];
}

/**
 * Feature icons and app icons: swap a theme icon <img> for inline SVG so it
 * takes the accent (or on-accent) colour.
 *
 * Only images from this theme's assets/icons/ folder are swapped; any other
 * image chosen in the editor is shown as it is, inside the same tile.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_inline_feature_icon( $block_content, $block ) {
	if ( ! appcave_block_has_class( $block, 'is-style-feature-icon' ) && ! appcave_block_has_class( $block, 'is-style-app-icon' ) ) {
		return $block_content;
	}

	$pattern = '#/' . preg_quote( get_template(), '#' ) . '/assets/icons/([a-z0-9-]+)\.svg(?:\?[^"\']*)?$#';

	return (string) preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $matches ) use ( $pattern ) {
			$tags = new WP_HTML_Tag_Processor( $matches[0] );
			if ( ! $tags->next_tag( 'img' ) ) {
				return $matches[0];
			}
			$src = (string) $tags->get_attribute( 'src' );
			if ( ! preg_match( $pattern, $src, $icon ) ) {
				return $matches[0];
			}
			$svg = appcave_icon_svg( $icon[1] );
			return '' !== $svg ? $svg : $matches[0];
		},
		$block_content,
		1
	);
}
add_filter( 'render_block_core/image', 'appcave_inline_feature_icon', 10, 2 );

/**
 * Width and height of a theme SVG (assets/images or assets/icons), from its own
 * width and height attributes.
 *
 * @param string $file Theme-relative path.
 * @return int[]|null Array of width and height, or null.
 */
function appcave_svg_size( $file ) {
	static $cache = array();
	if ( array_key_exists( $file, $cache ) ) {
		return $cache[ $file ];
	}
	$cache[ $file ] = null;
	$path           = get_theme_file_path( $file );
	if ( ! is_readable( $path ) ) {
		return null;
	}
	$head = (string) file_get_contents( $path, false, null, 0, 512 ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
	if ( preg_match( '/<svg\b[^>]*\bwidth="(\d+)"[^>]*\bheight="(\d+)"/', $head, $m ) ) {
		$cache[ $file ] = array( (int) $m[1], (int) $m[2] );
	}
	return $cache[ $file ];
}

/**
 * Theme images in patterns: add width and height so the browser reserves their
 * space (no layout shift) and WordPress can choose lazy loading and fetch
 * priority for them, as it does for Media Library images.
 *
 * The attributes are added when the page is rendered, not saved in the
 * patterns, so the blocks stay valid in the editor. Images that already have
 * a width, or that are not theme files, are left alone.
 *
 * @param string $block_content Rendered block.
 * @return string
 */
function appcave_theme_image_size( $block_content ) {
	if ( false === strpos( $block_content, '/assets/' ) ) {
		return $block_content;
	}
	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $tags->next_tag( 'img' ) || null !== $tags->get_attribute( 'width' ) ) {
		return $block_content;
	}
	$src     = (string) $tags->get_attribute( 'src' );
	$pattern = '#/' . preg_quote( get_template(), '#' ) . '/(assets/(?:images|icons)/[a-z0-9-]+\.svg)(?:\?[^"\']*)?$#';
	if ( ! preg_match( $pattern, $src, $match ) ) {
		return $block_content;
	}
	$size = appcave_svg_size( $match[1] );
	if ( ! $size ) {
		return $block_content;
	}
	$tags->set_attribute( 'width', (string) $size[0] );
	$tags->set_attribute( 'height', (string) $size[1] );
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'appcave_theme_image_size', 9 );

/**
 * Carousel (Gallery block, "Carousel" style): label it as a carousel region,
 * make the scroll box keyboard-focusable, and load the script.
 *
 * Without JavaScript the gallery stays a horizontally scrolling, snapping row.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_render_carousel( $block_content, $block ) {
	if ( ! appcave_block_has_class( $block, 'is-style-carousel' ) ) {
		return $block_content;
	}

	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag( 'figure' ) ) {
		$tags->set_attribute( 'tabindex', '0' );
		$tags->add_class( 'appcave-carousel__track' );
		$block_content = $tags->get_updated_html();
	}

	wp_enqueue_script( 'appcave-carousel' );

	return sprintf(
		'<div class="appcave-carousel" role="region" aria-roledescription="%1$s" aria-label="%2$s">%3$s</div>',
		esc_attr__( 'carousel', 'appcave' ),
		esc_attr__( 'App screenshots', 'appcave' ),
		$block_content
	);
}
add_filter( 'render_block_core/gallery', 'appcave_render_carousel', 10, 2 );

/**
 * Copy buttons (Button block with the extra class "appcave-copy"): load the script.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_render_copy_button( $block_content, $block ) {
	if ( appcave_block_has_class( $block, 'appcave-copy' ) ) {
		wp_enqueue_script( 'appcave-copy' );
	}
	return $block_content;
}
add_filter( 'render_block_core/button', 'appcave_render_copy_button', 10, 2 );

/**
 * Hub games grid with filters (pattern appcave/hub-games): load the filter script.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_render_hub_filter( $block_content, $block ) {
	if ( appcave_block_has_class( $block, 'appcave-hub-games--full' ) ) {
		wp_enqueue_script( 'appcave-hub-filter' );
	}
	return $block_content;
}
add_filter( 'render_block_core/group', 'appcave_render_hub_filter', 10, 2 );

/**
 * Hub hero scene: swap the theme's drawn scene (assets/images/hub-scene.svg)
 * for inline SVG, so it takes the palette colours in light and dark mode.
 *
 * Only that file is swapped; a screenshot chosen in the editor is shown as it is.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_inline_hub_scene( $block_content, $block ) {
	if ( ! appcave_block_has_class( $block, 'appcave-hub-scene' ) ) {
		return $block_content;
	}
	$pattern = '#/' . preg_quote( get_template(), '#' ) . '/assets/images/hub-scene\.svg(?:\?[^"\']*)?$#';
	$tags    = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $tags->next_tag( 'img' ) || ! preg_match( $pattern, (string) $tags->get_attribute( 'src' ) ) ) {
		return $block_content;
	}

	static $svg = null;
	if ( null === $svg ) {
		$file = get_theme_file_path( 'assets/images/hub-scene.svg' );
		$svg  = is_readable( $file ) ? trim( (string) file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
		$svg  = (string) preg_replace( '/^<svg\b/', '<svg aria-hidden="true" focusable="false"', $svg );
	}
	if ( '' === $svg ) {
		return $block_content;
	}
	return (string) preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function () use ( $svg ) {
			return $svg;
		},
		$block_content,
		1
	);
}
add_filter( 'render_block_core/image', 'appcave_inline_hub_scene', 10, 2 );

/**
 * Hub guide "On this page" box (pattern appcave/guide-hub): a Group cannot be
 * saved as <nav>, so the box is rendered as one, labelled, as in the design.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_render_hub_toc( $block_content, $block ) {
	if ( ! appcave_block_has_class( $block, 'appcave-hub-toc' ) ) {
		return $block_content;
	}
	$html = trim( $block_content );
	if ( 0 !== strpos( $html, '<div' ) || '</div>' !== substr( $html, -6 ) ) {
		return $block_content;
	}
	$html = '<nav' . substr( $html, 4, -6 ) . '</nav>';
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'nav' ) && null === $tags->get_attribute( 'aria-label' ) ) {
		$tags->set_attribute( 'aria-label', __( 'On this page', 'appcave' ) );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', 'appcave_render_hub_toc', 10, 2 );

/**
 * Hub guide byline (pattern appcave/hub-guide-head): "Updated [date]" shows the
 * last-modified date, which core leaves empty while the post was never edited
 * after publishing. Then the published date is shown, without the label.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string
 */
function appcave_render_hub_byline_date( $block_content, $block ) {
	if ( ! appcave_block_has_class( $block, 'appcave-hub-byline__updated' ) || false !== strpos( $block_content, '<time' ) ) {
		return $block_content;
	}
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return '';
	}
	return sprintf(
		'<div class="wp-block-post-date appcave-hub-byline__updated"><time datetime="%1$s">%2$s</time></div>',
		esc_attr( (string) get_the_date( 'c', $post_id ) ),
		esc_html( (string) get_the_date( '', $post_id ) )
	);
}
add_filter( 'render_block_core/group', 'appcave_render_hub_byline_date', 10, 2 );

/**
 * Hub related guides (pattern appcave/hub-related): posts from the current
 * post's categories, without the current post. The Query block carries the
 * flag "appcaveRelated" in its query attribute.
 *
 * @param array    $query Query vars.
 * @param WP_Block $block Post Template block.
 * @return array
 */
function appcave_related_guides_query( $query, $block ) {
	if ( empty( $block->context['query']['appcaveRelated'] ) || ! is_singular( 'post' ) ) {
		return $query;
	}
	$post_id                      = get_queried_object_id();
	$query['post__not_in']        = array_merge( isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array(), array( $post_id ) );
	$query['ignore_sticky_posts'] = true;
	$categories                   = wp_get_post_categories( $post_id );
	if ( ! empty( $categories ) ) {
		$query['category__in'] = $categories;
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'appcave_related_guides_query', 10, 2 );

/**
 * Core Tabs: give WordPress the tabs' derived state on the server, so the page
 * is right before (and without) JavaScript.
 *
 * In WordPress 7.1 the Tabs view script works out which tab is active only in
 * the browser, so the server renders every panel with the hidden attribute and
 * no aria-selected on the tabs. These closures mirror state.isActiveTab and
 * state.tabIndexAttribute from the core view script, and the Interactivity API
 * evaluates them while rendering. The active tab (activeTabIndex, default the
 * first) is then selected and its panel shown. Closures are not sent to the
 * browser, where core's own getters take over.
 *
 * Without JavaScript, tabs.css shows every panel one after another and hides
 * the tab buttons, which cannot work.
 */
function appcave_tabs_server_state() {
	if ( ! function_exists( 'wp_interactivity_state' ) || ! function_exists( 'wp_interactivity_get_element' ) ) {
		return;
	}

	$is_active = static function () {
		$context = wp_interactivity_get_context();
		$element = wp_interactivity_get_element();
		$active  = isset( $context['activeTabIndex'] ) ? (int) $context['activeTabIndex'] : 0;
		$id      = isset( $element['attributes']['id'] ) ? (string) $element['attributes']['id'] : '';

		if ( ! preg_match( '/-tab-(\d+)$/', $id, $match ) ) {
			return false;
		}
		return (int) $match[1] === $active;
	};

	wp_interactivity_state(
		'core/tabs',
		array(
			'isActiveTab'       => $is_active,
			'tabIndexAttribute' => static function () use ( $is_active ) {
				return $is_active() ? 0 : -1;
			},
		)
	);
}
// Block themes render the template before wp_head, so register this early.
add_action( 'wp', 'appcave_tabs_server_state' );

/**
 * Recommend the AppCave Kit plugin: one dismissible notice on the Dashboard
 * and Themes screens, for people who can install plugins. The theme works
 * fully without it.
 */
function appcave_plugin_notice() {
	if ( function_exists( 'appcave_kit_is_ready' ) || ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes' ), true ) ) {
		return;
	}
	if ( get_user_meta( get_current_user_id(), 'appcave_kit_notice_dismissed', true ) ) {
		return;
	}

	$install = admin_url( 'plugin-install.php?s=' . rawurlencode( 'AppCave Kit' ) . '&tab=search&type=term' );
	$dismiss = wp_nonce_url( add_query_arg( 'appcave-dismiss-kit-notice', '1' ), 'appcave-dismiss-kit-notice' );
	printf(
		'<div class="notice notice-info"><p>%1$s</p><p><a class="button button-primary" href="%2$s">%3$s</a> <a class="button-link" href="%4$s">%5$s</a></p></div>',
		esc_html__( 'AppCave works on its own. The free AppCave Kit plugin adds a version picker, version history, a checksum checker and search engine data, all filled in from one settings screen.', 'appcave' ),
		esc_url( $install ),
		esc_html__( 'Get AppCave Kit', 'appcave' ),
		esc_url( $dismiss ),
		esc_html__( 'Dismiss this notice', 'appcave' )
	);
}
add_action( 'admin_notices', 'appcave_plugin_notice' );

/**
 * Remember that the current user dismissed the plugin notice.
 */
function appcave_plugin_notice_dismiss() {
	if ( ! isset( $_GET['appcave-dismiss-kit-notice'] ) ) {
		return;
	}
	check_admin_referer( 'appcave-dismiss-kit-notice' );
	update_user_meta( get_current_user_id(), 'appcave_kit_notice_dismissed', 1 );
	wp_safe_redirect( remove_query_arg( array( 'appcave-dismiss-kit-notice', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'appcave_plugin_notice_dismiss' );
