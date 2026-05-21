<?php
/**
 * Template Name: Login page
 */

$ref_id    = get_referer_employee_id();
$shortcode = '[google_login button_text="LOGIN WITH GOOGLE" force_display="yes"' . ( $ref_id ? ' redirect_to="' . get_permalink( $ref_id ) . '"' : '' ) . ' /]';

get_header();
?>
<main>
	<section class="login">
		<div class="login-wrapper maximum-size maximum-size-460">
			<h2><?php the_title(); ?></h2>
			<div class="content">
				<?php echo do_shortcode( $shortcode ); ?>
				<?php FD_Users::the_login_form(); ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
?>
