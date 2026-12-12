<?php
/**
 * Filter hook at body class.
 *
 * @package Sketchpad
 * @since   3.0.0
 * @see     https://developer.wordpress.org/reference/hooks/body_class/
 */

namespace Sketchpad\BodyClass;

/**
 * Added a class that uses the taxonomy name as its name.
 *
 * @param  string[] $classes  An array of body class names.
 * @return array  Filtering results.
 *
 * @since  3.0.0
 */
function body_class( array $classes ): array {
	return array_merge( $classes, get_the_taxonomy_slug_list() );
}

/**
 * Return the taxonomy list (for class attribute).
 *
 * @param  string $category_prefix A prefix to identify that the source is a category.
 * @param  string $tag_prefix      A prefix to identify that the source is a tags.
 * @return array  Taxonomy list for class attribute.
 *
 * @since  3.0.0
 */
function get_the_taxonomy_slug_list(
	string $category_prefix = 'category-',
	string $tag_prefix = 'tag-'
): array {
	$taxonomy_list = array();
	$categories    = get_the_category();
	$tags          = get_the_tags();

	if ( $categories ) {
		foreach ( $categories as $category ) {
			$taxonomy_list[] = "{$category_prefix}{$category->slug}";
		}
	}

	if ( $tags ) {
		foreach ( $tags as $tag ) {
			$taxonomy_list[] = "{$tag_prefix}{$tag->slug}";
		}
	}

	return $taxonomy_list;
}

add_filter( 'body_class', __NAMESPACE__ . '\\body_class' );
