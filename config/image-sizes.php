<?php
/**
 * Image Sizes Config.
 *
 * Defines the image sizes that the theme sets.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

 return [

	// Small: the home blog thumbnails.
	'splendid-portfolio-small-thumbnails' => [
		'label'  => __( 'Small Thumbnails', 'splendid-portfolio' ),
		'width'  => 324,
		'height' => 324,
		'crop'   => true,
	],
	// Medium: content with a sidebar.
	'splendid-portfolio-medium-thumbnails' => [
		'label'  => __( 'Medium Thumbnails', 'splendid-portfolio' ),
		'width'  => 810,
		'height' => 396,
		'crop'   => true,
	],
	// Large: content with no sidebar, and portfolio items.
	'splendid-portfolio-large-thumbnails' => [
		'label'  => __( 'Large Thumbnails', 'splendid-portfolio' ),
		'width'  => 1170,
		'height' => 614,
		'crop'   => true,
	],
];
