<?php

// Access the view template engine.
$engine = Backdrop\App::resolve( Backdrop\View\Engine::class );

// Load header/* template.
$engine->display( 'header', Backdrop\Template\Hierarchy\hierarchy() );

// The portfolio section, when it is turned on in Customize -> Home Section.
if ( SplendidPortfolio\Tools\Mod::get( 'custom_portfolio_display' ) ) {
	$engine->display( 'section/portfolio' );
}

// Load footer/* template.
$engine->display( 'footer', Backdrop\Template\Hierarchy\hierarchy() );
