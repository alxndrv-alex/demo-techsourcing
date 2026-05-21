<?php

class FD_Acf_Multisite_Location extends ACF_Location {
	public function initialize() {
		$this->name        = 'site';
		$this->label       = __( 'Site', 'acf' );
		$this->category    = 'Network';
		$this->object_type = 'site';
	}

	public function get_values( $rule ) : array {
		$choices = array( 'all' => 'All' );
		$sites   = get_sites();

		foreach ( $sites as $site ) {
			$choices[ $site->blog_id ] = get_blog_option( $site->blog_id, 'blogname' );
		}
		return $choices;
	}

	public function match( $rule, $screen, $field_group ) : bool {
		$current_site  = get_current_blog_id();
		$selected_site = (int) $rule['value'];

		if ( '==' === $rule['operator'] ) {
			$match = ( $current_site === $selected_site );
		} elseif ( '!=' === $rule['operator'] ) {
			$match = ( $current_site !== $selected_site );
		}

		return $match;
	}
}
