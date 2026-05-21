<?php
$status             = get_field( 'status', $profile_id );
$first_name         = get_field( 'first_name', $profile_id );
$last_name          = get_field( 'last_name', $profile_id );
$email              = get_field( 'email', $profile_id );
$phone              = get_field( 'phone', $profile_id );
$country            = get_field( 'country', $profile_id );
$city               = get_field( 'city', $profile_id );
$zip_code           = get_field( 'zip_code', $profile_id );
$address            = get_field( 'address', $profile_id );
$skills             = get_field( 'skills', $profile_id );
$previous_projects  = get_field( 'previous_projects', $profile_id );
$created_by_request = get_post_meta( $profile_id, 'created_by_request', true );

if ( ! $skills ) {
	$skills             = get_field( 'skills', $created_by_request );
	$previous_projects  = get_field( 'previous_projects', $created_by_request );

	acf_update_metadata( $profile_id, 'skills', $skills );
	acf_update_metadata( $profile_id, 'previous_projects', $previous_projects );
}

the_profile_saved_msg( FD_Users::$profile_saved );
?>
<form class="candidate-profile-content candidate-profile-main-information" action="<?php the_permalink( FD_Users::$profile_id ); ?>" method="post" enctype="multipart/form-data">

	<h4>Main information</h4>

	<div class="candidate-profile-content-row avatar-row">
		<input id="avatar-uploader" type="file" name="profile-picture" accept=".png, .jpg, .jpeg" onchange="validateUploadedFileSize(event)" hidden>

		<div style="width: calc(100% - 480px);">
			<div class="avatar avatar-small">
				<?php FD_Users::the_profile_image( $profile_id, true ); ?>
			</div>
		</div>

		<div class="buttons">
			<?php
			if ( ! FD_Users::has_profile_image( $profile_id ) ) :
				?>
				<label for="avatar-uploader" class="button button--primary button--outlined button--sm upload-file">
					Upload photo
				</label>

			<?php
			endif;
			?>
			<?php
			if ( FD_Users::has_profile_image( $profile_id ) ) :
				?>
				<a href="<?php echo wp_nonce_url( get_permalink( FD_Users::$profile_id ) . '?action=remove_logo', FD_Users::$nonce_action ); ?>" class="button button--danger button--outlined button--sm" >Remove logo</a>
			<?php
			endif;
			?>
		</div>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label for="first-name">First name</label>
		<input id="first-name" class="input" type="text" name="first-name" autocomplete="given-name" value="<?php echo $first_name;?>" required/>
		<?php FD_Users::the_error_block( 'candidate_fname_error' ); ?>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label for="last-name">Last name</label>
		<input id="last-name" class="input" type="text" name="last-name" autocomplete="family-name" value="<?php echo $last_name;?>" required/>
		<?php FD_Users::the_error_block( 'candidate_lname_error' ); ?>
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="email">Email</label>
		<input id="email" class="input" type="email" name="email" autocomplete="email" value="<?php echo $email; ?>" required/>
		<?php FD_Users::the_error_block( 'candidate_email_error' ); ?>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label>Password</label>
		<button class="button button--primary button--outlined button--sm"  type="button" onclick="togglePassChangeModal( 'block' );">Change</button>
		<?php FD_Users::the_error_block( 'password_error' ); ?>
	</div>

	<div class="candidate-profile-content-row">
		<div class="line"></div>
	</div>

	<div class="candidate-profile-content-row">
		<h4>Requests</h4>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label>Status</label>

		<label data-tag="available" class="radioButton">
			<input type="radio" name="status" value="available" <?php echo ( $status ? 'checked' : '' ); ?> required>
			<span class="check"></span>
			Available
		</label>
		<label data-tag="unavailable" class="radioButton">
			<input type="radio" name="status" value="unavailable" <?php echo ( ! $status ? 'checked' : '' ); ?>>
			<span class="check"></span>
			Unavailable
		</label>
	</div>

	<div class="candidate-profile-content-row">
		<div class="line"></div>
	</div>

	<div class="candidate-profile-content-row">
		<h4>Skills</h4>
	</div>

	<div class="dynamic-block-container dynamic-block-skills">
	<?php the_profile_skills( $skills ); ?>
	</div>

	<!--<div class="candidate-profile-content-row" data-skill-block-add>
		<a class="subtitle" href="#" onClick="event.preventDefault(); addNewSkill();">Add profession</a>
	</div>-->

	<div class="candidate-profile-content-row">
		<div class="line"></div>
	</div>

	<div class="candidate-profile-content-row">
		<h4>Previous projects</h4>
	</div>


	<div class="dynamic-block-container dynamic-block-projects">
	<?php the_profile_projects( $previous_projects ); ?>
	</div>

	<!--<div class="candidate-profile-content-row" data-project-block-add>
		<a class="subtitle" href="#" onClick="event.preventDefault(); addNewProject();">Add project</a>
	</div>-->

	<div class="candidate-profile-content-row">
		<div class="line"></div>
	</div>

	<div class="candidate-profile-content-row">
		<h4>Contacts</h4>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label for="phone">Phone</label>
		<input id="phone" class="input" type="tel" name="phone" value="<?php echo $phone;?>"/>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label for="country">Country</label>
		<input id="country" class="input" type="text" name="country" value="<?php echo $country;?>"/>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label for="city">City</label>
		<input id="city" class="input" type="text" name="city" value="<?php echo $city;?>"/>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label for="zip-code">ZIP code</label>
		<input id="zip-code" class="input short" type="text" name="zip-code" value="<?php echo $zip_code;?>"/>
	</div>

	<div class="candidate-profile-content-row candidate-profile-content-wrap">
		<label for="address">Address</label>
		<input id="address" class="input" type="text" name="address" value="<?php echo $address;?>"/>
	</div>

	<div class="candidate-profile-content-row">
		<div class="line"></div>
	</div>

	<div class="candidate-profile-content-row buttons">
		<input type="hidden" name="profile_id" value="<?php echo $profile_id; ?>">
		<input type="hidden" name="fd_action" value="freelance-profile">
		<?php wp_nonce_field( FD_Users::$nonce_action ); ?>
		<button class="button button--primary button--lg" type="submit">Submit</button>
	</div>
</form>
<div class="candidate-profile-content" style="gap: 20px; margin-bottom: 108px">
	<a class="subtitle subtitle-red" href="<?php echo wp_nonce_url( get_permalink( FD_Users::$profile_id ) . '?action=remove_account', FD_Users::$nonce_action ); ?>" onclick="return confirm('Are you sure, you want to delete it?')">
		Delete my profile
	</a>
</div>
