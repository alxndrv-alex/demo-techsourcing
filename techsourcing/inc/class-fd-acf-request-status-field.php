<?php

class FD_ACF_Request_Status_Field extends acf_field {

	public static array $all_statuses = array(
		'new'         => 'New',
		'in-progress' => 'In Progress',
		//'approved'  => 'Approved',
		'completed'   => 'Completed',
		'rejected'    => 'Rejected',
		'canceled'    => 'Canceled',
	);

	public function initialize() : void {
		$this->name     = 'request_status';
		$this->label    = __( 'Request status', 'parent-theme' );
		$this->category = 'Custom';
		$this->defaults = array(
			'return_format' => 'value',
			'allow_null'    => 0,
		);
	}

	public function input_admin_enqueue_scripts() {
		wp_enqueue_style( $this->name, get_theme_file_uri( '/css/fd-acf-request-status.css' ) );
	}

	public function get_statuses_to_show( $name ) : array {
		$statuses_to_show = match ( $name ) {
			'new' => array(
				'in-work',
				'rejected',
			),
			'in-work' => array(
				'approved',
				'rejected',
			),
			'approved' => array(
				'completed',
				'rejected',
			),
			'none', '' => array_keys( self::$all_statuses ),
			'completed', 'rejected' => array(),
		};

		return $statuses_to_show;
	}

	/** @noinspection HtmlUnknownAttribute */
	public function render_field( array $field ) : void {
		$html           = '';
		$options        = '';
		$field          = array_merge( $this->defaults, $field );
		$current_status = $field['value'] ?? 'none';
		//$statuses       = $this->get_statuses_to_show( $current_status );
		$statuses       = $this::$all_statuses;

		foreach ( $statuses as $value => $status ) {
			if ( $value !== $current_status ) {
				$options .= sprintf(
					'<option value="%s">%s</option>',
					//$status,
					//self::$all_statuses[ $status ]
					$value,
					$status
				);
			}
		}

		$html .= '<div class="fd_field_request_status_wrapper">';
		$html .= '<span class="current_status"><strong>Current status:</strong> ' . ( 'none' !== $current_status ? self::$all_statuses[ $current_status ] : $current_status ) . '</span>';

		if ( ! empty( $options ) ) {
			$html .= '<span class="current_status">';
			$html .= '<strong>New status:</strong>';
			$html .= '<select name="' . $field['name'] . '">';
			$html .= '<option value="">' . __( '- Select a status -', 'parent_theme' ) . '</option>';
			$html .= $options;
			$html .= '</select>';
			$html .= '</span>';
			$html .= '<input type="submit" name="save" id="publish" class="button button-secondary button-large" value="Update">';
		}

		$html .= '</div>';

		echo $html;
	}
}
