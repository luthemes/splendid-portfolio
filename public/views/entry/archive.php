<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="entry__thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<picture>
				<?php the_post_thumbnail( 'splendid-portfolio-medium-thumbnails' ); ?>
			</picture>
		</a>
	<?php endif; ?>
	<header class="entry__header">
		<?php Backdrop\Theme\Entry\display_title( [ 'class' => 'entry__title' ] ); ?>
		<div class="entry__metadata">
			<?php Backdrop\Theme\Entry\display_date(); ?>
			<?php if ( get_the_author() ) : ?>
				<?php Backdrop\Theme\Entry\display_author( [ 'before' => SplendidPortfolio\sep() ] ); ?>
			<?php endif; ?>
			<?php Backdrop\Theme\Entry\display_comments_link( [ 'before' => SplendidPortfolio\sep() ] ); ?>
		</div>
	</header>
	<div class="entry__content">
		<?php the_excerpt(); ?>
	</div>
</article>
