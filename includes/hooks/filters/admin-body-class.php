<?php
/**
 * Filter hook at admin body class.
 *
 * @package Sketchpad
 * @since   3.0.0
 * @see     https://developer.wordpress.org/reference/hooks/admin_body_class/
 */

namespace Sketchpad\BodyClass;

require_once get_template_directory() . '/includes/hooks/filters/body-class.php';

const CLASS_PREFIX = 'post-type-';

/**
 * Added a class that uses the taxonomy name as its name (for editor).
 *
 * @param  string $classes Space-separated list of CSS classes.
 * @return string Filtering results.
 *
 * @since  3.0.0
 */
function admin_body_class( string $classes ): string {
	global $post_type;

	if ( 'post' === $post_type || 'page' === $post_type ) {
		$temporary     = get_the_taxonomy_slug_list();
		$taxonomy_list = array();

		foreach ( $temporary as $taxonomy ) {
			$taxonomy_list[] = CLASS_PREFIX . $taxonomy;
		}

		$classes .= implode( ' ', $taxonomy_list );
	}

	return $classes;
}

add_filter( 'admin_body_class', __NAMESPACE__ . '\\admin_body_class' );
