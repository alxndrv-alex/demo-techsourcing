<?php
class FD_Email_Reset_Password extends FD_Emails {
	function __construct( array $fields ) {
		parent::__construct( $fields );

		$this->form_id       = get_field( 'fd_password_reset_email', 'option' );
		$this->template_file = 'forgot-password.html';
	}
}
