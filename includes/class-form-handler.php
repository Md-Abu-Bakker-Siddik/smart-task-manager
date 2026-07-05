<?php
/**
 * Form submission handler.
 *
 * @package Smart_Task_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles task creation via admin-post.php.
 */
class STM_Form_Handler {

	/**
	 * admin-post.php action name.
	 *
	 * @var string
	 */
	const ACTION = 'stm_create_task';

	/**
	 * Nonce action name.
	 *
	 * @var string
	 */
	const NONCE_ACTION = 'stm_create_task_action';

	/**
	 * Nonce field name.
	 *
	 * @var string
	 */
	const NONCE_FIELD = 'stm_create_task_nonce';

	/**
	 * Register form handler hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'handle_create_task' ) );
	}

	/**
	 * Process the create-task form submission.
	 *
	 * @return void
	 */
	public static function handle_create_task() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to perform this action.', 'smart-task-manager' ) );
		}

		if ( ! isset( $_POST[ self::NONCE_FIELD ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ), self::NONCE_ACTION ) ) {
			wp_die( esc_html__( 'Security check failed.', 'smart-task-manager' ) );
		}

		$title  = isset( $_POST['stm_task_title'] ) ? sanitize_text_field( wp_unslash( $_POST['stm_task_title'] ) ) : '';
		$status = isset( $_POST['stm_task_status'] ) ? sanitize_text_field( wp_unslash( $_POST['stm_task_status'] ) ) : 'pending';
		$status = STM_CPT::sanitize_status( $status );

		if ( '' === $title ) {
			self::redirect( 'error' );
		}

		$post_id = wp_insert_post(
			array(
				'post_type'   => STM_CPT::POST_TYPE,
				'post_title'  => $title,
				'post_status' => 'publish',
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			self::redirect( 'error' );
		}

		update_post_meta( $post_id, STM_CPT::STATUS_META_KEY, $status );

		self::redirect( 'created' );
	}

	/**
	 * Redirect back to the Task Manager page with a message.
	 *
	 * @param string $message_code Message identifier.
	 * @return void
	 */
	private static function redirect( $message_code ) {
		$redirect_url = add_query_arg(
			array(
				'page'         => STM_Admin::MENU_SLUG,
				'stm_message'  => sanitize_key( $message_code ),
			),
			admin_url( 'admin.php' )
		);

		wp_safe_redirect( $redirect_url );
		exit;
	}
}
