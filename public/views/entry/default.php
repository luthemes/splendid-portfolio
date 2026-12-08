<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry__header">
		<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
			<?php printf( '<span class="sticky-post">%1$s</span>', esc_html__( 'Featured', 'splendid-portfolio' ) ); ?>
		<?php endif; ?>
		<?php Backdrop\Theme\Entry\display_title( [ 'class' => 'entry__title' ] ); ?>
		<div class="entry__metadata">
			<?php Backdrop\Theme\Entry\display_date(); ?>
			<?php if ( get_the_author() ) : ?>
				<?php Backdrop\Theme\Entry\display_author( [ 'before' => SplendidPortfolio\sep() ] ); ?>
			<?php endif; ?>
			<?php Backdrop\Theme\Entry\display_comments_link( [ 'before' => SplendidPortfolio\sep() ] ); ?>
		</div>
	</header>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="entry__thumbnail <?php echo esc_attr( SplendidPortfolio\entry_thumbnail_alignwide() ); ?>" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( SplendidPortfolio\entry_thumbnail_size() ); ?>
		</a>
	<?php endif; ?>
	<div class="entry__content">
		<?php the_excerpt(); ?>
	</div>
</article>
