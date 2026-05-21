<?php

class FD_Images {

	public static $sizes = array();

	public static function init() : void {
		$sizes = array(
			// Default size for background images
			'1920x0'  => array(
				'width'  => 1920,
				'height' => 0,
				'crop'   => false,
			),
			// Size for first post thumbnail in archive.php
			'700x600' => array(
				'width'  => 700,
				'height' => 600,
				'crop'   => 'cover',
			),
			// Size for post thumbnail in archive.php
			'460x320' => array(
				'width'  => 460,
				'height' => 320,
				'crop'   => 'cover',
			),
			// Size for single post thumbnail
			'900x400' => array(
				'width'  => 900,
				'height' => 400,
				'crop'   => true,
			),
		);

		self::$sizes = apply_filters( 'fd_image_init_get_sizes', $sizes );

		add_action( 'after_setup_theme', array( self::class, 'register' ) );
		add_filter( 'image_resize_dimensions', array( self::class, 'add_crop_dimensions' ), 10, 6 );
		add_filter( 'the_content', array( self::class, 'remove_image_wrap_p' ), 99 );
		add_filter( 'acf_the_content', array( self::class, 'remove_image_wrap_p' ), 99 );
		add_filter( 'intermediate_image_sizes_advanced', array( self::class, 'recovery_crop' ) );
	}

	public static function add_size( string $name, string $crop = '', int $width = 0, int $height = 0 ) : void {
		if ( 0 === $width && 0 === $height ) {
			$sizes  = self::get_sizes( $name );
			$width  = $sizes['width'];
			$height = $sizes['height'];
		}
		if ( 0 === $width && 0 === $height && is_numeric( $width ) && is_numeric( $height ) ) {
			return;
		}
		self::$sizes[ $name ] = array(
			'width'  => $width > 0 ? (int) $width : 99999,
			'height' => $height > 0 ? (int) $height : 99999,
			'crop'   => 'cover' === $crop ? 'cover' : (bool) $crop,
		);
	}

	/** @noinspection OffsetOperationsInspection */
	public static function get_sizes( string $name ) : array {
		$sizes = explode( 'x', $name );

		return array(
			'width'  => absint( $sizes[0] ?? 0 ),
			'height' => absint( $sizes[1] ?? 0 ),
		);
	}

	public static function register() : void {
		foreach ( self::$sizes as $name => $args ) {
			add_image_size( $name, $args['width'], $args['height'], $args['crop'] );
		}
	}

	/**
	 * @noinspection PhpTooManyParametersInspection, ReturnTypeCanBeDeclaredInspection
	 */
	public static function add_crop_dimensions( $default, $orig_w, $orig_h, $new_w, $new_h, $crop ) {
		if ( 'cover' !== $crop ) {
			return $default;
		}

		$size_ratio = max( $new_w / $orig_w, $new_h / $orig_h );
		$crop_w     = round( $new_w / $size_ratio );
		$crop_h     = round( $new_h / $size_ratio );
		$s_x        = floor( ( $orig_w - $crop_w ) / 2 );
		$s_y        = floor( ( $orig_h - $crop_h ) / 2 );

		return array(
			0,
			0,
			(int) $s_x,
			(int) $s_y,
			(int) $new_w,
			(int) $new_h,
			(int) $crop_w,
			(int) $crop_h,
		);
	}

	public static function remove_image_wrap_p( ?string $content ) {
		$content = preg_replace( '/<p>(<img.*\/>)<\/p>/iU', '\1', $content );

		return $content;
	}

	public static function get_attachment_image( ?int $attachment_id, string $size = 'full', array $attr = array()
	) : string {
		self::check_size( $size );
		if ( is_numeric( $attachment_id ) ) {
			$attachment_id = (int) $attachment_id;
			$attr          = array_merge( array( 'class' => '' ), $attr );

			return wp_get_attachment_image( $attachment_id, $size, false, $attr );
		}

		return '';
	}

	protected static function check_size( string $size ) : void {
		$sizes   = get_intermediate_image_sizes();
		$sizes[] = 'full';
		if ( ! in_array( $size, $sizes, true ) ) {
			// phpcs:ignore WordPress.NamingConventions.ValidHookName
			do_action(
				'qm/error',
				'Size "{size}" not registered',
				array( 'size' => $size )
			);
		}
	}

	public static function get_bg_atts( ?int $attachment_id, string $size = 'full' ) : string {
		self::check_size( $size );
		$x2 = '';
		$x1 = (string) wp_get_attachment_image_url( $attachment_id, $size );
		if ( $x1 ) {
			$x2 = self::get_attachment_image_x2_url( $attachment_id, $size );
		}

		$atts = array(
			'data-1x' => $x1,
			'data-2x' => $x2,
			'style'   => "background-image: url('" . $x1 . "');",
		);

		return acf_esc_atts( acf_clean_atts( array_filter( $atts ) ) );
	}

	public static function get_attachment_image_x2_url( ?int $attachment_id, string $size = 'full' ) : string {
		$file = (array) image_get_intermediate_size( $attachment_id, $size );
		if ( isset( $file['path'] ) ) {
			$path_info = pathinfo( $file['path'] );
			if ( isset( $path_info['dirname'] ) ) {
				$upload_dir = wp_upload_dir();
				$extension  = $path_info['extension'] ?? '';
				$x2_file    = trailingslashit( $path_info['dirname'] ) . $path_info['filename'] . '@2x.' . $extension;
				if ( file_exists( $upload_dir['basedir'] . '/' . $x2_file ) ) {
					return $upload_dir['baseurl'] . '/' . $x2_file;
				}
			}
		}

		return '';
	}

	public static function recovery_crop( array $new_sizes ) : array {
		foreach ( $new_sizes as $name => $size ) {
			if ( isset( self::$sizes[ $name ] ) && 'cover' === self::$sizes[ $name ]['crop'] ) {
				$new_sizes[ $name ]['crop'] = 'cover';
			}
		}

		return $new_sizes;
	}
}
