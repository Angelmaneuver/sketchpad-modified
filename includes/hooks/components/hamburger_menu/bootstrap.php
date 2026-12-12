<?php
/**
 * Loading hamburger menu settings feature.
 *
 * @package Sketchpad
 * @since   3.2.0
 */

/**
 * Loading hamburger menu settings action hooks.
 */
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/actions/rest-api-init.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/actions/wp-enqueue-scripts.php';
require_once get_template_directory() . '/includes/hooks/components/hamburger_menu/actions/wp-footer.php';
