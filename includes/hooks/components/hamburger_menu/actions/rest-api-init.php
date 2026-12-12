<?php
/**
 * Action hook at REST API initialization timing.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/rest_api_init/
 */

namespace Sketchpad\HamburgerMenu\RestApiInit;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/shared/update-hamburger-menu-setting.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/shared/sanitize-hamburger-menu-button-template.php';

use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_ROUTE_NAMESPACE;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_ROUTE;

use function Sketchpad\HamburgerMenu\sanitize_hamburger_menu_button_template;

/**
 * Register the hamburger menu settings endpoint.
 *
 * @return void
 *
 * @since  3.2.0
 */
function rest_api_init(): void {
	register_rest_route(
		HAMBURGER_MENU_BUTTON_ROUTE_NAMESPACE,
		HAMBURGER_MENU_BUTTON_ROUTE,
		array(
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => 'Sketchpad\\HamburgerMenu\\update_hamburger_menu_setting',
			'permission_callback' => static function (): bool {
				return current_user_can( 'edit_theme_options' );
			},
			'args'                => array(
				'enabled'              => array(
					'required' => true,
					'type'     => 'boolean',
				),
				'openMark'             => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'Sketchpad\\HamburgerMenu\\sanitize_hamburger_menu_button_template',
					'validate_callback' => static function ( $value ): bool {
						return null !== sanitize_hamburger_menu_button_template( $value );
					},
				),
				'closeMark'            => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'Sketchpad\\HamburgerMenu\\sanitize_hamburger_menu_button_template',
					'validate_callback' => static function ( $value ): bool {
						return null !== sanitize_hamburger_menu_button_template( $value );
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
