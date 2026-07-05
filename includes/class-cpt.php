<?php
/**
 * Custom Post Type registration.
 *
 * @package Smart_Task_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the smart_task custom post type.
 */
class STM_CPT {

	/**
	 * Post type slug.
	 *
	 * @var string
	 */
	const POST_TYPE = 'smart_task';

	/**
	 * Post meta key for task status.
	 *
	 * @var string
	 */
	const STATUS_META_KEY = '_stm_task_status';

	/**
	 * Allowed task status values and their display labels.
	 *
	 * @return array<string, string>
	 */
	public static function get_status_options() {
		return array(
			'pending'   => __( 'Pending', 'smart-task-manager' ),
			'completed' => __( 'Completed', 'smart-task-manager' ),
		);
	}

	/**
	 * Register the custom post type on init.
	 *
	 * @return void
	 */
	public static function register() {
		$labels = array(
			'name'               => __( 'Tasks', 'smart-task-manager' ),
			'singular_name'      => __( 'Task', 'smart-task-manager' ),
			'menu_name'          => __( 'Tasks', 'smart-task-manager' ),
			'name_admin_bar'     => __( 'Task', 'smart-task-manager' ),
			'add_new'            => __( 'Add New', 'smart-task-manager' ),
			'add_new_item'       => __( 'Add New Task', 'smart-task-manager' ),
			'new_item'           => __( 'New Task', 'smart-task-manager' ),
			'edit_item'          => __( 'Edit Task', 'smart-task-manager' ),
			'view_item'          => __( 'View Task', 'smart-task-manager' ),
			'all_items'          => __( 'All Tasks', 'smart-task-manager' ),
			'search_items'       => __( 'Search Tasks', 'smart-task-manager' ),
			'not_found'          => __( 'No tasks found.', 'smart-task-manager' ),
			'not_found_in_trash' => __( 'No tasks found in Trash.', 'smart-task-manager' ),
		);

		$args = array(
			'labels'              => $labels,
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => false,
			'show_in_menu'        => false,
			'query_var'           => false,
			'rewrite'             => false,
			'capability_type'     => 'post',
			'has_archive'         => false,
			'hierarchical'        => false,
			'menu_position'       => null,
			'supports'            => array( 'title' ),
			'show_in_rest'        => false,
		);

		register_post_type( self::POST_TYPE, $args );
	}

	/**
	 * Get the display label for a stored status value.
	 *
	 * @param string $status Raw status value.
	 * @return string
	 */
	public static function get_status_label( $status ) {
		$options = self::get_status_options();

		return isset( $options[ $status ] ) ? $options[ $status ] : $options['pending'];
	}

	/**
	 * Sanitize and validate a status value.
	 *
	 * @param string $status Raw status value.
	 * @return string
	 */
	public static function sanitize_status( $status ) {
		$options = self::get_status_options();

		return array_key_exists( $status, $options ) ? $status : 'pending';
	}
}
