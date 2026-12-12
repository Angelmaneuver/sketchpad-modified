<?php
/**
 * Action hook at wp enqueue scripts.
 *
 * @package Sketchpad
 * @since   3.1.0
 * @see     https://developer.wordpress.org/reference/hooks/wp_enqueue_scripts/
 */

namespace Sketchpad\WpEnqueueScripts;

/**
 * Enqueue the scripts and styles.
 *
 * @return void
 *
 * @since  3.1.0
 */
function enqueue_scripts() {
	wp_enqueue_style( 'dashicons' );

	wp_enqueue_style(
		'google-open-sans',
		'https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;1,300;1,400&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);

	wp_enqueue_style(
		'google-montserrat',
		'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;1,300;1,400&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	);

	wp_enqueue_style(
		'sketchpad-style',
		get_template_directory_uri() . '/style.css',
		array(),
		(string) filemtime( get_template_directory() . '/style.css' ),
		'all'
	);

	wp_enqueue_script(
		'sketchpad-script',
		get_template_directory_uri() . '/assets/js/sketchpad-ready.js',
		array( 'jquery' ),
		(string) filemtime( get_template_directory() . '/assets/js/sketchpad-ready.js' ),
		true
	);
}

add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_scripts' );
