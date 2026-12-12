<?php
/**
 * Filter hook at embed head.
 *
 * @package Sketchpad
 * @since   3.1.0
 * @see     https://developer.wordpress.org/reference/hooks/embed_head/
 */

namespace Sketchpad\EmbedHead;

/**
 * Enqueue the embed card style.
 *
 * @return void
 *
 * @since  3.1.0
 */
function embed_style() {
	wp_enqueue_style(
		'sketchpad-embed-style',
		get_template_directory_uri() . '/assets/stylesheets/css/embed/embed-template.min.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/stylesheets/css/embed/embed-template.min.css' ),
		'all'
	);
}

add_filter( 'embed_head', __NAMESPACE__ . '\\embed_style' );
