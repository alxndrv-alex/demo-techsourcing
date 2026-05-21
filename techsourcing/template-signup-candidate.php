<?php
/**
 * Template Name: Candidate Sign up page
 */

$description = get_field( 'description' );

get_header();
?>
	<main>
		<section class="create-candidate-account">
			<div class="create-candidate-account-wrapper maximum-size maximum-size-744">
				<div class="create-candidate-account-content">
					<h1 class="create-candidate-account-title"><?php the_title(); ?></h1>
					<?php echo do_shortcode( '[google_login button_text="SIGN UP WITH GOOGLE" force_display="yes" redirect_to="' . get_permalink( FD_Users::$candidate_signup_id ) . '" /]' ); ?>
				</div>
				<?php FD_Users::the_freelancer_signup_form(); ?>
				<div class="create-candidate-account-content" style="gap: 20px; margin-bottom: 108px">
					<a class="subtitle" href="<?php the_permalink( FD_Users::$login_id ); ?>">Already have an account?</a>
				</div>
			</div>
		</section>
	</main>
<?php
get_footer();
