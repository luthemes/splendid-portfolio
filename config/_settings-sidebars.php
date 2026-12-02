<?php
/**
 * Sidebar Settings Configuration.
 *
 * This file defines the sidebar locations for the Splendid Portfolio theme.
 * These settings are used during theme initialization to register
 * the available sidebars with their respective names and descriptions.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

return [
    'primary' => [
        'name'        => __( 'Primary Sidebar', 'splendid-portfolio' ),
        'description' => __( 'The main sidebar for widgets alongside primary content.', 'splendid-portfolio' )
    ],
    'secondary' => [
        'name'        => __( 'Secondary Sidebar', 'splendid-portfolio' ),
        'description' => __( 'The sidebar for pages.', 'splendid-portfolio' )
    ],
    'portfolio' => [
        'name'        => __( 'Portfolio Sidebar', 'splendid-portfolio' ),
        'description' => __( 'The sidebar for single portfolio items.', 'splendid-portfolio' )
    ],
    'footer' => [
        'name'        => __( 'Footer Sidebar', 'splendid-portfolio' ),
        'description' => __( 'A widget area displayed in the footer section of the site.', 'splendid-portfolio' )
    ],
];
