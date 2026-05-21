<?php
the_profile_saved_msg( FD_Users::$profile_saved );
?>
<form class="form" action="<?php the_permalink( FD_Users::$profile_id ); ?>" method="post" enctype="multipart/form-data">
	<div class="company-profile-content company-profile-main-information">
		<h4>Main information</h4>
		<div class="company-profile-content_upload">
			<div style="width: calc(100% - 400px);">
				<div class="avatar avatar-medium" >
					<?php FD_Users::the_user_image(); ?>
				</div>
			</div>
			<div class="buttons">
				<?php
				if ( ! $image ) :
					?>
					<label class="button button--primary button--outlined button--sm upload-file">
						Upload logo
						<input class="button button--primary button--outlined button--sm" type="file" placeholder="Input" name="profile-picture" accept="image/png, image/jpeg" onchange="validateUploadedFileSize(event)"/>
					</label>
					<?php
				endif;
				?>
				<?php
				if ( $image ) :
					?>
					<a href="<?php echo wp_nonce_url( get_permalink( FD_Users::$profile_id ) . '?action=remove_logo', FD_Users::$nonce_action ); ?>" class="button button--danger button--outlined button--sm" >Remove logo</a>
					<?php
				endif;
				?>
			</div>
		</div>

		<div class="company-profile-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="company-name">Company name</label>
			</div>

			<input <?php echo $company_name ? 'value="' . $company_name . '"' : ''; ?> id="company-name" class="input" type="text" name="company-name" required />
			<?php FD_Users::the_error_block( 'company_error' ); ?>
		</div>

		<div class="company-profile-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="email">Company email</label>
			</div>

			<input <?php echo $email ? 'value="' . $email . '"' : ''; ?> id="email" class="input" type="email" name="email" required />
			<?php FD_Users::the_error_block( 'company_email_error' ); ?>
		</div>

		<div class="company-profile-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="phone">Phone</label>
			</div>

			<input <?php echo $phone ? 'value="' . $phone . '"' : ''; ?> id="phone" class="input" type="text" name="phone" />
		</div>

		<div class="company-profile-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="country">Country</label>
			</div>

			<input <?php echo $country ? 'value="' . $country . '"' : ''; ?> id="country" class="input" type="text" name="country" />
		</div>

		<div class="company-profile-content-row company-profile-content-wrap">
			<div class="star-container">
				<label for="city">City</label>
			</div>

			<input <?php echo $city ? 'value="' . $city . '"' : ''; ?> id="city" class="input" type="text" name="city" />
		</div>

		<div class="company-profile-content-row company-profile-content-wrap">
			<div class="password-container">
				<div class="star-container">
					<label>Password</label>
				</div>
				<button class="button button--primary button--outlined button--sm"  type="button" onclick="togglePassChangeModal( 'block' );">Change</button>
			</div>
			<?php FD_Users::the_error_block( 'password_error' ); ?>
		</div>

		<div class="company-profile-content-row">
			<div class="line"></div>
		</div>

		<div class="company-profile-content-row buttons">
			<input type="hidden" name="fd_action" value="company-profile">
			<?php wp_nonce_field( FD_Users::$nonce_action ); ?>
			<button class="button button--primary">Save</button>
		</div>
	</div>
</form>

<div class="company-profile-content" style="gap: 20px; margin-bottom: 108px">
	<a class="link link-red" href="<?php echo wp_nonce_url( get_permalink( FD_Users::$profile_id ) . '?action=remove_account', FD_Users::$nonce_action ); ?>" onclick="return confirm('Are you sure, you want to delete it?')">Delete my profile</a>
	<?php
	if ( $delete_text ) :
		?>
		<p class="body-small" style="color: #9E9E9E"><?php echo $delete_text; ?></p>
		<?php
	endif;
	?>
</div>
