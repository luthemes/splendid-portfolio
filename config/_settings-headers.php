<?php
/**
 * Custom Header Settings.
 *
 * The header images offered in Customize → Header Image. Each has a name and a
 * URL. Empty by default.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

// The bundled header image, offered in Customize → Header Image.
return [
	'header-image' => [
		'name' => __( 'Header Image', 'splendid-portfolio' ),
		'url'  => get_template_directory_uri() . '/public/images/header-image.jpg',
	],
];
