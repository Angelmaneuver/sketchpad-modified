<?php
/**
 * Filter hook at block editor settings all.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/block_editor_settings_all/
 */

namespace Sketchpad\EditorBackgroundColor\BlockEditorSettingsAll;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/editor_background_color/shared/sanitize-editor-background-color.php';

use const Sketchpad\Constants\EDITOR_BACKGROUND_COLOR_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\EDITOR_BACKGROUND_COLOR_OPTION_KEY;

use function Sketchpad\EditorBackgroundColor\sanitize_editor_background_color;

/**
 * Apply the saved background color to the post editor only.
 *
 * @param  array                    $editor_settings Editor settings.
 * @param  \WP_Block_Editor_Context $context         Editor context.
 * @return array
 *
 * @since  3.2.0
 */
function editor_background_color( array $editor_settings, \WP_Block_Editor_Context $context ): array {
	if (
		'core/edit-post' !== $context->name ||
		! get_option( EDITOR_BACKGROUND_COLOR_ENABLE_OPTION_KEY, false )
	) {
		return $editor_settings;
	}

	$background_color = sanitize_editor_background_color( get_option( EDITOR_BACKGROUND_COLOR_OPTION_KEY, '#FFFFFF' ) );
	if ( ! $background_color ) {
		$background_color = '#FFFFFF';
	}

	if ( ! isset( $editor_settings['styles'] ) || ! is_array( $editor_settings['styles'] ) ) {
		$editor_settings['styles'] = array();
	}

	$editor_settings['styles'][] = array(
		'css' => ".editor-styles-wrapper{background-color:{$background_color}!important;}",
	);

	return $editor_settings;
}

add_filter( 'block_editor_settings_all', __NAMESPACE__ . '\\editor_background_color', 10, 2 );
