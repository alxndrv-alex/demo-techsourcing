<?php get_header(); ?>
<section class="search-section">
	<div class="inner">
		<div class="title">
			<h1 class="section-title left">
				<span class="title__prefix"><?php _e( 'Search Results for: ', 'fastdev' ); ?></span>
				<span class="title__query"><?php echo esc_html( get_search_query() ); ?></span>
			</h1>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="content">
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
		<div class="new_search">
			<h2><?php _e( 'New Search', 'fastdev' ); ?></h2>
			<?php get_search_form(); ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
