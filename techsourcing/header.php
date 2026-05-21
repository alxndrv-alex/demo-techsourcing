<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="main-header">
	<div class="header-wrapper">
		<div class="maximum-size maximum-size-1200 header-content">
			<?php fd_the_logo( 'fd_header_logo', '0x50' ); ?>

			<div class="buttons-container">
				<?php
				fd_the_nav(
					'Header Menu',
					array(
						'container'  => false,
						'menu_class' => 'header-buttons',
						'items_wrap' => '<ul class="%2$s">%3$s</ul>',
						'walker'     => new FD_Header_Walker(),
					)
				);
				?>
			</div>


            <div id="header-mobile-menu" class="header-mobile-menu">
                <button class="header-mobile-menu-open" onclick="toggleMobileMenu(true);">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/burger-menu.svg"/>
                </button>
                <div class="header-mobile-menu-drawer">
                    <div class="header-mobile-menu-drawer-background" onclick="toggleMobileMenu(false);"></div>
                    <div class="header-mobile-menu-drawer-sider">
                        <ul class="header-buttons">
                            <?php
                            fd_the_nav(
                                'Header Menu',
                                array(
                                    'container'  => false,
                                    'menu_class' => 'header-buttons',
                                    'items_wrap' => '<ul class="%2$s">%3$s</ul>',
                                    'walker'     => new FD_Header_Walker(),
                                )
                            );
                            ?>
                        <ul>
                    </div>
                </div>
            </div>
		</div>
	</div>
</header>
