<?php
class FD_Import_Old {
	const TOKEN_API_ENDPOINT        = 'https://auth.fastdev.se/connect/token';
	const LIST_API_ENDPOINT_LANDING = 'https://dev-portal.fastdev.se/api/employees/landing/available';
	const SEARCH_API_ENDPOINT       = 'https://dev-portal.fastdev.se/api/employees/landing/search';
	const DETAILS_API_ENDPOINT      = 'https://portal.fastdev.se/api/resume-api/resources/old/';
	const PORTAL_API_SECRET         = '7DYsUzDaWVoXB/hCvUSd4Pyq8z8Tg34R00pshNT3bvQ=';
	private static string $token    = '';

	public static function init() : void {
		self::set_token();
	}

	private static function set_token() : void {
		$data        = self::request( 'token' );
		self::$token = $data->access_token;
	}

	public static function prepare_employee_json() : void {
		$list              = self::request( 'list_landing' );
		$employees         = array();
		$positions_to_show = array(
			'JavaScript',
			'.Net',
			'C#',
			'PHP',
			'Java',
			'Python',
			'C++',
			'iOS',
			'Android',
		);

		foreach ( $list as $item ) {
			if ( ! empty( $item->email ) ) {
				$more   = self::request( 'details', $item->email );
				$skills = array();

				if ( false !== $more && isset( $more->skills ) && ! empty( $more->skills ) ) {
					foreach ( $more->skills as $skill ) {
						$skills[ $skill->id ] = $skill->tags;
					}
				}

				if ( ! empty( $skills ) && isset( $skills['languages'] ) && ( in_array( $item->position, $positions_to_show, true ) || array_intersect( $positions_to_show, $skills['languages'] ) ) && 'DevOps' !== $item->position ) {
					$name_arr = explode( ' ', $more->name );
					$projects = array();

					if ( ! empty( $more->assignments ) ) {
						foreach ( $more->assignments as $project ) {
							$projects[] = self::array_to_class(
								array(
									'name'        => $project->title,
									'description' => $project->description,
								)
							);
						}
					}

					$employees[] = self::array_to_class(
						array(
							'id'          => $more->id,
							'name'        => $name_arr[0] . ' ' . $name_arr[1][0] . '.',
							//'tags'        => $more->tags,
							//'technologies' => $more->technologies,
							//'location'    => $item->location,
							//'title'       => $item->title . ' ' . $item->position . ( $more->position !== $item->position ? ' ' . $more->position : '' ),
							'title'       => $item->position . ( $more->position !== $item->position ? ' ' . $more->position : '' ),
							'image'       => 'https://portal.fastdev.se/api/avatars-api/' . $item->email . '/?size=100',
							'description' => preg_replace( '/(\\r\\n)+/', '<br/>', $more->general ),
							'skills'      => $skills,
							'projects'    => $projects,
						)
					);
				}
			}
		}

		$employees = str_replace( array( '\/', '\u2013' ), array( '/', '-' ), wp_json_encode( $employees ) );

		header( 'Content-type: application/json' );
		header( 'Content-Disposition: attachment; filename="employees.json"' );

		echo $employees;
	}

	public static function prepare_filters_json() : void {
		$list    = self::request( 'list_landing' );
		$filters = array();

		foreach ( $list as $item ) {
			if ( ! empty( $item->email ) ) {
				$more = self::request( 'details', $item->email );

				if ( false !== $more && isset( $more->skills ) && ! empty( $more->skills ) ) {
					foreach ( $more->skills as $skill ) {
						if ( ! isset( $filters[ $skill->id ] ) ) {
							$filters[ $skill->id ] = array();
						}

						foreach ( $skill->tags as $tag ) {
							if ( ! in_array( $tag, $filters[ $skill->id ], true ) ) {
								$filters[ $skill->id ][] = $tag;
							}
						}
					}
				}
			}
		}

		header( 'Content-type: application/json' );
		header( 'Content-Disposition: attachment; filename="filters.json"' );

		echo wp_json_encode( $filters );
	}

	public static function get_employees() : void {
		$list = self::request( 'search' );

		foreach ( $list as $item ) {
			echo '<pre>' . var_export( $item, true ) . '</pre><br><br>';
		}
	}

	private static function request( string $type, string $email = '' ) {
		$data = array();

		switch ( $type ) {
			case 'token':
				$args = array(
					'headers' => array(
						'Cache-Control' => 'no-cache',
						'Content-type'  => 'application/x-www-form-urlencoded',
					),
					'body'    => array(
						'grant_type'    => 'client_credentials',
						'client_id'     => 'external',
						'client_secret' => self::PORTAL_API_SECRET,
						'scope'         => 'portal',
					),
				);
				$data = wp_remote_post( self::TOKEN_API_ENDPOINT, $args );
				break;
			case 'list_landing':
				$args = array(
					'headers' => array(
						'Cache-Control' => 'no-cache',
						'Authorization' => 'Bearer ' . self::$token,
					),
				);
				$data = wp_remote_get( self::LIST_API_ENDPOINT_LANDING, $args );
				break;
			case 'details':
				$args = array(
					'headers' => array(
						'Cache-Control' => 'no-cache',
						'Authorization' => 'Bearer ' . self::$token,
					),
				);
				$data = wp_remote_get( self::DETAILS_API_ENDPOINT . $email, $args );

				/*if ( 404 === $data['response']['code'] ) {
					ChromePhp::warn( 'No detailed info for ' . $email . 'found' );
				}*/

				break;
			case 'search':
				$body = new stdClass();

				$body->skills = array();
				$body->size   = 5;

				$args = array(
					'headers' => array(
						'Cache-Control' => 'no-cache',
						'Content-type'  => 'application/json',
						'Authorization' => 'Bearer ' . self::$token,
					),
					'body'    => wp_json_encode( $body ),
				);
				$data = wp_remote_post( self::SEARCH_API_ENDPOINT, $args );

				break;
		}

		return ( ! is_wp_error( $data ) ? json_decode( $data['body'] ) : false );
	}

	private static function array_to_class( array $array ) : object {
		$obj = new stdClass();

		foreach ( $array as $k => $v ) {
			$obj->$k = $v;
		}

		return $obj;
	}
}
