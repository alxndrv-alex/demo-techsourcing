<?php
get_header();
//$location    = get_field( 'location' );
$description        = get_field( 'description' );
$languages          = wp_get_post_terms( $post->ID, 'languages' );
$frameworks         = wp_get_post_terms( $post->ID, 'libs_techs_framvs' );
$class              = 'employee-wrapper maximum-size maximum-size-1140';
$request_btn_action = ( is_user_logged_in() ? 'sendRequest(this)' : "window.location.href='" . get_permalink( FD_Users::$login_id ) . "'" );

if ( is_user_logged_in() && FD_Users::is_favorite_employee( $post->ID ) ) {
	$class .= ' favourite';
}

if ( FD_Users::is_employee_requested_by_user( $post->ID ) ) {
	$class .= ' request-sent';
}
?>
	<main>
		<section class="breadcrumbs">
			<div class="breadcrumbs-wrapper maximum-size maximum-size-1140">
				<?php the_back_button(); ?>
			</div>
		</section>
		<section class="employee">
			<div class="<?php echo $class; ?>" data-id="<?php echo $post->ID; ?>">
				<div class="employee-details">
					<div class="employee-profile-box">
						<?php
						if ( has_post_thumbnail() ) :
							?>
							<div class="avatar avatar-big">
								<?php the_post_thumbnail( '342x342' ); ?>
							</div>
							<?php
						endif;
						?>
					</div>
					<?php
					if ( count( $languages ) > 0 || count( $frameworks ) > 0 ) :
						?>
						<span class="subtitle">Skills</span>
						<?php
						if ( count( $languages ) > 0 ) :
							?>
							<div class="employee-skills">
								<span class="title">Languages</span>
								<div class="filters">
									<?php
									foreach ( $languages as $ln ) :
										?>
										<span class="filter"><?php echo $ln->name; ?></span>
										<?php
									endforeach;
									?>
								</div>
							</div>
							<?php
						endif;
						?>
						<?php
						if ( count( $frameworks ) > 0 ) :
							?>
							<div class="employee-skills">
								<span class="title">Frameworks</span>
								<div class="filters">
									<?php
									foreach ( $frameworks as $fr ) :
										?>
										<span class="filter"><?php echo $fr->name; ?></span>
										<?php
									endforeach;
									?>
								</div>
							</div>
							<?php
						endif;
						?>
						<?php
					endif;
					?>
				</div>
				<div class="employee-description">
					<div class="employee-main__box">
						<div class="name-wrapper">
							<h1>
							<?php the_title(); ?>
							</h1>
							<?php
							if ( FD_Users::is_customer() ) :
							?>
								<button class="button-icon" onclick="updateFavouriteEmployee(this)">
									<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/star.svg" alt="star">

									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M15.9961 7.23828L22.1406 8.14062C22.6562 8.22656 23.0859 8.57031 23.2578 9.08594C23.4297 9.55859 23.3008 10.1172 22.9141 10.4609L18.4453 14.8867L19.5195 21.1602C19.6055 21.6758 19.3906 22.1914 18.9609 22.4922C18.5312 22.8359 17.9727 22.8359 17.5 22.6211L12 19.6562L6.45703 22.6211C6.02734 22.8359 5.42578 22.8359 5.03906 22.4922C4.60938 22.1914 4.39453 21.6758 4.48047 21.1602L5.51172 14.8867L1.04297 10.4609C0.65625 10.1172 0.527344 9.55859 0.699219 9.08594C0.871094 8.57031 1.30078 8.22656 1.81641 8.14062L8.00391 7.23828L10.7539 1.52344C10.9688 1.05078 11.4414 0.75 12 0.75C12.5156 0.75 12.9883 1.05078 13.2031 1.52344L15.9961 7.23828Z" fill="#3FA2F7"/>
									</svg>

									<div class="loader"></div>
								</button>
								<?php
							endif;
							?>
						</div>
						<span class="body-big">
							<?php echo_profiles_string( $post->ID ); ?>
						</span>
						<p> <?php echo $description; ?> </p>

							<div class="additional">
								<?php
								if ( ! FD_Users::is_employee() && ! FD_Users::is_employee_requested_by_user( $post->ID ) ) :
								?>
									<button class="button  button--primary button--lg" onclick="<?php echo $request_btn_action; ?>">Request</button>
									<div class="loader"></div>
									<?php
								endif;
								?>
								<div class="badge">
									<span>Request sent</span>
								</div>
							</div>
					</div>

					<?php
					if ( have_rows( 'previous_projects' ) ) :
						?>
						<div class="employee-previous">
							<span class="subtitle">Previous projects</span>
							<?php
							while ( have_rows( 'previous_projects' ) ) {
								the_row();
								$description = get_sub_field( 'description' );
								$dates       = get_sub_field( 'dates' );
								?>
								<div class="employee-project">
									<span class="name"><?php the_sub_field( 'project_name' ); ?></span>
									<span class="date"><?php echo $dates; ?></span>
									<?php echo $description; ?>
								</div>
								<?php
							}
							?>
						</div>
					</div>
						<?php
					endif;
					?>
			</div>
		</section>
	</main>
<?php
get_footer();
