<?php
if ( ! is_user_logged_in() ) {
	?>
	<div class="hero-block hero-block--main">
	<div class="hero-block--main__wrapper">
        <div class="hero-block--main__img">
            <div class="hero-block--main__img_inner"></div>
           <!-- <img src="https://dev-techsoursing.fastdev-hosting.pro/wp-content/uploads/2023/08/main-elipse.svg"> -->
        </div>
        <div class="hero-block--main__img2">
        </div>
        <div class="hero-block--main__container">
        <div class="hero-block--main__title">
        Discover <span>Developers</span> </br> From Around </br> The World
        </div>

            <div class="hero-block--main__subtitle">
                Explore global IT talent at its finest. Connect with skilled developers from around the world to elevate your projects and take your business to new heights.
            </div>
        </div>
	   
	    <?php
// 	    fd_the_image( 'image', '1033x0' );
            if ( have_rows( 'buttons' ) ) {
                ?>
                <div class="action-buttons">
                    <?php
                    while ( have_rows( 'buttons' ) ) {
                        the_row();
                        $button      = get_sub_field( 'button' );
                        $is_outlined = get_sub_field( 'is_outlined' );
                        ?>
                        <button class="button button--primary <?php echo ( $is_outlined ? 'button--outlined' : '' ); ?> button--lg" <?php echo ( $button['url'] ? 'onclick="window.location.href=\'' . $button['url'] . '\'"' : '' ); ?>><?php echo $button['title']; ?></button>
                        <?php
                    }
                    ?>
                </div>
                <?php
            }
            ?>
            </div>
	</div>
	</div>
	<?php
}
