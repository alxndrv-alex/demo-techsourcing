<?php
/**
 * Template Name: Company Sign up page
 */

$description = get_field( 'description' );

get_header();
?>
<main>
	<section class="sign-up">
		<div class="sign-up-wrapper maximum-size maximum-size-660">
			<div class="sign-up-content">
				<h1 class="sign-up-title"><?php the_title(); ?></h1>
				<?php echo do_shortcode( '[google_login button_text="SIGN UP WITH GOOGLE" force_display="yes" /]' ); ?>
			</div>
			<?php FD_Users::the_signup_form(); ?>
		</div>
	</section>
</main>
<?php
get_footer();
