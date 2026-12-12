<?php
/**
 * Shared hamburger menu settings updater.
 *
 * @package Sketchpad
 * @since   3.2.0
 */

namespace Sketchpad\HamburgerMenu;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/shared/sanitize-hamburger-menu-button-template.php';

use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_OPEN_MARK;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_CLOSE_MARK;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_BACKGROUND_COLOR;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_BORDER_COLOR;

/**
 * Save hamburger menu button settings from the site editor.
 *
 * @param \WP_REST_Request $request Request data.
 * @return array|\WP_Error
 *
 * @since 3.2.0
 */
function update_hamburger_menu_setting( \WP_REST_Request $request ) {
	$settings = array(
		HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY           => rest_sanitize_boolean( $request->get_param( 'enabled' ) ),
		HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY        => sanitize_hamburger_menu_button_template( $request->get_param( 'openMark' ) ),
		HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY       => sanitize_hamburger_menu_button_template( $request->get_param( 'closeMark' ) ),
		HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY => sanitize_hex_color( $request->get_param( 'backgroundColor' ) ),
		HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY => sanitize_hex_color( $request->get_param( 'hoverBackgroundColor' ) ),
		HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY     => sanitize_hex_color( $request->get_param( 'borderColor' ) ),
	);

	if ( in_array( null, $settings, true ) ) {
		return new \WP_Error(
			'sketchpad_invalid_hamburger_menu_settings',
			__( 'Please enter valid hamburger menu button settings.', 'sketchpad-modified' ),
			array( 'status' => 400 )
		);
	}

	foreach ( $settings as $key => $value ) {
		set_theme_mod( $key, $value );
	}

	$saved_settings = array(
		HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY           => rest_sanitize_boolean( get_theme_mod( HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY, false ) ),
		HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY        => get_theme_mod( HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_OPEN_MARK ),
		HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY       => get_theme_mod( HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_CLOSE_MARK ),
		HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY => get_theme_mod( HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_BACKGROUND_COLOR ),
		HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY => get_theme_mod( HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR ),
		HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY     => get_theme_mod( HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_BORDER_COLOR ),
	);

	if ( $saved_settings !== $settings ) {
		return new \WP_Error(
			'sketchpad_hamburger_menu_save_failed',
			__( 'Could not save hamburger menu button settings.', 'sketchpad-modified' ),
			array( 'status' => 500 )
		);
	}

	return array(
		'enabled'              => $settings[ HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY ],
		'openMark'             => $settings[ HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY ],
		'closeMark'            => $settings[ HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY ],
		'backgroundColor'      => $settings[ HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY ],
		'hoverBackgroundColor' => $settings[ HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY ],
		'borderColor'          => $settings[ HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY ],
	);
}
