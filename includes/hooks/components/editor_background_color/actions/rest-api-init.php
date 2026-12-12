<?php
/**
 * Action hook at Rest Api initialize timing.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/rest_api_ini/
 */

namespace Sketchpad\EditorBackgroundColor\RestApiInit;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/editor_background_color/shared/update-editor-background-setting.php';
require_once get_template_directory() . '/includes/hooks/components/editor_background_color/shared/sanitize-editor-background-color.php';

use const Sketchpad\Constants\EDITOR_BACKGROUND_ROUTE_NAMESPACE;
use const Sketchpad\Constants\EDITOR_BACKGROUND_ROUTE;

/**
 * Rest Api Initialization process.
 *
 * @return void
 *
 * @since  3.2.0
 */
function rest_api_init(): void {
	register_editor_background_setting_route();
}

/**
 * Register the editor background color settings endpoint.
 *
 * @return void
 *
 * @since  3.2.0
 */
function register_editor_background_setting_route(): void {
	register_rest_route(
		EDITOR_BACKGROUND_ROUTE_NAMESPACE,
		EDITOR_BACKGROUND_ROUTE,
		array(
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => 'Sketchpad\\EditorBackgroundColor\\update_editor_background_setting',
			'permission_callback' => static function (): bool {
				return current_user_can( 'edit_theme_options' );
			},
			'args'                => array(
				'enabled' => array(
					'required' => true,
					'type'     => 'boolean',
				),
				'color'   => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'Sketchpad\\EditorBackgroundColor\\sanitize_editor_background_color',
					'validate_callback' => static function ( $value ): bool {
						return null !== \Sketchpad\EditorBackgroundColor\sanitize_editor_background_color( $value );
					},
				),
			),
		)
	);
}

add_action( 'rest_api_init', __NAMESPACE__ . '\\rest_api_init' );
