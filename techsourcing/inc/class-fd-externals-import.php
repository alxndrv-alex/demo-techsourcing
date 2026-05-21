<?php
abstract class FD_Externals_Import {
	protected static function request( string $url, string $method, array $args ): mixed {
		$data = call_user_func( 'wp_remote_' . $method, $url, $args );

		if ( is_wp_error( $data ) ) {
			echo_dbg( $data );
		}

		return ( ! is_wp_error( $data ) ? json_decode( $data['body'] ) : false );
	}
}

