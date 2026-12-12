<?php
/**
 * Action hook at REST API initialization timing.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/rest_api_init/
 */

namespace Sketchpad\ReturnToTop\RestApiInit;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/return_to_top/shared/update-return-to-top-setting.php';
require_once get_template_directory() . '/includes/hooks/components/return_to_top/shared/sanitize-return-to-top-button-template.php';

use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_ROUTE_NAMESPACE;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_ROUTE;

use function Sketchpad\ReturnToTop\sanitize_return_to_top_button_template;

/**
 * Register the site editor settings endpoint for the return to top button.
 *
 * @return void
 */
function rest_api_init(): void {
	register_rest_route(
		RETURN_TO_TOP_BUTTON_ROUTE_NAMESPACE,
		RETURN_TO_TOP_BUTTON_ROUTE,
		array(
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => 'Sketchpad\\ReturnToTop\\sketchpad_update_return_to_top_setting',
			'permission_callback' => static function (): bool {
				return current_user_can( 'edit_theme_options' );
			},
			'args'                => array(
				'enabled'              => array(
					'required' => true,
					'type'     => 'boolean',
				),
				'mark'                 => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'Sketchpad\\ReturnToTop\\sanitize_return_to_top_button_template',
					'validate_callback' => static function ( $value ): bool {
						return null !== sanitize_return_to_top_button_template( $value );
					},
				),
				'backgroundColor'      => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_hex_color',
					'validate_callback' => static function ( $value ): bool {
						return is_string( $value ) && null !== sanitize_hex_color( $value );
					},
				),
				'hoverBackgroundColor' => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_hex_color',
					'validate_callback' => static function ( $value ): bool {
						return is_string( $value ) && null !== sanitize_hex_color( $value );
					},
				),
				'borderColor'          => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_hex_color',
					'validate_callback' => static function ( $value ): bool {
						return is_string( $value ) && null !== sanitize_hex_color( $value );
					},
				),
			),
		)
	);
}

add_action( 'rest_api_init', __NAMESPACE__ . '\\rest_api_init' );
