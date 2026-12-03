<section id="blog" class="site-blog">
	<div class="site-blog__container">
		<header class="site-blog__header">
			<h1 class="site-blog__title"><?php SplendidPortfolio\display_blog_title(); ?></h1>
			<span><?php SplendidPortfolio\display_blog_description(); ?></span>
		</header>
		<div class="site-blog__content">
			<?php $query = new WP_Query( [ 'post_type' => 'post', 'posts_per_page' => 3 ] ); ?>

			<?php if ( $query->have_posts() ) : ?>
				<div class="grid grid--3">
					<?php while ( $query->have_posts() ) : ?>
						<?php $query->the_post(); ?>
						<?php Backdrop\View\display( 'entry', 'archive' ); ?>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>

		</div>
	</div>
</section>
