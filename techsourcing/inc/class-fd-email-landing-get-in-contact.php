<?php
class FD_Email_Landing_Get_In_Contact extends FD_Emails {
	function __construct( array $fields ) {
		parent::__construct( $fields );

		$this->form_id       = get_field( 'developers_landing_contact_request_form', 'option' );
		$this->template_file = 'landing-get-in-contact.html';
	}
}
