<?php
class FD_Email_Landing_Developer_Request extends FD_Emails {
	function __construct( array $fields ) {
		parent::__construct( $fields );

		$this->form_id       = get_field( 'developers_landing_developer_request_form', 'option' );
		$this->template_file = 'landing-developer-request.html';
	}
}
