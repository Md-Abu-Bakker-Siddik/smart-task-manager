<?php
/**
 * Admin dashboard UI.
 *
 * @package Smart_Task_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the Task Manager admin page.
 */
class STM_Admin {

	/**
	 * Admin menu slug.
	 *
	 * @var string
	 */
	const MENU_SLUG = 'smart-task-manager';

	/**
	 * Register admin hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
		add_action( 'admin_notices', array( __CLASS__, 'render_notices' ) );
	}

	/**
	 * Register the Task Manager admin menu.
	 *
	 * @return void
	 */
	public static function register_menu() {
		add_menu_page(
			__( 'Task Manager', 'smart-task-manager' ),
			__( 'Task Manager', 'smart-task-manager' ),
			'manage_options',
			self::MENU_SLUG,
			array( __CLASS__, 'render_page' ),
			'dashicons-list-view',
			26
		);
	}

	/**
	 * Render admin notices after form submission.
	 *
	 * @return void
	 */
	public static function render_notices() {
		if ( ! isset( $_GET['page'] ) || self::MENU_SLUG !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) {
			return;
		}

		if ( ! isset( $_GET['stm_message'] ) ) {
			return;
		}

		$message_code = sanitize_key( wp_unslash( $_GET['stm_message'] ) );
		$messages     = array(
			'created' => __( 'Task created successfully.', 'smart-task-manager' ),
			'error'   => __( 'Unable to create task. Please try again.', 'smart-task-manager' ),
		);

		if ( ! isset( $messages[ $message_code ] ) ) {
			return;
		}

		$class = ( 'error' === $message_code ) ? 'notice-error' : 'notice-success';

		printf(
			'<div class="notice %1$s is-dismissible"><p>%2$s</p></div>',
			esc_attr( $class ),
			esc_html( $messages[ $message_code ] )
		);
	}

	/**
	 * Render the Task Manager page.
	 *
	 * @return void
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'smart-task-manager' ) );
		}

		$tasks = self::get_tasks();
		?>
		<div class="wrap stm-task-manager">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<h2><?php esc_html_e( 'Create Task', 'smart-task-manager' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="stm-task-form">
				<?php wp_nonce_field( STM_Form_Handler::NONCE_ACTION, STM_Form_Handler::NONCE_FIELD ); ?>
				<input type="hidden" name="action" value="<?php echo esc_attr( STM_Form_Handler::ACTION ); ?>" />

				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row">
								<label for="stm_task_title"><?php esc_html_e( 'Task Title', 'smart-task-manager' ); ?></label>
							</th>
							<td>
								<input
									type="text"
									id="stm_task_title"
									name="stm_task_title"
									class="regular-text"
									required
									maxlength="200"
								/>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="stm_task_status"><?php esc_html_e( 'Task Status', 'smart-task-manager' ); ?></label>
							</th>
							<td>
								<select id="stm_task_status" name="stm_task_status">
									<?php foreach ( STM_CPT::get_status_options() as $value => $label ) : ?>
										<option value="<?php echo esc_attr( $value ); ?>">
											<?php echo esc_html( $label ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
					</tbody>
				</table>

				<?php submit_button( __( 'Add Task', 'smart-task-manager' ) ); ?>
			</form>

			<h2><?php esc_html_e( 'All Tasks', 'smart-task-manager' ); ?></h2>
			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Title', 'smart-task-manager' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Status', 'smart-task-manager' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $tasks ) ) : ?>
						<tr>
							<td colspan="2"><?php esc_html_e( 'No tasks found.', 'smart-task-manager' ); ?></td>
						</tr>
					<?php else : ?>
						<?php foreach ( $tasks as $task ) : ?>
							<tr>
								<td><?php echo esc_html( $task['title'] ); ?></td>
								<td><?php echo esc_html( $task['status_label'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}

	/**
	 * Fetch all tasks for display.
	 *
	 * @return array<int, array{title: string, status_label: string}>
	 */
	private static function get_tasks() {
		$query = new WP_Query(
			array(
				'post_type'      => STM_CPT::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);

		$tasks = array();

		if ( $query->have_posts() ) {
			foreach ( $query->posts as $post ) {
				$status   = get_post_meta( $post->ID, STM_CPT::STATUS_META_KEY, true );
				$tasks[]  = array(
					'title'         => $post->post_title,
					'status_label'  => STM_CPT::get_status_label( $status ),
				);
			}
		}

		wp_reset_postdata();

		return $tasks;
	}
}
