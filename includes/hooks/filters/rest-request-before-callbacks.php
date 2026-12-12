<?php
/**
 * Filter hook at rest request before callbacks.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/render_block_this-name/
 */

namespace Sketchpad\RestRequestBeforeCallbacks;

const GLOBALS_KEY_TEMPLATE_EXPORT_KEY = 'sketchpad_template_export_request';

/**
 * Mark template export requests so their template parts can be adjusted.
 *
 * @param  mixed            $response The current response, if any.
 * @param  array            $handler  The matched REST handler.
 * @param  \WP_REST_Request $request  The current request.
 * @return mixed                      The unchanged response.
 *
 * @since   3.2.0
 */
function mark_template_export_request( $response, array $handler, \WP_REST_Request $request ) {
	if ( '/wp-block-editor/v1/export' === $request->get_route() ) {
		$GLOBALS[ GLOBALS_KEY_TEMPLATE_EXPORT_KEY ] = true;
	}

	return $response;
}

add_filter( 'rest_request_before_callbacks', __NAMESPACE__ . '\\mark_template_export_request', 10, 3 );
