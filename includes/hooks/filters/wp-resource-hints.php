<?php
/**
 * Filter hook at wp resource hints.
 *
 * @package Sketchpad
 * @since   3.1.0
 * @see     https://developer.wordpress.org/reference/hooks/wp_resource_hints/
 */

namespace Sketchpad\WpRerouceHints;

/**
 * Set the resource hints.
 *
 * @param  array  $urls          URLs to print for resource hints.
 * @param  string $relation_type The relation type the URLs are printed for, e.g. 'preconnect' or 'prerender'.
 * @return array                 After conversion the URLs.
 *
 * @since  3.1.0
 */
function resource_hints( $urls, $relation_type ): array {
	if ( ! is_admin() ) {
		if ( 'dns-prefetch' === $relation_type ) {
			$urls[] = '//fonts.gstatic.com';
		}

		asort( $urls, SORT_STRING );
	}

	return $urls;
}

add_filter( 'wp_resource_hints', __NAMESPACE__ . '\\resource_hints', 10, 2 );
