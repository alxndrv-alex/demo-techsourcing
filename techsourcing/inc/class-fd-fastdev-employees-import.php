<?php
class FD_Fastdev_Employees_Import extends FD_Externals_Import {
	const TOKEN_API_ENDPOINT = 'https://auth.fastdev.se/connect/token';
	//const API_ENDPOINT       = 'https://dev-portal.fastdev.se/api/employees/landing/techsourcing';
	const API_ENDPOINT      = 'https://portal.fastdev.se/api/employees/landing/search';
	const PORTAL_API_SECRET = '7DYsUzDaWVoXB/hCvUSd4Pyq8z8Tg34R00pshNT3bvQ=';

	private static string $token          = '';
	private static string $source_name    = 'fastdev-portal';
	private static string $source_label   = 'FastDev Portal';
	private static string $post_type      = 'employees';
	private static array $employees       = array();

	private static array $profiles        = array();
	private static int $image_placeholder = 0;
	public static function init() {
		add_action( 'wp', array( self::class, '__hook_wp' ) );
		add_action( 'init', array( self::class, '__hook_init' ) );

		if ( get_field( 'fd_import_automatically', 'option' ) ) {
			$schedule = get_field( 'fd_import_schedule', 'option' );

			if ( $schedule && ! wp_next_scheduled( 'fd-portal-import' ) ) {
				wp_schedule_event( time(), $schedule, 'fd-portal-import' );
			}
		}

		self::$image_placeholder = get_field( 'fd_import_image_placeholder', 'options' );
	}
	private static function set_token() : void {
		$args        = array(
			'timeout'  => 6000,
			'headers'  => array(
				'Cache-Control' => 'no-cache',
				'Content-type'  => 'application/x-www-form-urlencoded',
			),
			'body'     => array(
				'grant_type'    => 'client_credentials',
				'client_id'     => 'external',
				'client_secret' => self::PORTAL_API_SECRET,
				'scope'         => 'portal',
			),
		);
		$data        = self::request( self::TOKEN_API_ENDPOINT, 'post', $args );
		self::$token = $data->access_token;
	}

	/********************/
	/*  PUBLIC METHODS  */
	/********************/

	public static function __hook_wp() : void {
		if ( ! is_admin() && isset( $_GET['fd_action'] ) ) {

			switch ( $_GET['fd_action'] ) {
				case 'import':
					add_filter(
						'http_request_timeout',
						function () {
							return 600;
						}
					);
					add_filter( 'https_ssl_verify', '__return_false' );
					self::set_token();
					self::import();
					self::set_inactive();
					break;
				case 'clean_all':
					self::clean_all();
					break;
				case 'clean_terms':
					self::clean_terms();
					break;
				case 'clean_employees':
					self::clean_employees();
					break;
				case 'list_all_titles':
					self::list_titles();
					break;
				case 'test':
					self::get_media_id_by_name( 'Alena_Timofeeva' );
					break;
			}

			exit;
		}
	}

	public static function __hook_init() : void {
		add_action( 'fd-portal-import', array( self::class, 'do_on_schedule' ), 10 );
	}

	public static function do_on_schedule() {
		add_filter(
			'http_request_timeout',
			function () {
				return 600;
			}
		);
		add_filter( 'https_ssl_verify', '__return_false' );
		self::set_token();
		self::import();
		self::set_inactive();
	}


	/*********************/
	/*  PRIVATE METHODS  */
	/*********************/

	private static function list_titles() : void {
		$args  = array(
			'post_type'      => self::$post_type,
			'post_status'    => 'any',
			'posts_per_page' => -1,
		);
		$posts = new WP_Query( $args );

		if ( $posts->have_posts() ) {
			foreach ( $posts->posts as $p ) {
				$title = get_post_meta( $p->ID, 'professional_title', true );
				echo_dbg( $title );
			}
		}
	}
	private static function import() : void {
		set_time_limit( 0 );

		$source = term_exists( self::$source_label, 'source' );
		if ( ! $source ) {
			$source = wp_insert_term( self::$source_label, 'source' );
		}

		$import_author = get_field( 'fastdev_portal_import_user', 'options' );

		$body = new stdClass();

		$body->skills = array();
		$body->size   = 100;

		$args = array(
			'headers' => array(
				'timeout'       => 6000,
				'Cache-Control' => 'no-cache',
				'Content-type'  => 'application/json',
				'Authorization' => 'Bearer ' . self::$token,
			),
			'body'    => wp_json_encode( $body ),
		);
		$list = self::request( self::API_ENDPOINT, 'post', $args );

		if ( is_array( $list->result ) ) {
			self::$employees = $list->result;
		} else {
			echo_dbg( $list );
		}

		if ( is_array( $list->profiles ) && ! empty( $list->profiles ) ) {
			foreach ( $list->profiles as $profile ) {
				self::$profiles[$profile->id] = $profile->name;
			}
		}

		foreach ( self::$employees as $emp ) {

			if ( 'Russia' === trim( $emp->location ) && (array) $emp->profiles ) {
				$employee = self::get_employee_id( $emp->id );

				//echo_dbg( $employee );

				// Custom post

				$args = array(
					'post_type'    => self::$post_type,
					'post_status'  => 'publish',
					'post_author'  => $import_author,
					'post_title'   => $emp->name,
					'post_content' => '',
				);

				if ( false !== $employee ) {
					$args['ID'] = $employee;
				}

				$new_id = wp_insert_post( $args );

				// Custom fields

				acf_update_metadata( $new_id, 'employee_source', self::$source_name );
				acf_update_metadata( $new_id, 'source_id', $emp->id );
				acf_update_metadata( $new_id, 'description', $emp->description );

				// Projects

				$projects = array();

				foreach ( $emp->projects as $p ) {
					$atts = explode( ', ', $p->name );

					if ( ! empty( $atts ) ) {
						$projects[] = array(
							'field_630c41b888ca5' => $atts[1] ?? 'No project name',
							'field_630c41c788ca6' => $atts[0] ?? 'No project dates',
							'field_630c495988ca8' => $p->description,
						);
					}
				}

				update_field( 'field_630c418188ca4', $projects, $new_id );

				// Skills

				if ( ! empty( $emp->skills ) ) {
					foreach ( $emp->skills as $skill ) {
						$terms    = array();
						$tax_name = TAXONOMY_ALIASES[ $skill->id ] ?? $skill->id;
						foreach ( $skill->tags as $tag ) {
							$terms[] = $tag;
						}

						wp_set_object_terms( $new_id, $terms, $tax_name );
					}
				}

				// Source of employees

				wp_set_object_terms( $new_id, intval( $source['term_id'] ), 'source' );

				// Role

				//wp_set_object_terms( $new_id, $emp->title, 'role' );

				// Profiles

				$terms = array();
				foreach ( $emp->profiles as $profile => $score ) {
					$terms[] = self::$profiles[ $profile ];
				}

				wp_set_object_terms( $new_id, $terms, 'profile' );

				// Internal title

				wp_set_object_terms( $new_id, $emp->internal_title, 'internal_title' );

				// Image

				$name = null;
				preg_match( '/https:\/\/portal.fastdev.se\/api\/avatars-api\/(.*)@fastdev\.se\/\?size=100/', $emp->image, $name );
				$name = str_replace( '.', ' ', $name[1] );
				$name = ucwords( $name );
				$name = str_replace( ' ', '_', $name );

				$file    = get_stylesheet_directory() . '/images/employee_avatars/' . $name . '.png';
				$img_url = false;

				if ( file_exists( $file ) ) {
					$img_url = get_stylesheet_directory_uri() . '/images/employee_avatars/' . $name . '.png';

					if ( LOC_ENV ) {
						$img_url = str_replace( 'https://', 'http://', $img_url );
					}

				} else {
					$url  = str_replace( 'size=100', 'size=300', $emp->image );
					$test = wp_remote_get( $url );

					if ( 200 === $test['response']['code'] ) {
						$img_url = $url;
					}
				}

				if ( $img_url ) {
					$img_id = self::external_image_to_media( $img_url, $new_id, $name );

					if ( $img_id ) {
						update_post_meta( $new_id, '_thumbnail_id', $img_id );
					}
				} else {
					update_post_meta( $new_id, '_thumbnail_id', self::$image_placeholder );
				}
			}
		}
	}

	private static function is_media_exists( string $filename ) : bool {
		global $wpdb;
		$test = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(meta_id) AS 'count' FROM $wpdb->postmeta WHERE meta_value LIKE %s;", '%/' . $wpdb->esc_like( basename( $filename ) ) ) );

		return (bool) $test;
	}

	private static function get_media_id_by_name( string $name ) : mixed {
		$args  = array(
			'post_type'     => 'attachment',
			'post_per_page' => 1,
			'name'          => $name,
		);
		$media = new WP_Query( $args );

		if ( $media->have_posts() ) {
			return $media->posts[0];
		} else {
			return false;
		}
	}

	private static function set_inactive() : void {
		//echo_dbg( 'SET INACTIVE BEGINS HERE' );

		$args               = array(
			'post_type'      => self::$post_type,
			'posts_per_page' => - 1,
			'tax_query'      => array(
				array(
					'taxonomy' => 'source',
					'terms'    => self::$source_name,
					'field'    => 'slug',
				)
			),
		);
		$existing_employees = get_posts( $args );

		foreach ( $existing_employees as $ex_emp ) {
			$ex_id          = get_post_meta( $ex_emp->ID, 'source_id', true );
			$keep_published = false;

			foreach ( self::$employees as $new_emp ) {
				if ( $new_emp->id === $ex_id ) {
					//echo_dbg( 'Existing ID = ' . $ex_id . ', New ID = ' . $new_emp->id );
					$keep_published = true;
				}
			}

			if ( ! $keep_published ) {
				//echo_dbg( 'Employee ' . $ex_emp->ID . ' has been unpublished' );
				$unpublish = wp_update_post(
					array(
						'ID'          => $ex_emp->ID,
						'post_status' => 'draft',
					),
					true
				);

				//echo_dbg( $unpublish );
			}
		}
	}

	private static function get_employee_id( int $internal_id ): int|false {
		$args  = array(
			'post_type'      => self::$post_type,
			'post_status'    => array( 'publish', 'pending', 'draft' ),
			'posts_per_page' => 1,
			'meta_query'     => array(
				array(
					'key'   => 'source_id',
					'value' => $internal_id,
				),
				array(
					'key'   => 'employee_source',
					'value' => self::$source_name,
				),
				'relation' => 'AND',
			),
		);
		$posts = new WP_Query( $args );

		if ( $posts->have_posts() ) {
			return $posts->posts[0]->ID;
		} else {
			return false;
		}
	}

	private static function external_image_to_media( $url, int $employee_id = 0, string $name = '' ): mixed {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$from_portal = false;

		if ( str_contains( $url, '@fastdev.se/?size=300' ) ) {
			$filename    = $name . '.jpg';
			$from_portal = true;
		} else {
			$filename = $name . '.png';
		}

		$img_id = false;
		$img    = self::get_media_id_by_name( $name );

		if ( $img && $img->post_parent === $employee_id ) {
			return $img->ID;
		} else {
			if ( $from_portal ) {
				$temp_file = download_url( $url );

				if ( ! is_wp_error( $temp_file ) ) {
					$file      = array(
						'name'     => $filename,
						'type'     => 'image/jpeg',
						'tmp_name' => $temp_file,
						'error'    => 0,
						'size'     => filesize( $temp_file ),
					);
					$overrides = array(
						'test_form' => false,
						'test_size' => true,
					);

					$results = wp_handle_sideload( $file, $overrides );

					if ( ! empty( $results['error'] ) ) {
						echo_dbg( $results['error'] );
					} else {
						$filename   = $results['file'];
						$type       = $results['type'];
						$attachment = array(
							'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $filename ) ),
							'post_mime_type' => $type,
							'post_status'    => 'inherit',
							'post_content'   => '',
						);
						$img_id     = wp_insert_attachment( $attachment, $filename, $employee_id );

					}
				} else {
					echo_dbg( $temp_file );
				}
			} else {
				$img_id = media_sideload_image( $url, $employee_id, null, 'id' );
			}
		}

		if ( $img_id && ! is_wp_error( $img_id ) ) {
			$img_data = wp_generate_attachment_metadata( $img_id, get_attached_file( $img_id ) );
			wp_update_attachment_metadata( $img_id, $img_data );
			//echo_dbg( 'Image was successfully updated: ' . $url );
		} else {
			if ( false === $img_id ) {
				echo_dbg( 'Seems like media is already exists: ' . $url );
			} else {
				echo_dbg( $url );
				echo_dbg( $img_id );
			}
		}

		return $img_id;
	}

	private static function clean_all(): void {
		self::clean_employees();
		self::clean_terms();
	}

	private static function clean_terms(): void {
		$taxonomies = array_keys( TAXONOMIES );

		foreach ( $taxonomies as $tax ) {
			$terms = get_terms(
				array(
					'taxonomy'   => $tax,
					'hide_empty' => false,
					'fields'     => 'ids',
				)
			);

			if ( ! empty( $terms ) ) {
				foreach ( $terms as $term_id ) {
					wp_delete_term( $term_id, $tax );
				}
			}
		}

		/*$terms = get_terms(
			array(
				'taxonomy'   => 'source',
				'hide_empty' => false,
				'fields'     => 'ids',
			)
		);

		if ( ! empty( $terms ) ) {
			foreach ( $terms as $term_id ) {
				wp_delete_term( $term_id, 'source' );
			}
		}*/
	}

	private static function clean_employees(): void {
		$args  = array(
			'post_type'      => self::$post_type,
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'tax_query'      => array(
				array(
					'taxonomy' => 'source',
					'field'    => 'slug',
					'terms'    => self::$source_name,
				),
			),
		);
		$posts = new WP_Query( $args );

		if ( $posts->have_posts() ) {
			foreach ( $posts->posts as $p ) {
				$img = get_post_thumbnail_id( $p->ID );

				if ( $img !== self::$image_placeholder ) {
					wp_delete_attachment( $img, true );
				} else {
					echo_dbg( $img . ' is a placeholder!' );
				}

				wp_delete_post( $p->ID );
			}
		}
	}
}
