<?php
class FD_Admin_Candidate_UI {
	private static array  $post_types   = array(
		'not-reviewed' => 'new-candidates',
		'approved'     => 'approved-candidates',
		'rejected'     => 'rejected-candidates',
	);
	private static string $source_label = 'Freelance';
	private static string $source_name  = 'freelance';

	public static function init() : void {
		if ( is_admin() ) {
			add_action( 'add_meta_boxes', array( self::class, 'linked_pages_box' ) );
			add_filter( 'acf/update_value', array( self::class, 'filter_on_review_status_change' ), 10, 3);
		}
	}

	public static function linked_pages_box( string $post_type ) : void {
		if ( 'approved-candidates' === $post_type ) {
			add_meta_box(
				'approved_candidate_linked_pages_box',
				'Linked pages',
				array( self::class, 'render_linked_pages_box' ),
				$post_type,
				'side',
				'high'
			);
		}
	}

	public static function render_linked_pages_box( object $post ) : void {
		$linked_user    = get_post_meta( $post->ID, 'linked_user', true );
		$linked_profile = get_post_meta( $post->ID, 'linked_profile', true );
		?>
		<div class="misc-pub-section">
			<span class="dashicons dashicons-admin-users"></span>
			Linked user: <a href="<?php echo get_admin_url( path: '/user-edit.php?user_id=' . $linked_user ); ?>" target="_blank"><span id="post-status-display">#<?php echo $linked_user; ?></span></a>
				<span aria-hidden="true" class="dashicons dashicons-external"></span>
		</div>
		<div class="misc-pub-section">
			<span class="dashicons dashicons-clipboard"></span>
			Linked profile: <a href="<?php echo get_admin_url( path: '/post.php?post=' . $linked_profile . '&action=edit' ); ?>" target="_blank"><span id="post-status-display">#<?php echo $linked_profile; ?></span></a>
				<span aria-hidden="true" class="dashicons dashicons-external"></span>
		</div>
		<?php
	}

	public static function filter_on_review_status_change( $value, $post_id, $field ) : mixed {
		if ( 'review_status' === $field['name'] ) {
			$type       = get_post_type( $post_id );
			$email      = sanitize_email( get_field( 'email', $post_id ) );
			$first_name = get_field( 'first_name', $post_id );
			$last_name  = get_field( 'last_name', $post_id );
			$status     = 'available' === get_field( 'status', $post_id );
			$country    = get_field( 'country', $post_id );

			switch ( $type ) {
				case 'new-candidates':

                    switch ( $value ) {
                        case 'approved' :
	                        $linked_user     = get_post_meta( $post_id, 'linked_user', true );
	                        $linked_profile  = get_post_meta( $post_id, 'linked_profile', true );
	                        $user_created    = false;
	                        $profile_created = false;

	                        if ( ! $linked_user ) {
		                        $user_check = username_exists( $email );
		                        if ( ! $user_check ) {
			                        $pass = wp_generate_password();
			                        $user = wp_insert_user(
				                        array(
					                        'user_login'   => $email,
					                        'user_email'   => $email,
					                        'user_pass'    => $pass,
					                        'display_name' => $first_name . ' ' . $last_name,
					                        'nickname'     => $first_name . ' ' . $last_name,
					                        'first_name'   => $first_name,
					                        'last_name'    => $last_name,
					                        'role'         => 'candidate',
				                        )
			                        );

			                        if ( ! is_wp_error( $user ) ) {
				                        update_post_meta( $post_id, 'linked_user', $user );
				                        update_user_meta( $user, 'created_by_request', $post_id );
				                        acf_update_metadata( 'user_' . $user, 'account_status', true );
				                        acf_update_metadata( 'user_' . $user, FD_Requests::$requests_updated_field, 0 );
				                        $user_created = true;
			                        } else {
				                        return $value;
			                        }
		                        }
	                        }

	                        if ( ! $linked_profile ) {
		                        $args = array(
			                        'post_type'  => 'employees',
			                        'meta_key'   => 'created_by_request',
			                        'meta_value' => $post_id,
			                        'tax_query'  => array(
				                        array(
					                        'taxonomy' => 'source',
					                        'field'    => 'slug',
					                        'terms'    => 'freelance',
				                        ),
			                        )
		                        );

		                        $profile_check = new WP_Query( $args );

		                        if ( ! $profile_check->have_posts() ) {

			                        $author     = get_field( 'fastdev_portal_import_user', 'options' );
			                        $source     = term_exists( self::$source_label, 'source' );
			                        $image      = false;

			                        if ( ! $source ) {
				                        $source = wp_insert_term( self::$source_label, 'source' );
			                        }

			                        if ( has_post_thumbnail( $post_id ) ) {
				                        $image = get_post_thumbnail_id( $post_id );
			                        }

			                        $profile = wp_insert_post(
				                        array(
					                        'post_type'    => 'employees',
					                        'post_status'  => 'publish',
					                        'post_author'  => $author,
					                        'post_title'   => $first_name . ' ' . $last_name,
					                        'post_content' => '',
				                        )
			                        );

			                        if ( ! is_wp_error( $profile ) ) {
				                        wp_set_object_terms( $profile, intval( $source['term_id'] ), 'source' );
				                        set_post_thumbnail( $profile, $image );
				                        update_post_meta( $profile, 'created_by_request', $post_id );

				                        acf_update_metadata( $profile, 'status', $status );
				                        acf_update_metadata( $profile, 'first_name', $first_name );
				                        acf_update_metadata( $profile, 'last_name', $last_name );

				                        acf_update_metadata( $profile, 'email', $email );
				                        acf_update_metadata( $profile, 'phone', get_field( 'phone', $post_id ) );
				                        acf_update_metadata( $profile, 'country', $country );
				                        acf_update_metadata( $profile, 'location', $country );
				                        acf_update_metadata( $profile, 'city', get_field( 'city', $post_id ) );
				                        acf_update_metadata( $profile, 'zip_code', get_field( 'zip_code', $post_id ) );
				                        acf_update_metadata( $profile, 'address', get_field( 'address', $post_id ) );

				                        acf_update_metadata( $profile, 'skills', get_field( 'skills', $post_id ) );
				                        acf_update_metadata( $profile, 'previous_projects', get_field( 'previous_projects', $post_id ) );

				                        acf_update_metadata( $profile, 'employee_source', self::$source_name );


				                        update_post_meta( $post_id, 'linked_profile', $profile );

				                        $profile_created = true;
			                        }
		                        }
	                        }

	                        if ( $user_created && $profile_created ) {
		                        acf_update_metadata( 'user_' . $user, 'linked_profile', $profile );
		                        acf_update_metadata( $profile, 'linked_user', $user );

		                        $fields = array(
			                        'full-name' => $first_name . ' ' . $last_name,
			                        'username'  => $email,
			                        'email'     => $email,
			                        'password'  => $pass,
		                        );

		                        $sub = new FD_Email_Candidate_Approved( $fields );
		                        $sub->send();
	                        }
                            break;
                        case 'rejected' :
	                        $fields = array(
		                        'full-name' => $first_name . ' ' . $last_name,
		                        'email'     => $email,
	                        );

	                        $sub = new FD_Email_Candidate_Rejected( $fields );
	                        $sub->send();
                            break;
                    }

					self::change_post_type( $post_id, $value );

					break;
				case 'approved-candidates':
				case 'rejected-candidates':
					break;
			}

			self::change_post_type( $post_id, $value );
		}

		return $value;
	}

	public static function get_linked_user( int $profile_id ) : ?int {
		return get_field( 'linked_user', $profile_id );
	}

	public static function get_linked_profile( int $user_id ) : ?int {
		return get_field( 'linked_profile', 'user_' . $user_id );
	}

	private static function change_post_type( $post_id, $value ) : void {
		$post_type = self::$post_types[ $value ];

		wp_insert_post(
			array(
				'ID'         => $post_id,
				'post_type'  => $post_type,
				'post_title' => get_the_title( $post_id ),
			)
		);
	}
}