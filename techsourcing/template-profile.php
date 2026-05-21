<?php
/**
 * Template Name: Company profile page
 */

$description  = get_field( 'description' );
$user         = wp_get_current_user();
$company_name = get_field( 'company_name', 'user_' . $user->ID );

get_header();
?>
	<main>
		<div class="breadcrumbs-wrapper maximum-size maximum-size-1140">
			<?php the_back_button(); ?>
		</div>

		<section class="company-profile">
			<div class="company-profile-wrapper maximum-size maximum-size-660">
				<div class="company-profile-content">
					<h1 class="company-profile-title">
						<?php
						if ( 'customer' === $user->roles[0] ) {
							echo $company_name ?? 'Company';
							echo ' profile';
						} else {
							echo 'Your profile';
						}
						?>
					</h1>
				</div>
				<?php
				if ( 'customer' === $user->roles[0] ) {
					FD_Users::the_company_profile_form();
				} else {
					FD_Users::the_freelancer_profile_form();
				}
				?>
			</div>
            <div id="passChangeModal" class="modal-box" onclick="togglePassChangeModal()">
                <div class="modal-box__content" onclick="event.stopPropagation()">
					<form class="form" action="<?php the_permalink( FD_Users::$profile_id ); ?>" method="post">
                        <div class="modal-box__close">
                            <span onclick="togglePassChangeModal()" class="close">&times;</span>
                        </div>
                        <div class="modal-box__content-body">
                            <h4>Change password</h4>

                            <div class="company-profile-content-row company-profile-content-wrap">
                                <div class="star-container">
                                    <label for="new-password">New password</label>
                                </div>
                                <input
                                        id="new-password"
                                        class="input"
                                        type="password"
                                        name="new-password"
                                        pattern="<?php echo FD_Users::$password_pattern; ?>"
                                        oninput="validatePassword(event)"
                                        required
                                />
                            </div>
                            <div class="company-profile-content-row company-profile-content-wrap">
                                <div class="star-container">
                                    <label for="confirm-password">Repeat password</label>
                                </div>

                                <input
                                        id="confirm-password"
                                        class="input"
                                        type="password"
                                        name="confirm-password"
                                        oninput="validateConfirmPassword(this, 'new-password');"
                                        required
                                />
                            </div>
                            <div class="modal-box__content-body__buttons">
								<input type="hidden" name="fd_action" value="update_password">
	                            <?php wp_nonce_field( FD_Users::$nonce_action ); ?>
                                <button class="button button--primary button--outlined"  onclick="togglePassChangeModal()">Cancel</button>
                                <button class="button button--primary">Change</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
		</section>
	</main>
<?php
get_footer();
