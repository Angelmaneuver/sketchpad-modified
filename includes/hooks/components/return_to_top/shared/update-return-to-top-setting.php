<?php
/**
 * Shared return to top settings updater.
 *
 * @package Sketchpad
 * @since   3.2.0
 */

namespace Sketchpad\ReturnToTop;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/return_to_top/shared/sanitize-return-to-top-button-template.php';

use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_MARK;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_BACKGROUND_COLOR;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_BORDER_COLOR;

/**
 * Save the return to top button settings from the site editor.
 *
 * @param \WP_REST_Request $request Request data.
 * @return array|\WP_Error
 */
function sketchpad_update_return2top_button_setting( \WP_REST_Request $request ) {
	$settings = array(
		RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY           => rest_sanitize_boolean( $request->get_param( 'enabled' ) ),
		RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY             => sanitize_return_to_top_button_template( $request->get_param( 'mark' ) ),
		RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY => sanitize_hex_color( $request->get_param( 'backgroundColor' ) ),
		RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY => sanitize_hex_color( $request->get_param( 'hoverBackgroundColor' ) ),
		RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY     => sanitize_hex_color( $request->get_param( 'borderColor' ) ),
	);

	if ( in_array( null, $settings, true ) ) {
		return new \WP_Error(
			'sketchpad_invalid_return2top_button_settings',
			__( 'Please enter valid return to top button settings.', 'sketchpad-modified' ),
			array( 'status' => 400 )
		);
	}

	foreach ( $settings as $key => $value ) {
		set_theme_mod( $key, $value );
	}

	$saved_settings = array(
		RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY           => rest_sanitize_boolean( get_theme_mod( RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY, false ) ),
		RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY             => get_theme_mod( RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_MARK ),
		RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY => get_theme_mod( RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_BACKGROUND_COLOR ),
		RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY => get_theme_mod( RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR ),
		RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY     => get_theme_mod( RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_BORDER_COLOR ),
	);

	if ( $saved_settings !== $settings ) {
		return new \WP_Error(
			'sketchpad_return2top_button_save_failed',
			__( 'Could not save return to top button settings.', 'sketchpad-modified' ),
			array( 'status' => 500 )
		);
	}

	return array(
		'enabled'              => $settings[ RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY ],
		'mark'                 => $settings[ RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY ],
		'backgroundColor'      => $settings[ RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY ],
		'hoverBackgroundColor' => $settings[ RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY ],
		'borderColor'          => $settings[ RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY ],
	);
}
