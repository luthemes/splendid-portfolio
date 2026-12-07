<?php

// Access the view template engine.
$engine = Backdrop\App::resolve( Backdrop\View\Engine::class );

// Load header/* template.
$engine->display( 'header', Backdrop\Template\Hierarchy\hierarchy() );

// The header's skip link points to #main, so the home page must have a
// <main id="main"> element, like every content/* template. Without it the
// skip link went nowhere.
?>
<main id="main" class="app-main">
<?php

// The hero section, when it is turned on in Customize -> Home Section.
if ( SplendidPortfolio\Tools\Mod::get( 'custom_hero_display' ) ) {
	$engine->display( 'section/hero' );
}

// The front page's own content. When a static front page is set, its
// content was previously never shown anywhere on the home page, so a
// fresh install's home page was just the (by default hidden) sections.
// Only render it for a static front page: when the front page shows
// latest posts, the loop is the blog and the blog section covers it.
if ( 'page' === get_option( 'show_on_front' ) && have_posts() ) {
	while ( have_posts() ) {
		the_post();
		?>
		<div class="site-home__content entry__content">
			<?php the_content(); ?>
		</div>
		<?php
	}
}

// The portfolio section, when it is turned on in Customize -> Home Section.
if ( SplendidPortfolio\Tools\Mod::get( 'custom_portfolio_display' ) ) {
	$engine->display( 'section/portfolio' );
}

// The blog section, when it is turned on in Customize -> Home Section.
if ( SplendidPortfolio\Tools\Mod::get( 'custom_blog_display' ) ) {
	$engine->display( 'section/blog' );
}

?>
</main>
<?php

// Load footer/* template.
$engine->display( 'footer', Backdrop\Template\Hierarchy\hierarchy() );
