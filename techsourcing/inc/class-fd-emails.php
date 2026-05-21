<?php
class FD_Emails {
	protected int $form_id;
	protected string $template_file;
	protected array $template_tags;

	function __construct( protected array $fields ) {
		$logo_id             = get_field( 'fd_header_logo', 'option' );
		$logo                = wp_get_attachment_image_src( $logo_id, '0x50' );
		$this->template_tags = array(
			'[LOGO]'      => $logo[0],
			'[SITE_NAME]' => get_bloginfo( 'name' ),
			'[SITE_URL]'  => get_site_url(),
		);
	}

	private function disable_spam_check() : void {
		add_filter(
			'wpcf7_spam',
			function() {
				return true;
			}
		);
		add_filter(
			'wpcf7_skip_spam_check',
			function() {
				return true;
			}
		);
	}

	private function prepare_email() : string {
		$content = file_get_contents( get_stylesheet_directory() . '/templates/emails/parts/header.html' );
		$content .= file_get_contents( get_stylesheet_directory() . '/templates/emails/' . $this->template_file );
		$content .= file_get_contents( get_stylesheet_directory() . '/templates/emails/parts/footer.html' );
		$content = str_replace( array_keys( $this->template_tags ), array_values( $this->template_tags ), $content );

		return $content;
	}

	protected function set_template_tag( string $tag, string $value ) : void {
		if ( ! array_key_exists( $tag, $this->template_tags ) ) {
			$this->template_tags[ $tag ] = $value;
		}
	}

	public function send() : bool {
		self::disable_spam_check();

		$_POST = $this->fields;

		$cf                    = WPCF7_ContactForm::get_instance( $this->form_id );
		$props                 = $cf->get_properties();
		$props['mail']['body'] = $this->prepare_email();
		$cf->set_properties( $props );
		$submission = WPCF7_Submission::get_instance( $cf );

		return ( 'mail_sent' === $submission->get_status() );
	}
}