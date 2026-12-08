<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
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
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry__thumbnail <?php echo esc_attr( SplendidPortfolio\entry_thumbnail_alignwide() ); ?>">
			<?php the_post_thumbnail( SplendidPortfolio\entry_thumbnail_size() ); ?>
		</figure>
	<?php endif; ?>
	<div class="entry__content">
		<?php the_content(); ?>
		<?php Backdrop\View\display( 'nav/pagination', 'post' ); ?>
	</div>
	<footer class="entry__terms">
		<?php Backdrop\Theme\Entry\display_terms( [
			// Translators: %s is the category list.
			'text'     => __( 'Posted in %s', 'splendid-portfolio' ),
			'taxonomy' => 'category',
		] ); ?>
		<?php Backdrop\Theme\Entry\display_terms( [
			// Translators: %s is the tag list.
			'text'     => __( 'Tagged %s', 'splendid-portfolio' ),
			'taxonomy' => 'post_tag',
			'before'   => SplendidPortfolio\sep(),
		] ); ?>
	</footer>
</article>
<?php the_post_navigation(); ?>
