<?php
class FD_ACF_Post_Type_Field extends acf_field {
	public function initialize() : void {
		$this->name     = 'post type';
		$this->label    = __( 'Post Type', 'parent-theme' );
		$this->category = 'relational';
		$this->defaults = array(
			'multiple'   => 0,
			'allow_null' => 1,
		);
	}

	/** @noinspection HtmlUnknownAttribute */
	public function render_field( array $field ) : void {
		$html     = '';
		$hidden   = '';
		$multiple = '';
		$options  = '';
		$field    = array_merge( $this->defaults, $field );

		$post_types = FD_CPT::$types;

		$type_list = array(
			'post' => 'Post',
			'page' => 'Page',
		);

		foreach ( $post_types as $slug => $obj ) {
			$type_list[ $slug ] = $obj['single_label'];
		}

		foreach ( $type_list as $slug => $label ) {
			$selected = '';
			if ( $field['value'] === $slug ) {
				$selected = 'selected="selected"';
			}

			$options .= sprintf(
				'<option value="%s" %s>%s</option>',
				$slug,
				$selected,
				$label
			);
		}
		$html .= $hidden;
		$html .= '<select name="' . $field['name'] . $multiple . '">';
		$html .= '<option value="">' . __( 'Select a post type:', 'parent-theme' ) . '</option>';
		$html .= $options;
		$html .= '</select>';

		echo $html;
	}
}
