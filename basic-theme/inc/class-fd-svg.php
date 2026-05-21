<?php

class FD_SVG {
	public static function init() : void {
		add_filter(
			'upload_mimes',
			array( self::class, 'add' )
		);
		add_filter(
			'wp_check_filetype_and_ext',
			array( self::class, 'check' ),
			10,
			5
		);
		add_filter(
			'wp_prepare_attachment_for_js',
			array( self::class, 'show' )
		);
		add_filter(
			'wp_get_attachment_image_src',
			array( self::class, 'set_sizes' ),
			10,
			2
		);
		FD_TinyMCE::add_editor_styles(
			'img[src$=".svg"]',
			'
			background: #eee;
			box-shadow: inset 0 0 15px rgba(0,0,0,.1), inset 0 0 0 1px rgba(0,0,0,.05);
			min-width: 24px;
			'
		);
	}

	public static function add( array $mimes ) : array {
		$mimes['svg'] = 'image/svg+xml';

		return $mimes;
	}

	/** @noinspection PhpUnusedParameterInspection */
	public static function check( array $data, $file, $filename, $mimes, string $real_mime ) : array {
		if ( in_array( $real_mime, array( 'image/svg', 'image/svg+xml' ), true ) ) {
			if ( current_user_can( 'manage_options' ) ) {
				$data['ext']  = 'svg';
				$data['type'] = 'image/svg+xml';
			} else {
				$type_and_ext['type'] = false;
				$data['ext']          = false;
			}
		}

		return $data;
	}

	public static function show( array $response ) : array {
		if ( 'image/svg+xml' === $response['mime'] ) {
			$response['sizes'] = [
				'full' => [
					'url' => $response['url'],
				],
			];
		}

		return $response;
	}

	public static function set_sizes( $image, $attachment_id ) {
		if ( 'image/svg+xml' === get_post_mime_type( $attachment_id ) ) {
			$path = get_attached_file( $attachment_id );
			if ( file_exists( $path ) ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions
				$svg      = new SimpleXMLElement( file_get_contents( $path ) );
				$image[1] = (int) $svg['width'];
				$image[2] = (int) $svg['height'];
			}
		}

		return $image;
	}
}
