<?php
/**
 * Customize component.
 *
 * Integrates the theme's settings into the customizer.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolio
 */

namespace SplendidPortfolio\Customize;

use WP_Customize_Manager;

use Backdrop\Contracts\Bootable;

use function SplendidPortfolio\Vite\asset;
use Backdrop\Customize\Component as Customize;

class Component extends Customize implements Bootable {

    /**
     * Adds our customizer-related actions to the appropriate hooks.
     *
     * @since  0.0.1
     * @return void
     *
     * @access public
     */
    public function boot(): void {

		parent::boot(); // Boots everything from Backdrop

		// Enqueue scripts and styles.
		add_action( 'customize_controls_enqueue_scripts', [ $this, 'controlsEnqueue'] );
		add_action( 'customize_preview_init',             [ $this, 'previewEnqueue' ] );
	}

	/**
	 * Register or enqueue scripts/styles for the controls that are output
	 * in the controls frame.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function controlsEnqueue() {

		// Enqueue controls style.
		wp_enqueue_style( 'splendid-portfolio-customize-controls', asset( 'resources/scss/customize-controls.scss' ), [], null );

		// Enqueue controls script.
		wp_enqueue_script( 'splendid-portfolio-customize-controls', asset( 'resources/js/customize-controls.js' ), [ 'customize-controls' ], null, true );

		// No wp_localize_script() here on purpose: no component provides
		// controls JSON (controlsJson() is a no-op in every component) and
		// customize-controls.js never reads a localized object. The old
		// object name ('splendid-portfolioCustomizeControls') contained
		// hyphens, which produced invalid JS (`var splendid-portfolio…`).
		// If a component ever needs JSON, localize it under a valid
		// camelCase name, e.g. splendidPortfolioCustomizeControls.
	}

	/**
	 * Register or enqueue scripts/styles for the live preview frame.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function previewEnqueue() {

		// Enqueue preview script.
		wp_enqueue_script( 'splendid-portfolio-customize-preview', asset( 'resources/js/customize-preview.js' ), [ 'customize-preview' ], null, true );

		// No wp_localize_script() here on purpose: no component provides
		// preview JSON (previewJson() is a no-op in every component) and
		// customize-preview.js never reads a localized object. The old
		// object name ('splendid-portfolioCustomizePreview') contained
		// hyphens, which produced invalid JS (`var splendid-portfolio…`).
		// If a component ever needs JSON, localize it under a valid
		// camelCase name, e.g. splendidPortfolioCustomizePreview.
	}
}
