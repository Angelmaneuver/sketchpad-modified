<?php
/**
 * Action hook at admin enqueue scripts.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/admin_enqueue_scripts/
 */

namespace Sketchpad\AdminEnqueueScripts;

/**
 * Enqueue the admin scripts.
 *
 * @return void
 *
 * @since  3.0.0
 */
function admin_enqueue_scripts() {
	wp_register_style(
		'sketchpad-admin-style',
		get_template_directory_uri() . '/assets/stylesheets/css/admin/style_admin.min.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/stylesheets/css/admin/style_admin.min.css' ),
		'all'
	);
	wp_enqueue_style( 'sketchpad-admin-style' );
}

add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\admin_enqueue_scripts' );
