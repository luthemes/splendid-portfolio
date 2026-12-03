<?php
/**
 * Theme mods settings Config.
 *
 * Defines the default theme mods for the theme. Child themes can overwrite this
 * with a `config/settings-mod.php` file for changing the defaults.
 *
 * Configs are loaded early in the load process. If a default value requires PHP
 * code to execute, use a closure. It will be invoked at an appropriate time when
 * all functions/variables are set up and available for use.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

use function Backdrop\Theme\is_classicpress;

return [

	# ------------------------a----------------------------------------------
	# Theme: Global
	# ----------------------------------------------------------------------
	#
	# Handles the global theme mods.

	# ----------------------------------------------------------------------
	# Theme: Header
	# ----------------------------------------------------------------------
	#
	# Handles the header theme mods.

	# ----------------------------------------------------------------------
	# Theme: Content
	# ----------------------------------------------------------------------
	#
	# Handles the content theme mods.
	'theme_content_layout' => 'left-sidebar',

	# ----------------------------------------------------------------------
	# Theme: Home
	# ----------------------------------------------------------------------
	#
	# Handles the home template's portfolio and blog sections.
	'custom_portfolio_display'     => false,
	'custom_portfolio_title'       => __( 'Portfolio', 'splendid-portfolio' ),
	'custom_portfolio_description' => __( 'Some of my recent works.', 'splendid-portfolio' ),

	'custom_blog_display'          => false,
	'custom_blog_title'            => __( 'Blog', 'splendid-portfolio' ),
	'custom_blog_description'      => __( 'Some of my recent posts.', 'splendid-portfolio' ),

	# Handles the home template's hero section.
	'custom_hero_display'          => false,
	'custom_hero_title'            => __( 'Our Mission', 'splendid-portfolio' ),
	'custom_hero_description'      => __( 'Looking for a simple, easy-to-use ClassicPress theme? You\'ve come to the right place. Our themes help you get your website up and running quickly, and they stay current with regular updates. Best of all, they\'re free.', 'splendid-portfolio' ),

	# ----------------------------------------------------------------------
	# Theme: Footer
	# ----------------------------------------------------------------------
	#
	# Handles the footer theme mods.
	'theme_footer_powered_by' => false,

	'theme_footer_custom_credit' => function() {
		$year = gmdate( 'Y' ); // Get the current year

		// Every footer link gets the same BEM class, `.app-footer__link`.
		$link = [ 'class' => 'app-footer__link' ];

		$copyright = sprintf( __( "&#169; %1\$s. %2\$s.", 'splendid-portfolio' ), $year, Backdrop\Theme\Site\render_home_link( $link ) );

		if ( is_classicpress() ) {
			$footer_text = sprintf( __( "Powered by %1\$s and %2\$s.", 'splendid-portfolio' ), Backdrop\Theme\Site\render_cp_link( $link ), Backdrop\Theme\Site\render_theme_link( $link ) );
		} else {
			$footer_text = sprintf( __( "Powered by %1\$s and %2\$s.", 'splendid-portfolio' ), Backdrop\Theme\Site\render_wp_link( $link ), Backdrop\Theme\Site\render_theme_link( $link ) );
		}

		return $copyright . ' <br /> ' . $footer_text;
	},

];
