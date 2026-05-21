<?php
class FD_Email_Candidate_Rejected extends FD_Emails {
	function __construct( array $fields ) {
		parent::__construct( $fields );

		$this->form_id       = get_field( 'fd_candidate_rejected_email', 'option' );
		$this->template_file = 'candidate-rejected.html';
	}
}
