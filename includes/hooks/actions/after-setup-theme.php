<?php
/**
 * Action hook at after setup theme.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/after_setup_theme/
 */

namespace Sketchpad\AfterSetupTheme;

const HANDLE_PREFIX        = 'sketchpad';
const STYLES_DEFINE_PATH   = '/includes/hooks/components/block/enqueues/';
const CSS_PATH             = 'assets/stylesheets/css/';
const STYLESHEET_EXTENSION = '.min.css';

/**
 * After the theme is loaded.
 *
 * @return void
 *
 * @since  3.2.0
 */
function after_setup_theme(): void {
	// Makes Sketchpad available for translation.
	load_theme_textdomain( 'sketchpad-modified', get_template_directory() . '/languages' );

	// This theme supports to default gutenberg block style.
	add_theme_support( 'wp-block-styles' );
	add_editor_style( 'style.css' );

	// Enqueue the block styles.
	enqueue_block_styles();
}

/**
 * Enqueue the block styles.
 *
 * @return void
 *
 * @since  3.0.0
 */
function enqueue_block_styles(): void {
	foreach ( require get_theme_file_path( STYLES_DEFINE_PATH . 'core.php' )  as $style ) {
		enqueue_block_style(
			$style['name'],
			HANDLE_PREFIX . "-{$style['handle']}",
			CSS_PATH . "core/{$style['src']}" . STYLESHEET_EXTENSION,
			( isset( $style['path_set'] ) && $style['path_set'] ? true : false )
		);
	}

	foreach ( require get_theme_file_path( STYLES_DEFINE_PATH . 'sketchpad-modified-blocks.php' ) as $style ) {
		enqueue_block_style(
			$style['name'],
			"{$style['handle']}",
			CSS_PATH . "sketchpad-modified-blocks/{$style['src']}" . STYLESHEET_EXTENSION,
			( isset( $style['path_set'] ) && $style['path_set'] ? true : false )
		);
	}

	foreach ( require get_theme_file_path( STYLES_DEFINE_PATH . 'jetpack.php' ) as $style ) {
		enqueue_block_style(
			$style['name'],
			"{$style['handle']}",
			CSS_PATH . "jetpack/{$style['src']}" . STYLESHEET_EXTENSION,
			( isset( $style['path_set'] ) && $style['path_set'] ? true : false )
		);
	}
}

/**
 * Wrapper methods (wp_enqueue_block_style).
 *
 * @param  string  $block_name The block-name, including namespace.
 * @param  string  $handle     The handle name of the stylesheets to enqueue.
 * @param  string  $src        The file path of the stylesheets to enqueue.
 * @param  boolean $path_set   True if allow inline loading of stylesheets.
 * @return void
 *
 * @since  3.0.0
 * @see    https://developer.wordpress.org/reference/functions/wp_enqueue_block_style/
 */
function enqueue_block_style( string $block_name, string $handle, string $src, bool $path_set ): void {
	wp_enqueue_block_style(
		$block_name,
		array(
			'handle' => $handle,
			'src'    => get_theme_file_uri( $src ),
			'path'   => ( $path_set ? get_theme_file_path( $src ) : $path_set ),
			'ver'    => (string) filemtime( get_theme_file_path( $src ) ),
		)
	);
}

add_action( 'after_setup_theme', __NAMESPACE__ . '\\after_setup_theme' );
