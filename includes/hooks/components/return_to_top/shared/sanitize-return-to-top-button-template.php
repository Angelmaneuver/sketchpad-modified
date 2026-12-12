<?php
/**
 * Shared return to top button template sanitizer.
 *
 * @package Sketchpad
 * @since   3.2.0
 */

namespace Sketchpad\ReturnToTop;

/**
 * Sanitize markup used for the return to top button mark.
 *
 * @param mixed $value Button mark value.
 * @return string|null Sanitized markup, or null for an invalid value.
 *
 * @since 3.2.0
 */
function sanitize_return_to_top_button_template( $value ): ?string {
	if ( ! is_string( $value ) ) {
		return null;
	}

	$value = trim( $value );

	if ( '' === $value ) {
		return null;
	}

	return wp_kses( $value, get_return_to_top_button_template_allowed_html() );
}

/**
 * Return the allowed tags and attributes for a return to top button mark.
 *
 * @return array
 *
 * @since 3.2.0
 */
function get_return_to_top_button_template_allowed_html(): array {
	return array(
		'span'   => array(
			'class'       => true,
			'id'          => true,
			'aria-hidden' => true,
			'aria-label'  => true,
		),
		'i'      => array(
			'class'       => true,
			'id'          => true,
			'aria-hidden' => true,
			'aria-label'  => true,
		),
		'svg'    => array(
			'class'        => true,
			'id'           => true,
			'viewbox'      => true,
			'width'        => true,
			'height'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
			'aria-hidden'  => true,
			'aria-label'   => true,
			'focusable'    => true,
			'role'         => true,
			'xmlns'        => true,
		),
		'path'   => array(
			'd'               => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		),
		'circle' => array(
			'cx'     => true,
			'cy'     => true,
			'r'      => true,
			'fill'   => true,
			'stroke' => true,
		),
		'rect'   => array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
			'ry'     => true,
			'fill'   => true,
			'stroke' => true,
		),
	);
}
