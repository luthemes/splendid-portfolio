<section id="portfolio" class="site-portfolio">
	<div class="site-portfolio__container">
		<header class="site-portfolio__header">
			<h1 class="site-portfolio__title"><?php SplendidPortfolio\display_portfolio_title(); ?></h1>
			<span><?php SplendidPortfolio\display_portfolio_description(); ?></span>
		</header>
		<div class="site-portfolio__content">
			<?php
			// Bounded and ordered: the old query had no posts_per_page and
			// no orderby/order, so it returned every portfolio item in an
			// unspecified order. Six matches the blog section's small,
			// home-page-sized list and the 3-column grid (two rows).
			$query = post_type_exists( 'backdrop-portfolio' ) ? new WP_Query( [
				'post_type'      => 'backdrop-portfolio',
				'posts_per_page' => 6,
				'orderby'        => 'date',
				'order'          => 'DESC',
			] ) : null;
			?>

			<?php if ( $query && $query->have_posts() ) : ?>
				<div class="loop">
					<ul class="grid grid--3">
						<?php while ( $query->have_posts() ) : ?>
							<?php
							$query->the_post();

							// Fall back to the post title when the thumbnail
							// caption is empty, so the item never gets an
							// empty link/title.
							$caption = get_the_post_thumbnail_caption();

							if ( '' === $caption ) {
								$caption = get_the_title();
							}

							?>
							<li>
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'splendid-portfolio-large-thumbnails' ); ?>
								<?php endif; ?>
								<div class="wp-caption">
									<div class="wp-caption-text">
										<h3 class="site-portfolio__title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( $caption ); ?></a></h3>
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
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p class="site-portfolio__empty"><?php esc_html_e( 'No portfolio items yet.', 'splendid-portfolio' ); ?></p>
			<?php endif; ?>

		</div>
	</div>
</section>
