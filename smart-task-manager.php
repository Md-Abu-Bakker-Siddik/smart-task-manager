<?php
/**
 * Plugin Name:       Smart Task Manager
 * Plugin URI:        https://example.com/smart-task-manager
 * Description:       A lightweight task manager that stores tasks as a custom post type with a dedicated admin dashboard.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Smart Task Manager
 * Author URI:        https://example.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       smart-task-manager
 * Domain Path:       /languages
 *
 * @package Smart_Task_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STM_VERSION', '1.0.0' );
define( 'STM_PLUGIN_FILE', __FILE__ );
define( 'STM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'STM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'STM_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

require_once STM_PLUGIN_DIR . 'includes/class-smart-task-manager.php';

/**
 * Begins execution of the plugin.
 *
 * @return Smart_Task_Manager
 */
function stm_run() {
	return Smart_Task_Manager::get_instance();
}

stm_run();
