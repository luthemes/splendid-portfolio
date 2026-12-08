<div id="content" class="app-content container">
	<main id="main" class="app-main">
		<?php if ( have_posts() ) : ?>
			<article <?php post_class( 'entry' ); ?>>
				<header class="entry__header">
					<h1 class="entry__title"><?php esc_html_e( 'Portfolio', 'splendid-portfolio' ); ?></h1>
				</header>
				<div class="entry__content">
					<ul class="grid grid--3">
						<?php while ( have_posts() ) : the_post(); ?>
							<li>
								<a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_post_thumbnail( 'splendid-portfolio-large-thumbnails' ); ?></a>
								<div class="wp-caption">
									<div class="wp-caption-text">
										<h2 class="site-portfolio__title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php the_title(); ?></a></h2>
										<?php
										// Platform label: each portfolio item already
										// stores "ClassicPress Theme" or "WordPress
										// Theme" in the `portfolio_type` post meta.
										$platform = get_post_meta( get_the_ID(), 'portfolio_type', true );

										if ( $platform ) {
											printf(
												'<span class="site-portfolio__platform">%s</span>',
												esc_html( $platform )
											);
										}
										?>
									</div>
								</div>
							</li>
						<?php endwhile; ?>
					</ul>
				</div>
			</article>
			<?php Backdrop\View\display( 'nav/pagination', 'portfolio' ); ?>
		<?php else : ?>
			<?php Backdrop\View\display( 'entry', 'none' ); ?>
		<?php endif; ?>
	</main>
</div>
