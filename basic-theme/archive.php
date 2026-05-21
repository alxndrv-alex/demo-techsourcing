<?php get_header(); ?>

<section class="blog-wrapper">
	<div class="inner">
		<div class="wrap">
			<div class="sidebar">
				<?php dynamic_sidebar( 'blog_sidebar' ); ?>
			</div>
			<div class="content text-content">
				<?php if ( have_posts() ) : ?>
					<div class="main-blog">
						<?php while ( have_posts() ) : ?>
							<?php the_post(); ?>
							<?php get_template_part( 'templates/archive/item' ); ?>
						<?php endwhile; ?>
					</div>
				<?php else : ?>
					<div class="content content-nothing_found">
						<p><?php _e( 'Nothing found', 'fastdev' ); ?></p>
					</div>
				<?php endif; ?>
				<div class="pagination">
					<?php fd_the_pagination(); ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
