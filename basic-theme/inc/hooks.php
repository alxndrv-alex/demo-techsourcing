<?php
if ( ! function_exists( '_hook_enqueue' ) ) {
	function _hook_enqueue() {
		wp_enqueue_style(
			'theme-styles',
			get_theme_file_uri( '/css/style.css' ),
		);
		wp_enqueue_script(
			'theme-app',
			get_theme_file_uri( '/js/app.js' ),
			array( 'jquery' ),
			false,
			true
		);
		wp_localize_script(
			'theme-app',
			'theme',
			apply_filters(
				'fd_enqueue_get_theme_object',
				array(
					'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
					'ajaxNonce' => wp_create_nonce( 'fd-ajax-nonce' ),
				)
			)
		);
		wp_localize_script(
			'theme-app',
			'theme_i18n',
			apply_filters(
				'fd_enqueue_get_theme_i18n_object',
				array(
					'more' => __( 'View More', 'fastdev' ),
					'less' => __( 'View Less', 'fastdev' ),
				)
			)
		);
	}

	add_action( 'wp_enqueue_scripts', '_hook_enqueue', PHP_INT_MAX - 1 );
}
if ( ! function_exists( '_hook_load_theme_textdomain' ) ) {
	function _hook_load_theme_textdomain() {
		if ( is_dir( get_template_directory() . '/languages' ) ) {
			load_theme_textdomain( 'fastdev', get_template_directory() . '/languages' );
		}
	}

	add_action( 'after_setup_theme', '_hook_load_theme_textdomain', 5, 0 );
}
if ( ! function_exists( '_hook_add_acf_types' ) ) {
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

			if ( fd_is_plugin_active( 'gravityforms/gravityforms.php' ) ) {
				acf_register_field_type( 'FD_ACF_Forms_Field' );
			}
		}
	}

	add_action( 'after_setup_theme', '_hook_add_acf_types' );
}
if ( ! function_exists( '_hook_add_theme_support' ) ) {
	function _hook_add_theme_support() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'woocommerce' );
		//add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'meta' ) );
		add_theme_support( 'post-thumbnails' );

			$header_args = array(
				'default-image'          => '',
				'width'                  => 0,
				'height'                 => 0,
				'flex-width'             => false,
				'flex-height'            => false,
				'uploads'                => true,
				'random-default'         => false,
				'header-text'            => false,
				'default-text-color'     => '',
				'wp-head-callback'       => '',
				'admin-head-callback'    => '',
				'admin-preview-callback' => '',
				'video'                  => true,
				'video-active-callback'  => '',
			);
			add_theme_support( 'custom-header', $header_args );
	}

	add_action( 'after_setup_theme', '_hook_add_theme_support' );
}
if ( ! function_exists( '_hook_add_theme_settings' ) ) {
	function _hook_add_theme_settings() {
		acf_add_options_page(
			array(
				'page_title' => __( 'Theme Settings', 'fastdev' ),
				'menu_title' => __( 'Theme Settings', 'fastdev' ),
				'menu_slug'  => 'theme-settings',
				'capability' => 'edit_posts',
				'redirect'   => false,
			)
		);
	}

	add_action( 'after_setup_theme', '_hook_add_theme_settings' );
}
if ( ! function_exists( '_hook_excerpt_more' ) ) {
	function _hook_excerpt_more() {
		return '';
	}

	add_filter( 'excerpt_more', '_hook_excerpt_more' );
}
if ( ! function_exists( '_hook_add_body_classes' ) ) {
	function _hook_add_body_classes( $classes ) {
		if ( is_front_page() ) {
			$classes[] = 'start-page';
		} else {
			$classes[] = 'inner-page';
		}

		if ( is_user_logged_in() && current_user_can( 'manage_options' ) ) {
			$classes[] = 'logged-in';
		}

		return $classes;
	}

	add_filter( 'body_class', '_hook_add_body_classes' );
}
if ( ! function_exists( '_hook_gf_label_settings' ) ) {
	function _hook_gf_label_settings() {
		return true;
	}

	add_filter( 'gform_enable_field_label_visibility_settings', '_hook_gf_label_settings' );
}
if ( ! function_exists( '_hook_set_favicon' ) ) {
	function _hook_set_favicon() {
		$favicon = get_field( 'fd_other_favicon', 'option' );
		?>
		<link rel="shortcut icon" href="<?php echo $favicon; ?>">
		<?php
	}

	add_action( 'wp_head', '_hook_set_favicon' );
	add_action( 'admin_head', '_hook_set_favicon', 2 );
}
if ( ! function_exists( '_hook_header_meta' ) ) {
	function _hook_header_meta() {
		?>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="ie=edge">
		<?php
	}

	add_action( 'wp_head', '_hook_header_meta', 1 );
}
if ( ! function_exists( '_hook_widgets_init' ) ) {
	function _hook_widgets_init() {
		register_sidebar(
			array(
				'id'            => 'blog_sidebar',
				'name'          => __( 'Blog Sidebar', 'fastdev' ),
				'description'   => __( 'This is a sidebar for blog widgets', 'fastdev' ),
				'before_widget' => '<div class="archive-list-block">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="archive-title">',
				'after_title'   => '</h2>',
			)
		);
	}

	add_action( 'widgets_init', '_hook_widgets_init' );
}
if ( ! function_exists( '_hook_hide_admin_pages' ) ) {
	function _hook_hide_admin_pages() {
		if ( FD_DISABLE_COMMENTS ) {
			remove_menu_page( 'edit-comments.php' );
			remove_submenu_page( 'options-general.php', 'options-discussion.php' );
		}
		remove_submenu_page( 'themes.php', 'theme-editor.php' );
		remove_submenu_page( 'plugins.php', 'plugin-editor.php' );
		remove_submenu_page( 'tools.php', 'tools.php' );
		remove_submenu_page( 'options-general.php', 'options-media.php' );
		add_menu_page(
			esc_html__( 'Reusable Blocks', 'fastdev' ),
			esc_html__( 'Reusable Blocks', 'fastdev' ),
			'read',
			'edit.php?post_type=wp_block',
			'',
			'dashicons-layout',
			21
		);
	}

	add_action( 'admin_menu', '_hook_hide_admin_pages', 999, 0 );
}
if ( ! function_exists( '_hook_admin_remove_customize' ) ) {
	function _hook_admin_remove_customize() {
		echo '<style>.hide-if-no-customize { display: none !important; }</style>';
	}

	add_action( 'admin_head', '_hook_admin_remove_customize' );
}
if ( ! function_exists( '_hook_clear_head' ) ) {
	function _hook_clear_head() {
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );
	}

	add_action( 'init', '_hook_clear_head' );
}
if ( ! function_exists( '_hook_remove_wp_embed' ) ) {
	function _hook_remove_wp_embed() {
		wp_deregister_script( 'wp-embed' );
	}

	add_action( 'wp_enqueue_scripts', '_hook_remove_wp_embed', 999, 0 );
}
if ( ! function_exists( '_hook_remove_gutenberg_style' ) ) {
	function _hook_remove_gutenberg_style() {
		wp_dequeue_style( 'wp-block-library' );
	}

	//add_action( 'wp_enqueue_scripts', '_hook_remove_gutenberg_style', 999, 0 );
}
if ( ! function_exists( '_hook_remove_jquery_migrate' ) ) {
	function _hook_remove_jquery_migrate( $scripts ) {
		if ( isset( $scripts->registered['jquery'] ) && ! is_admin() ) {
			$script = $scripts->registered['jquery'];
			if ( $script->deps ) {
				$script->deps = array_diff( $script->deps, array( 'jquery-migrate' ) );
			}
		}
	}

	add_action( 'wp_default_scripts', '_hook_remove_jquery_migrate' );
}
if ( ! function_exists( '_hook_remove_emoji' ) ) {
	function _hook_remove_emoji() {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter(
			'tiny_mce_plugins',
			static function ( $plugins ) {
				if ( is_array( $plugins ) ) {
					return array_diff( $plugins, array( 'wpemoji' ) );
				}

				return array();
			}
		);
		add_filter( 'emoji_svg_url', '__return_empty_string' );
	}

	add_action( 'init', '_hook_remove_emoji' );
}
if ( ! function_exists( '_hook_remove_wp_version' ) ) {
	function _hook_remove_wp_version( $src ) {
		return $src ? remove_query_arg( 'ver', $src ) : $src;
	}

	add_filter( 'the_generator', '__return_empty_string' );
	add_filter( 'script_loader_src', '_hook_remove_wp_version' );
	add_filter( 'style_loader_src', '_hook_remove_wp_version' );
}
if ( ! function_exists( '_hook_save_json' ) ) {
	function _hook_save_json() {
		return get_stylesheet_directory() . '/acf-json';
	}

	add_filter( 'acf/settings/save_json', '_hook_save_json' );
}
if ( ! function_exists( '_hook_acf_json_load' ) ) {
	function _hook_acf_json_load( $paths ) {
		unset( $paths[0] );
		$paths[] = get_stylesheet_directory() . '/acf-json';

		return $paths;
	}

	add_filter( 'acf/settings/load_json', '_hook_acf_json_load' );
}
if ( ! function_exists( '_hook_acf_show_admin' ) ) {
	function _hook_acf_show_admin() {
		$post_type = sanitize_text_field( $_GET['post_type'] ?? '' );

		return FD_ACF_SHOW_ADMIN || 'acf-field-group' === $post_type;
	}

	add_filter( 'acf/settings/show_admin', '_hook_acf_show_admin' );
}
if ( ! function_exists( '_hook_file_link_format' ) ) {
	function _hook_file_link_format() {
		// https://tracy.nette.org/en/open-files-in-ide
		return 'editor://open/?file=%f&line=%l';
	}

	add_filter( 'qm/output/file_link_format', '_hook_file_link_format' );
}
if ( ! function_exists( '_hook_page_exist_pre_handle_404' ) ) {
	function _hook_page_exist_pre_handle_404( $preempt ) {
		global $wp_query, $wp, $wp_the_query;

		if ( null === $wp_query->post && $wp->request ) {
			$page = get_page_by_path( $wp->request );
			if ( $page ) {
				// phpcs:ignore WordPress.WP.DiscouragedFunctions
				query_posts( 'pagename=' . $wp->request );
				$wp_the_query = $wp_query;
			}
		}

		return $preempt;
	}

	add_action( 'pre_handle_404', '_hook_page_exist_pre_handle_404', 1 );
}
if ( ! function_exists( '_hook_tiny_mce_before_init' ) ) {
	function _hook_tiny_mce_before_init( $mce_init ) {
		$mce_init['wpautop']      = false;
		$mce_init['indent']       = true;
		$mce_init['tadv_noautop'] = true;

		return $mce_init;
	}

	add_action( 'tiny_mce_before_init', '_hook_tiny_mce_before_init' );
}
if ( ! function_exists( '_hook_extra_theme_headers' ) ) {
	function _hook_extra_theme_headers( $headers ) {
		$headers[] = 'Author Title';
		$headers[] = 'SEO';
		$headers[] = 'SEO URI';
		$headers[] = 'SEO Title';

		return $headers;
	}

	add_filter( 'extra_theme_headers', '_hook_extra_theme_headers' );
}
if ( ! function_exists( '_hook_yst_add_page_number' ) ) {
	function _hook_yst_add_page_number( $title ) {
		global $page;

		$paged = 1 < (int) $page ? $page : get_query_var( 'paged', 1 );
		if ( $paged > 1 ) {
			// translators: %s: number page
			$title .= ' | ' . sprintf( __( 'Page %s', 'fastdev' ), $paged );
		}

		return $title;
	}

	add_filter( 'wpseo_metadesc', '_hook_yst_add_page_number' );
	add_filter( 'wpseo_title', '_hook_yst_add_page_number' );
}
if ( ! function_exists( '_hook_fatal_error_handler_enabled' ) ) {
	function _hook_fatal_error_handler_enabled() {
		return false;
	}

	add_filter( 'wp_fatal_error_handler_enabled', '_hook_fatal_error_handler_enabled' );
}
if ( ! function_exists( '_hook_fix_custom_choices_get' ) ) {
	function _hook_fix_custom_choices_get( $field ) {
		if ( isset( $field['allow_custom'] ) && 1 === $field['allow_custom'] && ! acf_is_screen( 'acf-field-group' ) ) {
			$choices          = get_option( 'fd_custom_choices_' . $field['key'] );
			$field['choices'] = $choices && is_array( $choices ) ? $choices : array();
		}

		return $field;
	}

	add_filter( 'acf/load_field/type=checkbox', '_hook_fix_custom_choices_get' );
	add_filter( 'acf/load_field/type=radio', '_hook_fix_custom_choices_get' );
}
if ( ! function_exists( '_hook_fix_custom_choices_save' ) ) {
	/** @noinspection PhpUnusedParameterInspection */
	function _hook_fix_custom_choices_save( $values, $post_id, $field ) {
		if ( isset( $field['allow_custom'] ) && 1 === $field['allow_custom'] && is_array( $values ) ) {
			$update  = false;
			$choices = get_option( 'fd_custom_choices_' . $field['key'] );
			$choices = $choices && is_array( $choices ) ? $choices : array();
			foreach ( $values as $value ) {
				if ( ! in_array( $value, $choices, true ) ) {
					$update            = true;
					$choices[ $value ] = $value;
				}
			}
			if ( $update ) {
				update_option( 'fd_custom_choices_' . $field['key'], $choices, false );
			}
		}

		return $values;
	}

	add_filter( 'acf/update_value/type=checkbox', '_hook_fix_custom_choices_save', 10, 3 );
	add_filter( 'acf/update_value/type=radio', '_hook_fix_custom_choices_save', 10, 3 );
}

// Experimental part

// Register custom Guttenberg blocks category

function fd_register_block_categories( $categories, $block_editor_context ) : array {
	return array_merge(
		$categories,
		array(
			array(
				'slug'  => 'jag-blocks',
				'title' => get_site_option( 'blogname' ) . ' ' . __( 'Blocks', 'fastdev' ),
				'icon'  => 'star-filled',
			),
		)
	);
}
add_filter( 'block_categories_all', 'fd_register_block_categories', 100, 2 );

function my_acf_init_block_types() {

	// Check function exists.
	if ( function_exists( 'acf_register_block_type' ) ) {

		$all_blocks = acf_get_field_groups();
		$blocks     = array();
		foreach ( $all_blocks as $block ) {
			if ( false !== strpos( $block['title'], 'Block:' ) ) {
				$blocks[] = $block;
			}
		}

		if ( $blocks ) {
			foreach ( $blocks as $block ) {
				$title = str_replace( 'Block: ', '', $block['title'] );
				$name  = strtolower( str_replace( ' ', '-', $title ) );
				acf_register_block_type(
					array(
						'name'            => 'acf/' . $name,
						'title'           => $title,
						'description'     => $block['description'],
						'render_template' => 'templates/blocks/' . $name . '.php',
						'category'        => 'jag-blocks',
						'icon'            => 'block-default',
						'keywords'        => array( $name ),
						'post_types'      => array( 'page', 'post' ),
						'align'           => 'full',
					)
				);

				if ( 'block' !== $block['location'][0][0]['param'] && 'acf/' . $name !== $block['location'][0][0]['value'] ) {
					$block['location'] = array(
						array(
							array(
								'param'    => 'block',
								'operator' => '==',
								'value'    => 'acf/' . $name,
							),
						),
					);

					acf_update_field_group( $block );
				}
			}
		}
	}
}

add_action('acf/init', 'my_acf_init_block_types');

function add_block_editor_assets() {
	wp_enqueue_style( 'fd_gutenberg_styles', get_stylesheet_directory_uri() . '/css/gutenberg.css' );
}

add_action( 'enqueue_block_editor_assets', 'add_block_editor_assets', 10, 0 );

if ( ! function_exists( 'fd_gutenberg_editor_styles()' ) ) {
	function fd_gutenberg_editor_styles() {
		echo '
			<style>
				.wp-block {
					max-width: none;
				}  
			</style>
		';
	}

	add_action( 'admin_head', 'fd_gutenberg_editor_styles' );
}

// Add a button format for links in a visual editor

function fd_mce_buttons_2( $buttons ) {
	array_unshift( $buttons, 'styleselect' );

	return $buttons;
}

add_filter( 'mce_buttons_2', 'fd_mce_buttons_2' );

function fd_mce_before_init_insert_formats( $init_array ) {
	$style_formats               = array(
		array(
			'title'    => 'Button',
			'selector' => 'a',
			'classes'  => 'btn',
		),
	);
	$init_array['style_formats'] = wp_json_encode( $style_formats );

	return $init_array;

}

add_filter( 'tiny_mce_before_init', 'fd_mce_before_init_insert_formats' );

if ( ! function_exists( '_hook_fix_gutenberg_video' ) ) {
	function _hook_fix_gutenberg_video() {
		remove_filter( 'the_content', 'do_blocks' );
		add_filter( 'the_content', 'do_blocks', 7 );
	}

	add_action( 'init', '_hook_fix_gutenberg_video' );
}

// Eliminate some WP Multisite username restrictions

if ( is_multisite() ) {
	function _hook_disable_username_validation( $result ) {
		$errors_to_remove = array(
			'Usernames can only contain lowercase letters (a-z) and numbers.',
			'Username must be at least 4 characters.',
		);

		if ( $result['errors']->has_errors() && ! empty( $result['errors']->get_error_messages( 'user_name' ) ) ) {
			foreach ( $result['errors']->errors['user_name'] as $k => $msg ) {
				if ( in_array( $msg, $errors_to_remove, true ) ) {
					unset( $result['errors']->errors['user_name'][ $k ] );
				}
			}

			if ( empty( $result['errors']->get_error_messages( 'user_name' ) ) ) {
				$result['errors']->remove( 'user_name' );
			}
		}

		return $result;
	}

	add_filter( 'wpmu_validate_user_signup', '_hook_disable_username_validation' );

	function _hook_acf_init_location_types() {
		if ( function_exists( 'acf_register_location_type' ) ) {
			acf_register_location_type( 'FD_Acf_Multisite_Location' );
		}
	}

	add_action( 'acf/init', '_hook_acf_init_location_types' );
}
