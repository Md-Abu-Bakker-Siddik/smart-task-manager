<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package Smart_Task_Manager
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$post_type = 'smart_task';
$tasks     = get_posts(
	array(
		'post_type'      => $post_type,
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);

foreach ( $tasks as $task_id ) {
	wp_delete_post( $task_id, true );
}
