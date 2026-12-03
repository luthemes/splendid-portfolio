<?php
/**
 * Default theme setup.
 *
 * This is where all the add_theme_support(); will happen.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

namespace SplendidPortfolio;

use function Backdrop\Theme\is_classicpress;

/**
 * Set up theme support.  This is where calls to `add_theme_support()` happen.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
add_action( 'after_setup_theme', function() {

	// Sets the theme content width. The page is 72.75rem (1164px) wide and the
	// content column, with a sidebar, is about 800px.
	$GLOBALS['content_width'] = 800;

	// Automatically add the `<title>` tag.
	add_theme_support( 'title-tag' );

	// Automatically add feed links to `<head>`.
	add_theme_support( 'automatic-feed-links' );

	// Adds featured image support.
	add_theme_support( 'post-thumbnails' );

	// Adds post format support for asides.
	add_theme_support( 'post-formats', [ 'aside' ] );

	if ( ! is_classicpress() ) {
		// Outputs HTML5 markup for core features.
		add_theme_support( 'html5', [ 'caption', 'comment-form', 'comment-list', 'gallery', 'search-form' ] );
	}

	// Load theme translations.
	load_theme_textdomain( 'splendid-portfolio', get_parent_theme_file_path( 'public/lang' ) );
} );

/**
 * Puts the header image behind the hero in the header.
 *
 * The hero's background comes from the header image set in Customize -> Header
 * Image, falling back to the image bundled with the theme.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
add_action( 'wp_enqueue_scripts', function() {

	$header_image = esc_url( get_theme_mod( 'header_image', get_theme_file_uri( '/public/images/header-image.jpg' ) ) );

	$custom_css = "
		.header-image {
			background: url( {$header_image} );
			background-position: center;
			background-repeat: no-repeat;
			background-size: cover !important;
		}
	";

	wp_add_inline_style( 'splendid-portfolio-screen', $custom_css );
} );

/**
 * Colors the hero title and description with the header text color.
 *
 * When the header text color is still the default white, nothing is added.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
add_action( 'wp_enqueue_scripts', function() {

	$text_color = get_header_textcolor();

	if ( get_theme_support( 'custom-header', 'default-text-color' ) === $text_color ) {
		return;
	}

	$value      = display_header_text() ? sprintf( 'color: #%s', esc_html( $text_color ) ) : 'display: none;';
	$custom_css = "
		.header-image .header-image__title a,
		.header-image .header-image__description {
			{$value}
		}
	";

	wp_add_inline_style( 'splendid-portfolio-screen', $custom_css );
} );
