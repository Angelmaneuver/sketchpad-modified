<?php
/**
 * Action hook at enqueue block editor assets.
 *
 * @package Sketchpad
 * @since   3.2.0
 * @see     https://developer.wordpress.org/reference/hooks/enqueue_block_editor_assets/
 */

namespace Sketchpad\EnqueueBlockEditorAssets;

require_once get_template_directory() . '/includes/shared/constants.php';
require_once get_template_directory() . '/includes/hooks/components/editor_background_color/shared/sanitize-editor-background-color.php';
require_once get_template_directory() . '/includes/hooks/components/return_to_top/shared/sanitize-return-to-top-button-template.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/shared/sanitize-hamburger-menu-button-template.php';

use const Sketchpad\Constants\EDITOR_BACKGROUND_COLOR_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\EDITOR_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\EDITOR_BACKGROUND_ROUTE_NAMESPACE;
use const Sketchpad\Constants\EDITOR_BACKGROUND_ROUTE;

use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_ROUTE_NAMESPACE;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_ROUTE;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_MARK;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_BACKGROUND_COLOR;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR;
use const Sketchpad\Constants\RETURN_TO_TOP_BUTTON_DEFAULT_BORDER_COLOR;

use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_ROUTE_NAMESPACE;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_ROUTE;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_OPEN_MARK;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_CLOSE_MARK;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_BACKGROUND_COLOR;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR;
use const Sketchpad\Constants\HAMBURGER_MENU_BUTTON_DEFAULT_BORDER_COLOR;

use function Sketchpad\EditorBackgroundColor\sanitize_editor_background_color;
use function Sketchpad\ReturnToTop\sanitize_return_to_top_button_template;
use function Sketchpad\HamburgerMenu\sanitize_hamburger_menu_button_template;

/**
 * Enqueue the block Editor Script and styles.
 *
 * @return void
 *
 * @since  3.2.0
 */
function enqueue_block_editor_assets() {
	wp_enqueue_style(
		'sketchpad-editor-style',
		get_template_directory_uri() . '/assets/stylesheets/css/editor/block_editor_style.min.css',
		array(),
		(string) filemtime( get_template_directory() . '/assets/stylesheets/css/editor/block_editor_style.min.css' ),
		'all'
	);

	wp_enqueue_script(
		'sketchpad-editor-image-dimensions',
		get_template_directory_uri() . '/assets/js/sketchpad-editor-image-dimensions.js',
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-element', 'wp-hooks', 'wp-i18n' ),
		(string) filemtime( get_template_directory() . '/assets/js/sketchpad-editor-image-dimensions.js' ),
		true
	);

	wp_set_script_translations( 'sketchpad-editor-image-dimensions', 'sketchpad-modified', get_template_directory() . '/languages' );

	$screen = get_current_screen();
	if ( $screen && 'site-editor' === $screen->id && current_user_can( 'edit_theme_options' ) ) {
		$site_editor_dependencies = array( 'wp-api-fetch', 'wp-block-editor', 'wp-components', 'wp-editor', 'wp-element', 'wp-plugins' );
		if ( wp_script_is( 'wp-icons', 'registered' ) ) {
			$site_editor_dependencies[] = 'wp-icons';
		}

		$site_editor_scripts = array(
			'sketchpad-site-editor-background-settings' => array(
				'file'    => 'sketchpad-site-editor-background-settings.js',
				'setting' => 'editorBackground',
			),
			'sketchpad-site-editor-top-button-settings' => array(
				'file'    => 'sketchpad-site-editor-top-button-settings.js',
				'setting' => 'topButton',
			),
			'sketchpad-site-editor-hamburger-menu-settings' => array(
				'file'    => 'sketchpad-site-editor-hamburger-menu-settings.js',
				'setting' => 'hamburgerMenu',
			),
		);

		foreach ( $site_editor_scripts as $handle => $script ) {
			$script_path = get_template_directory() . '/assets/js/' . $script['file'];
			wp_enqueue_script(
				$handle,
				get_template_directory_uri() . '/assets/js/' . $script['file'],
				$site_editor_dependencies,
				(string) filemtime( $script_path ),
				true
			);
		}

		$site_editor_settings = array(
			'labels'           => array(
				'theme'       => __( 'Theme', 'sketchpad-modified' ),
				'default'     => __( 'Default', 'sketchpad-modified' ),
				'transparent' => __( 'Transparent', 'sketchpad-modified' ),
				'save'        => __( 'Save', 'sketchpad-modified' ),
				'saving'      => __( 'Saving...', 'sketchpad-modified' ),
				'saved'       => __( 'Settings saved.', 'sketchpad-modified' ),
				'error'       => __( 'Could not save settings.', 'sketchpad-modified' ),
			),
			'editorBackground' => array(
				'icon'    => array(
					'viewBox' => '0 0 24 24',
					'paths'   => array(
						'M12 3a9 9 0 1 0 0 18h1a2 2 0 0 0 0-4h-1a1 1 0 0 1 0-2h3a5 5 0 0 0 5-5c0-3.87-3.58-7-8-7z',
						'M7.5 10a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm4-2a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm4 1a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z',
					),
				),
				'path'    => '/' . EDITOR_BACKGROUND_ROUTE_NAMESPACE . EDITOR_BACKGROUND_ROUTE,
				'enabled' => (bool) get_option( EDITOR_BACKGROUND_COLOR_ENABLE_OPTION_KEY, false ),
				'color'   => sanitize_editor_background_color( get_option( EDITOR_BACKGROUND_COLOR_OPTION_KEY, '#FFFFFF' ) ),
				'labels'  => array(
					'menu'        => __( 'Post editor background', 'sketchpad-modified' ),
					'title'       => __( 'Post Editor Background', 'sketchpad-modified' ),
					'close'       => __( 'Close post editor background settings', 'sketchpad-modified' ),
					'enable'      => __( 'Use a separate background color', 'sketchpad-modified' ),
					'description' => __( 'This changes the post editor only, not the site.', 'sketchpad-modified' ),
					'color'       => __( 'Background color', 'sketchpad-modified' ),
				),
			),
			'topButton'        => array(
				'icon'                 => array(
					'viewBox' => '0 0 24 24',
					'paths'   => array(
						'M12 4 3 13h5v7h8v-7h5z',
					),
				),
				'path'                 => '/' . RETURN_TO_TOP_BUTTON_ROUTE_NAMESPACE . RETURN_TO_TOP_BUTTON_ROUTE,
				'enabled'              => (bool) get_theme_mod( RETURN_TO_TOP_BUTTON_ENABLE_OPTION_KEY, false ),
				'mark'                 => sanitize_return_to_top_button_template( get_theme_mod( RETURN_TO_TOP_BUTTON_MARK_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_MARK ) ),
				'backgroundColor'      => sanitize_hex_color( get_theme_mod( RETURN_TO_TOP_BUTTON_BACKGROUND_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_BACKGROUND_COLOR ) ),
				'hoverBackgroundColor' => sanitize_hex_color( get_theme_mod( RETURN_TO_TOP_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR ) ),
				'borderColor'          => sanitize_hex_color( get_theme_mod( RETURN_TO_TOP_BUTTON_BORDER_COLOR_OPTION_KEY, RETURN_TO_TOP_BUTTON_DEFAULT_BORDER_COLOR ) ),
				'labels'               => array(
					'title'                => __( 'Top Button Setting', 'sketchpad-modified' ),
					'close'                => __( 'Close top button settings', 'sketchpad-modified' ),
					'description'          => __( 'Configure the appearance of the Return to top button.', 'sketchpad-modified' ),
					'enable'               => __( 'Top Button enable', 'sketchpad-modified' ),
					'mark'                 => __( 'Mark', 'sketchpad-modified' ),
					'backgroundColor'      => __( 'Background Color', 'sketchpad-modified' ),
					'hoverBackgroundColor' => __( 'Hover Background Color', 'sketchpad-modified' ),
					'borderColor'          => __( 'Border Color', 'sketchpad-modified' ),
				),
			),
			'hamburgerMenu'    => array(
				'icon'                 => array(
					'viewBox' => '0 0 24 24',
					'paths'   => array(
						'M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z',
					),
				),
				'path'                 => '/' . HAMBURGER_MENU_BUTTON_ROUTE_NAMESPACE . HAMBURGER_MENU_BUTTON_ROUTE,
				'enabled'              => (bool) get_theme_mod( HAMBURGER_MENU_BUTTON_ENABLE_OPTION_KEY, false ),
				'openMark'             => sanitize_hamburger_menu_button_template( get_theme_mod( HAMBURGER_MENU_BUTTON_OPEN_MARK_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_OPEN_MARK ) ),
				'closeMark'            => sanitize_hamburger_menu_button_template( get_theme_mod( HAMBURGER_MENU_BUTTON_CLOSE_MARK_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_CLOSE_MARK ) ),
				'backgroundColor'      => sanitize_hex_color( get_theme_mod( HAMBURGER_MENU_BUTTON_BACKGROUND_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_BACKGROUND_COLOR ) ),
				'hoverBackgroundColor' => sanitize_hex_color( get_theme_mod( HAMBURGER_MENU_BUTTON_HOVER_BACKGROUND_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_HOVER_BACKGROUND_COLOR ) ),
				'borderColor'          => sanitize_hex_color( get_theme_mod( HAMBURGER_MENU_BUTTON_BORDER_COLOR_OPTION_KEY, HAMBURGER_MENU_BUTTON_DEFAULT_BORDER_COLOR ) ),
				'labels'               => array(
					'title'                => __( 'Hamburger menu Button Setting', 'sketchpad-modified' ),
					'close'                => __( 'Close hamburger menu button settings', 'sketchpad-modified' ),
					'description'          => __( 'Configure the appearance of the hamburger menu.', 'sketchpad-modified' ),
					'enable'               => __( 'Hamburger menu Button enable', 'sketchpad-modified' ),
					'openMark'             => __( 'Mark (Open)', 'sketchpad-modified' ),
					'closeMark'            => __( 'Mark (Close)', 'sketchpad-modified' ),
					'backgroundColor'      => __( 'Background Color', 'sketchpad-modified' ),
					'hoverBackgroundColor' => __( 'Hover Background Color', 'sketchpad-modified' ),
					'borderColor'          => __( 'Border Color', 'sketchpad-modified' ),
				),
			),
		);

		foreach ( $site_editor_scripts as $handle => $script ) {
			$setting = $script['setting'];
			wp_localize_script(
				$handle,
				'sketchpadSiteSettings',
				array(
					'labels' => $site_editor_settings['labels'],
					$setting => $site_editor_settings[ $setting ],
				)
			);
		}
	}
}

add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\\enqueue_block_editor_assets' );
