<?php
/**
 * Filter hook at get block templates.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/render_block_this-name/
 */

namespace Sketchpad\GetBlockTemplates;

require_once get_template_directory() . '/includes/hooks/filters/render_block_core/image.php';
require_once get_template_directory() . '/includes/hooks/filters/rest-request-before-callbacks.php';

use function Sketchpad\RenderBlockCore\render_block_image;

use const Sketchpad\RestRequestBeforeCallbacks\GLOBALS_KEY_TEMPLATE_EXPORT_KEY;

/**
 * Apply saved image attributes to template parts included in a theme export.
 *
 * @param  \WP_Block_Template[] $templates     The queried templates.
 * @param  array                $query         Arguments used to retrieve templates.
 * @param  string               $template_type The template post type.
 * @return \WP_Block_Template[]                Updated templates.
 */
function exported_template_parts( array $templates, array $query, string $template_type ): array {
	if ( empty( $GLOBALS[ GLOBALS_KEY_TEMPLATE_EXPORT_KEY ] ) || 'wp_template_part' !== $template_type ) {
		return $templates;
	}

	foreach ( $templates as $template ) {
		$template->content = serialize_blocks( exported_image_blocks( parse_blocks( $template->content ) ) );
	}

	return $templates;
}

/**
 * Apply image output attributes recursively while preserving block comments.
 *
 * @param  array $blocks Parsed blocks.
 * @return array         Updated parsed blocks.
 */
function exported_image_blocks( array $blocks ): array {
	foreach ( $blocks as &$block ) {
		if ( 'core/image' === $block['blockName'] ) {
			$block['innerHTML'] = render_block_image( $block['innerHTML'], $block );
			if ( isset( $block['innerContent'][0] ) ) {
				$block['innerContent'][0] = $block['innerHTML'];
			}
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = exported_image_blocks( $block['innerBlocks'] );
		}
	}

	return $blocks;
}


add_filter( 'get_block_templates', __NAMESPACE__ . '\\exported_template_parts', 10, 3 );
