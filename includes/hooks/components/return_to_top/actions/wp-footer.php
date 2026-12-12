<?php
/**
 * Action hook for return to top button output.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/wp_footer/
 */

namespace Sketchpad\ReturnToTop\WpFooter;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/return_to_top/shared/sanitize-return-to-top-button-template.php';

use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_MARK;
use function Sketchpad\ReturnToTop\get_return_to_top_button_template_allowed_html;
use function Sketchpad\ReturnToTop\sanitize_return_to_top_button_template;

/**
 * Output the return to top button.
 *
 * @return void
 */
function wp_footer(): void {
	if ( ! get_theme_mod( RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY, false ) ) {
		return;
	}

	$mark = sanitize_return_to_top_button_template(
		get_theme_mod( RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_MARK )
	) ?? sanitize_return_to_top_button_template( RETURN_TO_TOP_BUTTON_DEFAULT_MARK );

	echo '<button type="button" class="return_to_top" aria-label="' . esc_attr__( 'Back to top', 'sketchpad-modified' ) . '">' .
		wp_kses( $mark, get_return_to_top_button_template_allowed_html() ) .
		'</button>';
}

add_action( 'wp_footer', __NAMESPACE__ . '\\wp_footer' );
