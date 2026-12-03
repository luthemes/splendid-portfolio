<?php

// Access the view template engine.
$engine = Backdrop\App::resolve( Backdrop\View\Engine::class );

// Load header/* template.
$engine->display( 'header', Backdrop\Template\Hierarchy\hierarchy() );

// The hero section, when it is turned on in Customize -> Home Section.
if ( SplendidPortfolio\Tools\Mod::get( 'custom_hero_display' ) ) {
	$engine->display( 'section/hero' );
}

// The portfolio section, when it is turned on in Customize -> Home Section.
if ( SplendidPortfolio\Tools\Mod::get( 'custom_portfolio_display' ) ) {
	$engine->display( 'section/portfolio' );
}

// The blog section, when it is turned on in Customize -> Home Section.
if ( SplendidPortfolio\Tools\Mod::get( 'custom_blog_display' ) ) {
	$engine->display( 'section/blog' );
}

// Load footer/* template.
$engine->display( 'footer', Backdrop\Template\Hierarchy\hierarchy() );
