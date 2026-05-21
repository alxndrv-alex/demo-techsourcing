<?php

class FD_Requests {
	private static int $current_user_id          = 0;
	public static string $requests_updated_field = 'requests_updated';
	private static string $debug_message         = '';

	public static function init() : void {
		self::$current_user_id = get_current_user_id();

		add_action( 'wp_footer', array( self::class, 'hook_the_footer_counter' ), 1 );
		//add_action( 'trashed_post', array( self::class, 'hook_request_admin_removed' ) );
		add_filter( 'acf/update_value', array( self::class, 'filter_request_admin_updated' ), 10, 3);
	}

	public static function increase_updates_counter( int $user_id ) : void {
		$counter   = get_field( self::$requests_updated_field, 'user_' . $user_id );
		$new_value = ( $counter ? $counter + 1 : 1 );

		acf_update_metadata( 'user_' . $user_id, self::$requests_updated_field, $new_value );
	}

	public static function reset_updates_counter( $user_id = false ) : void {
		if ( ! $user_id ) {
			$user_id = self::$current_user_id;
		}

		acf_update_metadata( 'user_' . $user_id, self::$requests_updated_field, 0 );
	}

	public static function hook_the_footer_counter() : void {
		$counter = get_field( self::$requests_updated_field, 'user_' . self::$current_user_id );

		wp_add_inline_script(
			'theme-app',
			'let requests_updated = ' . $counter ?? 0
		);
	}

	public static function filter_request_admin_updated( $value, $post_id, $field  ) : mixed {
		$fields_common = array(
			'request_status',
			'customer',
			'employee',
			'comment',
		);

		$fields_customer = array(
			'type',
			'contact_email',
			'amount_of_employees',
		);

		if ( ! wp_doing_ajax() && 'requests' === get_post_type( $post_id ) ) {
			$customer_id = get_field( 'customer', $post_id );

			if ( in_array( $field['name'], $fields_common ) ) {
				$emp_profile_id = get_field( 'employee', $post_id );

				if ( $emp_profile_id ) {
					$emp_id = FD_Admin_Candidate_UI::get_linked_user( $emp_profile_id );

					if ( $emp_id ) {
						self::increase_updates_counter( $emp_id );
					}
				}

				if ( $customer_id ) {
					self::increase_updates_counter( $customer_id );
				}

			} else if ( in_array( $field['name'], $fields_customer ) && $customer_id ) {
				self::increase_updates_counter( $customer_id );
			}

			if ( 'request_status' === $field['name'] ) {
				if ( empty( $value ) ) {
			        $value = 'new';
		        }


			}
		}

		return $value;
	}

	public static function get_debug_message() : string {
		return self::$debug_message;
	}

	public static function the_request_buttons( int $request_id, bool $is_mobile = false ) : void {
		$status = get_field( 'request_status', $request_id );
		$role   = '';

		if ( FD_Users::is_customer() ) {
			$buttons = array(
				'new'         => array(
					'canceled' => 'Cancel',
				),
				'in-progress' => array(
					'completed' => 'Complete',
					'canceled'  => 'Cancel',
				),
				'completed'   => array(),
				'rejected'    => array(),
				'canceled'    => array(),
			);
			$role = 'company';
		} else if ( FD_Users::is_employee() ) {
			$buttons = array(
				'new'         => array(
					'in-progress' => 'Accept',
					'rejected'    => 'Reject',
				),
				'in-progress' => array(),
				'completed'   => array(),
				'rejected'    => array(),
				'canceled'    => array(),
			);
			$role = 'employee';
		}

		if ( isset ( $buttons[ $status ] ) ) {
			foreach ( $buttons[ $status ] as $val => $label ) {
				if ( $is_mobile ) {
					$class = ( in_array( $val, array( 'completed', 'in-progress' ) ) ? 'finish' : 'cancel' );
				?>
					<button class="req-box__candidate-actions__button req-box__candidate-actions__button_<?php echo $class; ?>" data-id="<?php echo $request_id; ?>" data-status="<?php echo $val; ?>" onclick="changeRequestStatus(event.currentTarget, '<?php echo $role; ?>')"><?php echo $label; ?></button>
					<?php
				} else {
					$class = ( in_array( $val, array( 'completed', 'in-progress' ) ) ? 'approve' : 'cancel' );
				?>
					<div class="action-container">
						<button class="action-button action-button_<?php echo $class; ?>" data-id="<?php echo $request_id; ?>" data-status="<?php echo $val; ?>" onclick="changeRequestStatus(event.currentTarget, '<?php echo $role; ?>')"><?php echo $label; ?></button>
					</div>
					<?php
				}
			}
		}
	}

	public static function change_status( int $request_id, string $status, string|false $comment = false ) : bool {
		$customer_id         = get_field( 'customer', $request_id );
		$employee_profile_id = get_field( 'employee', $request_id );
		$employee_id         = get_field( 'linked_user', $employee_profile_id );

		if ( $customer_id == self::$current_user_id || $employee_id == self::$current_user_id ) {
			$res = self::set_status( $request_id, $status );

			if ( $res ) {
				if ( FD_Users::is_customer())
				{
					if ( $employee_id ) {
						self::increase_updates_counter( $employee_id );
					}
				} else {
					self::increase_updates_counter( $customer_id );
				}

				return true;
			} else {
				self::$debug_message = 'Unknown status';
				return false;
			}

		} else {
			self::$debug_message = 'Seems like the current user is not related to the request and can\'t change it\'s status';
			return false;
		}
	}

	private static function set_status( int $request_id, string $status,  ) : bool {
		if ( in_array( $status, array_keys( FD_ACF_Request_Status_Field::$all_statuses ) ) ) {
			acf_update_metadata( $request_id, 'request_status', $status );
			return true;
		} else {
			return false;
		}

	}

    private static function customer_status_change_notification( int $request_id, int $employee_id, string $status ) : void {

    }

	private static function employee_status_change_notification( int $request_id, int $customer_id, string $status ) : void {

	}

	//TODO: add comments feature

	/*private static function add_comment( int $request_id, string $comment ) : void {

		$commenets   = get_field( 'request_comments', $request_id );
		$comments[]  = array(
			'from'
			'comment' => $comment,
		)
		$commenets['comment'] = $comment;
	}*/

	/*public static function hook_request_admin_removed( int $post_id ) : void {
		if ( 'requests' === get_post_type( $post_id ) ) {
			$customer_id    = get_field( 'customer', $post_id );
			$emp_profile_id = get_field( 'employee', $post_id );

			if ( $customer_id ) {
				self::increase_updates_counter( $customer_id );
			}

			if ( $emp_profile_id ) {
				$emp_id = FD_Admin_Candidate_UI::get_linked_user( $emp_profile_id );

				self::increase_updates_counter( $emp_id );
			}
		}
	}*/

}