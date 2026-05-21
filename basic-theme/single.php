<?php get_header(); ?>

<section class="blog-wrapper">
	<div class="inner">
		<div class="wrap">
			<div class="sidebar">
				<?php dynamic_sidebar( 'blog_sidebar' ); ?>
			</div>
			<div class="content text-content">
				<?php if ( have_posts() ) : ?>
					<?php the_post(); ?>
					<div class="single-blog">
						<?php if ( has_category() ) : ?>
							<div class="categories">
								<?php the_category( ', ' ); ?>
							</div>
						<?php endif; ?>
						<?php fd_the_title( get_the_title(), 'title' ); ?>
						<div class="posted">
							Posted - <?php echo get_the_date( 'F j, Y' ); ?>
						</div>
						<?php the_post_thumbnail( '900x400' ); ?>
						<?php the_content(); ?>
						<div class="item-footer">
							<?php fd_the_archive_link(); ?>
							<?php get_template_part( 'templates/archive/share-links' ); ?>
						</div>
					</div>
				<?php endif; ?>

			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
