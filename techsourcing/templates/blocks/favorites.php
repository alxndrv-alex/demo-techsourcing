<?php
global $post;

$title     = get_field( 'title' );
$user      = wp_get_current_user();
$favorites = explode( ',', get_user_meta( $user->ID, 'fd_favorites', true ) );

//fd_log( $favorites );
?>
<section id="employees-section" class="employees">
	<div class="employees-wrapper maximum-size maximum-size-1140">
		<?php
		if ( $title ) :
			?>
			<h2><?php echo $title; ?></h2>
		<?php
		endif;

		$args = array(
			'post_type'      => 'employees',
			'posts_per_page' => -1,
			'post__in'       => $favorites,
		);

		$profiles = new WP_Query( $args );

		if ( $profiles->have_posts() ) :
		?>
			<div class="employees-cards-container">

				<?php
				while ( $profiles->have_posts() ) :
					$profiles->the_post();

					$id   = get_the_ID();
					$tags = array_merge(
						wp_get_post_terms( $id, 'languages', array( 'fields' => 'names' ) ),
						wp_get_post_terms( $id, 'libs_techs_framvs', array( 'fields' => 'names' ) )
					);
					$tags = array_slice( $tags, 0, 4 );
				?>
					<div class="employees-card favourite" data-id="<?php echo $id; ?>">
						<button class="button-icon" onclick="updateFavourite(this)">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/star.svg" alt="star">
							<svg width="24" height="23" viewBox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M15.9961 7.23828L22.1406 8.14062C22.6562 8.22656 23.0859 8.57031 23.2578 9.08594C23.4297 9.55859 23.3008 10.1172 22.9141 10.4609L18.4453 14.8867L19.5195 21.1602C19.6055 21.6758 19.3906 22.1914 18.9609 22.4922C18.5312 22.8359 17.9727 22.8359 17.5 22.6211L12 19.6562L6.45703 22.6211C6.02734 22.8359 5.42578 22.8359 5.03906 22.4922C4.60938 22.1914 4.39453 21.6758 4.48047 21.1602L5.51172 14.8867L1.04297 10.4609C0.65625 10.1172 0.527344 9.55859 0.699219 9.08594C0.871094 8.57031 1.30078 8.22656 1.81641 8.14062L8.00391 7.23828L10.7539 1.52344C10.9688 1.05078 11.4414 0.75 12 0.75C12.5156 0.75 12.9883 1.05078 13.2031 1.52344L15.9961 7.23828Z" fill="url(#paint0_linear_2047_1119)"/>
								<defs>
									<linearGradient id="paint0_linear_2047_1119" x1="8.00634" y1="6.94" x2="23.2321" y2="6.90976" gradientUnits="userSpaceOnUse">
										<stop stop-color="#A8DAFF"/>
										<stop offset="1" stop-color="#14FDB7"/>
									</linearGradient>
								</defs>
							</svg>
						</button>
						<a href="<?php the_permalink( $id ); ?>">
							<div class="employees-card-title-container">
								<div class="employees-card-title">
									<div class="avatar avatar-small">
										<?php
										$image = get_stylesheet_directory_uri() . '/images/preview.png';

										if ( has_post_thumbnail( $id ) ) {
											$image = wp_get_attachment_image_src( get_post_thumbnail_id( $id ), '80x80' )[0];
										}
										?>
										<img width="80" height="80" src="<?php echo $image; ?>" class="attachment-80x80 size-80x80 wp-post-image" alt="" loading="lazy" />
									</div>
									<div class="title-info">
										<div class="name"><?php echo get_the_title( $id ); ?></div>
										<div class="position"><?php echo get_profiles_string( $id ); ?></div>
									</div>
								</div>
							</div>

							<div class="employees-card-content">
								<div class="employees-card-description">
									<span><?php echo get_employee_short_description( $id, 124 ); ?></span>
								</div>
								<div class="filters">
								<?php
								foreach ( $tags as $tag ) :
								?>
									<span class="filter"><?php echo $tag; ?></span>
									<?php
								endforeach;
								?>
								</div>
							</div>
						</a>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
		else:
		?>
			<div id="employees-cards-empty" class="employees-cards-empty">
                You have not marked anybody as favorite.
			</div>
			<?php
		endif;
		?>
	</div>
</section>
