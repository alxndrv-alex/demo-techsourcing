<?php
global $wp_query;

$first_wide = apply_filters( 'fd_archive_first_wide', true );
$first_post = is_main_query() && 0 === $wp_query->current_post;
$first_size = $first_wide ? '700x600' : '460x320';
$thumb_size = $first_post ? $first_size : '460x320';
$title      = '<a href="' . get_the_permalink() . '">' . get_the_title() . '</a>';
?>
<div class="item">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="thumbnail" style="background-image: url(<?php the_post_thumbnail_url( $thumb_size ); ?>);">
			<a href="<?php the_permalink(); ?>"></a>
		</div>
	<?php endif; ?>
	<div class="text">
		<?php if ( is_archive() && has_category() ) : ?>
			<div class="categories">
				<?php the_category( ', ' ); ?>
			</div>
		<?php endif; ?>
		<h2 class="title"><?php echo $title; ?></h2>
		<?php if ( is_archive() ) : ?>
			<div class="posted">
				<?php _e( 'Posted - ', 'fastdev' ); ?>
				<?php echo get_the_date( 'F j, Y' ); ?>
			</div>
		<?php endif; ?>
		<div class="item-content">
			<?php echo wp_strip_all_tags( fd_get_the_excerpt( 137 ) ); ?>
		</div>
		<a href="<?php the_permalink(); ?>" class="more">
			<?php _e( 'Read More', 'fastdev' ); ?>
		</a>
	</div>
</div>
