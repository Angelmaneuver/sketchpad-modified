<?php
/**
 * Filter hook at render categories block.
 *
 * @package Sketchpad
 * @since   3.0.0
 * @see     https://developer.wordpress.org/reference/hooks/render_block_this-name/
 */

namespace Sketchpad\RenderBlockCore;

/**
 * Restructure the categories list structure.
 *
 * @param  string $block_content The block content about to be appended.
 * @return string Filtering results.
 */
function render_block_categories( string $block_content ): string {
	return preg_replace( '/(<li(?:.*?)?>)(.*?)(<\/li>|<ul)/s', '${1}<div class="cat-item">${2}</div>${3}', $block_content );
}

add_filter( 'render_block_core/categories', __NAMESPACE__ . '\\render_block_categories' );
