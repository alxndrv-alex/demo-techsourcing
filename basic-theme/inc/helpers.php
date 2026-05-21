<?php
/**
 * ACF helpers
 */

if ( ! function_exists( 'fd_get_menu' ) ) {
	function fd_get_menu( string $selector, array $args = array(), $post_id = null ) : string {
		$menu_id = get_field( $selector, $post_id, false );
		if ( $menu_id ) {
			$args = (array) wp_parse_args(
				$args,
				array(
					'fallback_cb' => '__return_empty_string',
				)
			);

			$args['menu'] = $menu_id;
			$args['echo'] = false;

			return wp_nav_menu( $args );
		}

		return '';
	}
}
if ( ! function_exists( 'fd_the_menu' ) ) {
	function fd_the_menu( string $selector, array $args = array(), $post_id = null ) : void {
		echo fd_get_menu( $selector, $args, $post_id );
	}
}
if ( ! function_exists( 'fd_get_sub_menu' ) ) {
	function fd_get_sub_menu( string $selector, array $args = array() ) : string {
		$menu_id = get_sub_field( $selector, false );
		if ( $menu_id ) {
			$args = (array) wp_parse_args(
				$args,
				array(
					'fallback_cb' => '__return_empty_string',
				)
			);

			$args['menu'] = $menu_id;
			$args['echo'] = false;

			return wp_nav_menu( $args );
		}

		return '';
	}
}
if ( ! function_exists( 'fd_the_sub_menu' ) ) {
	function fd_the_sub_menu( string $selector, array $args = array() ) : void {
		echo fd_get_sub_menu( $selector, $args );
	}
}
if ( ! function_exists( 'fd_get_form' ) ) {
	function fd_get_form( string $selector, bool $title = false, bool $description = false, $post_id = null
	) : string {
		if ( function_exists( 'gravity_form' ) ) {
			$form_id = get_field( $selector, $post_id, false );
			if ( $form_id ) {
				return gravity_form(
					$form_id,
					$title,
					$description,
					false,
					null,
					true,
					false,
					false
				);
			}
		}

		return '';
	}
}
if ( ! function_exists( 'fd_the_form' ) ) {
	function fd_the_form( string $selector, bool $title = false, bool $description = false, $post = null ) : void {
		echo fd_get_form( $selector, $title, $description, $post );
	}
}
if ( ! function_exists( 'fd_get_sub_form' ) ) {
	function fd_get_sub_form( string $selector, bool $title = false, bool $description = false ) : string {
		if ( function_exists( 'gravity_form' ) ) {
			$form_id = get_sub_field( $selector, false );
			if ( $form_id ) {
				return gravity_form(
					$form_id,
					$title,
					$description,
					false,
					null,
					true,
					false,
					false
				);
			}
		}

		return '';
	}
}
if ( ! function_exists( 'fd_the_sub_form' ) ) {
	function fd_the_sub_form( string $selector, bool $title = false, bool $description = false ) : void {
		echo fd_get_sub_form( $selector, $title, $description );
	}
}
if ( ! function_exists( 'fd_get_link' ) ) {
	/**
	 * @param string $selector array deprecated @use fd_get_link_html_from_array()
	 * @param string $class
	 * @param bool   $empty
	 * @param null   $post_id
	 *
	 * @return string
	 */
	function fd_get_link( string $selector, string $class = '', bool $empty = false, $post_id = null ) : string {
		return fd_get_link_html_from_array( (array) get_field( $selector, $post_id, false ), $class, $empty );
	}
}
if ( ! function_exists( 'fd_the_link' ) ) {
	/**
	 * @param string $selector array deprecated @use echo fd_get_link_html_from_array()
	 * @param string $class
	 * @param bool   $empty
	 * @param null   $post_id
	 *
	 * @return void
	 */
	function fd_the_link( string $selector, string $class = '', bool $empty = false, $post_id = null ) : void {
		echo fd_get_link( $selector, $class, $empty, $post_id );
	}
}
if ( ! function_exists( 'fd_get_sub_link' ) ) {
	function fd_get_sub_link( string $selector, string $class = '', bool $empty = false ) : string {
		return fd_get_link_html_from_array( (array) get_sub_field( $selector, false ), $class, $empty );
	}
}
if ( ! function_exists( 'fd_the_sub_link' ) ) {
	function fd_the_sub_link( string $selector, string $class = '', bool $empty = false ) : void {
		echo fd_get_sub_link( $selector, $class, $empty );
	}
}
if ( ! function_exists( 'fd_get_image' ) ) {
	function fd_get_image( string $selector, string $size = 'full', $post_id = null, array $attr = array()
	) : string {
		return FD_Images::get_attachment_image( (int) get_field( $selector, $post_id, false ), $size, $attr );
	}
}
if ( ! function_exists( 'fd_the_image' ) ) {
	function fd_the_image( string $selector, string $size = 'full', $post_id = null, array $attr = array() ) : void {
		echo fd_get_image( $selector, $size, $post_id, $attr );
	}
}
if ( ! function_exists( 'fd_get_sub_image' ) ) {
	function fd_get_sub_image( string $selector, string $size = 'full', array $attr = array() ) : string {
		return FD_Images::get_attachment_image( (int) get_sub_field( $selector, false ), $size, $attr );
	}
}
if ( ! function_exists( 'fd_the_sub_image' ) ) {
	function fd_the_sub_image( string $selector, string $size = 'full', array $attr = array() ) : void {
		echo fd_get_sub_image( $selector, $size, $attr );
	}
}
if ( ! function_exists( 'fd_get_sub_bg' ) ) {
	function fd_get_sub_bg( string $selector, string $size = '1920x0' ) : string {
		return FD_Images::get_bg_atts( (int) get_sub_field( $selector, false ), $size );
	}
}
if ( ! function_exists( 'fd_the_sub_bg' ) ) {
	function fd_the_sub_bg( string $selector, string $size = '1920x0' ) : void {
		echo fd_get_sub_bg( $selector, $size );
	}
}
if ( ! function_exists( 'fd_get_bg' ) ) {
	function fd_get_bg( string $selector, string $size = '1920x0', $post_id = null ) : string {
		return FD_Images::get_bg_atts( (int) get_field( $selector, $post_id, false ), $size );
	}
}
if ( ! function_exists( 'fd_the_bg' ) ) {
	function fd_the_bg( string $selector, string $size = '1920x0', $post_id = null ) : void {
		echo fd_get_bg( $selector, $size, $post_id );
	}
}
if ( ! function_exists( 'fd_get_sub_video_url' ) ) {
	function fd_get_sub_video_url( string $selector ) : string {
		return fd_get_supported_video_url( get_sub_field( $selector, false ) );
	}
}
if ( ! function_exists( 'fd_the_sub_video_url' ) ) {
	function fd_the_sub_video_url( string $selector ) : void {
		echo fd_get_sub_video_url( $selector );
	}
}
if ( ! function_exists( 'fd_get_video_url' ) ) {
	function fd_get_video_url( string $selector, $post_id = null ) : string {
		return fd_get_supported_video_url( get_field( $selector, $post_id, false ) );
	}
}
if ( ! function_exists( 'fd_the_video_url' ) ) {
	function fd_the_video_url( string $selector, $post_id = null ) : void {
		echo fd_get_video_url( $selector, $post_id );
	}
}

/**
 * Templates helpers
 */
if ( ! function_exists( 'fd_get_the_excerpt' ) ) {
	function fd_get_the_excerpt( int $length, bool $filter = false, bool $trim = false, string $after = '' ) : string {
		global $post;
		if ( has_excerpt() ) {
			$output = wp_strip_all_tags( $post->post_excerpt );
		} else {
			$output = get_the_content();
			if ( empty( $output ) && fd_is_plugin_active( 'advanced-custom-fields-pro/acf.php' ) ) {
				$fields = get_fields( $post->ID );
				fd_array_to_excerpt( $fields, $output );
			}
			$output = wp_strip_all_tags( strip_shortcodes( $output ) );
			if ( false === $filter ) {
				$output = str_replace( array( "\r\n", "\r", "\n" ), '', $output );
				$output = trim( str_replace( '&nbsp;', ' ', $output ) );
				$output = preg_replace( '/[\s]+/', ' ', $output );
			}
			if ( strlen( $output ) > $length ) {
				$output = substr( $output, 0, $length );
				for ( $i = $length - 1; $i >= 0; $i-- ) {
					if ( preg_match( '/(\.|,|!|\?|:|;|\s)/', $output[ $i ] ) ) {
						$output = substr( $output, 0, $i + 1 );
						break;
					}
				}
			}
			if ( $trim ) {
				$output = rtrim( $output, '.,!?:;' );
			}
		}
		$output = rtrim( $output, "\r\n" ) . $after;
		if ( $filter ) {
			return apply_filters( 'get_the_excerpt', $output );
		}

		return $output;
	}
}
if ( ! function_exists( 'fd_the_excerpt' ) ) {
	function fd_the_excerpt( int $length, bool $filter = false, bool $trim = false, string $after = '' ) : void {
		$output = fd_get_the_excerpt( $length, $filter, $trim, $after );
		if ( $filter ) {
			$output = apply_filters( 'the_excerpt', $output );
		}

		echo $output;
	}
}
if ( ! function_exists( 'fd_get_the_replace' ) ) {
	function fd_get_the_replace( ?string $text, string $replace = 'strong' ) : string {
		return str_replace(
			array( '[', ']' ),
			array( '<' . $replace . '>', '</' . $replace . '>' ),
			$text
		);
	}
}
if ( ! function_exists( 'fd_the_replace' ) ) {
	function fd_the_replace( ?string $text, string $replace = 'strong' ) : void {
		echo fd_get_the_replace( $text, $replace );
	}
}
if ( ! function_exists( 'fd_get_the_archive_link' ) ) {
	function fd_get_the_archive_link( $post = null, string $class = 'back-link' ) : string {
		$post = get_post( $post );
		if ( empty( $post ) ) {
			return '';
		}
		$url   = fd_get_the_archive_url( $post );
		$title = fd_get_the_archive_title( $post );
		if ( empty( $url ) || empty( $title ) ) {
			return '';
		}
		$title = __( 'Back to ', 'fastdev' ) . '"' . $title . '"';

		return '<a href="' . $url . '" class="' . $class . '">' . $title . '</a>';
	}
}
if ( ! function_exists( 'fd_the_archive_link' ) ) {
	function fd_the_archive_link( $post = null, string $class = 'back-link' ) : void {
		echo fd_get_the_archive_link( $post, $class );
	}
}
if ( ! function_exists( 'fd_get_the_archive_url' ) ) {
	function fd_get_the_archive_url( $post = null ) : string {
		$post = get_post( $post );
		if ( empty( $post ) ) {
			return '';
		}
		$post_type = get_post_type( $post );
		if ( 'product' === $post_type && function_exists( 'wc_get_page_id' ) ) {
			$url = get_permalink( wc_get_page_id( 'shop' ) );
		} else {
			$url = get_post_type_archive_link( $post_type );
		}

		return (string) $url;
	}
}
if ( ! function_exists( 'fd_the_archive_url' ) ) {
	function fd_the_archive_url( $post = null ) : void {
		echo fd_get_the_archive_url( $post );
	}
}
if ( ! function_exists( 'fd_get_the_archive_title' ) ) {
	function fd_get_the_archive_title( $post = null ) : string {
		$post = get_post( $post );
		if ( ! $post ) {
			return '';
		}
		$post_type = get_post_type( $post );
		if ( 'post' === $post_type ) {
			return get_the_title( get_option( 'page_for_posts' ) );
		}
		if ( 'product' === $post_type && function_exists( 'wc_get_page_id' ) ) {
			return get_the_title( wc_get_page_id( 'shop' ) );
		}
		$post_type = get_post_type_object( get_post_type( $post ) );
		if ( $post_type ) {
			return $post_type->labels->all_items;
		}

		return '';
	}
}
if ( ! function_exists( 'fd_the_archive_title' ) ) {
	function fd_the_archive_title( $post = null ) : void {
		echo fd_get_the_archive_title( $post );
	}
}
if ( ! function_exists( 'fd_get_the_maybe_link' ) ) {
	function fd_get_the_maybe_link( ?string $text, ?array $link_array, string $class = '', bool $force_wrap = false
	) : string {
		if ( ! empty( $link_array['url'] ) ) {
			$link_array['title'] = $text;

			return fd_get_link_html_from_array( $link_array, $class );
		}

		if ( $force_wrap ) {
			$text = '<div class="' . $class . '">' . $text . '</div>';
		}

		return $text;
	}
}
if ( ! function_exists( 'fd_the_maybe_link' ) ) {
	function fd_the_maybe_link( ?string $text, ?array $link_array, string $class = '', bool $force_wrap = false
	) : void {
		echo fd_get_the_maybe_link( $text, $link_array, $class, $force_wrap );
	}
}

if ( ! function_exists( 'fd_get_the_logo' ) ) {
	function fd_get_the_logo(
		string $selector = 'fd_header_logo', string $size = 'full', string $id = 'options'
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
			$logo .= is_front_page() ? $image : '<a href="' . home_url() . '">' . $image . '</a>';
		}

		return '<div class="logo">' . $logo . '</div>';
	}
}
if ( ! function_exists( 'fd_the_logo' ) ) {
	function fd_the_logo(
		string $selector = 'fd_header_logo', string $size = 'full', string $id = 'options'
	) : void {
		echo fd_get_the_logo( $selector, $size, $id );
	}
}

if ( ! function_exists( 'fd_get_the_nav' ) ) {
	function fd_get_the_nav( string $location_label, array $args = array() ) : string {
		$default = array(
			'container'       => 'nav',
			'container_class' => '',
			'menu_class'      => '',
			'depth'           => 2,
			'theme_location'  => FD_Nav::get_location( $location_label ),
			'fallback_cb'     => '__return_empty_string',
			'echo'            => false,
		);

		$args = wp_parse_args( $args, $default );

		return (string) wp_nav_menu( $args );
	}
}
if ( ! function_exists( 'fd_the_nav' ) ) {
	function fd_the_nav( string $location_label, array $args = array() ) : void {
		echo fd_get_the_nav( $location_label, $args );
	}
}
if ( ! function_exists( 'fd_get_supported_video_url' ) ) {
	function fd_get_supported_video_url( ?string $url ) : string {
		$video_url = '';

		if ( $url ) {
			$youtube_id = FD_YouTube::get_id( $url );
			if ( $youtube_id ) {
				$video_url = 'https://www.youtube.com/watch?v=' . $youtube_id;
			} elseif ( false !== strpos( $url, 'vimeo' ) ) {
				preg_match( '/vimeo.com\/(\d+)/', $url, $matches );
				if ( isset( $matches[1] ) ) {
					$video_url = 'https://vimeo.com/' . $matches[1];
				}
			}
		}

		return $video_url;
	}
}
if ( ! function_exists( 'fd_get_supported_video_embed_url' ) ) {
	function fd_get_supported_video_embed_url( ?string $url ) : string {
		$video_url = '';

		if ( $url ) {
			$youtube_id = FD_YouTube::get_id( $url );
			if ( $youtube_id ) {
				$video_url = 'https://www.youtube.com/embed/' . $youtube_id;
			} elseif ( false !== strpos( $video_url, 'vimeo' ) ) {
				preg_match( '/vimeo.com\/(\d+)/', $url, $matches );
				if ( isset( $matches[1] ) ) {
					$video_url = ' https://vimeo.com/' . $matches[1];
				}
			}
		}

		return $video_url;
	}
}

if ( ! function_exists( 'fd_get_the_pagination' ) ) {
	/** @noinspection DuplicatedCode, HtmlUnknownTarget */
	function fd_get_the_pagination( array $args = array() ) : string {
		global $wp_query;

		$old_query = $wp_query;
		if ( isset( $args['query'] ) ) {
			$wp_query = $args['query'];
		}

		$format = '';
		if ( isset( $args['format'] ) ) {
			$format = trim( str_replace( '=%#%', '', $args['format'] ), '?' );
		}

		$args       = apply_filters( 'fd_pagination_args', $args );
		$pagination = paginate_links( wp_parse_args( $args, array( 'type' => 'list' ) ) );

		if ( ! empty( $args['first_last'] ) ) {

			$total   = $wp_query->max_num_pages;
			$current = get_query_var( 'paged' ) ? (int) get_query_var( 'paged' ) : 1;

			$first_url = get_pagenum_link();
			$last_url  = get_pagenum_link( $total );
			if ( $format ) {
				$last_url  = str_replace(
					array( '%_%', '%#%' ),
					array( $args['format'], $total ),
					trailingslashit( explode( '?', $first_url )[0] ) . '%_%'
				);
				$first_url = remove_query_arg( $format, $first_url );
			}

			$first_text  = esc_html__( 'First Page', 'fastdev' );
			$first_link  = sprintf( '<a href="%s" class="first-page">%s</a>', $first_url, $first_text );
			$last_text   = esc_html__( 'Last Page', 'fastdev' );
			$last_link   = sprintf( '<a href="%s" class="last-page">%s</a>', $last_url, $last_text );
			$pattern     = array();
			$replacement = array();

			if ( $current > 1 ) {
				$pattern[]     = '/(<ul[^>]*>)/';
				$replacement[] = "$1<li>$first_link</li>";
			}

			if ( $current < $total ) {
				$pattern[]     = '/(<\/ul>)/';
				$replacement[] = "<li>$last_link</li>$1";
			}

			$pagination = preg_replace( $pattern, $replacement, $pagination );
		}

		$wp_query = $old_query;

		return (string) $pagination;
	}
}

if ( ! function_exists( 'fd_the_pagination' ) ) {
	function fd_the_pagination( array $args = array() ) : void {
		echo fd_get_the_pagination( $args );
	}
}

/**
 * Other helpers that you probably don't need to use
 */
if ( ! function_exists( 'fd_maybe_install' ) ) {
	function fd_maybe_install() : void {
		locate_template( 'inc/install.php', true );
	}
}
if ( ! function_exists( 'fd_init' ) ) {
	function fd_init() : void {
		do_action( 'fd_before_init' );

		locate_template( 'inc/ChromePhp.php', true );
		locate_template( 'inc/hooks.php', true );

		wp_clean_themes_cache();

/*		FD_ACF_Add_Field_Helper::init();
		FD_ACF_Flex_Content::init();
		FD_ACF_Relationship_All::init();
		FD_ACF_WYSIWYG_Height::init();
		FD_ACF_Search::init();
		FD_Extend_WPLink::init();
		FD_Fix_GF_Invisible_ReCaptcha::init();
		FD_Admin_Bar::init();*/
		FD_ACF_Google_Maps_API::init();
		FD_CPT::init();
		FD_Images::init();
		//FD_Importer::init();
		FD_Login_Style::init();
		FD_Nav::init();
		FD_Not_A_Page::init();
		FD_SVG::init();
		FD_Tax::init();
		FD_TinyMCE::init();


		do_action( 'fd_init' );
		if ( fd_is_plugin_active( 'woocommerce/woocommerce.php' ) ) {
			locate_template( 'woocommerce/wc-functions.php', true );
		}

		locate_template( 'theme-functions.php', true );
	}
}
if ( ! function_exists( 'fd_class_file_autoloader' ) ) {
	function fd_class_file_autoloader( string $class_name ) : void {
		if ( 0 !== strncmp( $class_name, 'FD_', 3 ) ) {
			return;
		}
		$file_name      = strtolower( $class_name );
		$class_name     = 'class-' . str_replace(
			array(
				'_',
				'(',
				')',
			),
			array(
				'-',
				'',
				'',
			),
			$file_name
		);
		$trait_name     = 'trait-' . str_replace(
			array(
				'_',
				'(',
				')',
			),
			array(
				'-',
				'',
				'',
			),
			$file_name
		);

        foreach ( array() ) {

        }



		$template_names = array(
			'/inc/' . $class_name . '.php',
			'/inc/' . $trait_name . '.php',
			'/woocommerce/inc/' . $class_name . '.php',
			'/woocommerce/inc/' . $trait_name . '.php',
		);

		locate_template( $template_names, true );
	}
}
if ( ! function_exists( 'fd_is_plugin_active' ) ) {
	function fd_is_plugin_active( string $plugin ) : bool {
		return in_array( $plugin, (array) get_option( 'active_plugins', array() ), true );
	}
}
if ( ! function_exists( 'fd_array_to_excerpt' ) ) {
	function fd_array_to_excerpt( $values, string &$excerpt ) : void {
		$keys = array( 'text', 'content', 'title', 'subtitle' );
		if ( is_array( $values ) ) {
			foreach ( $values as $key => $value ) {
				if ( ! empty( $value ) ) {
					if ( is_array( $value ) && ! isset( $value['filename'] ) ) {
						fd_array_to_excerpt( $value, $excerpt );
					} elseif ( is_string( $value ) && in_array( $key, $keys, true ) ) {
						$excerpt .= $value . "\n";
					}
				}
			}
		}
	}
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

if ( ! function_exists( 'fd_remove_filter_for_class' ) ) {
	function fd_remove_filter_for_class( string $hook, string $class, string $method, int $priority = 10 ) {
		global $wp_filter;

		$callbacks = $wp_filter[ $hook ][ $priority ] ?? array();
		if ( $callbacks ) {
			foreach ( $callbacks as $id => $filter ) {
				if ( $filter['function'][1] === $method && get_class( $filter['function'][0] ) === $class ) {
					unset( $wp_filter[ $hook ]->callbacks[ $priority ][ $id ] );
				}
			}
		}
	}
}

if ( ! function_exists( 'fd_the_title' ) ) {
	function fd_the_title( $title, $class = '' ) {
		echo fd_get_the_title( $title, $class );
	}
}

if ( ! function_exists( 'fd_get_the_title' ) ) {
	function fd_get_the_title( $title, $class = '' ) : string {
		return '<' . $title['tag'] . ' class="' . $class . '">' . $title['title_text'] . '</' . $title['tag'] . '>';
	}
}

// An alternative way to send debug info to the Query monitor

if ( ! function_exists( 'fd_debug' ) ) {
	function fd_debug( $var ) {
		do_action( 'qm/debug', $var );
	}
}

// Prevent critical error on debug call while Kint Debugger plugin is not active.
require_once ABSPATH . 'wp-admin/includes/plugin.php';
if ( ! is_plugin_active( 'kint-debugger/kint-debugger.php' ) ) {
	function d() {
		return '';
	}
}

if ( ! function_exists( 'fd_the_social_media' ) ) {
	function fd_the_social_media( string $color = 'white' ) : void {
		?>
		<div class="social">
		<?php
		while ( have_rows( 'fd_social_media', 'options' ) ) {
			the_row();
			$sm   = get_sub_field( 'social_media' );
			$name = '';

			switch ( $sm ) {
				case 'inst':
					$name = 'Instagram';
					break;
				case 'ln':
					$name = 'Facebook';
					break;
				case 'fb':
				default:
					$name = 'LinkedIn';
					break;
			}
			?>
			<a href="<?php the_sub_field( 'url' ); ?>" class="<?php echo $sm; ?>-<?php echo $color; ?>"><?php echo $name; ?></a>
			<?php
		}
		?>
		</div>
		<?php
	}
}
