<?php
/**
 * Settings Provider.
 *
 * Bootstraps the settings component.
 *
 * @package   Splendid Portfolio
 * @author    Benjamin Lu <benlumia007@gmail.com>
 * @copyright 2026 Benjamin Lu
 * @license   https://www.gnu.org/licenses/gpl-2.0.html
 * @link      https://luthemes.com/portfolio/splendid-portfolios
 */

namespace SplendidPortfolio\Settings;

use Backdrop\Core\ServiceProvider;
use SplendidPortfolio\Settings\Admin\OptionsPage;
use SplendidPortfolio\Settings\Admin\Views\Views;

/**
 * Settings provider class.
 *
 * @since  0.0.1
 * @access public
 */
class Provider extends ServiceProvider {

	/**
	 * Binds settings component to the container.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function register(): void {

		$this->app->singleton( Views::class );

		$this->app->singleton( OptionsPage::class, function() {

			return new OptionsPage(
				'splendid-portfolio-settings',
				$this->app->resolve( Views::class ),
				[
					'label'      => sprintf( __( '%s Settings', 'splendid-portfolio' ), wp_get_theme()->get( 'Name' ) ),
					'capability' => 'edit_theme_options'
				]
			);
		} );
	}

	/**
	 * Bootstrap the settings component.
	 *
	 * @since  0.0.1
	 * @access public
	 * @return void
	 */
	public function boot(): void {

		if ( is_admin() ) {
			$this->app->resolve( OptionsPage::class )->boot();
		}
	}
}
