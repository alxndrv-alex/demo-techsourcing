<?php
/**
 * Template Name: Requests page
 */
get_header();
?>
	<main>
		<section class="requests">
			<div class="requests-wrapper maximum-size maximum-size-1140">
                <?php
                if ( FD_Users::user_has_requests() ) {
                ?>
                    <h3 class="requests-title"><?php echo post_type_archive_title(); ?></h3>
                    <?php
                    if ( FD_Users::is_customer() ) {
                        load_template( get_stylesheet_directory() . '/templates/pages/company-requests.php' );
                    } else if ( FD_Users::is_employee() ) {
                        load_template( get_stylesheet_directory() . '/templates/pages/freelancer-requests.php' );
                    }
                    ?>
                <?php
                } else {
	                load_template( get_stylesheet_directory() . '/templates/pages/no-requests.php' );
                }

                FD_Requests::reset_updates_counter();
                ?>
			</div>
		</section>
	</main>
<?php
get_footer();
