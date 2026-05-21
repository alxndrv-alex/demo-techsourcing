<?php
$title         = get_field( 'title' );
$form          = get_field( 'form' );
$info          = get_field( 'info', false, false );
$socials_title = get_field( 'socials-title' );
?>
<section class="contact-us" id="contacts-section">
	<div class="contact-us-wrapper maximum-size maximum-size-1330">
		<?php
		if ( $title ) :
			?>
			<h2><?php echo $title; ?></h2>
			<?php
		endif;
		?>

		<div class="content">
			<?php
			if ( $form ) {
				echo do_shortcode( '[contact-form-7 id="' . $form . '" html_class="form"]' );
			}
			?>
			<div class="contacts">
				<?php
				if ( $info ) :
					?>
					<div class="info">
						<?php echo $info; ?>
					</div>
					<?php
				endif;
				?>
				<?php
				if ( have_rows( 'socials' ) ) :
					?>
					<div class="socials">
						<span><?php echo $socials_title; ?></span>
						<div class="links">
							<?php
							while ( have_rows( 'socials' ) ) :
								the_row();
								$icon = get_sub_field( 'icon' );
								?>
								<a href="<?php the_sub_field( 'link' ); ?>" target="_blank" >
									<img src="<?php echo $icon['sizes']['17x0']; ?>" alt="<?php echo $icon['alt']; ?>">
								</a>
								<?php
							endwhile;
							?>
						</div>
					</div>
					<?php
				endif;
				?>
			</div>
		</div>
	</div>
</section>
