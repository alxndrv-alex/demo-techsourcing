<form class="form" action="<?php the_permalink( FD_Users::$forgot_pass_id ); ?>" method="post">
	<input class="input" type="text" placeholder="Email" name="email" required />
	<?php FD_Users::the_error_block( 'email_error' ); ?>
	<input type="hidden" name="fd_action" value="forgot-pass">
	<?php wp_nonce_field( FD_Users::$nonce_action ); ?>
	<input type="submit" value="Reset password" class="button button--primary button--lg">
</form>
