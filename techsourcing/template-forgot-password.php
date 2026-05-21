<?php
/**
 * Template Name: Forgot password
 */

get_header();
?>
<main>
	<section class="login">
		<div class="login-wrapper maximum-size maximum-size-460">
			<h2><?php the_title(); ?></h2>
			<div class="content">
				<?php FD_Users::the_forgot_pass_form(); ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
?>
