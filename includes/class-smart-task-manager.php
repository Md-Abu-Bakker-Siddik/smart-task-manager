<?php
/**
 * Core plugin bootstrap.
 *
 * @package Smart_Task_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main plugin class.
 */
class Smart_Task_Manager {

	/**
	 * Singleton instance.
	 *
	 * @var Smart_Task_Manager|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Smart_Task_Manager
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->load_dependencies();
		$this->init_hooks();
	}

	/**
	 * Load required class files.
	 *
	 * @return void
	 */
	private function load_dependencies() {
		require_once STM_PLUGIN_DIR . 'includes/class-cpt.php';
		require_once STM_PLUGIN_DIR . 'includes/class-admin.php';
		require_once STM_PLUGIN_DIR . 'includes/class-form-handler.php';
	}

	/**
	 * Register WordPress hooks.
	 *
	 * @return void
	 */
	private function init_hooks() {
		add_action( 'init', array( 'STM_CPT', 'register' ) );

		if ( is_admin() ) {
			STM_Admin::init();
			STM_Form_Handler::init();
		}
	}
}
