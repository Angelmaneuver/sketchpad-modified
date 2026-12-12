<?php
/**
 * Action hook for hamburger menu output.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/wp_footer/
 */

namespace Sketchpad\HamburgerMenu\WpFooter;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/shared/sanitize-hamburger-menu-button-template.php';

use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_OPEN_MARK;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_CLOSE_MARK;

use function Sketchpad\HamburgerMenu\get_hamburger_menu_button_template_allowed_html;

/**
 * Output the modern hamburger menu button.
 *
 * @return void
 *
 * @since 3.2.0
 */
function wp_footer(): void {
	if ( ! get_theme_mod( HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY, false ) ) {
		return;
	}

	$open_mark   = get_theme_mod( HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_OPEN_MARK );
	$close_mark  = get_theme_mod( HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_CLOSE_MARK );
	$open_label  = __( 'Open sidebar', 'sketchpad-modified' );
	$close_label = __( 'Close sidebar', 'sketchpad-modified' );

	echo(
		'<button type="button" class="hamburger" aria-expanded="false"' .
		' aria-label="' . esc_attr( $open_label ) . '"' .
		' data-open-label="' . esc_attr( $open_label ) . '"' .
		' data-close-label="' . esc_attr( $close_label ) . '">' .
		'<span class="open" aria-hidden="false">' . wp_kses( $open_mark ?? '', get_hamburger_menu_button_template_allowed_html() ) . '</span>' .
		'<span class="close" aria-hidden="true" hidden>' . wp_kses( $close_mark ?? '', get_hamburger_menu_button_template_allowed_html() ) . '</span>' .
		'</button>'
	);
}

add_action( 'wp_footer', __NAMESPACE__ . '\\wp_footer' );
