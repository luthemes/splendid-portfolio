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

// The front page's own content is intentionally NOT rendered here.
// The hero section above already shows the mission title/description
// from the theme mods, and the static front page's content duplicates
// that text and adds a "Beyond Expectations" promo block, so rendering
// it here put the same paragraph on the page twice between the hero
// and the portfolio. The page content itself is left untouched in the
// database, so it still exists for any other template that uses it.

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
