<?php
/**
 * Action hook at initialize timing.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/init/
 */

namespace Sketchpad\Init;

const STYLES_DEFINE_PATH          = '/includes/hooks/components/block/styles/';
const SPECIFIC_STYLES_DEFINE_PATH = STYLES_DEFINE_PATH . 'specific/';

/**
 * Initialization process.
 *
 * @return void
 *
 * @since  3.2.0
 */
function init(): void {
	register_custom_block_styles();
	register_block_patterns();
	register_relation_between_taxonomy_and_object_type();
}

/**
 * Register the theme styles.
 *
 * @return void
 *
 * @since  3.0.0
 */
function register_custom_block_styles(): void {
	// Register the theme specific styles.
	batch_register_specific_block_styles(
		require get_theme_file_path( SPECIFIC_STYLES_DEFINE_PATH . 'sketchpad.php' )
	);

	batch_register_specific_block_styles(
		require get_theme_file_path( SPECIFIC_STYLES_DEFINE_PATH . 'postit.php' ),
		'-postit',
		' - Postit',
		false
	);

	$label = __( 'Image Postit', 'sketchpad-modified' );
	foreach ( require get_theme_file_path( SPECIFIC_STYLES_DEFINE_PATH . 'image-postit.php' ) as $style ) {
		register_block_style_by_style_handle(
			$style['name'],
			'image-postit',
			$label,
		);
	}

	// Register the theme core styles.
	$styles = array(
		'core/column',
		'core/group',
		'core/heading',
		'core/paragraph',
	);

	foreach ( $styles as $style ) {
		$file = get_theme_file_path( STYLES_DEFINE_PATH . $style . '.php' );

		batch_register_block_styles(
			$style,
			require $file
		);
	}
}

/**
 * Batch register the styles.
 *
 * @param string $block_name   Block type name including namespace.
 * @param array  $block_styles Array of block style definitions to register.
 * @return void
 *
 * @since 3.0.0
 */
function batch_register_block_styles( string $block_name, array $block_styles ): void {
	foreach ( $block_styles as $style ) {
		$style_name  = $style['name'];
		$style_label = $style['label'];

		register_block_style_by_style_handle( $block_name, $style_name, $style_label );
	}
}

/**
 * Batch register the specific styles.
 *
 * @param array  $block_styles     Array of block style definitions to register.
 * @param string $additional_name  Name to be given additionally to the block style to be batch registered.
 * @param string $additional_lable Lable to be given additionally to the block style to be batch registered.
 * @param bool   $assign_number    Whether to give sequential numbers to name and label.
 * @return void
 *
 * @since 3.0.0
 */
function batch_register_specific_block_styles(
	array $block_styles,
	string $additional_name = '',
	string $additional_lable = '',
	bool $assign_number = true
): void {
	$style_name  = 'sketchpad';
	$style_label = __( 'Sketchpad Style', 'sketchpad-modified' );

	foreach ( $block_styles as $style ) {
		$name   = $style['name'];
		$number = isset( $style['number'] ) ? $style['number'] : 1;

		for ( $i = 1; $i <= $number; $i++ ) {
			register_block_style_by_style_handle(
				$name,
				"{$style_name}{$additional_name}" . ( $assign_number ? "{$i}" : '' ),
				"{$style_label}{$additional_lable}" . ( $assign_number ? "{$i}" : '' ),
			);
		}
	}
}

/**
 * Wrapper methods (register_block_style).
 *
 * @param  string $block_name  Block type name including namespace.
 * @param  string $style_name  Style name.
 * @param  string $style_label Label.
 * @return boolean True if the block style was registered with success and false otherwise.
 *
 * @since  3.0.0
 * @see    https://developer.wordpress.org/reference/functions/register_block_style/
 */
function register_block_style_by_style_handle( string $block_name, string $style_name, string $style_label ): bool {
	return register_block_style(
		$block_name,
		array(
			'name'         => $style_name,
			'label'        => $style_label,
			'style_handle' => 'sketchpad-style',
		)
	);
}

/**
 * Register the block patterns.
 *
 * @return void
 *
 * @since  3.0.0
 */
function register_block_patterns(): void {
	$block_pattern_categories = array(
		'sidebar' => array(
			'label' => __( 'sidebar', 'sketchpad-modified' ),
		),
	);

	foreach ( $block_pattern_categories as $name => $properties ) {
		if ( ! \WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $name ) ) {
			register_block_pattern_category( $name, $properties );
		}
	}
}

/**
 * Register the relationship between the taxonomy and the object type.
 *
 * @return void
 *
 * @since  3.2.0
 */
function register_relation_between_taxonomy_and_object_type(): void {
	// Supports to category and tag the page.
	register_taxonomy_for_object_type( 'category', 'page' );
	register_taxonomy_for_object_type( 'post_tag', 'page' );
}

add_action( 'init', __NAMESPACE__ . '\\init' );
