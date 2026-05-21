<?php
class FD_Email_Candidate_Approved extends FD_Emails {
	function __construct( array $fields ) {
		parent::__construct( $fields );

		$this->form_id       = get_field( 'fd_candidate_approved_email', 'option' );
		$this->template_file = 'candidate-approved.html';

		$this->set_template_tag( '[USERNAME]', $fields['username'] );
		$this->set_template_tag( '[PASSWORD]', $fields['password'] );
	}
}
