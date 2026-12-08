<?php if ( is_active_sidebar( $data->location ) || ( 'portfolio' === $data->location && is_singular( 'backdrop-portfolio' ) && has_post_thumbnail( get_queried_object_id() ) ) ) : ?>
	<aside id="aside" class="app-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'splendid-portfolio' ); ?>"<?php echo empty( $data->hidden ) ? '' : ' hidden'; ?>>
		<?php
		// On single portfolio items, the featured image is the first
		// thing in the Portfolio Sidebar, above any widgets.
		if (
			'portfolio' === $data->location
			&& is_singular( 'backdrop-portfolio' )
			&& has_post_thumbnail( get_queried_object_id() )
		) :
		?>
			<picture class="entry__thumbnail">
				<?php echo get_the_post_thumbnail( get_queried_object_id(), 'full' ); ?>
			</picture>
		<?php endif; ?>
		<?php
		// On single portfolio items, the theme info box sits below the
		// featured image in the Portfolio Sidebar.
		if ( 'portfolio' === $data->location && is_singular( 'backdrop-portfolio' ) ) {
			\SplendidPortfolio\display_portfolio_info_box( get_queried_object_id() );
		}
		?>
		<?php dynamic_sidebar( $data->location ); ?>
	</aside>
<?php endif; ?>
