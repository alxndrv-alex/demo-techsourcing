<?php
class FD_Email_Test extends FD_Emails {
	function __construct( array $fields ) {
		parent::__construct( $fields );

		$this->form_id       = 3550;
		$this->template_file = 'test.html';
	}
}
