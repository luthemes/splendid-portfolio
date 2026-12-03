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
										<?php if ( has_post_thumbnail() ) : ?>
											<span><?php echo wptexturize( wp_strip_all_tags( get_post( get_post_thumbnail_id() )->post_content ) ); // phpcs:ignore ?></span>
										<?php endif; ?>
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
