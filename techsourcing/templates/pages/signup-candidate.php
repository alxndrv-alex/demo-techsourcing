<?php
$form  = FD_Users::get_the_form();
$fname = $_COOKIE['first_name'] ?? $form['first-name'];
$lname = $_COOKIE['last_name'] ?? $form['last-name'];
$email = $_COOKIE['email'] ?? $form['email'];
?>
<form class="create-candidate-account-content create-candidate-account-main-information" action="<?php the_permalink( FD_Users::$candidate_signup_id ); ?>" method="post" enctype="multipart/form-data">
	<h4>Main information</h4>

	<div class="create-candidate-account-content-row avatar-row">
		<input id="avatar-uploader" type="file" name="avatar" accept=".png, .jpg, .jpeg" onchange="validateUploadedFileSize(event);" hidden>

		<div style="width: calc(100% - 480px);">
			<div class="avatar avatar-small">
				<img id="avatar-uploader-preview" src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/avatar-placeholder.svg" alt="avatar">
			</div>
		</div>

		<div class="buttons flex-1">
			<label for="avatar-uploader" class="button button--primary button--outlined button--sm">
				Upload photo
			</label>
			<button onclick="removeAvatar(event);" class="button button--danger button--outlined button--sm">
				Remove photo
			</button>
		</div>

	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="first-name">First Name</label>
		<input id="first-name" class="input" type="text" name="first-name"<?php echo ( $fname ? ' value="' . $fname . '"' : '' ); ?> autocomplete="first-name" required/>
		<?php FD_Users::the_error_block( 'fname_error' ); ?>
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="last-name">Last Name</label>
		<input id="last-name" class="input" type="text" name="last-name"<?php echo ( $lname ? ' value="' . $lname . '"' : '' ); ?> autocomplete="last-name" required/>
		<?php FD_Users::the_error_block( 'lname_error' ); ?>
	</div>

	<div class="create-candidate-account-content-row">
		<div class="line"></div>
	</div>

	<div class="create-candidate-account-content-row">
		<h4>Requests</h4>
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap candidate-profile__block">
		<label>Status</label>

		<label data-tag="available" class="radioButton">
			<input type="radio" name="status" value="available"<?php echo ( 'available' === $form['status'] || ! isset( $form['status'] ) ? ' checked' : '' ); ?> required>
			<span class="check"></span>
			Available
		</label>
		<label data-tag="unavailable" class="radioButton">
			<input type="radio" name="status" value="unavailable"<?php echo ( 'unavailable' === $form['status'] ? ' checked' : '' ); ?>>
			<span class="check"></span>
			Unavailable
		</label>
	</div>

	<div class="create-candidate-account-content-row">
		<div class="line"></div>
	</div>

	<div class="create-candidate-account-content-row">
		<h4>Skills</h4>
	</div>

	<div class="dynamic-block-container dynamic-block-skills">
		<div id="skill-block-1" data-skill-block="1" class="skill-block dynamic-block">
			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="profession-1">Profession</label>
				<input id="profession-1" class="input" type="text" name="skills[1][profession]"<?php echo ( $form['skills'][1]['profession'] ? ' value="' . $form['skills'][1]['profession'] . '"' : '' ); ?> required />
			</div>

			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="platforms-1">Platforms</label>
				<input id="platforms-1" class="input" type="text" name="skills[1][platforms]"<?php echo ( $form['skills'][1]['platforms'] ? ' value="' . $form['skills'][1]['platforms'] . '"' : '' ); ?>/>
			</div>

			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="languages-1">Languages</label>
				<input id="languages-1" class="input" type="text" name="skills[1][languages]"<?php echo ( $form['skills'][1]['languages'] ? ' value="' . $form['skills'][1]['languages'] . '"' : '' ); ?>/>
			</div>

			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="frameworks-1">Frameworks</label>
				<input id="frameworks-1" class="input" type="text" name="skills[1][frameworks]"<?php echo ( $form['skills'][1]['frameworks'] ? ' value="' . $form['skills'][1]['frameworks'] . '"' : '' ); ?>/>
			</div>

			<div class="create-candidate-account-content-row" data-skill-block-remove="1" style="display: none">
				<a class="subtitle subtitle-red" href="#"
				  onClick="event.preventDefault(); removeSkill(1);">
					Remove profession
				</a>
			</div>
		</div>
		<?php
		if ( $form['skills'] && count( $form['skills'] ) > 1 ):
			for ( $i = 2; $i <= count( $form['skills'] ); $i++ ):
				if ( ! empty( $form['skills'][ $i ]['profession'] ) || ! empty( $form['skills'][ $i ]['platforms'] ) || ! empty( $form['skills'][ $i ]['languages'] ) || ! empty( $form['skills'][ $i ]['frameworks'] ) ) :
			?>
					<div id="skill-block-<?php echo $i;?>" data-skill-block="<?php echo $i;?>" class="skill-block dynamic-block">
						<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
							<label for="profession-<?php echo $i;?>">Profession</label>
							<input id="profession-<?php echo $i;?>" class="input" type="text" name="skills[<?php echo $i;?>][profession]"<?php echo ( $form['skills'][$i]['profession'] ? ' value="' . $form['skills'][$i]['profession'] . '"' : '' ); ?> required />
						</div>

						<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
							<label for="platforms-<?php echo $i;?>">Platforms</label>
							<input id="platforms-<?php echo $i;?>" class="input" type="text" name="skills[<?php echo $i;?>][platforms]"<?php echo ( $form['skills'][$i]['platforms'] ? ' value="' . $form['skills'][$i]['platforms'] . '"' : '' ); ?>/>
						</div>

						<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
							<label for="languages-<?php echo $i;?>">Languages</label>
							<input id="languages-<?php echo $i;?>" class="input" type="text" name="skills[<?php echo $i;?>][languages]"<?php echo ( $form['skills'][$i]['languages'] ? ' value="' . $form['skills'][$i]['languages'] . '"' : '' ); ?>/>
						</div>

						<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
							<label for="frameworks-<?php echo $i;?>">Frameworks</label>
							<input id="frameworks-<?php echo $i;?>" class="input" type="text" name="skills[<?php echo $i;?>][frameworks]"<?php echo ( $form['skills'][$i]['frameworks'] ? ' value="' . $form['skills'][$i]['frameworks'] . '"' : '' ); ?>/>
						</div>

						<div class="create-candidate-account-content-row" data-skill-block-remove="<?php echo $i;?>" style="display: none">
							<a class="subtitle subtitle-red" href="#"
							   onClick="event.preventDefault(); removeSkill(<?php echo $i;?>);">
								Remove profession
							</a>
						</div>
					</div>
				<?php
				endif;
			endfor;
		endif;
		?>
	</div>

	<div class="create-candidate-account-content-row" data-skill-block-add>
		<a class="subtitle" href="#" onClick="event.preventDefault(); addNewSkill();">Add profession</a>
	</div>

	<div class="create-candidate-account-content-row">
		<div class="line"></div>
	</div>

	<div class="create-candidate-account-content-row">
		<h4>Previous projects</h4>
	</div>


	<div class="dynamic-block-container dynamic-block-projects">
		<div id="project-block-1" data-project-block="1" class="project-block dynamic-block">
			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="title-1">Project title</label>
				<input id="title-1" class="input" type="text" name="projects[1][title]"<?php echo ( $form['projects'][1]['title'] ? ' value="' . $form['projects'][1]['title'] . '"' : '' ); ?>/>
			</div>

			<div class="create-candidate-account-content-row create-candidate-account-content-wrap period-row">
				<label for="period-1">Period</label>
				<div class="period-container">
					<input id="period-1"
						  class="input input-date"
						  type="date"
						  placeholder="From"
						  name="projects[1][start-date]"
						  <?php echo ( $form['projects'][1]['start-date'] ? ' value="' . $form['projects'][1]['start-date'] . '"' : '' ); ?> />
					<label for="period-1-end-date"> - </label>
					<input id="period-1-end-date"
						  class="input input-date"
						  type="date"
						  name="projects[1][end-date]"
						  <?php echo ( $form['projects'][1]['end-date'] ? ' value="' . $form['projects'][1]['end-date'] . '"' : '' ); ?> />
				</div>
			</div>

			<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
				<label for="role-1">Your role description</label>
				<input id="role-1" class="input" type="text" 
					  name="projects[1][role]"
					  <?php echo ( $form['projects'][1]['role'] ? ' value="' . $form['projects'][1]['role'] . '"' : '' ); ?> />
			</div>

			<div class="create-candidate-account-content-row" data-project-block-remove="1"
				 style="display: none;">
				<a class="subtitle subtitle-red" href="#" onClick="event.preventDefault(); removeProject(1);">
					Remove project
				</a>
			</div>
		</div>
        <?php
        if ( $form['projects'] && count( $form['projects'] ) > 1 ) :
            for ( $i = 2; $i <= count( $form['projects'] ); $i++ ):
                if ( ! empty( $form['projects'][$i]['title'] ) || ! empty( $form['projects'][$i]['start-date'] ) || ! empty( $form['projects'][$i]['end-date'] ) || ! empty( $form['projects'][$i]['role'] ) ) :
        ?>
                    <div id="project-block-<?php echo $i; ?>" data-project-block="<?php echo $i; ?>" class="project-block dynamic-block">
                        <div class="create-candidate-account-content-row create-candidate-account-content-wrap">
                            <label for="title-<?php echo $i; ?>">Project title</label>
                            <input id="title-<?php echo $i; ?>" class="input" type="text" name="projects[<?php echo $i; ?>][title]"<?php echo ( $form['projects'][$i]['title'] ? ' value="' . $form['projects'][$i]['title'] . '"' : '' ); ?>/>
                        </div>

                        <div class="create-candidate-account-content-row create-candidate-account-content-wrap period-row">
                            <label for="period-<?php echo $i; ?>">Period</label>
                            <div class="period-container">
                                <input id="period-<?php echo $i; ?>"
                                       class="input input-date"
                                       type="date"
                                       placeholder="From"
                                       name="projects[<?php echo $i; ?>][start-date]"
					                <?php echo ( $form['projects'][$i]['start-date'] ? ' value="' . $form['projects'][$i]['start-date'] . '"' : '' ); ?> />
                                <label for="period-<?php echo $i; ?>-end-date"> - </label>
                                <input id="period-<?php echo $i; ?>-end-date"
                                       class="input input-date"
                                       type="date"
                                       name="projects[<?php echo $i; ?>][end-date]"
					                <?php echo ( $form['projects'][$i]['end-date'] ? ' value="' . $form['projects'][$i]['end-date'] . '"' : '' ); ?> />
                            </div>
                        </div>

                        <div class="create-candidate-account-content-row create-candidate-account-content-wrap">
                            <label for="role-<?php echo $i; ?>">Your role description</label>
                            <input id="role-<?php echo $i; ?>" class="input" type="text"
                                   name="projects[<?php echo $i; ?>][role]"
				                <?php echo ( $form['projects'][$i]['role'] ? ' value="' . $form['projects'][$i]['role'] . '"' : '' ); ?> />
                        </div>

                        <div class="create-candidate-account-content-row" data-project-block-remove="<?php echo $i; ?>"
                             style="display: none;">
                            <a class="subtitle subtitle-red" href="#" onClick="event.preventDefault(); removeProject(<?php echo $i; ?>);">
                                Remove project
                            </a>
                        </div>
                    </div>
        <?php
                endif;
	        endfor;
        endif;
        ?>
	</div>

	<div class="create-candidate-account-content-row" data-project-block-add>
		<a class="subtitle" href="#" onClick="event.preventDefault(); addNewProject();">Add project</a>
	</div>

	<div class="create-candidate-account-content-row">
		<div class="line"></div>
	</div>

	<div class="create-candidate-account-content-row">
		<h4>Contacts</h4>
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="email">Email</label>
		<input id="email" class="input" type="email" name="email"<?php echo ( $email ? ' value="' . $email . '"' : '' ); ?> autocomplete="email" required/>
		<?php FD_Users::the_error_block( 'email_error' ); ?>
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="phone">Phone</label>
		<input id="phone" class="input" type="tel" name="phone"<?php echo ( $form['phone'] ? ' value="' . $form['phone'] . '"' : '' ); ?> />
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="country">Country</label>
		<input id="country" class="input" type="text" name="country"<?php echo ( $form['country'] ? ' value="' . $form['country'] . '"' : '' ); ?> />
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="city">City</label>
		<input id="city" class="input" type="text" name="city"<?php echo ( $form['city'] ? ' value="' . $form['city'] . '"' : '' ); ?> />
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="zip-code">ZIP code</label>
		<input id="zip-code" class="input short" type="text" name="zip-code"<?php echo ( $form['zip-code'] ? ' value="' . $form['zip-code'] . '"' : '' ); ?> />
	</div>

	<div class="create-candidate-account-content-row create-candidate-account-content-wrap">
		<label for="address">Address</label>
		<input id="address" class="input" type="text" name="address"<?php echo ( $form['address'] ? ' value="' . $form['address'] . '"' : '' ); ?> />
	</div>

	<div class="create-candidate-account-content-row">
		<div class="line"></div>
	</div>

	<div class="create-candidate-account-content-row">
		<label class="checkbox">
			<input type="checkbox" name="agreement" required>
			<span class="check">
				<img src="<?php get_stylesheet_directory_uri(); ?>/images/checkbox.svg" alt="">
			</span>
			<span class="value">I agree to Terms and Conditions</span>
		</label>
	</div>

	<div class="create-candidate-account-content-row"></div>

	<div class="create-candidate-account-content-row buttons">
		<input type="hidden" name="fd_action" value="candidate-signup">
		<?php wp_nonce_field( FD_Users::$nonce_action ); ?>
		<button class="button button--primary button--lg" type="submit">Submit</button>
	</div>
</form>
<?php
