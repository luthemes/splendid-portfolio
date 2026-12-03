<?php
/**
 * Home customizer component.
 *
 * Adds the Home Section panel for the Home page template: a Custom Hero
 * section, a Custom Portfolio section and a Custom Blog section, each with a
 * display toggle, a title and a description, shown on the home page.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

namespace SplendidPortfolio\Customize\Home;

use WP_Customize_Manager;

use Backdrop\Customize\Helpers\Sanitize;
use SplendidPortfolio\Customize\Customizable;
use SplendidPortfolio\Tools\Mod;

/**
 * Home component.
 *
 * @since  0.0.1
 * @access public
 */
class Component extends Customizable {

	/**
	 * Registers the Home Section panel.
	 *
	 * @since  0.0.1
	 * @access public
	 * @param  WP_Customize_Manager  $manager
	 * @return void
	 */
	public function registerPanels( WP_Customize_Manager $manager ) {

		$manager->add_panel( 'home_panel', [
			'title'    => esc_html__( 'Home Section', 'splendid-portfolio' ),
			'priority' => 5,
		] );
	}

	/**
	 * Registers the Custom Hero, Custom Portfolio and Custom Blog sections.
	 *
	 * @since  0.0.1
	 * @access public
	 * @param  WP_Customize_Manager  $manager
	 * @return void
	 */
	public function registerSections( WP_Customize_Manager $manager ) {

		$manager->add_section( 'custom_hero', [
			'title'    => esc_html__( 'Custom Hero', 'splendid-portfolio' ),
			'panel'    => 'home_panel',
			'priority' => 1,
		] );

		$manager->add_section( 'custom_portfolio', [
			'title'    => esc_html__( 'Custom Portfolio', 'splendid-portfolio' ),
			'panel'    => 'home_panel',
			'priority' => 5,
		] );

		$manager->add_section( 'custom_blog', [
			'title'    => esc_html__( 'Custom Blog', 'splendid-portfolio' ),
			'panel'    => 'home_panel',
			'priority' => 10,
		] );
	}

	/**
	 * Registers the hero, portfolio and blog display, title and description settings.
	 *
	 * @since  0.0.1
	 * @access public
	 * @param  WP_Customize_Manager  $manager
	 * @return void
	 */
	public function registerSettings( WP_Customize_Manager $manager ) {

		$manager->add_setting( 'custom_hero_display', [
			'default'           => Mod::fallback( 'custom_hero_display' ),
			'sanitize_callback' => [ Sanitize::class, 'checkbox' ],
		] );

		$manager->add_setting( 'custom_hero_title', [
			'default'           => Mod::fallback( 'custom_hero_title' ),
			'sanitize_callback' => 'sanitize_text_field',
		] );

		$manager->add_setting( 'custom_hero_description', [
			'default'           => Mod::fallback( 'custom_hero_description' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		] );

		$manager->add_setting( 'custom_portfolio_display', [
			'default'           => Mod::fallback( 'custom_portfolio_display' ),
			'sanitize_callback' => [ Sanitize::class, 'checkbox' ],
		] );

		$manager->add_setting( 'custom_portfolio_title', [
			'default'           => Mod::fallback( 'custom_portfolio_title' ),
			'sanitize_callback' => 'sanitize_text_field',
		] );

		$manager->add_setting( 'custom_portfolio_description', [
			'default'           => Mod::fallback( 'custom_portfolio_description' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		] );

		$manager->add_setting( 'custom_blog_display', [
			'default'           => Mod::fallback( 'custom_blog_display' ),
			'sanitize_callback' => [ Sanitize::class, 'checkbox' ],
		] );

		$manager->add_setting( 'custom_blog_title', [
			'default'           => Mod::fallback( 'custom_blog_title' ),
			'sanitize_callback' => 'sanitize_text_field',
		] );

		$manager->add_setting( 'custom_blog_description', [
			'default'           => Mod::fallback( 'custom_blog_description' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		] );
	}

	/**
	 * Registers the hero, portfolio and blog display, title and description controls.
	 *
	 * @since  0.0.1
	 * @access public
	 * @param  WP_Customize_Manager  $manager
	 * @return void
	 */
	public function registerControls( WP_Customize_Manager $manager ) {

		$manager->add_control( 'custom_hero_display', [
			'label'    => esc_html__( 'Enable Hero', 'splendid-portfolio' ),
			'type'     => 'checkbox',
			'section'  => 'custom_hero',
			'settings' => 'custom_hero_display',
		] );

		$manager->add_control( 'custom_hero_title', [
			'label'    => esc_html__( 'Title', 'splendid-portfolio' ),
			'type'     => 'text',
			'section'  => 'custom_hero',
			'settings' => 'custom_hero_title',
		] );

		$manager->add_control( 'custom_hero_description', [
			'label'    => esc_html__( 'Description', 'splendid-portfolio' ),
			'type'     => 'textarea',
			'section'  => 'custom_hero',
			'settings' => 'custom_hero_description',
		] );

		$manager->add_control( 'custom_portfolio_display', [
			'label'    => esc_html__( 'Enable Portfolio', 'splendid-portfolio' ),
			'type'     => 'checkbox',
			'section'  => 'custom_portfolio',
			'settings' => 'custom_portfolio_display',
		] );

		$manager->add_control( 'custom_portfolio_title', [
			'label'    => esc_html__( 'Title', 'splendid-portfolio' ),
			'type'     => 'text',
			'section'  => 'custom_portfolio',
			'settings' => 'custom_portfolio_title',
		] );

		$manager->add_control( 'custom_portfolio_description', [
			'label'    => esc_html__( 'Description', 'splendid-portfolio' ),
			'type'     => 'textarea',
			'section'  => 'custom_portfolio',
			'settings' => 'custom_portfolio_description',
		] );

		$manager->add_control( 'custom_blog_display', [
			'label'    => esc_html__( 'Enable Blog', 'splendid-portfolio' ),
			'type'     => 'checkbox',
			'section'  => 'custom_blog',
			'settings' => 'custom_blog_display',
		] );

		$manager->add_control( 'custom_blog_title', [
			'label'    => esc_html__( 'Title', 'splendid-portfolio' ),
			'type'     => 'text',
			'section'  => 'custom_blog',
			'settings' => 'custom_blog_title',
		] );

		$manager->add_control( 'custom_blog_description', [
			'label'    => esc_html__( 'Description', 'splendid-portfolio' ),
			'type'     => 'textarea',
			'section'  => 'custom_blog',
			'settings' => 'custom_blog_description',
		] );
	}
}
