<?php

class FD_Header_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$menu_item = $data_object;

		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = ( $depth ) ? str_repeat( $t, $depth ) : '';

		$classes    = empty( $menu_item->classes ) ? array() : (array) $menu_item->classes;
		$classes[]  = 'menu-item-' . $menu_item->ID;
		$front_page = array_search( 'current-menu-item', $classes );

		if ( $front_page ) {
			unset( $classes[ $front_page ] );
		}

		$args = apply_filters( 'nav_menu_item_args', $args, $menu_item, $depth );

		$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $menu_item, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		// Checking if menu item is Requests page
		$requests_page = get_field( 'fd_requests_page', 'options' );

		if ( $requests_page === (int) $menu_item->object_id ) {
			$id_text = 'menu-item-requests';
		} else {
			$id_text = 'menu-item-' . $menu_item->ID;
		}

		$id = apply_filters( 'nav_menu_item_id', $id_text, $menu_item, $args, $depth );
		$id = $id ? ' id="' . esc_attr( $id ) . '"' : '';

		$output .= $indent . '<li' . $id . $class_names . '>';

		$atts           = array();
		$atts['title']  = ! empty( $menu_item->attr_title ) ? $menu_item->attr_title : '';
		$atts['target'] = ! empty( $menu_item->target ) ? $menu_item->target : '';
		if ( '_blank' === $menu_item->target && empty( $menu_item->xfn ) ) {
			$atts['rel'] = 'noopener';
		} else {
			$atts['rel'] = $menu_item->xfn;
		}
		$atts['href']         = ! empty( $menu_item->url ) ? $menu_item->url : '';
		$atts['aria-current'] = $menu_item->current ? 'page' : '';

		$atts     = apply_filters( 'nav_menu_link_attributes', $atts, $menu_item, $args, $depth );
		$is_login = get_field( 'is_login', $menu_item->ID );

		if ( $is_login ) {
			$atts['class'] = 'button button--primary button--sm button-login';
		}

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $menu_item->title, $menu_item->ID );

		$title       = apply_filters( 'nav_menu_item_title', $title, $menu_item, $args, $depth );
		$custom_atts = get_field( 'custom_attributes', $menu_item->ID );

		$item_output  = $args->before;
		$item_output .= '<a' . $attributes . $custom_atts . '>';
		$item_output .= $args->link_before . $title . $args->link_after;
		$item_output .= '</a>';
		$item_output .= $args->after;

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );
	}
}
