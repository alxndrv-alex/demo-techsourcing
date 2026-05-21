<?php
/** @noinspection SpellCheckingInspection, PhpIncludeInspection */
if ( 1 === (int) get_option( 'fd_set_defaults' ) ) {
	return;
}

// Set Menus
$locations = FD_Nav::$navs;
if ( $locations ) {
	foreach ( $locations as $location => $title ) {
		if ( ! wp_get_nav_menu_object( $title ) ) {
			wp_create_nav_menu( $title );
		}
	}
}

// Set Settings
update_option( 'show_on_front', 'page' );
update_option( 'permalink_structure', '/%postname%/' );

// Plugins Activated
$plugins = array(
	'advanced-custom-fields-pro/acf.php',
	'acf-content-analysis-for-yoast-seo/yoast-acf-analysis.php',
	//'classic-editor/classic-editor.php',
	'duplicate-post/duplicate-post.php',
	//'gravityforms/gravityforms.php',
	'intuitive-custom-post-order/intuitive-custom-post-order.php',
	'invisible-recaptcha/invisible-recaptcha.php',
	'query-monitor/query-monitor.php',
	'kint-debugger/kint-debugger.php',
	'regenerate-thumbnails/regenerate-thumbnails.php',
	'wordpress-seo/wp-seo.php',
	'wp-paginate/wp-paginate.php',
	'wp-retina-2x/wp-retina-2x.php',
);
require_once ABSPATH . 'wp-admin/includes/plugin.php';
foreach ( $plugins as $plugin ) {
	$current = get_option( 'active_plugins' );
	if ( ! in_array( $plugin, $current, true ) ) {
		activate_plugin( $plugin );
	}
}

// Enable Theme
fd_init();
FD_Images::register();
FD_Nav::register();

// Duplicate Post Options
if ( function_exists( 'duplicate_post_get_current_version' ) ) {
	$roles = array( 'administrator' );
	foreach ( $roles as $name ) {
		$role = get_role( $name );
		if ( ! $role->has_cap( 'copy_posts' ) ) {
			$role->add_cap( 'copy_posts' );
		}
	}

	update_option( 'duplicate_post_copytitle', 1 );
	update_option( 'duplicate_post_copystatus', 1 );
	update_option( 'duplicate_post_copyslug', 1 );
	update_option( 'duplicate_post_copyexcerpt', 1 );
	update_option( 'duplicate_post_copycontent', 1 );
	update_option( 'duplicate_post_copythumbnail', 1 );
	update_option( 'duplicate_post_copytemplate', 1 );
	update_option( 'duplicate_post_copyformat', 1 );
	update_option( 'duplicate_post_copyauthor', 1 );
	update_option( 'duplicate_post_copypassword', 1 );
	update_option( 'duplicate_post_copymenuorder', 1 );
	update_option( 'duplicate_post_roles', $roles );
	update_option( 'duplicate_post_show_row', 1 );
	update_option( 'duplicate_post_show_submitbox', 1 );
	update_option( 'duplicate_post_show_bulkactions', 1 );
	update_option( 'duplicate_post_version', duplicate_post_get_current_version() );
	update_option( 'duplicate_post_show_notice', 0 );
	update_option( 'duplicate_post_types_enabled', array( 'post', 'page', 'testimonial' ) );
}

// WP-Paginate
update_user_meta( get_current_user_id(), 'wpp_review_notice', 'off' );

// WP Retina 2x
update_option( 'wr2x_ignore_sizes', '' );
update_option( 'wr2x_method', 'Picturefill' );
update_option( 'wr2x_auto_generate', '1' );

// ACF
if ( method_exists( 'ACF_Updates', 'request' ) && FD_ACF_LICENSE ) {
	$response = acf_updates()->request(
		'v2/plugins/activate?p=pro',
		array(
			'acf_license' => FD_ACF_LICENSE,
			'acf_version' => acf_get_setting( 'version' ),
			'wp_name'     => get_bloginfo( 'name' ),
			'wp_url'      => home_url(),
			'wp_version'  => get_bloginfo( 'version' ),
			'wp_language' => get_bloginfo( 'language' ),
			'wp_timezone' => get_option( 'timezone_string' ),
		)
	);

	if ( is_array( $response ) && 1 === $response['status'] ) {
		acf_pro_update_license( $response['license'] );
		acf_updates()->refresh_plugins_transient();
	}
}

// Flush
flush_rewrite_rules();

// Remove Notice
remove_all_actions( 'admin_notices' );

// End
update_option( 'fd_set_defaults', 1, 'no' );
wp_safe_redirect( admin_url( 'themes.php' ) );
exit();
