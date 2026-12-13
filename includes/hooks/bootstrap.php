<?php
/**
 * Loading WordPress hooks.
 *
 * @package Sketchpad
 * @since   3.2.0
 */

/**
 * Loading WordPress action hooks.
 */
require_once get_template_directory() . '/includes/hooks/actions/init.php';
require_once get_template_directory() . '/includes/hooks/actions/after-setup-theme.php';
require_once get_template_directory() . '/includes/hooks/actions/wp-enqueue-scripts.php';

require_once get_template_directory() . '/includes/hooks/actions/admin-enqueue-scripts.php';
require_once get_template_directory() . '/includes/hooks/actions/enqueue-block-editor-assets.php';

/**
 * Loading WordPress filter hooks.
 */
require_once get_template_directory() . '/includes/hooks/filters/body-class.php';
require_once get_template_directory() . '/includes/hooks/filters/render_block_core/categories.php';
require_once get_template_directory() . '/includes/hooks/filters/render_block_core/image.php';
require_once get_template_directory() . '/includes/hooks/filters/embed-head.php';
require_once get_template_directory() . '/includes/hooks/filters/rest-request-before-callbacks.php';
require_once get_template_directory() . '/includes/hooks/filters/get-block-templates.php';

require_once get_template_directory() . '/includes/hooks/filters/admin-body-class.php';

/**
 * Loading custom feature's hooks.
 */
require_once get_template_directory() . '/includes/hooks/components/editor_background_color/bootstrap.php';
require_once get_template_directory() . '/includes/hooks/components/user_custom/bootstrap.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/bootstrap.php';
require_once get_template_directory() . '/includes/hooks/components/return_to_top/bootstrap.php';
