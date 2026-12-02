<?php
/**
 * Default extras template
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

namespace SplendidPortfolio;

/**
 * Changes the theme template path to the `public/views` folder.
 *
 * @since  0.0.1
 * @access public
 * @return string
 */
add_filter( 'backdrop/template/path', function() {
	return 'public/views';
} );

/**
 * Enqueues theme fonts.
 *
 * Merriweather (body text) and Fira Sans (headings) are set in `chassis.json`
 * and loaded locally from the fonts package, so enqueue just those two here
 * with `Backdrop\Fonts\enqueue( 'font-slug' )`.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
add_action( 'wp_enqueue_scripts', function() {

	\Backdrop\Fonts\enqueue( 'fira-sans' );
	\Backdrop\Fonts\enqueue( 'merriweather' );
} );
