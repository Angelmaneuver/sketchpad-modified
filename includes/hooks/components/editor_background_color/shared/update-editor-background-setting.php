<?php
/**
 * Component shared function.
 *
 * @package Sketchpad
 * @since   3.2.0
 */

namespace Sketchpad\EditorBackgroundColor;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/editor_background_color/shared/sanitize-editor-background-color.php';

use const Sketchpad\Constants\EDITOR_BACKGROUND_COLOR_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\EDITOR_BACKGROUND_COLOR_OPTION_KEY;

use function Sketchpad\EditorBackgroundColor\sanitize_editor_background_color;

/**
 * Save the post editor background color settings.
 *
 * @param  \WP_REST_Request $request Request data.
 * @return array|\WP_Error
 *
 * @since  3.2.0
 */
function update_editor_background_setting( \WP_REST_Request $request ) {
	$enabled = rest_sanitize_boolean( $request->get_param( 'enabled' ) );
	$color   = sanitize_editor_background_color( $request->get_param( 'color' ) );

	if ( null === $color ) {
		return new \WP_Error(
			'sketchpad_invalid_post_editor_background_color',
			__( 'Please select a valid background color.', 'sketchpad-modified' ),
			array( 'status' => 400 )
		);
	}

	update_option( EDITOR_BACKGROUND_COLOR_ENABLE_OPTION_KEY, $enabled );
	update_option( EDITOR_BACKGROUND_COLOR_OPTION_KEY, $color );

	$saved_enabled = rest_sanitize_boolean( get_option( EDITOR_BACKGROUND_COLOR_ENABLE_OPTION_KEY, false ) );
	$saved_color   = sanitize_editor_background_color( get_option( EDITOR_BACKGROUND_COLOR_OPTION_KEY, '' ) );

	if (
		$saved_enabled !== $enabled ||
		$saved_color !== $color
	) {
		return new \WP_Error(
			'sketchpad_post_editor_background_save_failed',
			__( 'Could not save post editor background settings.', 'sketchpad-modified' ),
			array( 'status' => 500 )
		);
	}

	return array(
		'enabled' => $enabled,
		'color'   => $color,
	);
}
