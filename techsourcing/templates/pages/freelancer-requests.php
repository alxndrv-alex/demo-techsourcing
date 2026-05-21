<?php
$requests = FD_Users::$requests;
?>
	<div class="requests-counter body-bold">
		<span id="requests-counter"><?php echo $requests->found_posts; ?></span> request<?php echo ( $requests->found_posts > 1 ? 's' : '' );?>
	</div>
<?php
if ( $requests->have_posts() ) :
	$headers = array(
		'Company',
		'Request date',
		'Comment',
		'Status',
		'',
	);
	?>
	<div class="requests-table">
		<div class="title grid grid_employee">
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
			$status      = get_field( 'request_status' );
			$customer_id = get_field( 'customer' );
			$customer    = get_user_by( 'id', $customer_id );
			?>
			<div class="row grid grid_employee" id="employee-request-<?php the_ID(); ?>">
				<div class="name-col">
					<div class="avatar avatar-40 avatar-no-border">
						<?php FD_Users::the_user_image( $customer_id ); ?>
					</div>
					<span><?php echo $customer->display_name; ?></span>
				</div>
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
			$status      = get_field( 'request_status' );
			$customer_id = get_field( 'customer' );
			$customer    = get_user_by( 'id', $customer_id );
			?>
			<div class="req-box" id="employee-request-mobile-<?php the_ID(); ?>">
				<div class="req-box__candidate-icon">
					<div class="avatar avatar-40 avatar-no-border">
						<?php FD_Users::the_user_image( $customer_id ); ?>
					</div>
				</div>
				<div class="req-box__candidate-info">
					<h3>
						<span><?php echo $customer->display_name; ?></span>
					</h3>
					<p></p>
					<p>Requested <?php echo get_the_date( 'd/m/Y' ); ?></p>
					<div class="req-box__candidate-actions">
						<div class="req-box__candidate-actions__badge req-box__candidate-actions__badge_<?php echo $status; ?>"><?php echo ucfirst( $status ); ?></div>
							<div class="req-box__candidate-actions__buttons">
								<?php FD_Requests::the_request_buttons( get_the_ID(), true ); ?>
							</div>	
					</div>
				</div>
			</div>
		<?php
		endwhile;
		?>
	</div>
<?php
endif;
fd_the_pagination();
wp_reset_postdata();
