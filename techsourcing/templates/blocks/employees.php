<?php
$title   = get_field( 'title' );
$filters = get_filters();
?>
<section id="candidates" class="employees">
<div id="extended-filters-modal" class="extended-filters-modal">
	<button class="close-button" onclick="toggleExtendedFilters()">
		<img src="wp-content/themes/techsourcing/images/icons/close-round.svg" alt="close">
	</button>
    <div class="extended-filters-modal__body">
        <?php
        if ( isset( $filters['profile'] ) ) :
            ?>
            <div class="content-row">
                <span class="title">Position</span>
                <div class="filters">
                    <?php
                    foreach ( $filters['profile'] as $profile ) :
                        ?>
                        <button data-filter="profile" data-tag="<?php echo $profile->slug; ?>" class="filter"><?php echo $profile->name; ?></button>
                    <?php
                    endforeach;
                    ?>
                </div>
            </div>
        <?php
        endif;

        if ( isset( $filters['languages'] ) ) :
            ?>
            <div class="content-row">
                <span class="title">Languages</span>
                <div class="filters">
                    <?php
                    foreach ( $filters['languages'] as $ln ) :
                        ?>
                        <button data-filter="languages" data-tag="<?php echo $ln->slug; ?>" class="filter"><?php echo $ln->name; ?></button>
                    <?php
                    endforeach;
                    ?>
                </div>
            </div>
        <?php
        endif;

        if ( isset( $filters['frameworks'] ) ) :
            ?>
            <div class="content-row">
                <span class="title">Frameworks</span>
                <div class="filters">
                    <?php
                    foreach ( $filters['frameworks'] as $fr ) :
                        ?>
                        <button data-filter="frameworks" data-tag="<?php echo $fr->slug; ?>" class="filter"><?php echo $fr->name; ?></button>
                    <?php
                    endforeach;
                    ?>
                </div>
            </div>
        <?php
        endif;

        if ( isset( $filters['db'] ) ) :
            ?>
            <div class="content-row">
                <span class="title">Databases</span>
                <div class="filters">
                    <?php
                    foreach ( $filters['db'] as $db ) :
                        ?>
                        <button data-filter="db" data-tag="<?php echo $db->slug; ?>" class="filter"><?php echo $db->name; ?></button>
                    <?php
                    endforeach;
                    ?>
                </div>
            </div>
        <?php
        endif;
        ?>
    </div>
    <div class="extended-filters-modal__button">
        <button style="min-height: 42px" class="button button--primary" onclick="toggleExtendedFilters()">Apply</button>
    </div>
</div>
	<div class="employees-wrapper maximum-size maximum-size-1140">
		<?php
		if ( $title ) :
			?>
			<h2><?php echo $title; ?></h2>
			<?php
		endif;
		?>
		
		<div class="employees-search-container">
			<div id="candidates-count" class="body-bold employees-search-count">Showing <span class="shown">0</span>
			candidates of <span class="total">0</span>
		</div>
			<div class="employees-search">
				<input id="employees-search-field" class="input" type="text" name="search" placeholder="Search.." autocomplete="off" />
			</div>

			<div class="employees-search-buttons">
				<div>
					<button id="clear-all-button" class="button-clean" onclick="clearAllFilters()">
						<span>Clear all</span>
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/images/icons/close-thin.svg" alt="close-thin">
					</button>
				</div>

				<div id="extended-filters" class="extended-filters">
					<div id="extended-filters-counter">
						<span>0</span>
					</div>

					<button class="button-clean" onclick="toggleExtendedFilters()">
						Extended filters
						<i class="icon icon-xmark"></i>
					</button>

					
				</div>
			</div>
		</div>
		<?php
		if ( isset( $filters['profile'] ) ) :
			?>
			<div class="employees-filters-container">
				<?php
				foreach ( $filters['profile'] as $profile ) :
					?>
					<button data-filter="profile" data-tag="<?php echo $profile->slug; ?>" class="filter"><?php echo $profile->name; ?></button>
					<?php
				endforeach;
				?>
			</div>
			<?php
		endif;
		?>
		<div class="employees-cards-container"></div>
		<div id="employees-cards-empty" class="employees-cards-empty">
            There is nobody matching your selected filters. Try changing or removing filters.
		</div>
		<div id="employees-load-more" class="employees-load-more">
			<div class="line"></div>
			<div class="loader"></div>
			<div class="line"></div>
		</div>
	</div>
</section>
