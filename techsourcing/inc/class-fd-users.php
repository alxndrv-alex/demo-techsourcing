<?php

class FD_Users {
	// System vars

	private static array $form         = array();
	public static string $nonce_action = 'fastdev_form';

	// Page IDs

	public static int    $profile_id                    = 0;
	public static int    $signup_id                     = 0;
	public static int    $candidate_signup_id           = 0;
	public static int    $candidate_signup_thank_you_id = 0;
	public static int    $forgot_pass_id                = 0;
	public static int    $password_changed_id           = 0;
	public static int    $login_id                      = 0;
	public static int    $requests_id                   = 0;
	public static string $templates_folder              = '';
	public static bool   $profile_saved                 = false;
	public static string $placeholder_user_image        = '';
	public static string $password_pattern              = '^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,128}$';

	public static object $requests;

	// Errors

	private static array $errors = array();

	public static function init(): void {
		self::$profile_id                     = get_field( 'fd_user_profile_page', 'options' ) ?? 0;
		self::$signup_id                      = get_field( 'fd_sign_up_page', 'options' ) ?? 0;
		self::$candidate_signup_id            = get_field( 'fd_candidate_sign_up_page', 'options' ) ?? 0;
		self::$candidate_signup_thank_you_id = get_field( 'fd_candidate_sign_up_than_you_page', 'options' ) ?? 0;
		self::$forgot_pass_id                 = get_field( 'fd_forgot_password_page', 'options' ) ?? 0;
		self::$password_changed_id            = get_field( 'password_changed_page', 'options' ) ?? 0;
		self::$login_id                       = get_field( 'fd_log_in_page', 'options' ) ?? 0;
		self::$requests_id                    = get_field( 'fd_requests_page', 'options' ) ?? 0;
		self::$templates_folder               = get_stylesheet_directory() . '/templates/pages/';
		self::$placeholder_user_image         = get_stylesheet_directory_uri() . '/images/preview.png';

		if ( ! current_user_can( 'edit_posts' ) ) {
			show_admin_bar( false );
		}

		add_action( 'init', array( self::class, 'action_init' ) );
		add_action( 'wp', array( self::class, 'action_redirect' ) );
		add_action( 'admin_init', array( self::class, 'action_redirect' ) );
		add_action( 'rtcamp.google_user_logged_in', array( self::class, 'hook_google_user_logged_in' ), accepted_args: 2 );
		add_action( 'rtcamp.google_user_created', array( self::class, 'hook_google_user_created' ), accepted_args: 2 );

		add_action( 'set_user_role', array( self::class, 'on_role_change' ), 10, 3 );

		add_filter( 'option_show_avatars', '__return_false' );
	}

	public static function action_init() : void {
		if ( is_user_logged_in() && self::is_deleted() ) {
			wp_logout();
		}

		//if ( isset( $_POST['_wpnonce'] ) && ! is_admin() ) {
		if ( ! is_login() && ! is_admin() && $_POST['fd_action'] ) {
			//if ( wp_verify_nonce( sanitize_key( $_POST['_wpnonce'] ), self::$nonce_action ) ) {
				self::$form = $_POST;

				switch ( self::get_form_field( 'fd_action' ) ) {
					case 'login':
						self::do_login();
						break;
					case 'signup':
						self::do_signup();
						break;
					case 'candidate-signup':
						self::do_candidate_signup();
						break;
					case 'company-profile':
						self::update_company_profile();
						break;
					case 'freelance-profile':
						self::update_candidate_profile();
						break;
					case 'forgot-pass':
						self::reset_password();
						break;
					case 'update_password':
						self::update_password();
						break;
				}
			//}
		}

		if ( ! is_admin() ) {
			if ( isset( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), self::$nonce_action ) ) {
				switch ( $_GET['action'] ) {
					case 'remove_logo':
						self::do_remove_logo();
						break;
					case 'remove_account':
						self::do_remove_account();
						wp_safe_redirect( get_home_url() );
						break;
				}
			}

			if ( self::is_subscriber() ) {
				$user = wp_get_current_user();
				$now  = time();
				$reg  = strtotime( $user->data->user_registered );

				if ( MINUTE_IN_SECONDS < $now - $reg || $_COOKIE['remove_account'] ) {
					self::do_remove_account();
					$_COOKIE['remove_account'] = '';
				} else {
                    $user->set_role( 'customer' );
                }
			}
		}

        if ( is_login() && $_GET['state'] ) {
	        /*$decoded_state = (array) ( json_decode( base64_decode( $_GET['state'] ) ) );
            wp_safe_redirect($decoded_state['redirect_to'] );
            exit();*/

	        $request_uri = parse_url( $_SERVER['REQUEST_URI'] );

            fd_log( $request_uri );
        }
	}

	public static function action_redirect() : void {
		if ( is_user_logged_in() && is_page( array( self::$login_id, self::$signup_id, self::$candidate_signup_id ) ) ) {
			self::logged_in_redirect( 'security' );
		}

		if ( ! is_user_logged_in() && is_page( self::$profile_id ) ) {
			wp_safe_redirect( '/' );
			exit();
		}

		if ( is_admin() && ! wp_doing_ajax() && ! current_user_can( 'edit_posts' ) ) {
			wp_safe_redirect( get_permalink( self::$profile_id ) );
			exit();
		}
	}

	public static function hook_google_user_logged_in( WP_User $user_wp, stdClass $user ) : void {
		if ( 'candidate' === $user_wp->roles[0] ) {
			setcookie( 'just_logged_in_with_google', 1, time() + ( 1 * MINUTE_IN_SECONDS ) );
		}
	}

	public static function hook_google_user_created( $uid, $user ) : void {
		$request_uri = parse_url( $_SERVER['REQUEST_URI'] );

		parse_str( $request_uri['query'], $request_uri );

		$state               = json_decode( base64_decode( $request_uri['state'] ) );
		$redirect_to_page_id = url_to_postid( $state->redirect_to );

		if ( $redirect_to_page_id === self::$candidate_signup_id ) {
			setcookie( 'first_name', $user->given_name, time() + ( 2 * MINUTE_IN_SECONDS ) );
			setcookie( 'last_name', $user->family_name, time() + ( 2 * MINUTE_IN_SECONDS ) );
			setcookie( 'email', $user->email, time() + ( 2 * MINUTE_IN_SECONDS ) );
			setcookie( 'remove_account', true, time() + ( 2 * MINUTE_IN_SECONDS ) );
		}
	}

	public static function on_role_change( int $user_id, string $role, array $old_roles ) : void {

		if ( 'customer' === $old_roles[0] && 'deleted-customer' === $role ) {
			self::remove_customer_requests( $user_id );
			update_user_meta( $user_id, 'original_role', $old_roles[0] );
		}
	}

	public static function reset_password() : void {
		if ( ! self::is_form_field( 'email' ) ) {
			self::set_error( 'email_error', 'The email name is empty.' );
		} elseif ( ! self::is_valid_email( 'email' ) ) {
			self::set_error( 'email_error', 'Unacceptable email address' );
		}

		if ( empty( self::$errors ) ) {
			$email = self::get_form_field( 'email' );
			$user  = get_user_by( 'email', $email );

			if ( $user && $user->exists() ) {
				$pass = wp_generate_password();
				$name = get_user_meta( $user->ID, 'nickname', true );
				wp_set_password( $pass, $user->ID );

				$atts = array(
					'email'    => $email,
					'password' => $pass,
					'name'     => $name,
				);
				$sub  = new FD_Email_Reset_Password( $atts );
				$sub->send();
			}

			wp_safe_redirect( get_permalink( self::$password_changed_id ) );
			exit();
		}

		self::clear_form();
	}

	private static function update_password() : void {
		if ( wp_verify_nonce( sanitize_key( self::get_form_field('_wpnonce') ), self::$nonce_action ) ) {
			if ( ! self::is_form_field( 'new-password' ) ) {
				self::set_error( 'password_error', 'The password is empty.' );
			} elseif ( 0 === preg_match( '/' . self::$password_pattern . '/', self::get_form_field( 'new-password' ) ) ) {
				self::set_error( 'password_error', 'Insecure password. Please try to make it harder.' );
			}

			if ( self::get_form_field( 'new-password' ) !== self::get_form_field( 'confirm-password' ) ) {
				self::set_error( 'password_error', 'Password fields don\'t match.' );
			}

			if ( empty( self::$errors ) ) {
				$user = wp_get_current_user();

				wp_set_password( self::get_form_field( 'new-password' ), $user->ID );

				self::$profile_saved = true;
				self::clear_form();
			}
		}
	}
	private static function do_login() : void {
		$user = wp_get_current_user();
		$user = self::signon( 'log', 'pwd' );

		if ( ! is_wp_error( $user ) ) {
			wp_set_current_user( $user->ID );
			self::logged_in_redirect( 'login' );
		} else {
			foreach ( $user->errors as $code => $error ) {
				switch ( $code ) {
					case 'empty_username':
						self::set_error( 'email_error', 'The email field is empty.' );
						break;
					case 'invalid_username':
					case 'invalid_email':
						self::set_error( 'email_error', 'The email is not registered on this site.' );
						break;
					case 'empty_password':
						self::set_error( 'password_error', 'The password field is empty.' );
						break;
					case 'incorrect_password':
						self::set_error( 'password_error', 'The password you entered is incorrect.' );
						break;
					case 'disabled':
						self::set_error( 'disabled', $error[0] );
						break;
					case 'deleted':
						self::set_error( 'deleted', $error[0] );
						break;
					default:
						self::set_error( 'password_error', 'Unexpected error occurred. Please try once again..' );
						break;
				}
			}
		}

		self::clear_form();
	}

	private static function do_signup() : void {
		if ( ! self::is_form_field( 'company-name' ) ) {
			self::set_error( 'company_error', 'The company name is empty.' );
		}

		if ( ! self::is_form_field( 'password' ) ) {
			self::set_error( 'password_error', 'The password is empty.' );
		}

		if ( self::get_form_field( 'password' ) !== self::get_form_field( 'repeat-password' ) ) {
			self::set_error( 'repeat_password_error', 'Password doesn\'t match Repeat password.' );
		}

		if ( ! self::is_valid_email( 'email' ) ) {
			self::set_error( 'email_error', 'Unacceptable email address' );
		}

		if ( empty( self::$errors ) ) {
			$user = wp_insert_user(
				array(
					'user_login'           => self::get_form_field( 'email' ),
					'user_email'           => self::get_form_field( 'email' ),
					'user_pass'            => self::get_form_field( 'password' ),
					'nickname'             => self::get_form_field( 'company-name' ),
					'display_name'         => self::get_form_field( 'company-name' ),
					'show_admin_bar_front' => false,
					'role'                 => 'customer',
					'meta_input'           => array(
						'company_name'                => self::get_form_field( 'company-name' ),
						FD_Requests::$requests_updated_field => 0,
					),
				)
			);

			if ( is_wp_error( $user ) ) {
				foreach ( $user->errors as $code => $error ) {
					switch ( $code ) {
						case 'empty_user_login':
							self::set_error( 'email_error', 'The email field is empty.' );
							break;
						case 'existing_user_login':
							self::set_error( 'email_error', 'Sorry, that email already exists!' );
							break;
					}
				}
			} else {
				self::signon( 'email', 'password' );
				self::logged_in_redirect( 'signup' );
			}
		}

		self::clear_form();
	}

	private static function do_candidate_signup() : void {

		if ( ! self::is_form_field( 'first-name' ) ) {
			self::set_error( 'fname_error', 'The company name is empty.' );
		}

		if ( ! self::is_form_field( 'last-name' ) ) {
			self::set_error( 'lname_error', 'The company name is empty.' );
		}

		if ( ! self::is_form_field( 'email' ) ) {
			self::set_error( 'email_error', 'The email is empty.' );
		}

		if ( ! self::is_valid_email( 'email' ) ) {
			self::set_error( 'email_error', 'Unacceptable email address' );
		}

		$args = array(
			'post_type' => 'new-candidates',
			'meta_key' => 'email',
			'meta_value' => self::get_form_field( 'email' ),
		);

		$test_requests = new WP_Query( $args );

		if ( $test_requests->have_posts() || email_exists( self::get_form_field( 'email' ) ) ) {
			self::set_error( 'email_error', 'This email is already taken.' );
		}

		if ( empty( self::$errors ) ) {
			//fd_log( 'No validation errors' );

			$candidate = wp_insert_post(
				array(
					'post_title' => 'Temp candidate',
					'post_type'   => 'new-candidates',
				)
			);

			if ( ! is_wp_error( $candidate ) && $candidate > 0 ) {
				//fd_log( 'Candidate created' );

				wp_insert_post(
					array(
						'ID'          => $candidate,
						'post_title'  => self::get_form_field('first-name') . ' ' . self::get_form_field('last-name'),
						'post_status' => 'publish',
						'post_type'   => 'new-candidates',
					)
				);

				update_field( 'status', self::get_form_field('status'), $candidate );
				update_field( 'first_name', self::get_form_field('first-name'), $candidate );
				update_field( 'last_name', self::get_form_field('last-name'), $candidate );
				update_field( 'email', self::get_form_field('email'), $candidate );
				update_field( 'phone', self::get_form_field('phone'), $candidate );
				update_field( 'country', self::get_form_field('country'), $candidate );
				update_field( 'city', self::get_form_field('city'), $candidate );
				update_field( 'zip_code', self::get_form_field('zip-code'), $candidate );
				update_field( 'address', self::get_form_field('address'), $candidate );

				if ( ! empty( self::get_form_field('skills') ) ) {
					$skills = array();

					foreach ( self::get_form_field('skills') as $skill ) {
						$skills[] = array(
							'profession' => $skill['profession'],
							'platforms'  => $skill['platforms'],
							'languages'  => $skill['languages'],
							'frameworks' => $skill['frameworks'],
						);
					}

					update_field( 'skills', $skills, $candidate );
				}

				if ( ! empty( self::get_form_field('projects') ) ) {
					$projects = array();

					foreach ( self::get_form_field('projects') as $project) {
						$projects[] = array(
							'project_title' => $project['title'],
							'period'  => $project['start-date'] . ' - ' . $project['end-date'],
							'role_description'  => $project['role'],
						);
					}

					update_field( 'previous_projects', $projects, $candidate );
				}

				// image

				if ( 0 === $_FILES['avatar']['error'] ) {
					$image_id = self::upload_profile_image( 'avatar' );

					if ( ! is_wp_error( $image_id ) ) {
						//update_field( 'profile_image', $image_id, 'user_' . $candidate );
						update_post_meta( $candidate, '_thumbnail_id', $image_id );
					}
				}

				self::clear_form();
				//fd_log( 'Redirect' );
				wp_safe_redirect( get_permalink( self::$candidate_signup_thank_you_id ) );
				exit();
			}
			/*else {
				fd_log( 'Candidate: ' . $candidate );
			}*/
		}
		/*else {
			fd_log( self::$errors );
		}*/
	}

	private static function signon( string $user, string $pass ): WP_Error|WP_User {
		$user          = wp_signon(
			array(
				'user_login'    => sanitize_text_field( self::get_form_field( $user ) ),
				'user_password' => sanitize_text_field( self::get_form_field( $pass ) ),
				'remember'      => true,
			)
		);

		$disabled_message = get_field( 'disabled_user_message', 'option' );
		$deleted_message  = get_field( 'deleted_user_message', 'option' );
		$active           = get_field( 'account_status', 'user_' . $user->ID );

		if ( 'candidate' === $user->roles[0] && ! $active ) {
			$user = new WP_Error( 'disabled', $disabled_message );
		}

		if ( in_array( $user->roles[0], array( 'deleted-candidate', 'deleted-customer' ) ) ) {
			$user = new WP_Error( 'deleted', $deleted_message );
		}

		if ( ! is_wp_error( $user ) ) {
			wp_set_current_user( $user->ID );
		}

		return $user;
	}

	private static function do_remove_logo() : void {
		$user = wp_get_current_user();

		if ( self::is_customer() ) {
			delete_field( 'profile_image', 'user_' . $user->ID );
		} else if ( self::is_employee() ) {
			$profile_id = get_field( 'linked_profile', 'user_' . $user->ID );
			delete_post_thumbnail( $profile_id );
		}
	}

	/*private static function do_remove_account( $user_id = false, bool $permanent = false ) : void {
		require_once ABSPATH . 'wp-admin/includes/user.php';

		$user = $user_id ? self::get_user( $user_id ) : wp_get_current_user();

		if ( $permanent ) {
			//fd_log( 'deleting user: ' . $user->ID );
			wp_delete_user( $user->ID );
		} else {
			$new_role = match ( $user->roles[0] ) {
				'customer' => 'deleted-customer',
				'candidate' => 'deleted-candidate',
				default => '',
			};

			$user->set_role( $new_role );
		}

		wp_logout();
	}*/

	private static function do_remove_account() : void {
		require_once ABSPATH . 'wp-admin/includes/user.php';

		$user = wp_get_current_user();
		wp_delete_user( $user->ID );
		wp_logout();
	}

	private static function update_company_profile() : void {
		if ( wp_verify_nonce( sanitize_key( self::get_form_field('_wpnonce') ), self::$nonce_action ) ) {
			$user = wp_get_current_user();

			if ( ! self::is_form_field( 'company-name' ) ) {
				self::set_error( 'company_error', 'The company name is empty.' );
			}

			if ( ! self::is_form_field( 'email' ) ) {
				self::set_error( 'company_email_error', 'The company email is empty.' );
			} elseif ( ! self::is_valid_email( 'email' ) ) {
				self::set_error( 'company_email_error', 'Unacceptable email address' );
			}

			if ( empty( self::$errors ) ) {
				$atts = array(
					'ID'           => $user->ID,
					'user_login'   => self::get_form_field( 'email' ),
					'user_email'   => self::get_form_field( 'email' ),
					'nickname'     => self::get_form_field( 'company-name' ),
					'display_name' => self::get_form_field( 'company-name' ),
					'meta_input'   => array(
						'company_name' => self::get_form_field( 'company-name' ),
						'phone'        => self::get_form_field( 'phone' ),
						'country'      => self::get_form_field( 'country' ),
						'city'         => self::get_form_field( 'city' ),
					),
				);

				wp_insert_user( $atts );

				if ( 0 === $_FILES['profile-picture']['error'] ) {
					$image_id = self::upload_profile_image( 'profile-picture' );

					if ( ! is_wp_error( $image_id ) ) {
						update_field( 'profile_image', $image_id, 'user_' . $user->ID );
					}
				}

				self::clear_form();
				self::$profile_saved = true;
			}
		}
	}

	private static function update_candidate_profile() : void {
		if ( wp_verify_nonce( sanitize_key( self::get_form_field('_wpnonce') ), self::$nonce_action ) ) {
			$user       = wp_get_current_user();
			$profile_id = self::get_form_field( 'profile_id' );

			if ( ! self::is_form_field( 'first-name' ) ) {
				self::set_error( 'candidate_fname_error', 'The first name is empty.' );
			}

			if ( ! self::is_form_field( 'last-name' ) ) {
				self::set_error( 'candidate_lname_error', 'The last name is empty.' );
			}

			if ( ! self::is_form_field( 'email' ) ) {
				self::set_error( 'candidate_email_error', 'The email is empty.' );
			} elseif ( ! self::is_valid_email( 'email' ) ) {
				self::set_error( 'candidate_email_error', 'Unacceptable email address' );
			}

			if ( empty( self::$errors ) ) {
				$status = match ( self::get_form_field( 'status' ) ) {
					'available' => 1,
					'unavailable' => 0,
				};

				wp_insert_post(
					array(
						'ID'           => $profile_id,
						'post_type'    => 'employees',
						'post_status'  => 'publish',
						'post_title'   => self::get_form_field( 'first-name' ) . ' ' . self::get_form_field( 'last-name' ),
						'post_content' => '',
					)
				);

				acf_update_metadata( $profile_id, 'status', $status );
				acf_update_metadata( $profile_id, 'first_name', self::get_form_field( 'first-name' ) );
				acf_update_metadata( $profile_id, 'last_name', self::get_form_field( 'last-name' ) );

				acf_update_metadata( $profile_id, 'email', self::get_form_field( 'email' ) );
				acf_update_metadata( $profile_id, 'phone', self::get_form_field( 'phone' ) );
				acf_update_metadata( $profile_id, 'country', self::get_form_field( 'country' ) );
				acf_update_metadata( $profile_id, 'location', self::get_form_field( 'country' ) );
				acf_update_metadata( $profile_id, 'city', self::get_form_field( 'city' ) );
				acf_update_metadata( $profile_id, 'zip_code', self::get_form_field( 'zip-code' ) );
				acf_update_metadata( $profile_id, 'address', self::get_form_field( 'address' ) );

				$atts = wp_insert_user(
					array(
						'ID'           => $user->ID,
						'user_login'   => self::get_form_field( 'email' ),
						'user_email'   => self::get_form_field( 'email' ),
						'display_name' => self::get_form_field( 'first-name' ) . ' ' . self::get_form_field( 'last-name' ),
						'nickname'     => self::get_form_field( 'first-name' ) . ' ' . self::get_form_field( 'last-name' ),
						'first_name'   => self::get_form_field( 'first-name' ),
						'last_name'    => self::get_form_field( 'last-name' ),
					)
				);

				wp_insert_user( $atts );

				if ( 0 === $_FILES['profile-picture']['error'] ) {
					$image_id = self::upload_profile_image( 'profile-picture' );

					if ( ! is_wp_error( $image_id ) ) {
						set_post_thumbnail( $profile_id, $image_id );
					}
				}

				self::$profile_saved = true;

				self::clear_form();
			}
		}
	}

	private static function upload_profile_image( string $file_id ) : int {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$attachment_id = media_handle_upload( $file_id, 0 );

		wp_update_attachment_metadata(
			$attachment_id,
			wp_generate_attachment_metadata( $attachment_id, get_attached_file( $attachment_id ) )
		);

		return $attachment_id;
	}

	private static function get_avatar( int $id, string $type = 'user', bool $profile_form = false ) : string {
		$attr_id = ( $profile_form ? ' id="avatar-uploader-preview"' : '' );
		$src     = self::$placeholder_user_image;
		$alt     = '';

		switch ( $type ) {
			case 'user':
				$image = get_field( 'profile_image', 'user_' . $id );

				if ( $image ) {
					$src = $image['sizes']['300x300'];
					$alt = $image['alt'];
				}
			break;
			case 'profile':
				if ( has_post_thumbnail( $id ) ) {
					$image_id = get_post_thumbnail_id( $id );
					$image    = wp_get_attachment_image_src( $image_id, '300x300' );
					$src      = $image[0];
					$alt      = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
				}
			break;
		}

		return '<img' . $attr_id . ' src = "' . $src . '" alt = "' . $alt . '">';
	}

	public static function the_user_image( $user_id = false, bool $profile_form = false ) : void {
		if ( ! $user_id ) {
			$user_id = get_current_user_id();
		}

		echo self::get_avatar( $user_id, profile_form: $profile_form );
	}

	public static function the_profile_image( $profile_id = false, bool $profile_form = false ) : void {
		if ( ! $profile_id ) {
			$profile_id = get_current_user_id();
		}

		echo self::get_avatar( $profile_id, 'profile', $profile_form );
	}

	public static function has_profile_image( $profile_id = false ) : bool {
		if ( ! $profile_id ) {
			$profile_id = get_current_user_id();
		}

		return has_post_thumbnail( $profile_id );
	}

	private static function reset_errors() : void {
		self::$errors = array();
	}

	private static function clear_form() : void {
		self::$form = array();
		unset( $_POST );
	}

	private static function logged_in_redirect( string $action = 'login' ) : void {
		$user = wp_get_current_user();

		if ( current_user_can( 'edit_posts' ) ) {
			wp_safe_redirect( get_dashboard_url() );
		} elseif ( 0 !== $user->ID ) {
			switch ( $action ) {
				case 'signup':
				case 'security':
					$location = get_permalink( self::$profile_id );
					break;
				case 'login':
					if ( self::is_customer() ) {
						$ref = self::get_form_field( 'fd_redirect' );
						$location = ( $ref ? get_permalink( $ref ) : get_home_url() );
					} else {
						$location = get_permalink( self::$profile_id );
					}
					break;
			}

			wp_safe_redirect( $location );
		}

		exit();
	}

	private static function is_valid_email( $field ) : bool {
		return preg_match( '/^([a-zA-Z0-9\.\+]+@+[a-zA-Z]+(\.)+[a-zA-Z]{2,5})$/', self::get_form_field( $field ) );
	}

	private static function is_error( string $code ) : bool {
		return ! empty( self::$errors[ $code ] );
	}

	private static function the_error( string $code ) : void {
		echo self::$errors[ $code ];
	}

	private static function set_error( string $code, string $message ) : void {
		self::$errors[ $code ] = $message;
	}

	private static function is_form_field( string $field ) : ?string {
		return ! empty( self::$form[ $field ] );
	}

	private static function get_form_field( string $field ) : mixed {
		return self::$form[ $field ];
	}

	public static function get_the_form() : array {
		return self::$form;
	}

	public static function the_error_block( string $code ) : void {
		if ( self::is_error( $code ) ) {
			?>
			<span class="error"><?php self::the_error( $code ); ?></span>
			<?php
		}
	}

	public static function get_role( $user_id = false ) : string {
		$user = self::get_user( $user_id );

		return $user->exists() && $user->roles ? $user->roles[0] : 'none';
	}

	public static function is_customer( $user_id = false ) : bool {
		return ( ! is_admin() && in_array( self::get_role( $user_id ), array( 'customer', 'administrator' ) ) );
	}

	public static function is_employee( $user_id = false ) : bool {
		return 'candidate' === self::get_role( $user_id );
	}

	public static function is_subscriber( $user_id = false ) : bool {
		return 'subscriber' === self::get_role( $user_id );
	}

	public static function is_deleted( $user_id = false ) : bool {
		return in_array( self::get_role( $user_id ), array( 'deleted-candidate', 'deleted-customer' ) );
	}

	public static function is_admin( $user_id = false ) : bool {
		return 'administrator' === self::get_role( $user_id );
	}

	public static function is_favorite_employee( int $id ) : bool {
		if ( self::is_customer() ) {
			$user      = wp_get_current_user();
			$favorites = get_user_meta( $user->ID, 'fd_favorites', true );
			$arr       = explode( ',', $favorites );
			return in_array( $id, $arr );
		} else {
			return false;
		}
	}

	public static function is_employee_requested_by_user( int $id ) : bool {
		$requests = self::get_requested_employees();

		return in_array( $id, $requests );
	}

	public static function user_has_requests() : bool {
		$user     = self::get_user();
		$requests = match( true ) {
			self::is_customer() => self::get_customer_requests( $user->ID ),
			self::is_employee() => self::get_freelancer_requests( $user->ID ),
		};

		return $requests->have_posts();
	}

	public static function get_customer_requests( int $user_id, bool $ids_only = false ) : array|WP_Query {
		global $post;

		$args           = array(
			'post_type'      => 'requests',
			'posts_per_page' => - 1,
			'meta_query'     => array(
				array(
					'key'     => 'customer',
					'value'   => $user_id,
					'compare' => '=',
				),
			),
		);
		$requests       = new WP_Query( $args );
		self::$requests = $requests;
		$ids            = array();

		if ( $ids_only && $requests->have_posts() ) {
			while ( $requests->have_posts() ) {
				$requests->the_post();
				$ids[] = $post->ID;
			}

			wp_reset_postdata();

			return $ids;
		}

		return $requests;
	}

	public static function get_freelancer_requests( int $user_id ) : WP_Query {
		global $post;

		$args           = array(
			'post_type'      => 'requests',
			'posts_per_page' => - 1,
			'meta_query'     => array(
				array(
					'key'     => 'employee',
					'value'   => FD_Admin_Candidate_UI::get_linked_profile( $user_id ),
					'compare' => '=',
				),
			),
		);
		$requests       = new WP_Query( $args );
		self::$requests = $requests;

		return $requests;
	}

	public static function get_requested_employees( $user_id = false, bool $all = false ) : array {
		global $post;

		$ids    = array();
		$status = array( 'new', 'in-progress' );

		if ( $all ) {
			$status = array_keys( FD_ACF_Request_Status_Field::$all_statuses );
		}

		$orig_role = get_user_meta( $user_id, 'original_role', true );

		if ( self::is_customer() || 'customer' === $orig_role ) {
			$user = self::get_user( $user_id );
			$atts = array(
				'post_type'  => 'requests',
				'meta_query' => array(
					array(
						'key'     => 'request_status',
						'value'   => $status,
						'compare' => 'IN',
					),
					array(
						'key'     => 'customer',
						'value'   => $user->ID,
						'compare' => '=',
					),
					'relation' => 'AND',
				),
			);

			$requests = new WP_Query( $atts );

			if ( $requests->have_posts() ) {
				while ( $requests->have_posts() ) {
					$requests->the_post();
					$emp = get_field( 'employee', $post->ID );

					if ( $emp ) {
						$ids[] = $emp;
					}
				}

				wp_reset_postdata();
			}
		}

		return $ids;
	}

	public static function get_user( $user_id = false ) : WP_User {
		if ( ! $user_id ) {
			$user = wp_get_current_user();
		} else {
			$user = get_user_by( 'id', $user_id );
		}

		return $user;
	}

	private static function remove_customer_requests( int $user_id ) : void {
		$requests = self::get_customer_requests( $user_id, true );

		foreach ( $requests as $req_id ) {
			wp_trash_post( $req_id );
		}
	}

	// Forms

	public static function the_forgot_pass_form() : void {
		load_template( self::$templates_folder . 'forgot-pass.php' );
		self::reset_errors();
	}
	public static function the_login_form() : void {
		load_template( self::$templates_folder . 'login.php' );
		self::reset_errors();
	}

	public static function the_signup_form() : void {
		load_template( self::$templates_folder . 'signup.php' );
		self::reset_errors();
	}

	public static function the_company_profile_form() : void {
		global $post;

		$user = wp_get_current_user();

		set_query_var(
			'image',
			get_field( 'profile_image', 'user_' . $user->ID )
		);
		set_query_var(
			'delete_text',
			get_field( 'delete_profile_text', $post->ID )
		);
		set_query_var(
			'company_name',
			self::is_form_field( 'company-name' ) ? self::get_form_field( 'company-name' ) : get_field( 'company_name', 'user_' . $user->ID )
		);
		set_query_var(
			'email',
			self::is_form_field( 'email' ) ? self::get_form_field( 'email' ) : $user->user_email
		);
		set_query_var(
			'phone',
			self::is_form_field( 'phone' ) ? self::get_form_field( 'phone' ) : get_field( 'phone', 'user_' . $user->ID )
		);
		set_query_var(
			'country',
			self::is_form_field( 'country' ) ? self::get_form_field( 'country' ) : get_field( 'country', 'user_' . $user->ID )
		);
		set_query_var(
			'city',
			self::is_form_field( 'city' ) ? self::get_form_field( 'city' ) : get_field( 'city', 'user_' . $user->ID )
		);


		load_template( self::$templates_folder . 'company-profile.php' );

		self::reset_errors();
		self::clear_form();
	}

	public static function the_freelancer_signup_form() : void {
		load_template( self::$templates_folder . 'signup-candidate.php' );
		self::reset_errors();
	}

	public static function the_freelancer_profile_form(): void {
		$user = wp_get_current_user();

		set_query_var(
			'profile_id',
			get_field( 'linked_profile', 'user_' . $user->ID )
		);

		load_template( self::$templates_folder . 'freelancer-profile.php' );

		self::reset_errors();
		self::clear_form();
	}

}

