<?php get_header(); ?>
<div class="content-wrapper">
	<section class="error404" <?php fd_the_bg( 'fd_404_background', '1366x0', 'option' ); ?>>
		<div class="inner" <?php fd_the_bg( 'fd_404_background_overlay', '1366x0', 'option' ); ?>>
			<h1 class="section-title left"><?php the_field( 'fd_404_title', 'options' ); ?></h1>
			<?php the_field( 'fd_404_text', 'options' ); ?>
			<?php get_search_form(); ?>
		</div>
	</section>
</div>
<?php get_footer(); ?>
