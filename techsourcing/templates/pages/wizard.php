<?php
$title    = get_field( 'fd_wizard_title', 'options' );
$employee = get_field( 'fd_wizard_employee', 'options' );
$team     = get_field( 'fd_wizard_team', 'options' );
$filters  = get_filters( false );
?>
<div id="wizard-modal" class="modal-window">
	<div class="modal-background" onclick="closeWizard()"></div>
	<div class="modal-content">
		<button class="close" onclick="closeWizard()">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M14.2031 12L19.2656 6.98438C19.5469 6.70312 19.5469 6.1875 19.2656 5.90625L18.0938 4.73438C17.8125 4.45312 17.2969 4.45312 17.0156 4.73438L12 9.79688L6.9375 4.73438C6.65625 4.45312 6.14062 4.45312 5.85938 4.73438L4.6875 5.90625C4.40625 6.1875 4.40625 6.70312 4.6875 6.98438L9.75 12L4.6875 17.0625C4.40625 17.3438 4.40625 17.8594 4.6875 18.1406L5.85938 19.3125C6.14062 19.5938 6.65625 19.5938 6.9375 19.3125L12 14.25L17.0156 19.3125C17.2969 19.5938 17.8125 19.5938 18.0938 19.3125L19.2656 18.1406C19.5469 17.8594 19.5469 17.3438 19.2656 17.0625L14.2031 12Z" fill="#424242"/>
			</svg>
		</button>

		<div class="content">
			<div class="title">Master wizard. Step <span class="current">1</span>/<span class="total">5</span></div>

			<div class="steps">
				<div data-step="0" class="step">
					<?php
					if ( $title ) :
						?>
						<div class="step-title"><?php echo $title; ?></div>
						<?php
					endif;
					?>

					<div class="selection-cards">
						<button data-role="Employee" class="selection-card" onclick="selectWizardRole(this)">
							<?php
							if ( $employee['step_1_icon'] ) :
								?>
								<img src="<?php echo $employee['step_1_icon']['sizes']['54x54']; ?>" alt="<?php echo $employee['step_1_title']; ?>">
								<?php
							endif;

							if ( $employee['step_1_title'] ) :
								?>
								<span class="step-title"><?php echo $employee['step_1_title']; ?></span>
								<?php
							endif;

							if ( $employee['step_1_description'] ) :
								?>
								<span class="step-description"><?php echo $employee['step_1_description']; ?></span>
								<?php
							endif;
							?>
						</button>

						<button data-role="Team" class="selection-card" onclick="selectWizardRole(this)">
							<?php
							if ( $team['step_1_icon'] ) :
								?>
								<img src="<?php echo $team['step_1_icon']['sizes']['54x54']; ?>" alt="<?php echo $team['step_1_title']; ?>">
								<?php
							endif;

							if ( $team['step_1_title'] ) :
								?>
								<span class="step-title"><?php echo $team['step_1_title']; ?></span>
								<?php
							endif;

							if ( $team['step_1_description'] ) :
								?>
								<span class="step-description"><?php echo $team['step_1_description']; ?></span>
								<?php
							endif;
							?>
						</button>
					</div>
				</div>

				<div data-step="1" data-step-role="employee" class="step">
					<?php
					if ( $employee['step_2_title'] ) :
						?>
						<div class="step-title"><?php echo $employee['step_2_title']; ?></div>
						<?php
					endif;
					?>
					<div class="step-content grid-view">
						<?php
						if ( $filters['role'] ) {
							foreach ( $filters['role'] as $role ) {
								?>
								<label data-tag="<?php echo $role->slug; ?>" class="checkbox">
									<input type="checkbox" name="<?php echo $role->slug; ?>">
									<span class="check">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/checkbox.svg" alt="">
									</span>
									<span class="value">
										<?php echo $role->name; ?>
									</span>
								</label>
								<?php
							}
						}
						?>
					</div>
				</div>

				<div data-step="1" data-step-role="team" class="step">
					<?php
					if ( $team['step_2_title'] ) :
						?>
						<div class="step-title"><?php echo $team['step_2_title']; ?></div>
						<?php
					endif;
					?>
					<div class="step-content">
						<?php
						if ( $team['step_2_options'] ) {
							foreach ( $team['step_2_options'] as $option ) {
								$val = format_wizard_value( $option['label'] );
								?>
								<label data-tag="<?php echo $val; ?>" class="radioButton">
									<input type="radio" name="kind-of-project">
									<span class="check"></span>

									<span class="value">
										<?php echo $option['label']; ?>
									</span>
								</label>
								<?php
							}
						}
						?>
					</div>
				</div>

				<div data-step="2" data-step-role="employee" class="step">
					<?php
					if ( $employee['step_3_title'] ) :
						?>
						<div class="step-title"><?php echo $employee['step_3_title']; ?></div>
						<?php
					endif;
					?>
					<div class="step-content grid-view">
						<?php
						if ( $filters['languages'] ) {
							foreach ( $filters['languages'] as $ln ) {
								?>
								<label data-tag="<?php echo $ln->slug; ?>" class="checkbox">
									<input type="checkbox" name="<?php echo $ln->slug; ?>">
									<span class="check">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/checkbox.svg" alt="">
									</span>

									<span class="value">
										<?php echo $ln->name; ?>
									</span>
								</label>
								<?php
							}
						}
						?>
					</div>
				</div>

				<div data-step="2" data-step-role="team" class="step">
					<?php
					if ( $team['step_3_title'] ) :
						?>
						<div class="step-title"><?php echo $team['step_3_title']; ?></div>
						<?php
					endif;
					?>
					<div class="step-content">
						<?php
						if ( $team['step_3_options'] ) {
							foreach ( $team['step_3_options'] as $option ) {
								$val = format_wizard_value( $option['label'] );
								?>
								<label data-tag="<?php echo $val; ?>" class="radioButton">
									<input type="radio" name="project-duration">
									<span class="check"></span>

									<span class="value">
										<?php echo $option['label']; ?>
									</span>
								</label>
								<?php
							}
						}
						?>
					</div>
				</div>

				<div data-step="3" data-step-role="employee" class="step">
					<?php
					if ( $employee['step_4_title'] ) :
						?>
						<div class="step-title"><?php echo $employee['step_4_title']; ?></div>
						<?php
					endif;
					?>
					<div class="step-content grid-view">
						<?php
						if ( $filters['frameworks'] ) {
							foreach ( $filters['frameworks'] as $fr ) {
								?>
								<label data-tag="<?php echo $fr->slug; ?>" class="checkbox">
									<input type="checkbox" name="<?php echo $fr->slug; ?>">
									<span class="check">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/checkbox.svg" alt="">
									</span>

									<span class="value">
										<?php echo $fr->name; ?>
									</span>
								</label>
								<?php
							}
						}
						?>
					</div>
				</div>

				<div data-step="3" data-step-role="team" class="step">
					<?php
					if ( $team['step_4_title'] ) :
						?>
						<div class="step-title"><?php echo $team['step_4_title']; ?></div>
						<?php
					endif;
					?>
					<div class="step-content grid-view h-40p">
						<label data-tag="do-not-know" class="checkbox">
							<input type="checkbox" id="checkbox-do-not-know" name="checkbox-do-not-know">
							<span class="check">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/checkbox.svg" alt="">
							</span>

							<span class="value">
								I don’t know
							</span>
						</label>
						<?php
						if ( $filters['role'] ) {
							foreach ( $filters['role'] as $role ) {
								?>
								<label data-tag="<?php echo $role->slug; ?>" class="checkbox">
									<input type="checkbox" name="checkbox-<?php echo $role->slug; ?>">
									<span class="check">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/checkbox.svg" alt="">
									</span>

									<span class="value">
										<?php echo $role->name; ?>
									</span>
								</label>
								<?php
							}
						}
						?>
					</div>

					<div class="employees-amount" data-tag="employees-amount">
						<label for="employees-amount">Amount of employees</label>

						<input id="employees-amount" class="input modal-input" type="text" placeholder="I don’t know" name="employees-amount">

						<div class="value" style="display: none">Amount of employees</div>
					</div>
				</div>

				<div data-step="4" data-step-role="employee" class="step">
					<?php
					if ( $employee['step_5_title'] ) :
						?>
						<div class="step-title"><?php echo $employee['step_5_title']; ?></div>
						<?php
					endif;
					?>
					<div class="step-content grid-view">
						<?php
						if ( $filters['db'] ) {
							foreach ( $filters['db'] as $db ) {
								?>
								<label data-tag="<?php echo $db->slug; ?>" class="checkbox">
									<input type="checkbox" name="<?php echo $db->slug; ?>">
									<span class="check">
										<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/checkbox.svg" alt="">
									</span>

									<span class="value">
										<?php echo $db->name; ?>
									</span>
								</label>
								<?php
							}
						}
						?>
					</div>
				</div>

				<div data-step="4" data-step-role="team" class="step">
					<?php
					if ( $team['step_5_label'] ) :
						?>
						<label for="phone-or-email" class="step-title"><?php echo $team['step_5_label']; ?></label>
						<?php
					endif;

					if ( is_user_logged_in() ) {
						$user  = wp_get_current_user();
						$email = get_field( 'contact_person_email', 'user_' . $user->ID );
					}
					?>
					<input id="phone-or-email" onkeyup="wizard_email(this)" class="input modal-input" type="email" placeholder="Email" name="email" <?php echo ( is_user_logged_in() ? 'value="' . $email . '"' : '' ); ?> />

					<?php
					if ( $team['step_5_bottom_text'] ) :
						?>
						<p class="body-regular"><?php echo $team['step_5_bottom_text']; ?></p>
						<?php
					endif;
					?>
				</div>

				<div data-step="5" data-step-role="employee" class="step">
					<?php
					if ( $employee['step_6_title'] ) :
						?>
						<div class="step-title"><?php echo $employee['step_6_title']; ?></div>
						<?php
					endif;
					?>
					<div class="step-content">
						<p>Please click the Search button to see developers that matching your criteria.</p>
						<?php
/*						if ( $employee['step_6_options'] ) {
							foreach ( $employee['step_6_options'] as $option ) {
								*/?><!--
								<label data-tag="<?php /*echo $option['value']; */?>" class="radioButton">
									<input type="radio" name="employee-experience">
									<span class="check"></span>

									<span class="value">
										<?php /*echo $option['label']; */?>
									</span>
								</label>
								--><?php
/*							}
						}
						*/?>
					</div>
				</div>

				<div data-step="5" data-step-role="team" class="step">
					<?php
					if ( $team['step_6_title'] ) :
						?>
						<div class="step-title"><?php echo $team['step_6_title']; ?></div>
						<?php
					endif;
					?>
					<?php
					if ( $team['step_6_text'] ) :
						?>
						<div class="step-description"><?php echo $team['step_6_text']; ?></div>
						<?php
					endif;
					?>
				</div>
			</div>
		</div>

		<div class="buttons">
			<div>
				<button class="button back" onclick="reduceStep()">Back</button>
				<button class="button search" onclick="wizardSearch()">Search</button>
				<button id="wizard-submit-button" class="button submit" onclick="wizardSubmit()" disabled>Submit</button>
				<button class="button button-close" onclick="wizardSearch()">Close</button>
			</div>

			<button class="button next" onclick="increaseStep()">Next</button>
		</div>
	</div>
</div>
