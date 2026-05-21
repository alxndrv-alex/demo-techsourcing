<?php
class FD_Ajax {
	public static object $user;

	public static function init() {
		add_action( 'wp_ajax_favorites_add', array( self::class, 'ajax_favorite_add' ) );
		add_action( 'wp_ajax_favorites_remove', array( self::class, 'ajax_favorite_remove' ) );
		add_action( 'wp_ajax_send_request', array( self::class, 'ajax_send_request' ) );
		add_action( 'wp_ajax_team_request', array( self::class, 'ajax_team_request' ) );
		add_action( 'wp_ajax_nopriv_team_request', array( self::class, 'ajax_team_request' ) );
		add_action( 'wp_ajax_nopriv_get_in_contact', array( self::class, 'get_in_contact' ) );
		add_action( 'wp_ajax_nopriv_send_dev_request', array( self::class, 'send_dev_request' ) );
		add_action( 'wp_ajax_nopriv_load_more', array( self::class, 'ajax_load_more' ) );
		add_action( 'wp_ajax_load_more', array( self::class, 'ajax_load_more' ) );
		add_action( 'wp_ajax_nopriv_change_request_status', array( self::class, 'change_request_status' ) );
		add_action( 'wp_ajax_change_request_status', array( self::class, 'change_request_status' ) );
	}

	public static function ajax_load_more() : void {
		if ( self::verify_nonce() ) {
			$employees = self::get_employees();
			$result    = array(
				'is_customer' => FD_Users::is_customer(),
				'total'       => self::get_employees( true ),
			);

			if ( ! empty( $employees ) ) {
				foreach ( $employees as $emp ) {
					$result['employees'][] = array(
						'id'           => $emp->ID,
						'url'          => get_the_permalink( $emp->ID ),
						'image'        => has_post_thumbnail( $emp->ID ) ? wp_get_attachment_image_src( get_post_thumbnail_id( $emp->ID ), '80x80' )[0] : FD_Users::$placeholder_user_image,
						'name'         => get_the_title( $emp->ID ),
						'title'        => get_profiles_string( $emp->ID ),
						'description'  => get_employee_short_description( $emp->ID, 124 ),
						'tags'         => array_merge(
							wp_get_post_terms( $emp->ID, 'languages', array( 'fields' => 'names' ) ),
							wp_get_post_terms( $emp->ID, 'libs_techs_framvs', array( 'fields' => 'names' ) )
						),
						'is_favorite'  => FD_Users::is_favorite_employee( $emp->ID ),
						'is_requested' => FD_Users::is_employee_requested_by_user( $emp->ID ),
					);
				}
			}
			wp_send_json( $result );
		}
	}

	public static function ajax_favorite_add() : void {
		if ( self::verify_nonce() ) {
			$user      = wp_get_current_user();
			$favorites = get_user_meta( $user->ID, 'fd_favorites', true );
			$arr       = array();
			$results   = array();

			if ( ! empty( $favorites ) ) {
				$arr = explode( ',', $favorites );
			}

			if ( ! in_array( $_POST['emp_id'], $arr, true ) ) {
				$arr[]     = $_POST['emp_id'];
				$favorites = implode( ',', $arr );

				update_user_meta( $user->ID, 'fd_favorites', $favorites );
				$results['status'] = 'success';
			} else {
				$results['status'] = 'fail';
			}

			wp_send_json( $results );
		}
	}

	public static function ajax_favorite_remove() : void {
		if ( self::verify_nonce() ) {
			$user      = wp_get_current_user();
			$favorites = get_user_meta( $user->ID, 'fd_favorites', true );
			$arr       = array();

			if ( ! empty( $favorites ) ) {
				$arr = explode( ',', $favorites );
			}

			$index   = array_search( $_POST['emp_id'], $arr, true );
			$results = array();

			if ( false !== $index ) {
				unset( $arr[ $index ] );
				$favorites = implode( ',', $arr );

				update_user_meta( $user->ID, 'fd_favorites', $favorites );
				$results['status'] = 'success';
			} else {
				$results['status'] = 'fail';
			}

			wp_send_json( $results );
		}
	}

	public static function ajax_send_request() : void {
		if ( self::verify_nonce() ) {
			$results = array();
			$user    = wp_get_current_user();
			$request = wp_insert_post(
				array(
					'post_title' => 'Employee request #',
				)
			);



			if ( ! is_wp_error( $request ) && $request > 0 ) {
				wp_insert_post(
					array(
						'ID'          => $request,
						'post_title'  => get_the_title( $_POST['emp_id'] ),
						'post_status' => 'publish',
						'post_type'   => 'requests',
					)
				);

				acf_update_metadata( $request, 'request_status', 'new' );
				acf_update_metadata( $request, 'type', 'employee' );
				acf_update_metadata( $request, 'customer', $user->ID );
				acf_update_metadata( $request, 'contact_email', $user->get( 'user_email' ) );
				acf_update_metadata( $request, 'employee', $_POST['emp_id'] );

				$employee_id = FD_Admin_Candidate_UI::get_linked_user( $_POST['emp_id'] );

				if ( $employee_id ) {
					FD_Requests::increase_updates_counter( $employee_id );
				}

				FD_Requests::increase_updates_counter( $user->ID );

				$results['status'] = 'success';
			} else {
				$results['status'] = 'fail';
			}

			wp_send_json( $results );

		}
	}

	public static function ajax_team_request() : void {
		if ( self::verify_nonce() ) {
			$results = array();
			$user    = wp_get_current_user();
			$request = wp_insert_post(
				array(
					'post_title' => 'Team request #',
				)
			);

			if ( ! is_wp_error( $request ) && $request > 0 ) {
				$employees = explode( ', Amount of employees ', $_POST['data']['What role of employee is required?'] );

				wp_insert_post(
					array(
						'ID'          => $request,
						'post_title'  => 'Team request #' . $request,
						'post_status' => 'publish',
						'post_type'   => 'requests',
					)
				);

				update_field( 'request_status', 'new', $request );
				update_field( 'type', 'team', $request );
				update_field( 'contact_email', $_POST['email'], $request );
				update_field( 'kind_of_project', $_POST['data']['What kind of project is it?'], $request );
				update_field( 'project_duration', $_POST['data']['How long the project lasts?'], $request );
				update_field( 'roles', $employees[0], $request );
				update_field( 'amount_of_employees', $employees[1], $request );

				if ( 0 !== $user->ID ) {
					update_field( 'customer', $user->ID, $request );
				}

				$results['status'] = 'success';
			} else {
				$results['status'] = 'fail';
			}

			wp_send_json( $results );
		}
	}

	// For Developers landing

	public static function get_in_contact() : void {
		$contacts          = json_decode( stripslashes( $_POST['contacts'] ) );
		$fields            = array(
			'your-name'    => $contacts->name,
			'phone'        => $contacts->phone,
			'email'        => $contacts->email,
			'callbacktime' => $contacts->callBackTime,
		);
		$sub               = new FD_Email_Landing_Get_In_Contact( $fields );
		$sent              = $sub->send();
		$results['status'] = ( $sent ? 'success' : 'fail' );

		wp_send_json( $results );
	}

	public static function send_dev_request() : void {
		$contacts          = json_decode( stripslashes( $_POST['contacts'] ) );
		$fields            = array(
			'your-name'    => $contacts->name,
			'phone'        => $contacts->phone,
			'email'        => $contacts->email,
			'callbacktime' => $contacts->callBackTime,
			'dev_name'     => $contacts->reservedDeveloper->name,
			'dev_url'      => $contacts->reservedDeveloper->profileLink,
		);
		$sub               = new FD_Email_Landing_Developer_Request( $fields );
		$sent              = $sub->send();
		$results['status'] = ( $sent ? 'success' : 'fail' );

		wp_send_json( $results );
	}

	public static function change_request_status() : void {
		if ( self::verify_nonce() ) {
			$request_id = sanitize_text_field( $_POST['request_id'] );
			$status     = sanitize_text_field( $_POST['status'] );
			$change_result = FD_Requests::change_status( $request_id, $status );
			$results = array(
				'status' => ( $change_result ? 'success' : 'fail' ),
			);

			if ( ! $change_result ) {
				$results['debug'] = FD_Requests::get_debug_message();
			}
		} else {
			$results = array(
				'status' => 'fail',
				'debug'  => 'Couldn\'t verify nonce',
			);
		}

		wp_send_json( $results );
	}

	// Private methods

	private static function verify_nonce() : bool {
		return ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['nonce'] ), 'fd-ajax-nonce' ) );
		//return true;
	}

	private static function get_employees( $amount_only = false ) : array|int {
		$search_tags    = $_POST['tags'] ?? array();
		$offset         = $_POST['offset'] ?? 0;
		$search_string  = $_POST['search'] ?? '';
		$initial_amount = intval( get_field( 'fd_employees_cards_count', 'options' ) );
		$per_page       = intval( get_field( 'fd_employees_cards_load_more', 'options' ) );

		if ( 0 === intval( $offset ) ) {
			$per_page = $initial_amount;
		}

		$args = array(
			'post_type'   => 'employees',
			'post_status' => 'publish',
			'offset'      => $offset,
			'orderby'     => 'title',
			'order'       => 'ASC',
		);

		$args['posts_per_page'] = $amount_only ? -1 : $per_page;

		if ( !empty( $search_string ) ) {
			$all_tags = get_filters( false, true );

			foreach ( $all_tags as $tag ) {
				if ( ! self::is_tag_in_search( $tag->slug, $search_tags ) && str_contains( mb_strtolower( $search_string ), $tag->slug ) ) {
					$search_tags[ $tag->taxonomy ][] = $tag->slug;
				}
			}
		}

		if ( ! empty( $search_tags ) ) {
			$terms_relation = array(
				'frameworks' => 'libs_techs_framvs',
				'db'         => 'dba',
			);

			$args['tax_query'] = array(
				'relation' => 'AND',
			);

			foreach ( $search_tags as $tax => $vals ) {
				foreach ( $vals as $tag ) {
					$args['tax_query'][] = array(
						'taxonomy' => $terms_relation[ $tax ] ?? $tax,
						'terms'    => $tag,
						'field'    => 'slug',
					);
				}
			}
		}

		$query     = new WP_Query( $args );
		$employees = array();

		if ( $query->have_posts() ) {
			$employees = $query->posts;

			if ( FD_Users::is_customer() ) {
				$user      = wp_get_current_user();
				$favorites = get_user_meta( $user->ID, 'fd_favorites', true );
				$favorites = explode( ',', $favorites );
				$arr       = array();
				$arr2      = array();

				foreach ( $employees as $emp ) {
					if ( in_array( $emp->ID, $favorites ) ) {
						$arr[] = $emp;
					} else {
						$arr2[] = $emp;
					}
				}

				$employees = array_merge( $arr, $arr2 );
			}
		}

		return $amount_only ? count( $employees ) : $employees;
	}

	private static function is_tag_in_search( string $tag, array $search ) : bool {
		$found = false;

		foreach ( $search as $sub_array ) {
			if ( in_array( $tag, $sub_array ) ) {
				$found = true;
			}
		}

		return $found;
	}
}
