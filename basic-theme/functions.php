<?php
defined( 'LOC_DEV' ) || define( 'LOC_DEV', false );
defined( 'FD_ACF_SHOW_ADMIN' ) || define( 'FD_ACF_SHOW_ADMIN', LOC_DEV );
defined( 'DISALLOW_FILE_EDIT' ) || define( 'DISALLOW_FILE_EDIT', true );
const FD_DISABLE_COMMENTS = true;
const FD_ACF_LICENSE      = 'MjZiNDMyNDE5MmJiNGIxYmM3NTUwNzQzODU0NDQ3ZjZkZDM0OTI4NDVkNzMwYzAwYzE1OTFh';

locate_template( 'inc/helpers.php', true );
spl_autoload_register( 'fd_class_file_autoloader' );

add_action( 'after_switch_theme', 'fd_maybe_install' );

fd_init();
