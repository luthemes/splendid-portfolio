<?php
/**
 * Template tags.
 *
 * This file holds template tags for the theme. Template tags are PHP functions
 * meant for use within theme templates.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

namespace SplendidPortfolio;

/**
 * Returns the metadata separator.
 *
 * @since  0.0.1
 * @access public
 * @param  string  $sep  String to separate metadata.
 * @return string
 */
function sep( $sep = '' ) {

	return apply_filters(
		'splendid-portfolio/sep',
		sprintf(
			' <span class="entry__sep">%s</span> ',
			$sep ?: esc_html_x( '&middot;', 'meta separator', 'splendid-portfolio' )
		)
	);
}

/**
 * Returns the "Continue reading" link for an excerpt. Its class is Chassis's
 * `.entry__more-link`, so Chassis styles it.
 *
 * @since  0.0.1
 * @access public
 * @param  int|\WP_Post|null $post The post. Defaults to the current post.
 * @return string
 */
function excerpt_more_link( $post = null ) {

	return sprintf(
		'<a href="%s" class="entry__more-link">%s</a>',
		esc_url( get_permalink( $post ) ),
		sprintf(
			// Translators: %s is the post title for screen readers.
			esc_html__( 'Continue reading&nbsp;%s&nbsp;&rarr;', 'splendid-portfolio' ),
			'<span class="screen-reader-text">' . esc_html( get_the_title( $post ) ) . '</span>'
		)
	);
}

/**
 * Returns the global layout from Customize -> Theme: Content -> Layout:
 * `left-sidebar`, `right-sidebar` or `no-sidebar`.
 *
 * @since  0.0.1
 * @access public
 * @return string
 */
function layout() {

	$layout = Tools\Mod::get( 'theme_content_layout' );

	return apply_filters(
		'splendid-portfolio/layout',
		in_array( $layout, [ 'left-sidebar', 'right-sidebar', 'no-sidebar' ], true ) ? $layout : Tools\Mod::fallback( 'theme_content_layout' )
	);
}

/**
 * Whether the content shows a sidebar: not with the No Sidebar layout, or when
 * the sidebar has no widgets.
 *
 * @since  0.0.1
 * @access public
 * @param  string  $location  The sidebar to check. Defaults to `primary`.
 * @return bool
 */
function has_sidebar( string $location = 'primary' ) {

	if ( 'no-sidebar' === layout() ) {
		return false;
	}

	// The Portfolio Sidebar counts as active on single portfolio items
	// when the item has a thumbnail, because the thumbnail is rendered
	// at the top of that sidebar even when it has no widgets.
	if (
		'portfolio' === $location
		&& is_singular( 'backdrop-portfolio' )
		&& has_post_thumbnail( get_queried_object_id() )
	) {
		return true;
	}

	return is_active_sidebar( $location );
}

/**
 * Returns the classes for the content area: Chassis's `app-content` and `container`, with
 * `app-content--sidebar-left` or `--sidebar-right` when there is a sidebar.
 *
 * @since  0.0.1
 * @access public
 * @param  string  $location  The sidebar to check. Defaults to `primary`.
 * @return string
 */
function content_class( string $location = 'primary' ) {

	$classes = [ 'app-content', 'container' ];

	if ( has_sidebar( $location ) ) {
		$classes[] = 'left-sidebar' === layout() ? 'app-content--sidebar-left' : 'app-content--sidebar-right';
	}

	return implode( ' ', apply_filters( 'splendid-portfolio/content/class', $classes ) );
}

/**
 * Displays a sidebar next to the content when the layout has one.
 *
 * In the customizer preview it's also printed, hidden, with the No Sidebar layout, so the
 * Layout setting can show and hide it without reloading the preview.
 *
 * @since  0.0.1
 * @access public
 * @param  string  $location  The sidebar to display. Defaults to `primary`.
 * @return void
 */
function display_sidebar( string $location = 'primary' ) {

	$preview = is_customize_preview() && is_active_sidebar( $location );

	if ( has_sidebar( $location ) || $preview ) {
		\Backdrop\View\display( 'sidebar', 'primary', [
			'location' => $location,
			'hidden'   => ! has_sidebar( $location ),
		] );
	}
}

/**
 * Returns the featured image size for a post entry, by the global layout:
 * the large thumbnails with no sidebar, the medium thumbnails with one.
 *
 * @since  0.0.1
 * @access public
 * @return string
 */
function entry_thumbnail_size() {

	return 'no-sidebar' === layout() ? 'splendid-portfolio-large-thumbnails' : 'splendid-portfolio-medium-thumbnails';
}

/**
 * Returns the `alignwide` class for a post thumbnail with no sidebar, so it
 * stretches past the narrow content column.
 *
 * @since  0.0.1
 * @access public
 * @return string
 */
function entry_thumbnail_alignwide() {

	return 'no-sidebar' === layout() ? 'alignwide' : '';
}

/**
 * Displays the hero title for the home page's hero section.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
function display_hero_title() {

	$title = Tools\Mod::get( 'custom_hero_title' );

	if ( $title ) {
		echo esc_html( $title );
	}
}

/**
 * Displays the hero description for the home page's hero section.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
function display_hero_description() {

	$description = Tools\Mod::get( 'custom_hero_description' );

	if ( $description ) {
		echo esc_html( $description );
	}
}

/**
 * Displays the portfolio title for the home page's portfolio section.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
function display_portfolio_title() {

	$title = Tools\Mod::get( 'custom_portfolio_title' );

	if ( $title ) {
		echo esc_html( $title );
	}
}

/**
 * Displays the portfolio description for the home page's portfolio section.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
function display_portfolio_description() {

	$description = Tools\Mod::get( 'custom_portfolio_description' );

	if ( $description ) {
		echo esc_html( $description );
	}
}

/**
 * Displays the blog title for the home page's blog section.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
function display_blog_title() {

	$title = Tools\Mod::get( 'custom_blog_title' );

	if ( $title ) {
		echo esc_html( $title );
	}
}

/**
 * Displays the blog description for the home page's blog section.
 *
 * @since  0.0.1
 * @access public
 * @return void
 */
function display_blog_description() {

	$description = Tools\Mod::get( 'custom_blog_description' );

	if ( $description ) {
		echo esc_html( $description );
	}
}

/**
 * Registers the Home, Left Sidebar and Right Sidebar page templates.
 *
 * The template files live in the views folder; the template manager adds them
 * to the Template dropdown for pages. The hierarchy already uses a page's
 * assigned template first.
 *
 * @since  0.0.1
 * @access public
 * @param  \Backdrop\Template\Manager\Templates $templates  Templates collection.
 * @return void
 */
add_action( 'backdrop/templates/register', function( $templates ) {

	$templates->add( 'template-home.php', [
		'label'      => __( 'Home', 'splendid-portfolio' ),
		'post_types' => [ 'page' ],
	] );

	$templates->add( 'template-left-sidebar.php', [
		'label'      => __( 'Left Sidebar', 'splendid-portfolio' ),
		'post_types' => [ 'page' ],
	] );

	$templates->add( 'template-right-sidebar.php', [
		'label'      => __( 'Right Sidebar', 'splendid-portfolio' ),
		'post_types' => [ 'page' ],
	] );
} );
