<?php
/**
 * AppCave theme setup.
 *
 * Phase 1 (tokens): base styles, dark mode, colour-mode toggle and the
 * no-flash head script. Patterns, templates and parts come in later phases.
 *
 * @package AppCave
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
 * Theme supports and editor styles.
 */
function appcave_setup() {
	load_theme_textdomain( 'appcave', get_template_directory() . '/languages' );
	add_editor_style( 'assets/css/base.css' );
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

	$font = '/assets/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-wght-normal.woff2';
	if ( file_exists( get_template_directory() . $font ) ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . $font )
		);
	}
}
add_action( 'wp_head', 'appcave_head_early', 1 );

/**
 * Front-end styles and scripts.
 */
function appcave_enqueue_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'appcave-base', $uri . '/assets/css/base.css', array(), appcave_version() );
	wp_enqueue_style( 'appcave-dark', $uri . '/assets/css/dark.css', array( 'appcave-base' ), appcave_version() );

	wp_register_script(
		'appcave-theme-toggle',
		$uri . '/assets/js/theme-toggle.js',
		array(),
		appcave_version(),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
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
}
add_action( 'init', 'appcave_register_block_styles' );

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
