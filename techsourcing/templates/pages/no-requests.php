<?php
$title = match( true ) {
    FD_Users::is_customer() => get_field( 'no_requests_page_customer_title', 'option' ),
    FD_Users::is_employee() => get_field( 'no_requests_page_freelancer_title', 'option' ),
};
$text  = match( true ) {
	FD_Users::is_customer() => get_field( 'no_requests_page_customer_text', 'option', false ),
	FD_Users::is_employee() => get_field( 'no_requests_page_freelancer_text', 'option', false ),
};
?>
<div class="empty-requests__container">
	<div class="empty-requests__info-container">
		<h1 class="empty-requests__title">Requests</h1>
		<p class="empty-requests__text"><?php echo $title; ?></p>
		<p class="empty-requests__text"><?php echo $text; ?></p>
	</div>
	<div style="position: absolute">
		<div class="empty-requests__circle empty-requests__circle-small blue"/>
		<div class="empty-requests__circle-container">
			<div class="empty-requests__circle empty-requests__circle-big blue"/>
			<div class="empty-requests__circle empty-requests__circle-big green"/>
		</div>
	</div>
</div>