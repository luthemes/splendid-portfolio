<div id="content" class="<?php echo esc_attr( SplendidPortfolio\content_class( 'portfolio' ) ); ?>">
	<main id="main" class="app-main">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<div class="entry__content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php comments_template(); ?>
		<?php endwhile; ?>
	</main>
	<?php SplendidPortfolio\display_sidebar( 'portfolio' ); ?>
</div>
