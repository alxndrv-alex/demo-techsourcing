<?php

class FD_ACF_Google_Maps_API {

	public static $api_key = '';

	public static $has_map = false;

	public static function init() : void {
		add_filter( 'acf/fields/google_map/api', array( self::class, 'set_api_key' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue' ) );
		add_action( 'wp_footer', array( self::class, 'dequeue' ), 5 );
		add_filter( 'script_loader_tag', array( self::class, 'add_async_defer' ), 10, 2 );
		if ( is_admin() ) {
			add_filter( 'acf/load_field/type=google_map', array( self::class, 'add_map' ) );
		} else {
			add_filter( 'acf/format_value/type=google_map', array( self::class, 'add_map' ) );
		}
	}

	public static function enqueue() : void {
		$key = self::get_api_key();
		if ( $key ) {
			wp_enqueue_script(
				'wld-googleapis',
				'https://maps.googleapis.com/maps/api/js?key=' . $key . '&callback=initMap',
				array(),
				1,
				true
			);
		}
	}

	public static function get_api_key() : string {
		return empty( self::$api_key ) ? (string) get_field( 'FD_api_google_maps_key', 'option' ) : self::$api_key;
	}

	public static function set_api_key( array $api ) : array {
		$api['key'] = self::get_api_key();

		return $api;
	}

	public static function dequeue() : void {
		if ( ! self::$has_map ) {
			wp_dequeue_script( 'wld-googleapis' );
		}
	}

	public static function add_map( $value ) {
		self::$has_map = true;

		return $value;
	}

	public static function add_async_defer( string $tag, string $handle ) : string {
		if ( 'wld-googleapis' === $handle ) {
			return str_replace( ' src', ' defer src', $tag );
		}

		return $tag;
	}
}
