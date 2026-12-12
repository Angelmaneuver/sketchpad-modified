<?php
/**
 * Action hook for return to top button assets.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/wp_enqueue_scripts/
 */

namespace Sketchpad\ReturnToTop\WpEnqueueScripts;

require_once get_template_directory() . '/includes/shared/constants.php';

use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_BACKGROUND_COLOR;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_BORDER_COLOR;

/**
 * Enqueue return to top button assets when the feature is enabled.
 *
 * @return void
 */
function wp_enqueue_scripts(): void {
	if ( ! get_theme_mod( RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY, false ) ) {
		return;
	}

	$style_path = get_template_directory() . '/assets/stylesheets/css/theme/return_to_top.min.css';

	wp_register_style(
		'sketchpad-return-to-top-style',
		get_template_directory_uri() . '/assets/stylesheets/css/theme/return_to_top.min.css',
		array(),
		(string) filemtime( $style_path ),
		'screen'
	);

	$background_color       = sanitize_hex_color(
		get_theme_mod( RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_BACKGROUND_COLOR )
	) ?? RETURN_TO_TOP_BUTTON_DEFAULT_BACKGROUND_COLOR;
	$hover_background_color = sanitize_hex_color(
		get_theme_mod( RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR )
	) ?? RETURN_TO_TOP_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR;
	$border_color           = sanitize_hex_color(
		get_theme_mod( RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_BORDER_COLOR )
	) ?? RETURN_TO_TOP_BUTTON_DEFAULT_BORDER_COLOR;

	wp_add_inline_style(
		'sketchpad-return-to-top-style',
		".return_to_top{background-color:{$background_color};border-color:{$border_color};} .return_to_top:hover{background-color:{$hover_background_color};}"
	);

	wp_enqueue_style( 'sketchpad-return-to-top-style' );
	wp_enqueue_script(
		'sketchpad-return-to-top-script',
		get_template_directory_uri() . '/assets/js/sketchpad-return_to_top.js',
		array(),
		(string) filemtime( get_template_directory() . '/assets/js/sketchpad-return_to_top.js' ),
		true
	);
}

add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\wp_enqueue_scripts' );
