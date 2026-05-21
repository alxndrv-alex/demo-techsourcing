<?php
defined( 'FD_ACF_SHOW_ADMIN' ) || define( 'FD_ACF_SHOW_ADMIN', true );

if ( ! defined( 'LOC_ENV' ) ) {
	define( 'LOC_ENV', false );
}

if ( ! function_exists( 'fd_get_link_html_from_array' ) ) {
	function fd_get_link_html_from_array( array $link_array, string $class = '', bool $empty = false ) : string {
		$link_array = array_filter( $link_array );
		if ( empty( $link_array ) ) {
			return '';
		}
		if ( ! isset( $link_array['class'] ) ) {
			$link_array['class'] = '';
		}
		if ( ! isset( $link_array['title'] ) ) {
			$link_array['title'] = '';
		}
		if ( $class ) {
			$link_array['class'] = trim( $link_array['class'] . ' ' . $class );
		}
		$atts = '';
		foreach ( $link_array as $k => $v ) {
			if ( 'title' === $k && ! $empty ) {
				continue;
			}
			if ( 'url' === $k ) {
				$k = 'href';
			}
			if ( is_string( $v ) ) {
				$v = trim( $v );
			} elseif ( is_bool( $v ) ) {
				$v = $v ? 1 : 0;
			} else {
				$v = false;
			}
			if ( $v ) {
				$atts .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
			}
		}
		if ( $empty ) {
			$link_array['title'] = '';
		}

		if ( $link_array['title'] ) {
			$link_array['title'] = do_shortcode( $link_array['title'] );
		}

		return '<a' . $atts . '>' . $link_array['title'] . '</a> ';
	}
}

if ( ! function_exists( 'fd_init' ) ) {
	function fd_init() : void {
		do_action( 'fd_before_init' );

		locate_template( 'inc/ChromePhp.php', true );
		locate_template( 'inc/hooks.php', true );

		wp_clean_themes_cache();

		FD_ACF_Google_Maps_API::init();
		FD_CPT::init();
		FD_Images::init();
		FD_Login_Style::init();
		FD_Nav::init();
		FD_Not_A_Page::init();
		FD_SVG::init();
		FD_Tax::init();
		FD_TinyMCE::init();
		FD_Users::init();
		FD_Ajax::init();
		FD_Fastdev_Employees_Import::init();
		FD_Admin_Candidate_UI::init();
		FD_Requests::init();

		do_action( 'fd_init' );
		locate_template( 'theme-functions.php', true );
	}
}

function _hook_add_acf_types() {
	if ( fd_is_plugin_active( 'advanced-custom-fields-pro/acf.php' ) ) {
		acf_include( 'includes/fields/class-acf-field-group.php' );
		acf_include( 'includes/fields/class-acf-field-image.php' );

		acf_register_field_type( 'FD_ACF_Replace_Text_Field' );
		acf_register_field_type( 'FD_ACF_Contact_Link_Field' );
		acf_register_field_type( 'FD_ACF_Copyright_Field' );
		acf_register_field_type( 'FD_ACF_Menu_Field' );
		acf_register_field_type( 'FD_ACF_Social_Links_Field' );
		acf_register_field_type( 'FD_ACF_Background_Field' );
		acf_register_field_type( 'FD_ACF_Post_Type_Field' );
		acf_register_field_type( 'FD_ACF_Request_Status_Field' );

		if ( fd_is_plugin_active( 'gravityforms/gravityforms.php' ) ) {
			acf_register_field_type( 'FD_ACF_Forms_Field' );
		}
	}
}

add_action( 'after_setup_theme', '_hook_add_acf_types' );

if ( ! function_exists( 'fd_the_logo' ) ) {
	function fd_the_logo(
		string $selector = 'fd_header_logo', string $size = 'full', string $id = 'options', bool $is_footer = false
	) : void {
		echo fd_get_the_logo( $selector, $size, $id, $is_footer );
	}
}

if ( ! function_exists( 'fd_get_the_logo' ) ) {
	function fd_get_the_logo(
		string $selector = 'fd_header_logo', string $size = 'full', string $id = 'options', bool $is_footer = false
	) : string {
		$logo  = '';
		$image = '';
		$attr  = array( 'alt' => get_bloginfo( 'name' ) );
		foreach ( array( '', '_2' ) as $i ) {
			$image .= FD_Images::get_attachment_image(
				(int) get_field( $selector . $i, $id, false ),
				$size,
				$attr
			);
		}

		if ( $image ) {
			if ( is_front_page() ) {
				if ( $is_footer ) {
					$logo .= '<span onclick="scrollToTop()" >' . $image . '</span>';
				} else {
					$logo .= $image;
				}
			} else {
				$logo .= '<a href="' . home_url() . '">' . $image . '</a>';
			}
		}

		return $logo;
	}
}

remove_filter( 'user_contactmethods', array( ! empty( $GLOBALS['wpseo_admin'] ) ? $GLOBALS['wpseo_admin'] : '', 'update_contactmethods' ), 10 );
add_filter(
	'jpeg_quality',
	function ( $arg ) {
		return 100;
	}
);

// Admin custom columns for requests

function add_admin_column( $column_title, $post_type, $cb, $order_by = false ): void {

	// Column Header
	add_filter(
		'manage_' . $post_type . '_posts_columns',
		function( $columns ) use ( $column_title ) {
			$columns[ sanitize_title( $column_title ) ] = $column_title;
			return $columns;
		}
	);

	// Column Content
	add_action(
		'manage_' . $post_type . '_posts_custom_column',
		function( $column, $post_id ) use ( $column_title, $cb ) {
			if ( sanitize_title( $column_title ) === $column ) {
				$cb( $post_id );
			}
		},
		10,
		2
	);

	// OrderBy Set?
	if ( ! empty( $order_by ) ) {
		// Column Sorting
		add_filter(
			'manage_edit-' . $post_type . '_sortable_columns',
			function ( $columns ) use ( $column_title, $order_by ) {
				$columns[ sanitize_title( $column_title ) ] = $order_by;
				return $columns;
			}
		);

		// Column Ordering
		add_action(
			'pre_get_posts',
			function ( $query ) use ( $order_by ) {
				if ( ! is_admin() || ! $query->is_main_query() ) {
					return;
				}

				if ( sanitize_key( $order_by ) === $query->get( 'orderby' ) ) {
					$query->set( 'orderby', 'meta_value' );
					$query->set( 'meta_key', sanitize_key( $order_by ) );
				}
			}
		);
	}
}

function _hook_add_requests_custom_columns( array $columns ) : array {
	$val = $columns['date'];
	unset( $columns['date'] );
	$columns['date'] = $val;

	return $columns;
}
add_filter( 'manage_requests_posts_columns', '_hook_add_requests_custom_columns', 999 );

function filter_ajax_origin( $origin, $origin_arg ) {
	$allowed_domains = array(
		'https://techsourcing.loc',
		'http://localhost:3000',
		'https://dev-developers-landing.fastdev-hosting.pro',
		'https://stage-developers-landing.fastdev-hosting.pro',
		'https://developers.fastdev.com',
	);

	if ( in_array( $origin_arg, $allowed_domains, true ) && empty( $origin ) ) {
		$origin = $origin_arg;
	}

	return $origin;
}

add_filter( 'allowed_http_origin', 'filter_ajax_origin', 10, 2 );

function echo_dbg( $data ) : void {
	echo '<pre>' . var_export( $data, true ) . '</pre><br/><br/>';
}

function _hook_header_meta() {
	?>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link
		href="https://fonts.googleapis.com/css2?family=Saira:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
		rel="stylesheet"
	/>
	<?php
}

add_action( 'wp_head', '_hook_header_meta', 1 );

function fd_logout_menu_link( $items, $args ) {
	if ( $args->theme_location == FD_Nav::get_location( 'Header Menu' ) && is_user_logged_in() ) {
		$items .= '<li><a href="' . wp_logout_url( '/' ) . '">Logout</a></li>';
	}
	return $items;
}

add_filter( 'wp_nav_menu_items', 'fd_logout_menu_link', 10, 2 );

function wp_change_search_url() {
	if ( is_search() && ! empty( $_GET['s'] ) ) {
		wp_redirect( home_url( "?searchFilter=" ) . urlencode( get_query_var( 's' ) ) );
		exit();
	}
}
add_action( 'template_redirect', 'wp_change_search_url' );

function prevent_bulk_user_delete( $actions ) : array {
    if ( ! isset( $_GET['role'] ) ) {
	    unset( $actions['delete'] );
    }
	return $actions;
}
add_filter( 'bulk_actions-users', 'prevent_bulk_user_delete', 10, 1);

function prevent_user_delete( $actions, $user_object ) : array {
    if ( FD_Users::is_employee( $user_object->ID ) || FD_Users::is_customer( $user_object->ID ) ) {
	    unset( $actions['delete'] );
    }

    //TODO: Add Restore link for deleted-* roles and Delete (custom) link for regular roles

    return $actions;
}
add_filter( 'user_row_actions', 'prevent_user_delete', 10, 2);

function fd_log( $content, $json = false ) {
    if ( $json ) {
        $content = json_encode( $content );
    }

	FD_Zlog::log( array( 'text' => $content ) );
}