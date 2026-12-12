<?php
/**
 * Component shared function.
 *
 * @package Sketchpad
 * @since   3.2.0
 */

namespace Sketchpad\EditorBackgroundColor;

const TRANSPARENT_KEYWORD = 'transparent';

/**
 * Sanitize a post editor background color, allowing transparency.
 *
 * @param  mixed $color Color value.
 * @return string|null
 *
 * @since  3.2.0
 */
function sanitize_editor_background_color( $color ): ?string {
	if ( ! is_string( $color ) ) {
		return null;
	}

	if ( TRANSPARENT_KEYWORD === strtolower( $color ) ) {
		return TRANSPARENT_KEYWORD;
	}

	return sanitize_hex_color( $color );
}
