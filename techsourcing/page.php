<?php
$employees_to_show = get_field( 'fd_employees_cards_count', 'options' );
$employees_to_load = get_field( 'fd_employees_cards_load_more', 'options' );
get_header();
?>
	<main>
		<?php
		if ( have_posts() ) {
			the_post();
			the_content();
		}
		?>
		<script>
			window.employees_cards_count = <?php echo $employees_to_show; ?>;
			window.employees_cards_load_more = <?php echo $employees_to_load; ?>;
		</script>
		<?php
		/*if ( is_front_page() ) {
			get_template_part( '/templates/pages/wizard' );
		}*/
		?>
	</main>
<?php
get_footer();
