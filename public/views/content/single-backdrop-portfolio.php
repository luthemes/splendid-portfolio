<div id="content" class="<?php echo esc_attr( SplendidPortfolio\content_class( 'portfolio' ) ); ?>">
	<main id="main" class="app-main">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<header class="entry__header">
					<?php Backdrop\Theme\Entry\display_title( [ 'class' => 'entry__title' ] ); ?>
					<?php
					// Platform label: "ClassicPress Theme" or "WordPress
					// Theme", stored in the `portfolio_type` post meta.
					$platform = get_post_meta( get_the_ID(), 'portfolio_type', true );

					if ( $platform ) {
						printf(
							'<span class="site-portfolio__platform">%s</span>',
							esc_html( $platform )
						);
					}
					?>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<picture class="entry__thumbnail">
						<?php the_post_thumbnail( 'splendid-portfolio-large-thumbnails' ); ?>
					</picture>
				<?php endif; ?>
				<div class="entry__content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php comments_template(); ?>
		<?php endwhile; ?>
	</main>
	<?php SplendidPortfolio\display_sidebar( 'portfolio' ); ?>
</div>
