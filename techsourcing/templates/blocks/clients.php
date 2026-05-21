<?php
$title = get_field( 'title' );
$text  = get_field( 'text' );
$logos = get_field( 'logos' );
?>
<section class="clients" id="clients-section">
	<div class="clients-wrapper maximum-size maximum-size-1330">
		<?php
		if ( $title ) :
			?>
			<h2><?php echo $title; ?></h2>
			<?php
		endif;
		?>
		<?php
		if ( $text ) :
			?>
			<p class="mt-60 maximum-size maximum-size-660"><?php echo $text; ?></p>
			<?php
		endif;
		?>
		<?php
		if ( $logos ) :
			?>
			<div class="clients-items">
				<?php
				foreach ( $logos as $logo ) :
					?>
					<div><img src="<?php echo wp_get_attachment_image_src( $logo, 'full' )[0]; ?>" width="180" alt="<?php echo ( ! empty( $logo['alt'] ) ? $logo['alt'] : '' ); ?>"></div>
					<?php
				endforeach;
				?>
			</div>
			<?php
		endif;
		?>
	</div>
</section>
