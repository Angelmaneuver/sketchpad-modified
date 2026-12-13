<?php
/**
 * Action hook at wp enqueue scripts.
 *
 * @package Sketchpad
 * @since   3.0.0
 * @see     https://developer.wordpress.org/reference/hooks/wp_enqueue_scripts/
 */

namespace Sketchpad\UserCustom\WpEnqueueScripts;

/**
 * Enqueue the scripts and styles.
 *
 * @return void
 *
 * @since  3.0.0
 */
function enqueue_scripts() {
	$base_url  = get_template_directory_uri() . '/user/css/';
	$base_path = get_template_directory() . '/user/css/';
	$settings  = require get_template_directory() . '/user/css/settings.php';

	foreach ( $settings as $setting ) {
		$handle     = isset( $setting['handle'] ) ? $setting['handle'] : '';
		$filename   = isset( $setting['filename'] ) ? $setting['filename'] : '';
		$media      = isset( $setting['media'] ) ? $setting['media'] : 'all';
		$target_url = isset( $setting['target_url'] ) ? $setting['target_url'] : 'all';

		if ( is_invalid_parameter( $base_path, $handle, $filename, $target_url ) ) {
			continue;
		}

		wp_enqueue_style(
			$handle,
			$base_url . $filename,
			array(),
			(string) filemtime( $base_path . $filename, ),
			$media
		);
	}
}

/**
 * Validation to user custom loading stylesheets settings.
 *
 * @param string $base_path  Used to check file name parameter.
 * @param string $handle     Parameters to be checked.
 * @param string $filename   Parameters to be checked.
 * @param string $target_url Parameters to be checked.
 * @return boolean           True if parameters to be invaild.
 *
 * @since  3.0.0
 */
function is_invalid_parameter( string $base_path, string $handle, string $filename, string $target_url ): bool {
	$result = false;

	if ( empty( $handle ) ) {
		$result = true;
	}

	if ( empty( $filename ) ) {
		$result = true;
	}

	if ( ! file_exists( $base_path . $filename ) ) {
		$result = true;
	}

	if ( 'all' !== $target_url && ! strpos( get_the_permalink(), strtolower( rawurlencode( $target_url ) ) ) ) {
		$result = true;
	}

	return $result;
}

add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_scripts' );
