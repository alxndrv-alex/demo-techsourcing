<?php

class FD_Nav {

	public static $navs = array();

	public static function init() : void {
		add_action( 'after_setup_theme', array( self::class, 'register' ) );
	}

	public static function site_map_shortcode() : string {
		return (string) wp_nav_menu(
			array(
				'theme_location' => self::get_location( 'Site Map' ),
				'container'      => false,
				'menu_class'     => 'menu-site_map',
				'echo'           => false,
			)
		);
	}

	public static function get_location( string $label ) : string {
		return mb_strtolower( str_replace( ' ', '_', $label ) . '_location' );
	}

	public static function register() : void {
		self::add( 'Site Map' );
		add_shortcode( 'site_map', array( self::class, 'site_map_shortcode' ) );
		register_nav_menus( self::$navs );
	}

	public static function add( string $label ) : void {
		self::$navs[ self::get_location( $label ) ] = $label;
	}
}
