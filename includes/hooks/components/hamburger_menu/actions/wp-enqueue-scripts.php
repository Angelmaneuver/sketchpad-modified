<?php
/**
 * Action hook for hamburger menu assets.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/wp_enqueue_scripts/
 */

namespace Sketchpad\HamburgerMenu\WpEnqueueScripts;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/shared/sanitize-hamburger-menu-button-template.php';

use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_BACKGROUND_COLOR;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_BORDER_COLOR;

/**
 * Enqueue the hamburger menu assets.
 *
 * @return void
 *
 * @since 3.2.0
 */
function wp_enqueue_scripts(): void {
	if ( ! get_theme_mod( HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY, false ) ) {
		return;
	}

	wp_register_style(
		'sketchpad-hamburger-menu-style',
		get_template_directory_uri() . '/assets/stylesheets/css/theme/hamburger_menu.min.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/stylesheets/css/theme/hamburger_menu.min.css' ),
		'screen'
	);

	$background_color       = get_theme_mod( HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_BACKGROUND_COLOR );
	$hover_background_color = get_theme_mod( HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR );
	$border_color           = get_theme_mod( HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_BORDER_COLOR );

	wp_add_inline_style(
		'sketchpad-hamburger-menu-style',
		".hamburger{background-color:{$background_color};border-color:{$border_color};} .hamburger:hover{background-color:{$hover_background_color};} .hamburger.is-open .open{display:none;} .hamburger.is-open .close{display:inline-flex;}"
	);

	wp_enqueue_style( 'sketchpad-hamburger-menu-style' );
	wp_enqueue_script(
		'sketchpad-hamburger-menu-script',
		get_template_directory_uri() . '/assets/js/sketchpad-hamburger-menu.js',
		array(),
		(string) filemtime( get_template_directory() . '/assets/js/sketchpad-hamburger-menu.js' ),
		true
	);
}

add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\wp_enqueue_scripts' );
