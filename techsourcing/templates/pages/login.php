<?php
$ref_id        = url_to_postid( wp_get_referer() );
$ref_post_type = false;

if ( $ref_id ) {
    $ref_post_type = get_post_type( $ref_id );
}
?>
<form class="form" action="<?php the_permalink( FD_Users::$login_id ); ?>" method="post">
	<input class="input" type="text" placeholder="Email" name="log" />
	<?php FD_Users::the_error_block( 'email_error' ); ?>
	<?php FD_Users::the_error_block( 'disabled' ); ?>
	<?php FD_Users::the_error_block( 'deleted' ); ?>
	<input class="input" type="password" placeholder="Password" name="pwd" />
	<?php FD_Users::the_error_block( 'password_error' ); ?>
	<input type="hidden" name="fd_action" value="login">
    <?php
    if ( 'employees' === $ref_post_type ) :
    ?>
        <input type="hidden" name="fd_redirect" value="<?php echo $ref_id; ?>">
        <?php
    endif;
    ?>
	<input type="submit" value="Log In" class="button button--primary button--lg">
</form>

<div class="links">
	<a class="button-clean" href="<?php the_permalink( FD_Users::$forgot_pass_id ); ?>">Forgot password</a>
	<a class="button-clean" href="<?php the_permalink( FD_Users::$signup_id ); ?>">Create account</a>
</div>
