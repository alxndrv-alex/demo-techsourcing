<?php
show_admin_bar( false );

// Specify styles for .btn as in file styles.css
FD_TinyMCE::add_editor_styles( '.btn', '' );

// Specify styles for login page
FD_Login_Style::set( 'color', '#000' );
FD_Login_Style::set( 'btn_color', '#FFF !important' );
FD_Login_Style::set( 'btn_bg', '#b0006e' );
FD_Login_Style::add(
	'.login #login_error, .login .message, .login .success {
		border-left: 4px solid #b0006e;
	}
	.login input[type=password]:focus, .login input[type=text]:focus {
		border-color: #b0006e;
	}
	.login .dashicons-visibility:before {
		color: #b0006e;
	}'
);

add_role( 'customer', 'Customer', get_role( 'subscriber' )->capabilities );
add_role( 'candidate', 'Candidate', get_role( 'subscriber' )->capabilities );
add_role( 'deleted-candidate', 'Deleted Candidate' );
add_role( 'deleted-customer', 'Deleted Customer' );


// Add custom post types
FD_CPT::add(
	'employees',
	array(
		'public'       => true,
		'single_label' => 'Employee',
		'plural_label' => 'Employees',
		'has_archive'  => false,
		'show_in_rest' => true,
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'menu_icon'    => 'dashicons-id-alt',
	)
);

const TAXONOMY_ALIASES = array(
	'libraries_technologies_frameworks'  => 'libs_techs_framvs',
	'frontend_technologies_and_tools'    => 'front_techs_tools',
	'techniques_technologies_and_tools'  => 'techniqs_techs_tools',
	'system_administration_unix_linux'   => 'sys_admin_unix_linx',
	'system_administration_windows'      => 'sys_admin_win',
	'system_administration_hardware'     => 'sys_admin_hard',
	'application_servers_and_middleware' => 'app_servs_mw',
	'testing_methodologes_and_skills'    => 'test_methds_skills',
);
const TAXONOMIES       = array(
	 // All skills from the portal
	'languages'               => 'Languages',
	'libs_techs_framvs'       => 'Libraries, Technologies, Frameworks',
	'front_techs_tools'       => 'Frontend technologies and tools',
	'techniqs_techs_tools'    => 'Techniques technologies and tools',
	'environments'            => 'Environments',
	'vcs'                     => 'Version Control Systems',
	'issue_tracking_systems'  => 'Issue Tracking Systems',
	'dba'                     => 'Databases',
	'building_tools'          => 'Building Tools',
	'sys_admin_unix_linx'     => 'System Administration - Unix, Linux',
	'sys_admin_win'           => 'System Administration - Windows',
	'sys_admin_hard'          => 'System Administration - Hardware',
	'ide'                     => 'IDE',
	'os'                      => 'OS',
	'app_servs_mw'            => 'Application Servers and Middleware',
	'virtualization_tools'    => 'Virtualization Tools',
	'test_methds_skills'      => 'Testing Methodologies And Skills',
	'test_management_systems' => 'Test Management Systems',
	// Permanent taxonomies
	//'source'                  => 'Source',
	//'role'                    => 'Role',
	'internal_title'          => 'Internal Title',
);

foreach ( TAXONOMIES as $slug => $label ) {
	FD_Tax::add(
		$slug,
		array(
			'public'             => true,
			'publicly_queryable' => false,
			'object_type'        => 'employees',
			'hierarchical'       => true,
			'single_label'       => $label,
			'plural_label'       => $label,
		)
	);
}

FD_Tax::add(
	'source',
	array(
		'public'             => true,
		'publicly_queryable' => false,
		'object_type'        => 'employees',
		'hierarchical'       => true,
		'single_label'       => 'Source',
		'plural_label'       => 'Source',
	)
);

FD_Tax::add(
	'profile',
	array(
		'public'             => true,
		'publicly_queryable' => false,
		'object_type'        => 'employees',
		'hierarchical'       => true,
		'single_label'       => 'Profile',
		'plural_label'       => 'Profile',
	)
);

FD_CPT::add(
	'new-candidates',
	array(
		'public'      => false,
		'has_archive' => false,
		'supports'    => array( 'title', 'thumbnail', 'page-attributes' ),
		'menu_icon'   => 'dashicons-businessman',
		'labels'      => array(
			'menu_name'     => 'Candidates',
			'all_items'     => 'For review',
			'singular_name' => 'Candidate',
		),
	)
);

FD_CPT::add(
	'approved-candidates',
	array(
		'public'       => false,
		'has_archive'  => false,
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'labels'       => array(
			'menu_name'     => 'Approved',
			'all_items'     => 'Approved',
			'singular_name' => 'Approved Candidate',
		),
		'show_in_menu' => 'edit.php?post_type=new-candidates',
	)
);

FD_CPT::add(
	'rejected-candidates',
	array(
		'public'       => false,
		'has_archive'  => false,
		'supports'     => array( 'title', 'thumbnail', 'page-attributes' ),
		'labels'       => array(
			'menu_name'     => 'Rejected',
			'all_items'     => 'Rejected',
			'singular_name' => 'Rejected Candidate',
		),
		'show_in_menu' => 'edit.php?post_type=new-candidates',
	)
);

FD_CPT::add(
	'requests',
	array(
		'public'              => false,
		'has_archive'         => false,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'supports'            => array( 'title' ),
		'menu_icon'           => 'dashicons-clipboard',
		'single_label'        => 'Request',
		'plural_label'        => 'Requests',
	)
);

add_admin_column(
	'Type',
	'requests',
	function( $post_id ) {
		echo ucfirst( get_field( 'type', $post_id ) );
	},
	'type'
);

add_admin_column(
	'Status',
	'requests',
	function( $post_id ) {
		$val   = get_field( 'request_status', $post_id );
		echo ( 'none' !== $val ? FD_ACF_Request_Status_Field::$all_statuses[ $val ] : $val );
	},
	'request_status'
);

add_admin_column(
	'Customer',
	'requests',
	function( $post_id ) {
		$user_id = get_field( 'customer', $post_id );

		if ( $user_id ) {
			$user = get_user_by( 'id', $user_id );
			echo '<a href="' . get_dashboard_url( 0, 'user-edit.php' ) . '?user_id=' . $user->ID . '" target="_blank">' . $user->get( 'display_name' ) . '</a>';
		}
	},
	'customer'
);

// Add menus
FD_Nav::add( 'Header Menu' );

// Add image sizes
FD_Images::add_size( '17x0' );
FD_Images::add_size( '360x0' );
FD_Images::add_size( '1033x0' );
FD_Images::add_size( '1420x0' );

FD_Images::add_size( '0x50' );
FD_Images::add_size( '0x75' );

FD_Images::add_size( '54x54' );
FD_Images::add_size( '80x80' );
FD_Images::add_size( '300x300' );
FD_Images::add_size( '342x342' );

function get_filters( bool $short = true, bool $no_categories = false ) : array {
	$array = array(
		'languages'  => get_terms(
			array(
				'taxonomy'   => 'languages',
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		),
		'frameworks' => get_terms(
			array(
				'taxonomy'   => 'libs_techs_framvs',
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		),
		'profile'       => get_terms(
			array(
				'taxonomy'   => 'profile',
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		),
		'db'         => get_terms(
			array(
				'taxonomy'   => 'dba',
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		),
	);

	$filters = array();

	if ( $short ) {
		foreach ( $array as $k => $f ) {
			$filters[ $k ] = array_slice( $f, 0, 15 );
		}
	} else {
        if ( $no_categories ) {
            foreach ( $array as $term ) {
                $filters = array_merge( $filters, $term );
            }
        } else {
	        $filters = $array;
        }
	}

	return $filters;
}

function format_wizard_value( $val ) : string {
	$val = strtolower( $val );
	$val = str_replace( array( ' ', '_' ), '-', $val );
	$val = str_replace( array( '`', '’', '␙' ), '', $val );
	return $val;
}

function echo_roles_string( int $employee_id ) : void {
	echo get_roles_string( $employee_id );
}

function get_roles_string( int $employee_id ) : string {
	$roles       = wp_get_post_terms( $employee_id, 'role' );
	$roles_array = array();
	if ( count( $roles ) > 0 ) {
		foreach ( $roles as $role ) {
			$roles_array[] = $role->name;
		}
	}

	return implode( ', ', $roles_array );
}

function echo_profiles_string( int $employee_id ) : void {
	echo get_profiles_string( $employee_id );
}

function get_profiles_string( int $employee_id ) : string {
	$roles       = wp_get_post_terms( $employee_id, 'profile' );
	$roles_array = array();
	if ( count( $roles ) > 0 ) {
		foreach ( $roles as $role ) {
			$roles_array[] = $role->name;
		}
	}

	return implode( ', ', $roles_array );
}

function get_employee_short_description( $employee_id, $length ) : string {
	return substr( get_field( 'description', $employee_id, false ), 0, $length );
}

function test_send() : void {
	$atts['your-name'] = 'Alex 11';
	$atts['phone']     = '12243563';
	$atts['email']     = 'test@test.com';
	$atts['phone']     = '1245566';
    $atts['your-subject'] = 'Testing form submission';

    $res  = new FD_Email_Test( $atts );
    $test = $res->send();
}

if ( isset( $_GET['test-form'] ) && $_GET['test-form'] ) {
    test_send();
}

function the_profile_skills( $skills ) : void {
	$content  = '';
	$template = '<div id="skill-block-%ID%" data-skill-block="%ID%" class="skill-block dynamic-block">
			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="profession-%ID%">Profession</label>
				<input id="profession-%ID%" class="input" type="text"
					   name="skills[%ID%][profession]"
					   value="%PROFESSION%"
					   required 
					   readonly 
				/>
			</div>

			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="platforms-%ID%">Platforms</label>
				<input id="platforms-%ID%" class="input" type="text"
					   name="skills[%ID%][platforms]"
					   value="%PLATFORMS%"
					   readonly
				/>
			</div>

			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="languages-%ID%">Languages</label>
				<input id="languages-%ID%" class="input" type="text"
					   name="skills[%ID%][languages]"
					   value="%LANGUAGES%"
					   readonly
				/>
			</div>

			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="framework-%ID%">Framework</label>
				<input id="framework-%ID%" class="input" type="text"
					   name="skills[%ID%][framework]"
					   value="%FRAMEWORK%"
					   readonly
				/>
			</div>

			<div class="create-candidate-account-content-row" data-skill-block-remove="%ID%" style="display: none">
				<a class="subtitle subtitle-red" href="#"
				   onClick="event.preventDefault(); removeSkill(%ID%);">
					Remove profession
				</a>
			</div>
		</div>';

	if ( $skills ) {
		foreach ( $skills as $i => $skill ) {
			$k = $i + 1;

			$content .= str_replace(
				array(
					'%ID%',
					'%PROFESSION%',
					'%PLATFORMS%',
					'%LANGUAGES%',
					'%FRAMEWORK%',
				),
				array(
					$k,
					$skill['profession'],
					$skill['platforms'],
					$skill['languages'],
					$skill['frameworks'],
				),
				$template
			);
		}
	} else {
		$content .= str_replace(
			array(
				'%ID%',
				'%PROFESSION%',
				'%PLATFORMS%',
				'%LANGUAGES%',
				'%FRAMEWORK%',
			),
			array(
				1,
				'',
				'',
				'',
				'',
			),
			$template
		);
	}

	echo $content;
}

function the_profile_projects( $projects ) : void {
	$content  = '';
	$template = '<div id="project-block-%ID%" data-project-block="%ID%" class="project-block dynamic-block">
				<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
					<label for="title-%ID%">Project title</label>
					<input id="title-%ID%" class="input" type="text"
						   name="projects[%ID%][title]"
						   value="%TITLE%"
						   readonly
					/>
				</div>

				<div class="create-candidate-account-content-row create-candidate-account-content-wrap period-row">
					<label for="period-%ID%">Period</label>
					<div class="period-container">
						<input id="period-%ID%"
							   class="input input-date"
							   type="date"
							   name="projects[%ID%][start-date]"
							   value="%START-DATE%"
							   readonly
						/>
						<label for="period-%ID%-end-date"> - </label>
						<input id="period-%ID%-end-date"
							   class="input input-date"
							   type="date"
							   name="projects[%ID%][end-date]"
							   value="%END-DATE%"
							   readonly
						/>
					</div>
				</div>

				<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
					<label for="role-%ID%">Your role description</label>
					<input id="role-%ID%"
						   class="input"
						   type="text"
						   name="projects[%ID%][role]"
						   value="%ROLE%"
						   readonly
					/>
				</div>

				<div class="create-candidate-account-content-row" data-project-block-remove="%ID%" style="display: none;">
					<a class="subtitle subtitle-red" href="#" onClick="event.preventDefault(); removeProject(%ID%);">
						Remove project
					</a>
				</div>
			</div>';

	if ( $projects ) {
		foreach ( $projects as $i => $project ) {
			$k     = $i + 1;
			$dates = explode( ' - ', $project['period'] );

			$content .= str_replace(
				array(
					'%ID%',
					'%TITLE%',
					'%START-DATE%',
					'%END-DATE%',
					'%ROLE%',
				),
				array(
					$k,
					$project['project_title'],
					$dates[0],
					$dates[1],
					$project['role_description'],
				),
				$template
			);
		}
	} else {
		$content .= str_replace(
			array(
				'%ID%',
				'%TITLE%',
				'%START-DATE%',
				'%END-DATE%',
				'%ROLE%',
			),
			array(
				1,
				'',
				'',
				'',
				'',
			),
			$template
		);
	}

	echo $content;
}

function the_profile_saved_msg( $show = false ) : void {
	?>
	<div class="saved_label<?php echo ( $show ? ' show' : '' ); ?>">Your profile has been updated.</div>
<?php
}

function the_back_button() : void {
    $referer = wp_get_referer();

	if ( ( FD_Users::is_employee() && $referer === get_permalink( FD_Users::$login_id ) ) || ( isset( $_COOKIE['just_logged_in_with_google'] ) && 1 == $_COOKIE['just_logged_in_with_google'] ) ) {
		$referer = get_permalink( FD_Users::$requests_id );
	}

	$url = match ( $referer ) {
		false, '' => get_home_url(),
		default   => $referer,
	};
	?>
	<a href="<?php echo $url; ?>">
		<i class="icon icon-chevron-left"></i>
		<span>Back</span>
	</a>
	<?php
}

function get_referer_employee_id() : string | false {
	$ref_id        = url_to_postid( wp_get_referer() );
	$ref_post_type = false;

	if ( $ref_id ) {
		$ref_post_type = get_post_type( $ref_id );
	}

	if ( 'employees' === $ref_post_type ) {
        return $ref_id;
    } else {
        return false;
    }
}