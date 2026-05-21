<form class="form sign-up-wrapper" action="<?php the_permalink( FD_Users::$signup_id ); ?>" method="post">
	<div class="sign-up-content">
		<div class="sign-up-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="company-name">Company name</label>
			</div>

			<input id="company-name" class="input" type="text" name="company-name" required />
			<?php FD_Users::the_error_block( 'company_error' ); ?>
		</div>

		<div class="sign-up-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="email">Email</label>
			</div>

			<input id="email" class="input" type="email" placeholder="your.email@domain.com" name="email" required />
			<?php FD_Users::the_error_block( 'email_error' ); ?>
		</div>

		<div class="sign-up-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="password">Password</label>
			</div>

			<input id="password" class="input" type="password" name="password" required />
			<?php FD_Users::the_error_block( 'password_error' ); ?>
		</div>

		<div class="sign-up-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="repeat-password">Repeat password</label>
			</div>

			<input id="repeat-password" class="input" type="password" name="repeat-password" required />
			<?php FD_Users::the_error_block( 'repeat_password_error' ); ?>
		</div>
	</div>

	<div class="sign-up-content">
		<input type="hidden" name="fd_action" value="signup">
		<?php wp_nonce_field( FD_Users::$nonce_action ); ?>
		<input type="submit" value="Sign up" class="button" style="color: #fff">
	</div>
</form>

<div class="sign-up-content">
	<a class="button-clean" href="<?php the_permalink( FD_Users::$login_id ); ?>">Already have an account?</a>
</div>
