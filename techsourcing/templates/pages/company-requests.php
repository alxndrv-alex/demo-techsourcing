<?php
$requests = FD_Users::$requests;
?>
	<div class="requests-counter body-bold">
		<span id="requests-counter"><?php echo $requests->found_posts; ?></span> request<?php echo ( $requests->found_posts > 1 ? 's' : '' );?>
	</div>
<?php
if ( $requests->have_posts() ) :
	$headers = array(
		'Name',
		'Position',
		'Request date',
		'Comment',
		'Status',
		'',
	);
	?>
	<div class="requests-table">
		<div class="title grid">
			<?php
			foreach ( $headers as $header ) :
				?>
				<button>
					<span><?php echo $header; ?></span>
					<?php //the_filters_arrow(); ?>
				</button>
			<?php
			endforeach;
			?>
		</div>
		<?php
		while ( $requests->have_posts() ) :
			$requests->the_post();
			$type   = get_field( 'type' );
			$status = get_field( 'request_status' );
			?>
			<div class="row grid" id="company-request-<?php the_ID(); ?>">
				<?php
				// Employee specific fields
				if ( 'employee' === $type ) {
					$employee = get_field( 'employee' );
					?>
					<div class="name-col">
						<div class="avatar avatar-40 avatar-no-border">
							<?php
								FD_Users::the_profile_image( $employee );
							?>
						</div>
						<span><a href="<?php the_permalink( $employee ); ?>"><?php echo get_the_title( $employee ); ?></a></span>
					</div>
					<span><?php echo_profiles_string( $employee ); ?></span>
					<?php
					// Empty fields for team requests
				} else {
					?>
					<div class="name-col">
						<div class="avatar avatar-40 avatar-no-border">
							<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/team.png" alt="" />
						</div>
						Team request
					</div>
					<span></span>
					<?php
				}
				?>
				<span><?php echo get_the_date( 'd/m/Y' ); ?></span>
				<span><!--comment--></span>
				<div>
					<span class="status-badge status-badge_<?php echo $status; ?>"><?php echo ucfirst( $status ); ?></span>
				</div>
				<?php FD_Requests::the_request_buttons( get_the_ID() ); ?>
			</div>
		<?php
		endwhile;
		?>
	</div>
	<div class="mobile-view">
		<?php
		while ( $requests->have_posts() ) :
			$requests->the_post();
			$type   = get_field( 'type' );
			$status = get_field( 'request_status' );
			?>
			<div class="req-box" id="company-request-mobile-<?php the_ID(); ?>">
			<?php
			// Employee specific fields
			if ( 'employee' === $type ) {
				$employee = get_field( 'employee' );
				?>
				<div class="req-box__candidate-icon">
					<div class="avatar avatar-40 avatar-no-border">
						<?php
						FD_Users::the_profile_image( $employee );
						?>
					</div>
				</div>
				<div class="req-box__candidate-info">
					<h3>
						<span><a href="<?php the_permalink( $employee ); ?>"><?php echo get_the_title( $employee ); ?></a></span>
					</h3>
					<p><?php echo_profiles_string( $employee ); ?></p>
					<p>Requested <?php echo get_the_date( 'd/m/Y' ); ?></p>
					<div class="req-box__candidate-actions">
						<div class="req-box__candidate-actions__badge req-box__candidate-actions__badge_<?php echo $status; ?>"><?php echo ucfirst( $status ); ?></div>
						<div class="req-box__candidate-actions__buttons">
							<?php FD_Requests::the_request_buttons( get_the_ID(), true ); ?>
						</div>	
					</div>
				</div>
			<?php
			} else {
				?>
				<div class="req-box__candidate-icon">
					<div class="avatar avatar-40 avatar-no-border">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/team.png" alt="" />
					</div>
				</div>
				<div class="req-box__candidate-info">
					<h3>
						<span><a href="<?php the_permalink( $employee ); ?>"><?php echo get_the_title( $employee ); ?></a></span>
					</h3>
					<p></p>
					<p>Requested <?php echo get_the_date( 'd/m/Y' ); ?></p>
					<div class="req-box__candidate-actions">
						<div class="req-box__candidate-actions__badge req-box__candidate-actions__badge_<?php echo $status; ?>"><?php echo ucfirst( $status ); ?></div>
						<div class="req-box__candidate-actions__buttons">
							<button class="req-box__candidate-actions__button req-box__candidate-actions__button_finish" data-id="<?php the_ID(); ?>" data-status="completed" onclick="changeRequestStatus(event.currentTarget, 'company')">finish</button>
							<button class="req-box__candidate-actions__button req-box__candidate-actions__button_cancel" data-id="<?php the_ID(); ?>" data-status="canceled" onclick="changeRequestStatus(event.currentTarget, 'company')">cancel</button>
						</div>	
					</div>
				</div>
				<?php
			}
			?>
			</div>
		<?php
		endwhile;
		?>
	</div>
<?php
endif;
fd_the_pagination();
wp_reset_postdata();
