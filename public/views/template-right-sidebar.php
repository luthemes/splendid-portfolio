<?php

// The Right Sidebar template shows the page with the sidebar on the right,
// whatever the global layout is.
add_filter( 'splendid-portfolio/layout', function() {
	return 'right-sidebar';
} );

// Access the view template engine.
$engine = Backdrop\App::resolve( Backdrop\View\Engine::class );

// Load header/* template.
$engine->display( 'header', Backdrop\Template\Hierarchy\hierarchy() );

// Load content/* template.
$engine->display( 'content', 'page' );

// Load footer/* template.
$engine->display( 'footer', Backdrop\Template\Hierarchy\hierarchy() );
